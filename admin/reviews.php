<?php
/**
 * Admin — Reviews / Testimonials CRUD
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';
require_login(); init_db();

$action     = $_GET['action'] ?? 'list';
$editing_id = !empty($_GET['id']) ? (int)$_GET['id'] : null;
$msg        = '';

/* ── Handle image upload for review avatar ─────────────────────────── */
function handle_review_image(): string
{
    if (empty($_FILES['avatar']['name'])) return '';
    $url = handle_upload($_FILES['avatar'], UPLOAD_DIR . 'avatars/', 'avatars');
    return $url ?: '';
}

/* ── POST ────────────────────────────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'delete' && $editing_id) {
        $rev = get_review_by_id($editing_id);
        if ($rev && $rev['avatar']) delete_image_file($rev['avatar']);
        delete_review($editing_id);
        header('Location: reviews.php?msg=Deleted'); exit;
    }

    $data        = $_POST;
    $new_avatar  = handle_review_image();
    $old_avatar  = ($editing_id && ($r = get_review_by_id($editing_id))) ? $r['avatar'] : '';

    if ($new_avatar) {
        if ($old_avatar) delete_image_file($old_avatar);
        $data['avatar'] = $new_avatar;
    } else {
        $data['avatar'] = $old_avatar;
    }

    save_review($data, $action === 'edit' ? $editing_id : null);
    header('Location: reviews.php?msg=' . ($action === 'edit' ? 'Updated' : 'Added')); exit;
}

/* ── GET delete ───────────────────────────────────────────────────────── */
if ($action === 'delete' && $editing_id) {
    $rev = get_review_by_id($editing_id);
    if ($rev && $rev['avatar']) delete_image_file($rev['avatar']);
    delete_review($editing_id);
    header('Location: reviews.php?msg=Deleted'); exit;
}

$msg     = $_GET['msg'] ?? '';
$editing = $editing_id ? get_review_by_id($editing_id) : null;
$all     = get_all_reviews();

admin_head('Reviews');
?>
<body><div class="admin-layout">
<?php admin_sidebar('reviews'); ?>
<div class="admin-main">
<?php admin_topbar('Reviews', 'Manage testimonials & client reviews', [
    ['label'=>'Add Review','url'=>'reviews.php?action=add','icon'=>'plus','class'=>'btn-primary btn-sm'],
]); ?>
<div class="content">
<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= e($msg) ?></div><?php endif; ?>

<?php if (in_array($action, ['add','edit'])): ?>
<!-- Form -->
<div class="form-card" style="max-width:600px">
  <h3><?= $action === 'edit' ? 'Edit Review' : 'Add Review' ?></h3>
  <form method="POST" action="reviews.php?action=<?= $action ?><?= $editing_id ? '&id='.$editing_id : '' ?>" enctype="multipart/form-data">
    <div class="form-grid">
      <div class="fg form-full">
        <label>Quote / Review Text *</label>
        <textarea name="quote" rows="4" required placeholder="What the client said..."><?= e($editing['quote']??'') ?></textarea>
      </div>
      <div class="fg">
        <label>Client Name *</label>
        <input type="text" name="name" value="<?= e($editing['name']??'') ?>" required placeholder="e.g. John Smith">
      </div>
      <div class="fg">
        <label>Role / Title</label>
        <input type="text" name="role" value="<?= e($editing['role']??'') ?>" placeholder="e.g. CEO, Business Owner">
      </div>
      <div class="fg">
        <label>Company</label>
        <input type="text" name="company" value="<?= e($editing['company']??'') ?>" placeholder="e.g. Acme Corp">
      </div>
      <div class="fg">
        <label>Rating <span style="font-weight:400;text-transform:none">(1–5)</span></label>
        <select name="rating">
          <?php for ($i = 5; $i >= 1; $i--): ?>
          <option value="<?= $i ?>" <?= ($editing['rating']??5) == $i ? 'selected' : '' ?>><?= $i ?> Star<?= $i > 1 ? 's' : '' ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="fg">
        <label>Display Order</label>
        <input type="number" name="display_order" value="<?= (int)($editing['display_order']??99) ?>" min="0">
      </div>
      <div class="fg">
        <label>Avatar Photo</label>
        <div class="upload-zone"><input type="file" name="avatar" accept="image/*">
          <i class="fas fa-user-circle"></i>
          <p><?= ($editing && $editing['avatar']) ? 'Replace avatar' : 'Upload avatar photo' ?></p>
          <p style="font-size:11px;margin-top:4px">JPG, PNG, WebP · Max 5MB</p>
        </div>
        <?php if (!empty($editing['avatar'])): ?>
        <div class="current-img" style="margin-top:8px">
          <img src="<?= e(img_url($editing['avatar'])) ?>" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
        </div>
        <?php endif; ?>
      </div>
      <div class="fg">
        <label>Published</label>
        <div class="toggle-wrap" style="margin-top:8px">
          <input type="checkbox" name="published" value="1" class="toggle" <?= !empty($editing['published']) ? 'checked' : '' ?>>
          <span style="color:var(--muted);font-size:13px">Show this review on site</span>
        </div>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i><?= $action === 'edit' ? 'Save' : 'Add' ?> Review</button>
      <a href="reviews.php" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
<?php else: ?>
<!-- List -->
<div class="table-card">
  <table>
    <thead><tr><th>Avatar</th><th>Name</th><th>Role</th><th>Rating</th><th>Published</th><th>Order</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (empty($all)): ?>
    <tr><td colspan="7" class="page-empty"><i class="fas fa-star"></i><p>No reviews yet.</p><a href="reviews.php?action=add" class="btn btn-primary">Add First Review</a></td></tr>
    <?php else: ?>
    <?php foreach ($all as $rev): ?>
    <tr>
      <td>
        <?php if ($rev['avatar']): ?>
          <img src="<?= e(img_url($rev['avatar'])) ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
        <?php else: ?>
          <div style="width:40px;height:40px;border-radius:50%;background:var(--bg3);display:flex;align-items:center;justify-content:center"><i class="fas fa-user" style="color:var(--muted)"></i></div>
        <?php endif; ?>
      </td>
      <td>
        <div style="font-weight:600"><?= e($rev['name']) ?></div>
        <div style="font-size:11px;color:var(--muted)"><?= e(mb_substr($rev['quote'],0,50)) ?>...</div>
      </td>
      <td style="color:var(--muted);font-size:12px"><?= e($rev['role'] ?: '—') ?><?= $rev['company'] ? ' @ ' . e($rev['company']) : '' ?></td>
      <td>
        <div style="color:#f59e0b;font-size:13px">
          <?php for ($i=1;$i<=5;$i++): ?>
          <i class="fas fa-star<?= $i > $rev['rating'] ? '-o' : '' ?>"></i>
          <?php endfor; ?>
        </div>
      </td>
      <td>
        <span style="background:<?= $rev['published'] ? 'rgba(52,211,153,.1)' : 'rgba(239,68,68,.1)' ?>;color:<?= $rev['published'] ? '#34d399' : '#ef4444' ?>;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:600">
          <?= $rev['published'] ? 'Published' : 'Draft' ?>
        </span>
      </td>
      <td style="color:var(--muted)"><?= (int)$rev['display_order'] ?></td>
      <td>
        <div class="row-actions">
          <a href="reviews.php?action=edit&id=<?= $rev['id'] ?>" class="action-btn edit"><i class="fas fa-pen"></i></a>
          <a href="reviews.php?action=delete&id=<?= $rev['id'] ?>" class="action-btn del" onclick="return confirm('Delete this review?')"><i class="fas fa-trash"></i></a>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
</div></div></div>
</body></html>
