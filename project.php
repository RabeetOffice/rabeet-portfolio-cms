<?php
/**
 * Project Detail Page — reads from MySQL by slug
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/admin/db.php';
require_once __DIR__ . '/includes/functions.php';

init_db();
$db = get_db();

// Accept slug via ?id= param (backward compatible)
$slug = isset($_GET['id']) ? trim($_GET['id']) : '';
$project = null;

if ($slug) {
    $st = $db->prepare("
        SELECT p.*,
               c.name AS category_name, c.slug AS category_slug,
               s.name AS subcategory_name, s.slug AS subcategory_slug
        FROM projects p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN categories s ON p.subcategory_id = s.id
        WHERE p.slug = ?
    ");
    $st->execute([$slug]);
    $row = $st->fetch();
    if ($row) {
        $row['tech_stack'] = json_decode($row['tech_stack'] ?? '[]', true) ?: [];
        $row['features']   = json_decode($row['features']   ?? '[]', true) ?: [];
        $row['gallery']    = json_decode($row['gallery']    ?? '[]', true) ?: [];
        $project = $row;
    }
}

// 404 if not found
if (!$project) {
    header('HTTP/1.0 404 Not Found');
    require_once __DIR__ . '/includes/header.php';
    ?>
    <section class="section" style="text-align:center;padding:120px 20px;">
        <div class="container">
            <h1 style="font-size:80px;font-weight:800;opacity:.1;">404</h1>
            <h2>Project Not Found</h2>
            <p style="color:var(--text-muted);margin:16px 0 32px;">This project doesn't exist or may have been removed.</p>
            <a href="portfolio.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Portfolio</a>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Prev / next projects for navigation
$all_nav = $db->query("SELECT id, slug, title, display_order FROM projects ORDER BY display_order ASC, id ASC")->fetchAll();
$idx = array_search($project['id'], array_column($all_nav, 'id'));
$prev_project = ($idx !== false && $idx > 0) ? $all_nav[$idx - 1] : null;
$next_project = ($idx !== false && $idx < count($all_nav) - 1) ? $all_nav[$idx + 1] : null;
// prev/next need 'id' set to slug for URL compatibility
if ($prev_project) $prev_project['id'] = $prev_project['slug'];
if ($next_project) $next_project['id'] = $next_project['slug'];

// Category label from DB (not hardcoded)
$cat_label = $project['category_name'] ?? ucfirst($project['category_slug'] ?? '');

// Page meta — used by includes/header.php
$page_title       = e($project['title']) . ' | Rabeet Ahmed Portfolio';
$page_description = e($project['description'] ?: ('A portfolio project by Rabeet Ahmed — ' . $project['title']));
$page_keywords    = e(implode(', ', array_merge(
    $project['tech_stack'] ?? [],
    [$cat_label, 'portfolio', 'Rabeet Ahmed', 'web development']
)));
$page_og_type     = 'article';
require_once __DIR__ . '/includes/header.php';

// Breadcrumb JSON-LD
$breadcrumb_json = json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home',      'item' => $site_config['url']],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Portfolio', 'item' => $site_config['url'] . '/portfolio.php'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $project['title'], 'item' => $site_config['url'] . '/project.php?id=' . urlencode($project['slug'])],
    ]
]);
?>
<script type="application/ld+json"><?= $breadcrumb_json ?></script>


<!-- =====================================================================
     PROJECT HERO
     ===================================================================== -->
<section class="project-hero section">
    <div class="container">
        <div class="project-breadcrumb animate-label">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right"></i>
            <a href="portfolio.php">Portfolio</a>
            <i class="fas fa-chevron-right"></i>
            <span><?= e($project['title']) ?></span>
        </div>

        <div class="project-hero-content" style="text-align:center;max-width:760px;margin:0 auto;">
            <div class="project-meta-row" style="justify-content:center;">
                <span class="project-category-badge"><?= e($cat_label ?: 'Uncategorized') ?></span>
                <?php if (!empty($project['subcategory_name'])): ?>
                <span class="project-subcategory-badge"><?= e($project['subcategory_name']) ?></span>
                <?php endif; ?>
            </div>
            <h1 class="project-title animate-heading"><?= e($project['title']) ?></h1>
            <p class="project-tagline animate-description" style="margin:0 auto 24px;"><?= e($project['description']) ?></p>

            <div class="project-actions animate-card" style="justify-content:center;">
                <?php if (!empty($project['live_url'])): ?>
                <a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener"
                   style="display:inline-flex;align-items:center;gap:8px;padding:11px 24px;border-radius:999px;background:var(--gradient-accent);color:#000;font-weight:600;font-size:14px;text-decoration:none;transition:all .2s;">
                    <i class="fas fa-external-link-alt"></i> Live Site
                </a>
                <?php endif; ?>
                <a href="portfolio.php"
                   style="display:inline-flex;align-items:center;gap:8px;padding:11px 24px;border-radius:999px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);color:var(--color-text);font-weight:600;font-size:14px;text-decoration:none;transition:all .2s;">
                    <i class="fas fa-arrow-left"></i> All Projects
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     PROJECT MAIN IMAGE
     ===================================================================== -->
<?php if (!empty($project['thumbnail'])): ?>
<section class="project-showcase section">
    <div class="container">
        <div class="project-main-image animate-card">
            <img src="<?= site_img($project['thumbnail']) ?>" alt="<?= e($project['title']) ?> — Project Screenshot" loading="eager" decoding="async">
        </div>
    </div>
</section>
<?php endif; ?>

<!-- =====================================================================
     PROJECT DETAILS
     ===================================================================== -->
<section class="project-details section">
    <div class="container">
        <div class="project-layout">

            <!-- Left: Overview + Features -->
            <div class="project-main">
                <div class="project-overview glass-card animate-card">
                    <h2>Project Overview</h2>
                    <p><?= e($project['overview']) ?></p>
                </div>

                <?php if (!empty($project['features'])): ?>
                <div class="project-features glass-card animate-card">
                    <h2>Key Features</h2>
                    <ul class="features-list">
                        <?php foreach ($project['features'] as $feat): ?>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span><?= e($feat) ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Gallery -->
                <?php if (!empty($project['gallery'])): ?>
                <div class="project-gallery glass-card animate-card">
                    <h2>Project Gallery</h2>
                    <div class="gallery-grid">
                        <?php foreach ($project['gallery'] as $img): ?>
                        <div class="gallery-item">
                            <img src="<?= site_img($img) ?>" alt="<?= e($project['title']) ?> gallery image" loading="lazy"
                                 decoding="async" onclick="openLightbox(this.src)">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Right: Sidebar -->
            <div class="project-sidebar">
                <div class="sidebar-card glass-card animate-card">
                    <h3>Tech Stack</h3>
                    <div class="tech-tags">
                        <?php foreach ($project['tech_stack'] as $tech): ?>
                        <span class="tech-tag"><?= e($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="sidebar-card glass-card animate-card">
                    <h3>Project Info</h3>
                    <div class="info-list">
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-folder"></i> Category</span>
                            <span class="info-value"><?= e($cat_label) ?></span>
                        </div>
                        <?php if (!empty($project['subcategory'])): ?>
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-tag"></i> Type</span>
                            <span class="info-value"><?= e(ucfirst(str_replace('-', ' ', $project['subcategory']))) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($project['live_url'])): ?>
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-link"></i> Live URL</span>
                            <a href="<?= e($project['live_url']) ?>" target="_blank" class="info-value" style="word-break:break-all;">
                                <?= e(parse_url($project['live_url'], PHP_URL_HOST) ?: $project['live_url']) ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="sidebar-card glass-card animate-card">
                    <h3>Hire Me</h3>
                    <p style="font-size:13px;line-height:1.6;margin-bottom:16px;">Interested in a similar project? Let's talk.</p>
                    <button class="btn btn-primary" onclick="openModal()" style="width:100%;">
                        <i class="fas fa-paper-plane"></i> Start a Project
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     PROJECT NAVIGATION
     ===================================================================== -->
<?php if ($prev_project || $next_project): ?>
<section class="project-nav-section section">
    <div class="container">
        <div class="project-nav">
            <?php if ($prev_project): ?>
            <a href="project.php?id=<?= urlencode($prev_project['id']) ?>" class="project-nav-item glass-card">
                <span class="nav-direction"><i class="fas fa-arrow-left"></i> Previous</span>
                <span class="nav-title"><?= e($prev_project['title']) ?></span>
            </a>
            <?php else: ?>
            <div></div>
            <?php endif; ?>

            <?php if ($next_project): ?>
            <a href="project.php?id=<?= urlencode($next_project['id']) ?>" class="project-nav-item glass-card" style="text-align:right;">
                <span class="nav-direction">Next <i class="fas fa-arrow-right"></i></span>
                <span class="nav-title"><?= e($next_project['title']) ?></span>
            </a>
            <?php else: ?>
            <div></div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Lightbox overlay -->
<div id="lightbox" onclick="closeLightbox()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.9);z-index:9999;display:none;align-items:center;justify-content:center;cursor:zoom-out;">
    <img id="lightboxImg" src="" alt="" style="max-width:90%;max-height:90%;border-radius:12px;box-shadow:0 24px 80px rgba(0,0,0,.8);">
</div>

<script>
function openLightbox(src) {
    const lb = document.getElementById('lightbox');
    document.getElementById('lightboxImg').src = src;
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>

<?php
$services = get_services();
echo render_contact_modal($services);
require_once __DIR__ . '/includes/footer.php';
?>
