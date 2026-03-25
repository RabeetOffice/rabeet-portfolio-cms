<?php
/**
 * Portfolio Page — reads from MySQL, uses original CSS class names
 */
require_once __DIR__ . '/includes/config.php';   // ← needed for $site_config in header.php
require_once __DIR__ . '/admin/db.php';
require_once __DIR__ . '/includes/functions.php';

init_db();
$db = get_db();

// Load parent categories (for main filter tabs)
$parent_cats = $db->query("
    SELECT c.id, c.name, c.slug, COUNT(p.id) AS project_count
    FROM categories c
    LEFT JOIN projects p ON p.category_id = c.id
    WHERE c.parent_id IS NULL AND c.slug != 'all'
    GROUP BY c.id
    ORDER BY c.display_order
")->fetchAll();

// Load all subcategories keyed by parent_id (for AJAX-free subcategory filter row)
$all_subcats = $db->query("
    SELECT s.id, s.name, s.slug, s.parent_id, COUNT(p.id) AS project_count
    FROM categories s
    LEFT JOIN projects p ON p.subcategory_id = s.id
    WHERE s.parent_id IS NOT NULL
    GROUP BY s.id
    ORDER BY s.display_order
")->fetchAll();

// Group subcats by parent_id
$subcats_by_parent = [];
foreach ($all_subcats as $s) {
    $subcats_by_parent[$s['parent_id']][] = $s;
}

// Also group by parent slug for JS lookup
$parent_id_to_slug = [];
foreach ($parent_cats as $pc) {
    $parent_id_to_slug[$pc['id']] = $pc['slug'];
}

// Load all projects with category info
$rows = $db->query("
    SELECT p.*,
           c.name AS category_name, c.slug AS category_slug,
           s.name AS subcategory_name, s.slug AS subcategory_slug
    FROM projects p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN categories s ON p.subcategory_id = s.id
    ORDER BY p.display_order ASC, p.id DESC
")->fetchAll();

// Map DB rows to what render_project_card() expects
$projects = array_map(function ($row) {
    $row['tech_stack'] = json_decode($row['tech_stack'] ?? '[]', true) ?: [];
    $row['gallery']    = json_decode($row['gallery']    ?? '[]', true) ?: [];
    $row['features']   = json_decode($row['features']   ?? '[]', true) ?: [];
    $row['image']       = $row['thumbnail'] ?? '';
    $row['id']          = $row['slug'];
    $row['category']    = $row['category_slug']    ?? '';
    $row['subcategory'] = $row['subcategory_slug'] ?? '';
    return $row;
}, $rows);

$page_title = 'Portfolio';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ── PAGE HEADER ── -->
<div class="inner-page-header">
    <div class="inner-page-header-bg"></div>
    <div class="container">
        <h1 class="inner-page-title">My Portfolio</h1>
        <p class="inner-page-subtitle">A collection of projects across web development, design, and digital production.</p>
    </div>
</div>

<!-- ── PORTFOLIO SECTION ── -->
<section class="section portfolio-section-wrap">
    <div class="container">

        <!-- Main category filter buttons -->
        <div class="filter-tabs" id="filterTabs">
            <button class="filter-tab active" data-filter="all">All Work</button>
            <?php foreach ($parent_cats as $cat): ?>
            <button class="filter-tab" data-filter="<?= htmlspecialchars($cat['slug']) ?>"
                    data-cat-id="<?= (int)$cat['id'] ?>">
                <?= htmlspecialchars($cat['name']) ?>
                <span class="tab-count"><?= (int)$cat['project_count'] ?></span>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Subcategory filter row (shown when a category with subs is selected) -->
        <div class="subcategory-filters" id="subcategoryFilters" style="display:none">
            <button class="sub-filter-btn active" data-subfilter="all">All</button>
            <!-- Populated by JS below -->
        </div>

        <!-- JSON data for subcategories (no AJAX needed) -->
        <script>
        const SUBCATS = <?= json_encode($subcats_by_parent) ?>;
        const PARENT_SLUGS = <?= json_encode(array_flip($parent_id_to_slug)) ?>;
        </script>

        <!-- Project grid -->
        <div class="projects-grid" id="projectsGrid">
            <?php if (empty($projects)): ?>
            <div class="empty-projects">
                <p>No projects found. <a href="admin/">Add your first project →</a></p>
            </div>
            <?php else: ?>
            <?php foreach ($projects as $project): ?>
                <?= render_project_card($project) ?>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- No-results message -->
        <div id="noResults" style="display:none;text-align:center;padding:60px 20px;color:var(--color-text-muted)">
            <p>No projects in this category yet.</p>
        </div>

    </div>
</section>

<script>
// ─── Filter logic ───────────────────────────────────────────────────────────
const filterTabs    = document.querySelectorAll('.filter-tab');
const subFilterWrap = document.getElementById('subcategoryFilters');
const noResults     = document.getElementById('noResults');
let activeCatFilter = 'all';
let activeSubFilter = 'all';

function applyFilters() {
    const cards = document.querySelectorAll('.project-card');
    let visible = 0;
    cards.forEach(card => {
        const cat = card.dataset.category || '';
        const sub = card.dataset.subcategory || '';
        const matchCat = activeCatFilter === 'all' || cat === activeCatFilter;
        const matchSub = activeSubFilter === 'all' || sub === activeSubFilter;
        const show = matchCat && matchSub;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    noResults.style.display = visible === 0 ? 'block' : 'none';
}

function renderSubcategoryBar(catId) {
    subFilterWrap.innerHTML = '';
    const subs = SUBCATS[catId] || [];

    if (subs.length === 0) {
        subFilterWrap.style.display = 'none';
        return;
    }

    // "All" button
    const allBtn = document.createElement('button');
    allBtn.className = 'sub-filter-btn active';
    allBtn.dataset.subfilter = 'all';
    allBtn.textContent = 'All';
    allBtn.addEventListener('click', () => activateSubFilter(allBtn, 'all'));
    subFilterWrap.appendChild(allBtn);

    subs.forEach(sub => {
        const btn = document.createElement('button');
        btn.className = 'sub-filter-btn';
        btn.dataset.subfilter = sub.slug;
        btn.innerHTML = sub.name + (sub.project_count > 0 ? ` <span class="tab-count">${sub.project_count}</span>` : '');
        btn.addEventListener('click', () => activateSubFilter(btn, sub.slug));
        subFilterWrap.appendChild(btn);
    });

    subFilterWrap.style.display = 'flex';
}

function activateSubFilter(btn, slug) {
    subFilterWrap.querySelectorAll('.sub-filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    activeSubFilter = slug;
    applyFilters();
}

// Main category tab click
filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        filterTabs.forEach(b => b.classList.remove('active'));
        tab.classList.add('active');
        activeCatFilter = tab.dataset.filter;
        activeSubFilter = 'all';

        if (activeCatFilter === 'all') {
            subFilterWrap.style.display = 'none';
            subFilterWrap.innerHTML = '';
        } else {
            const catId = parseInt(tab.dataset.catId || 0);
            renderSubcategoryBar(catId);
        }
        applyFilters();
    });
});
</script>

<?php
$services = get_services();
echo render_contact_modal($services);
require_once __DIR__ . '/includes/footer.php';
?>