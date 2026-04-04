<?php
/**
 * Admin Main — Dashboard + Projects CRUD
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';

// ─── Global logout ─────────────────────────────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    admin_logout(); header('Location: index.php?action=login'); exit;
}
if (isset($_GET['action']) && $_GET['action'] === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (admin_login($_POST['password'] ?? '')) { header('Location: index.php'); exit; }
        admin_login_page('Incorrect password. Please try again.'); exit;
    }
    admin_login_page(); exit;
}

require_login();
init_db();

$page   = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'list';
$msg    = $_GET['msg']    ?? '';

// ─── Project CRUD POST handlers ─────────────────────────────────────────────
if ($page === 'projects') {
    if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        delete_project((int)($_GET['id'] ?? 0));
        header('Location: index.php?page=projects&msg=Project+deleted'); exit;
    }
    if (in_array($action, ['add','edit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id       = !empty($_GET['id']) ? (int)$_GET['id'] : null;
        $existing = $id ? get_project_by_id($id) : null;
        $data     = $_POST;
        // Thumbnail
        if (!empty($_FILES['thumbnail']['name'])) {
            $url = handle_upload($_FILES['thumbnail'], UPLOAD_THUMBNAILS, 'thumbnails');
            if ($url) { if (!empty($existing['thumbnail'])) delete_image_file($existing['thumbnail']); $data['thumbnail'] = $url; }
            else $data['thumbnail'] = $existing['thumbnail'] ?? '';
        } else { $data['thumbnail'] = $existing['thumbnail'] ?? ''; }
        // Gallery
        $existing_gallery = $existing['gallery'] ?? [];
        if (!empty($_POST['remove_gallery'])) {
            foreach ($_POST['remove_gallery'] as $rem) {
                delete_image_file($rem);
                $existing_gallery = array_values(array_filter($existing_gallery, fn($g) => $g !== $rem));
            }
        }
        $data['gallery'] = handle_gallery_uploads($_FILES['gallery'] ?? ['name'=>[]], $existing_gallery);
        save_project($data, $id);
        header('Location: index.php?page=projects&msg=' . ($id ? 'Project+updated' : 'Project+added')); exit;
    }
}

// ─── Route pages ────────────────────────────────────────────────────────────
switch ($page) {
    case 'projects':
        if ($action === 'add')  { render_project_form(null); break; }
        if ($action === 'edit') { render_project_form(get_project_by_id((int)($_GET['id'] ?? 0))); break; }
        render_projects_list(get_all_projects(), $msg); break;
    default:
        render_dashboard();
}

// ══════════════════════════════════════════════════════
// Dashboard
// ══════════════════════════════════════════════════════
function render_dashboard(): void {
    $stats = get_project_stats();
    $blog_stats      = get_post_stats();
    $projects_count  = $stats['total'];
    $exp_count = (int)get_db()->query('SELECT COUNT(*) FROM experience')->fetchColumn();
    $edu_count = (int)get_db()->query('SELECT COUNT(*) FROM education')->fetchColumn();
    $svc_count = (int)get_db()->query('SELECT COUNT(*) FROM services')->fetchColumn();
    $recent = get_db()->query('SELECT title,slug,created_at FROM projects ORDER BY id DESC LIMIT 5')->fetchAll();
    $recent_posts = get_db()->query('SELECT id,title,created_at FROM blog_posts ORDER BY id DESC LIMIT 5')->fetchAll();
    admin_head('Dashboard'); ?>
<body><div class="admin-layout">
<?php admin_sidebar('dashboard', ['projects' => $projects_count, 'blog' => $blog_stats['total']]); ?>
<div class="admin-main">
<?php admin_topbar('Dashboard', 'Welcome back, Rabeet 👋', [
    ['label'=>'View Site','url'=>'../index.php','icon'=>'external-link-alt','class'=>'btn-ghost btn-sm'],
    ['label'=>'Add Project','url'=>'index.php?page=projects&action=add','icon'=>'plus','class'=>'btn-primary btn-sm'],
]); ?>
<div class="content">
  <div class="stats-grid">
    <div class="stat-card accent"><i class="stat-card-icon fas fa-folder-open"></i><div class="num"><?= $stats['total'] ?></div><div class="lbl">Total Projects</div></div>
    <div class="stat-card"><i class="stat-card-icon fas fa-star"></i><div class="num" style="color:#f59e0b"><?= $stats['featured'] ?></div><div class="lbl">Featured</div></div>
    <div class="stat-card"><i class="stat-card-icon fas fa-code"></i><div class="num" style="color:#818cf8"><?= $stats['web'] ?></div><div class="lbl">Web Projects</div></div>
    <div class="stat-card"><i class="stat-card-icon fas fa-paint-brush"></i><div class="num" style="color:#c084fc"><?= $stats['design'] ?></div><div class="lbl">Design Work</div></div>
    <div class="stat-card"><i class="stat-card-icon fas fa-briefcase"></i><div class="num" style="color:#34d399"><?= $exp_count ?></div><div class="lbl">Companies</div></div>
    <div class="stat-card"><i class="stat-card-icon fas fa-graduation-cap"></i><div class="num" style="color:#60a5fa"><?= $edu_count ?></div><div class="lbl">Education</div></div>
    <div class="stat-card"><i class="stat-card-icon fas fa-concierge-bell"></i><div class="num"><?= $svc_count ?></div><div class="lbl">Services</div></div>
    <div class="stat-card"><i class="stat-card-icon fas fa-newspaper"></i><div class="num" style="color:#22c55e"><?= $blog_stats['published'] ?></div><div class="lbl">Blog Posts</div></div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <div class="table-card">
      <div style="padding:14px 16px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
        <span style="font-size:13px;font-weight:700;color:var(--muted)">RECENT PROJECTS</span>
        <a href="index.php?page=projects" style="font-size:12px;color:var(--accent)">View all →</a>
      </div>
      <table>
        <tbody>
        <?php foreach ($recent as $r): ?>
          <tr>
            <td><div style="font-weight:600;font-size:13px"><?= e($r['title']) ?></div><div style="font-size:11px;color:var(--muted)"><?= e($r['created_at']) ?></div></td>
            <td><a href="index.php?page=projects&action=edit&id=<?= $r['id'] ?? '' ?>" class="btn btn-ghost btn-sm"><i class="fas fa-pen"></i></a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="table-card">
      <div style="padding:14px 16px;border-bottom:1px solid var(--border);font-size:13px;font-weight:700;color:var(--muted)">QUICK ACTIONS</div>
      <div style="padding:16px;display:flex;flex-direction:column;gap:10px">
        <a href="index.php?page=projects&action=add" class="btn btn-primary" style="justify-content:center"><i class="fas fa-plus"></i> Add New Project</a>
        <a href="blog.php?action=add" class="btn btn-ghost" style="justify-content:center"><i class="fas fa-newspaper"></i> Write Blog Post</a>
        <a href="experience.php?action=add" class="btn btn-ghost" style="justify-content:center"><i class="fas fa-briefcase"></i> Add Experience</a>
        <a href="education.php?action=add" class="btn btn-ghost" style="justify-content:center"><i class="fas fa-graduation-cap"></i> Add Education</a>
        <a href="settings.php" class="btn btn-ghost" style="justify-content:center"><i class="fas fa-sliders-h"></i> Edit Site Settings</a>
        <a href="categories.php?action=add" class="btn btn-ghost" style="justify-content:center"><i class="fas fa-tag"></i> Add Category</a>
      </div>
    </div>
  </div>
</div></div></div></body></html>
<?php }

// ══════════════════════════════════════════════════════
// Projects List
// ══════════════════════════════════════════════════════
function render_projects_list(array $projects, string $msg): void {
    admin_head('Projects'); ?>
<body><div class="admin-layout">
<?php admin_sidebar('projects', ['projects' => count($projects)]); ?>
<div class="admin-main">
<?php admin_topbar('All Projects', count($projects) . ' projects', [
    ['label'=>'Add Project','url'=>'index.php?page=projects&action=add','icon'=>'plus','class'=>'btn-primary'],
]); ?>
<div class="content">
  <?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= e($msg) ?></div><?php endif; ?>
  <div class="table-card">
    <table>
      <thead><tr><th>Thumb</th><th>Title</th><th>Category</th><th>Subcategory</th><th>Tech</th><th>Order</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (empty($projects)): ?>
      <tr><td colspan="7" class="page-empty"><i class="fas fa-folder-open"></i><p>No projects yet.</p><a href="index.php?page=projects&action=add" class="btn btn-primary">Add First Project</a></td></tr>
      <?php else: ?>
      <?php foreach ($projects as $p): ?>
      <tr>
        <td><?php if ($p['thumbnail']): ?><img src="<?= e(img_url($p['thumbnail'])) ?>" class="thumb-sm" alt=""><?php else: ?><div class="thumb-placeholder"><i class="fas fa-image"></i></div><?php endif; ?></td>
        <td><div style="font-weight:600"><?= e($p['title']) ?></div><div style="font-size:11px;color:var(--muted);margin-top:2px"><?= e(mb_substr($p['description'],0,55)) ?>...</div></td>
        <td><span class="cat-badge cat-<?= e($p['category_slug'] ?? 'other') ?>"><?= e($p['category_name'] ?? '—') ?></span></td>
        <td style="color:var(--muted);font-size:12px"><?= e($p['subcategory_name'] ?? '—') ?></td>
        <td><div class="tags"><?php foreach (array_slice($p['tech_stack'],0,3) as $t): ?><span class="tag"><?= e($t) ?></span><?php endforeach; ?><?php if (count($p['tech_stack'])>3): ?><span class="tag">+<?= count($p['tech_stack'])-3 ?></span><?php endif; ?></div></td>
        <td style="color:var(--muted)"><?= (int)$p['display_order'] ?></td>
        <td>
          <div class="row-actions">
            <button class="action-btn star <?= $p['featured'] ? 'on' : '' ?>" title="Toggle Featured" onclick="toggleFeatured(<?= $p['id'] ?>,this)"><i class="fas fa-star"></i></button>
            <a href="index.php?page=projects&action=edit&id=<?= $p['id'] ?>" class="action-btn edit" title="Edit"><i class="fas fa-pen"></i></a>
            <a href="../project.php?id=<?= e($p['slug']) ?>" target="_blank" class="action-btn" title="Preview"><i class="fas fa-eye"></i></a>
            <form method="POST" action="index.php?page=projects&action=delete&id=<?= $p['id'] ?>" style="display:inline" onsubmit="return confirm('Delete \'<?= addslashes($p['title']) ?>\'? This cannot be undone.')">
              <button type="submit" class="action-btn del" title="Delete"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div></div></div>
<script>
async function toggleFeatured(id, btn) {
  const r = await fetch('api.php?action=toggle_featured&id=' + id);
  if ((await r.json()).ok) btn.classList.toggle('on');
}
</script>
</body></html>
<?php }

// ══════════════════════════════════════════════════════
// Add / Edit Project Form
// ══════════════════════════════════════════════════════
function render_project_form(?array $p): void {
    $is_edit  = $p !== null;
    $title    = $is_edit ? 'Edit Project' : 'Add New Project';
    $action   = $is_edit ? "index.php?page=projects&action=edit&id={$p['id']}" : "index.php?page=projects&action=add";
    $parents  = get_parent_categories();
    $tech_str = $is_edit ? implode(', ', $p['tech_stack']) : '';
    $feat_str = $is_edit ? implode("\n", $p['features']) : '';
    $cur_cat  = $p['category_id'] ?? 0;
    $cur_sub  = $p['subcategory_id'] ?? 0;
    // Load subcategories for the current category (for edit pre-fill)
    $subcats  = $cur_cat ? get_subcategories($cur_cat) : [];
    admin_head($title); ?>
<body><div class="admin-layout">
<?php admin_sidebar($is_edit ? 'projects' : 'project_add'); ?>
<div class="admin-main">
<?php admin_topbar($title, $is_edit ? e($p['title']) : 'Fill in the details below', [
    ['label'=>'All Projects','url'=>'index.php?page=projects','icon'=>'arrow-left','class'=>'btn-ghost btn-sm'],
]); ?>
<div class="content">
<form method="POST" action="<?= $action ?>" enctype="multipart/form-data">

  <div class="form-card">
    <h3>Basic Information</h3>
    <div class="form-grid">
      <div class="fg form-full"><label>Project Title *</label>
        <input type="text" name="title" value="<?= e($p['title']??'') ?>" required placeholder="e.g. E-Commerce Website for XYZ">
      </div>
      <div class="fg"><label>Category</label>
        <select name="category_id" id="cat_select">
          <option value="">— Select Category —</option>
          <?php foreach ($parents as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $cur_cat == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label>Subcategory</label>
        <select name="subcategory_id" id="subcat_select">
          <option value="">— Select Subcategory —</option>
          <?php foreach ($subcats as $s): ?>
          <option value="<?= $s['id'] ?>" <?= $cur_sub == $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <span class="hint">First select a parent category</span>
      </div>
      <div class="fg form-full"><label>Short Description</label>
        <input type="text" name="description" value="<?= e($p['description']??'') ?>" placeholder="1-2 sentence summary (shown on portfolio cards)">
      </div>
      <div class="fg form-full"><label>Full Overview</label>
        <textarea name="overview" rows="5" placeholder="Detailed project overview..."><?= e($p['overview']??'') ?></textarea>
      </div>
    </div>
  </div>

  <div class="form-card">
    <h3>Details</h3>
    <div class="form-grid">
      <div class="fg"><label>Tech Stack <span style="font-weight:400;text-transform:none">(comma-separated)</span></label>
        <input type="text" name="tech_stack" value="<?= e($tech_str) ?>" placeholder="PHP, MySQL, WordPress, JavaScript">
      </div>
      <div class="fg"><label>Live URL</label>
        <input type="url" name="live_url" value="<?= e($p['live_url']??'') ?>" placeholder="https://example.com">
      </div>
      <div class="fg"><label>Display Order</label>
        <input type="number" name="display_order" value="<?= (int)($p['display_order']??99) ?>" min="1" max="999">
        <span class="hint">Lower number = shown first</span>
      </div>
      <div class="fg"><label>Featured</label>
        <div class="toggle-wrap" style="margin-top:8px">
          <input type="checkbox" name="featured" value="1" class="toggle" <?= !empty($p['featured']) ? 'checked' : '' ?>>
          <span style="color:var(--muted);font-size:13px">Mark as featured project</span>
        </div>
      </div>
      <div class="fg form-full"><label>Key Features <span style="font-weight:400;text-transform:none">(one per line)</span></label>
        <textarea name="features" rows="5" placeholder="User authentication&#10;Mobile responsive design&#10;Payment gateway"><?= e($feat_str) ?></textarea>
      </div>
    </div>
  </div>

  <div class="form-card">
    <h3>Images</h3>
    <div class="form-grid">
      <div class="fg">
        <label>Thumbnail</label>
        <div class="upload-zone"><input type="file" name="thumbnail" accept="image/*">
          <i class="fas fa-cloud-upload-alt"></i>
          <p><?= $is_edit && !empty($p['thumbnail']) ? 'Replace current thumbnail' : 'Click or drag image here' ?></p>
          <p style="font-size:11px;margin-top:4px">JPG, PNG, WebP · Max 5MB</p>
        </div>
        <?php if (!empty($p['thumbnail'])): ?><div class="current-img"><img src="<?= e(img_url($p['thumbnail'])) ?>"></div><?php endif; ?>
      </div>
      <div class="fg">
        <label>Gallery Images <span style="font-weight:400;text-transform:none">(multiple · max 50)</span></label>
        <div class="upload-zone" id="galleryZone">
          <input type="file" name="gallery[]" accept="image/*" multiple id="galleryInput">
          <i class="fas fa-images"></i><p>Upload additional images</p>
          <p style="font-size:11px;margin-top:4px">Max 50 images · JPG, PNG, WebP</p>
        </div>
        <div id="galCount" style="font-size:11px;color:var(--muted);margin-top:6px"></div>
        <?php if (!empty($p['gallery'])): ?>
        <div class="gallery-row" id="galRow">
          <?php foreach ($p['gallery'] as $img): ?>
          <div class="gal-item">
            <img src="<?= e(img_url($img)) ?>">
            <button type="button" class="gal-del" onclick="removeGal(this,'<?= e($img) ?>')">×</button>
            <input type="hidden" name="existing_gallery[]" value="<?= e($img) ?>">
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><i class="fas fa-<?= $is_edit ? 'save' : 'plus-circle' ?>"></i><?= $is_edit ? 'Save Changes' : 'Add Project' ?></button>
    <a href="index.php?page=projects" class="btn btn-ghost">Cancel</a>
  </div>
</form>
</div></div></div>
<script>
const PRELOADED_CAT = <?= $cur_cat ?: 0 ?>;
const PRELOADED_SUB = <?= $cur_sub ?: 0 ?>;

async function loadSubcategories(parentId, selectVal = 0, force = false) {
  const sel = document.getElementById('subcat_select');
  // On page-load (not force), if PHP already rendered options, skip AJAX
  if (!force && sel.options.length > 1) return;
  sel.innerHTML = '<option value="">— Select Subcategory —</option>';
  if (!parentId) return;
  const res = await fetch('api.php?action=subcategories&parent_id=' + parentId);
  const subs = await res.json();
  subs.forEach(s => {
    const o = new Option(s.name, s.id, false, s.id == selectVal);
    sel.add(o);
  });
}
// Only trigger AJAX on load if NO PHP subcategories were pre-rendered
document.addEventListener('DOMContentLoaded', () => {
  if (PRELOADED_CAT) {
    const sel = document.getElementById('subcat_select');
    if (sel.options.length <= 1) {
      // No PHP options — load via AJAX
      loadSubcategories(PRELOADED_CAT, PRELOADED_SUB, true);
    } else {
      // PHP already rendered options — just ensure correct value is selected
      sel.value = PRELOADED_SUB || '';
    }
  }
});
// User changes category — always reload subcategories
document.getElementById('cat_select').addEventListener('change', function() {
  loadSubcategories(this.value, 0, true);
});

function removeGal(btn, url) {
  const div = btn.closest('.gal-item');
  const h = document.createElement('input');
  h.type = 'hidden'; h.name = 'remove_gallery[]'; h.value = url;
  div.appendChild(h);
  div.querySelector('input[name="existing_gallery[]"]')?.remove();
  div.style.opacity = '0.3';
  btn.disabled = true;
  updateGalCount();
}

const MAX_GALLERY = 50;
function updateGalCount() {
  const existing = document.querySelectorAll('#galRow .gal-item:not([style*="opacity: 0.3"]):not([style*="opacity:0.3"])').length;
  const fileInput = document.getElementById('galleryInput');
  const newFiles = fileInput ? fileInput.files.length : 0;
  const total = existing + newFiles;
  const el = document.getElementById('galCount');
  if (el) {
    el.textContent = total > 0 ? `${total} / ${MAX_GALLERY} images` : '';
    el.style.color = total >= MAX_GALLERY ? '#ef4444' : 'var(--muted)';
  }
}
document.addEventListener('DOMContentLoaded', () => {
  updateGalCount();
  const inp = document.getElementById('galleryInput');
  if (inp) {
    inp.addEventListener('change', function() {
      const row = document.getElementById('galRow');
      const existing = row ? row.querySelectorAll('.gal-item').length : 0;
      const remaining = MAX_GALLERY - existing;
      if (this.files.length > remaining) {
        alert(`You can only add ${remaining} more image(s). Maximum is ${MAX_GALLERY} total.`);
        this.value = '';
      }
      updateGalCount();
    });
  }
});
</script>
</body></html>
<?php }
