<?php
/**
 * Admin Blog Posts — Full CRUD
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    admin_logout(); header('Location: index.php?action=login'); exit;
}
require_login();
init_db();

$action = $_GET['action'] ?? 'list';
$msg    = $_GET['msg']    ?? '';

// ─── POST handlers ──────────────────────────────────────────────────
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    delete_post((int)($_GET['id'] ?? 0));
    header('Location: blog.php?msg=Post+deleted'); exit;
}
if (in_array($action, ['add','edit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = !empty($_GET['id']) ? (int)$_GET['id'] : null;
    $existing = $id ? get_post_by_id($id) : null;
    $data     = $_POST;
    // Cover image
    if (!empty($_FILES['cover_image']['name'])) {
        @mkdir(UPLOAD_BLOG, 0755, true);
        $url = handle_upload($_FILES['cover_image'], UPLOAD_BLOG, '');
        // Override web base since handle_upload uses UPLOAD_WEB_BASE
        if ($url) {
            $filename  = basename($url);
            $url       = UPLOAD_BLOG_WEB . $filename;
            if (!empty($existing['cover_image'])) delete_image_file($existing['cover_image']);
            $data['cover_image'] = $url;
        } else {
            $data['cover_image'] = $existing['cover_image'] ?? '';
        }
    } else {
        $data['cover_image'] = $existing['cover_image'] ?? '';
    }
    save_post($data, $id);
    header('Location: blog.php?msg=' . ($id ? 'Post+updated' : 'Post+published')); exit;
}

// ─── Route ──────────────────────────────────────────────────────────
switch ($action) {
    case 'add':  render_post_form(null); break;
    case 'edit': render_post_form(get_post_by_id((int)($_GET['id'] ?? 0))); break;
    default:     render_posts_list(get_all_posts(), $msg);
}

// ══════════════════════════════════════════════════════
// Blog Posts List
// ══════════════════════════════════════════════════════
function render_posts_list(array $posts, string $msg): void {
    $stats = get_post_stats();
    admin_head('Blog Posts'); ?>
<body><div class="admin-layout">
<?php admin_sidebar('blog', ['blog' => count($posts)]); ?>
<div class="admin-main">
<?php admin_topbar('Blog Posts', count($posts) . ' posts total', [
    ['label'=>'Add Post','url'=>'blog.php?action=add','icon'=>'plus','class'=>'btn-primary'],
]); ?>
<div class="content">
  <?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= e($msg) ?></div><?php endif; ?>

  <!-- Stats row -->
  <div class="stats-grid" style="margin-bottom:20px">
    <div class="stat-card accent"><i class="stat-card-icon fas fa-newspaper"></i><div class="num"><?= $stats['total'] ?></div><div class="lbl">Total Posts</div></div>
    <div class="stat-card"><i class="stat-card-icon fas fa-globe"></i><div class="num" style="color:#22c55e"><?= $stats['published'] ?></div><div class="lbl">Published</div></div>
    <div class="stat-card"><i class="stat-card-icon fas fa-pencil-alt"></i><div class="num" style="color:#f59e0b"><?= $stats['draft'] ?></div><div class="lbl">Drafts</div></div>
  </div>

  <div class="table-card">
    <table>
      <thead><tr><th>Cover</th><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (empty($posts)): ?>
      <tr><td colspan="6" class="page-empty"><i class="fas fa-newspaper"></i><p>No posts yet.</p><a href="blog.php?action=add" class="btn btn-primary">Write First Post</a></td></tr>
      <?php else: ?>
      <?php foreach ($posts as $p): ?>
      <tr>
        <td><?php if ($p['cover_image']): ?><img src="<?= e(img_url($p['cover_image'])) ?>" class="thumb-sm" alt=""><?php else: ?><div class="thumb-placeholder"><i class="fas fa-image"></i></div><?php endif; ?></td>
        <td>
          <div style="font-weight:600"><?= e($p['title']) ?></div>
          <div style="font-size:11px;color:var(--muted);margin-top:2px"><?= e(mb_substr(strip_tags($p['excerpt']),0,60)) ?>...</div>
        </td>
        <td><span class="cat-badge cat-other"><?= e($p['category']) ?></span></td>
        <td>
          <span class="pub-badge <?= $p['published'] ? 'pub-live' : 'pub-draft' ?>">
            <?= $p['published'] ? 'Published' : 'Draft' ?>
          </span>
        </td>
        <td style="color:var(--muted);font-size:12px"><?= e($p['created_at']) ?></td>
        <td>
          <div class="row-actions">
            <button class="action-btn star <?= $p['published'] ? 'on' : '' ?>" title="Toggle Publish" onclick="togglePublish(<?= $p['id'] ?>,this)"><i class="fas fa-globe"></i></button>
            <a href="blog.php?action=edit&id=<?= $p['id'] ?>" class="action-btn edit" title="Edit"><i class="fas fa-pen"></i></a>
            <a href="../blog-post.php?id=<?= e($p['slug']) ?>" target="_blank" class="action-btn" title="Preview"><i class="fas fa-eye"></i></a>
            <form method="POST" action="blog.php?action=delete&id=<?= $p['id'] ?>" style="display:inline" onsubmit="return confirm('Delete \'<?= addslashes($p['title']) ?>\'?')">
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
<style>
.pub-badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}
.pub-live{background:rgba(34,197,94,.12);color:#22c55e}
.pub-draft{background:rgba(245,158,11,.12);color:#f59e0b}
</style>
<script>
async function togglePublish(id, btn) {
  const r = await fetch('api.php?action=toggle_publish&id=' + id);
  if ((await r.json()).ok) {
    btn.classList.toggle('on');
    const badge = btn.closest('tr').querySelector('.pub-badge');
    if (badge) {
      const isLive = badge.classList.toggle('pub-live');
      badge.classList.toggle('pub-draft', !isLive);
      badge.textContent = isLive ? 'Published' : 'Draft';
    }
  }
}
</script>
</body></html>
<?php }

// ══════════════════════════════════════════════════════
// Add / Edit Post Form
// ══════════════════════════════════════════════════════
function render_post_form(?array $p): void {
    $is_edit = $p !== null;
    $title   = $is_edit ? 'Edit Post' : 'New Blog Post';
    $action  = $is_edit ? "blog.php?action=edit&id={$p['id']}" : "blog.php?action=add";
    $tags_str = $is_edit ? implode(', ', $p['tags']) : '';
    admin_head($title); ?>
<body><div class="admin-layout">
<?php admin_sidebar($is_edit ? 'blog' : 'blog_add'); ?>
<div class="admin-main">
<?php admin_topbar($title, $is_edit ? e($p['title']) : 'Fill in the details below', [
    ['label'=>'All Posts','url'=>'blog.php','icon'=>'arrow-left','class'=>'btn-ghost btn-sm'],
]); ?>
<div class="content">
<form method="POST" action="<?= $action ?>" enctype="multipart/form-data">

  <!-- Basic Info -->
  <div class="form-card">
    <h3>Post Basics</h3>
    <div class="form-grid">
      <div class="fg form-full"><label>Post Title *</label>
        <input type="text" name="title" value="<?= e($p['title']??'') ?>" required placeholder="e.g. How I Built a SaaS in 30 Days">
      </div>
      <div class="fg"><label>Category</label>
        <input type="text" name="category" value="<?= e($p['category']??'General') ?>" placeholder="e.g. Web Dev, Design, Career">
      </div>
      <div class="fg"><label>Read Time <span style="font-weight:400">(minutes)</span></label>
        <input type="number" name="read_time" value="<?= (int)($p['read_time']??5) ?>" min="1" max="60">
      </div>
      <div class="fg form-full"><label>Excerpt <span style="font-weight:400;text-transform:none">(short summary shown on cards)</span></label>
        <textarea name="excerpt" rows="3" placeholder="One or two sentences that summarise this article..."><?= e($p['excerpt']??'') ?></textarea>
      </div>
      <div class="fg"><label>Tags <span style="font-weight:400;text-transform:none">(comma-separated)</span></label>
        <input type="text" name="tags" value="<?= e($tags_str) ?>" placeholder="PHP, Laravel, SEO">
      </div>
      <div class="fg"><label>Published</label>
        <div class="toggle-wrap" style="margin-top:8px">
          <input type="checkbox" name="published" value="1" class="toggle" <?= !empty($p['published']) ? 'checked' : '' ?>>
          <span style="color:var(--muted);font-size:13px">Make post public</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Body -->
  <div class="form-card">
    <h3>Post Content</h3>
    <div class="fg form-full">
      <label>Body *</label>
      <textarea id="post_content" name="content" rows="20"><?= htmlspecialchars($p['content']??'', ENT_QUOTES) ?></textarea>
    </div>
  </div>

  <!-- Cover Image -->
  <div class="form-card">
    <h3>Cover Image</h3>
    <div class="form-grid">
      <div class="fg">
        <label>Upload Cover</label>
        <div class="upload-zone">
          <input type="file" name="cover_image" accept="image/*">
          <i class="fas fa-cloud-upload-alt"></i>
          <p><?= $is_edit && !empty($p['cover_image']) ? 'Replace cover image' : 'Click or drag image here' ?></p>
          <p style="font-size:11px;margin-top:4px">JPG, PNG, WebP · Max 5MB · Recommended: 1200×630</p>
        </div>
        <?php if (!empty($p['cover_image'])): ?><div class="current-img"><img src="<?= e(img_url($p['cover_image'])) ?>"></div><?php endif; ?>
      </div>
    </div>
  </div>

  <!-- SEO -->
  <div class="form-card">
    <h3>SEO Settings</h3>
    <div class="form-grid">
      <div class="fg form-full"><label>Meta Title <span style="font-weight:400;text-transform:none">(defaults to Post Title if blank)</span></label>
        <input type="text" name="meta_title" value="<?= e($p['meta_title']??'') ?>" placeholder="60 characters max for best results" maxlength="300">
      </div>
      <div class="fg form-full"><label>Meta Description <span style="font-weight:400;text-transform:none">(defaults to Excerpt if blank)</span></label>
        <textarea name="meta_description" rows="3" placeholder="120-160 characters for best results" maxlength="500"><?= e($p['meta_description']??'') ?></textarea>
        <span class="hint" id="metaDescCount">0 / 160 characters</span>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><i class="fas fa-<?= $is_edit ? 'save' : 'plus-circle' ?>"></i><?= $is_edit ? 'Save Changes' : 'Publish Post' ?></button>
    <a href="blog.php" class="btn btn-ghost">Cancel</a>
  </div>
</form>
</div></div></div>

<!-- TinyMCE CDN -->
<script src="https://cdn.tiny.cloud/1/yy0ab4ifig3jmu2kgknoz87rurs7fsfpbe8o2znafmknxqgn/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
  selector: '#post_content',
  plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
  toolbar: 'undo redo | blocks fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat | codesample',
  height: 500,
  skin: 'oxide-dark',
  content_css: 'dark',
  promotion: false,
  branding: false,
  body_class: 'mce-body',
  block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4; Blockquote=blockquote; Pre=pre',
  setup: function(editor) {
    editor.on('change', function() { editor.save(); });
  }
});

// Meta desc counter
const metaDesc = document.querySelector('[name="meta_description"]');
const metaCount = document.getElementById('metaDescCount');
if (metaDesc && metaCount) {
  const update = () => {
    const len = metaDesc.value.length;
    metaCount.textContent = len + ' / 160 characters';
    metaCount.style.color = len > 160 ? 'var(--danger)' : len > 120 ? 'var(--accent)' : 'var(--muted)';
  };
  metaDesc.addEventListener('input', update);
  update();
}
</script>
</body></html>
<?php }
