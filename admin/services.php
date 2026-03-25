<?php
/**
 * Admin — Services CRUD
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';
require_login(); init_db();

$action = $_GET['action'] ?? 'list';
$id     = !empty($_GET['id']) ? (int)$_GET['id'] : null;
$db     = get_db();
$msg    = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'delete' && $id) { $db->prepare('DELETE FROM services WHERE id=?')->execute([$id]); header('Location: services.php?msg=Deleted'); exit; }
    $vals = [trim($_POST['icon']??'fa-code'), trim($_POST['title']??''), trim($_POST['description']??''), (int)($_POST['display_order']??99)];
    if ($action === 'edit' && $id) {
        $db->prepare('UPDATE services SET icon=?,title=?,description=?,display_order=? WHERE id=?')->execute(array_merge($vals,[$id]));
        header('Location: services.php?msg=Updated'); exit;
    } else {
        $db->prepare('INSERT INTO services (icon,title,description,display_order) VALUES (?,?,?,?)')->execute($vals);
        header('Location: services.php?msg=Added'); exit;
    }
}
if ($action === 'delete' && $id) { $db->prepare('DELETE FROM services WHERE id=?')->execute([$id]); header('Location: services.php?msg=Deleted'); exit; }

$all     = $db->query('SELECT * FROM services ORDER BY display_order ASC, id ASC')->fetchAll();
$editing = $id ? $db->query("SELECT * FROM services WHERE id=$id")->fetch() : null;

$fa_icons = ['fa-code','fa-shopping-cart','fa-paint-brush','fa-layer-group','fa-cogs','fa-rocket','fa-mobile-alt','fa-database','fa-cloud','fa-shield-alt','fa-chart-bar','fa-search','fa-envelope','fa-users','fa-globe'];

admin_head('Services');
?>
<body><div class="admin-layout">
<?php admin_sidebar('services'); ?>
<div class="admin-main">
<?php admin_topbar('Services', 'Manage the services you offer', [
    ['label'=>'Add Service','url'=>'services.php?action=add','icon'=>'plus','class'=>'btn-primary btn-sm'],
]); ?>
<div class="content">
<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i><?= e($msg) ?></div><?php endif; ?>

<?php if (in_array($action,['add','edit'])): ?>
<div class="form-card" style="max-width:600px">
<h3><?= $action==='edit'?'Edit':'Add' ?> Service</h3>
<form method="POST" action="services.php?action=<?= $action ?><?= $id?'&id='.$id:'' ?>">
  <div class="form-grid">
    <div class="fg"><label>Font Awesome Icon</label>
      <select name="icon" id="icon_sel" onchange="previewIcon(this.value)">
        <?php foreach ($fa_icons as $ic): ?>
        <option value="<?= $ic ?>" <?= ($editing['icon']??'')===$ic?'selected':'' ?>><?= $ic ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="fg" style="align-items:flex-start;padding-top:22px">
      <div id="icon_preview" style="width:48px;height:48px;background:var(--accent-dim);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--accent)">
        <i class="fas <?= e($editing['icon']??'fa-code') ?>"></i>
      </div>
    </div>
    <div class="fg form-full"><label>Service Title *</label><input type="text" name="title" value="<?= e($editing['title']??'') ?>" required placeholder="e.g. Web Development"></div>
    <div class="fg form-full"><label>Description</label><textarea name="description" rows="3" placeholder="What this service includes..."><?= e($editing['description']??'') ?></textarea></div>
    <div class="fg"><label>Display Order</label><input type="number" name="display_order" value="<?= (int)($editing['display_order']??99) ?>" min="1"></div>
  </div>
  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i><?= $action==='edit'?'Save Changes':'Add Service' ?></button>
    <a href="services.php" class="btn btn-ghost">Cancel</a>
  </div>
</form>
</div>
<?php else: ?>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px">
  <?php if (empty($all)): ?>
  <div class="page-empty form-card"><i class="fas fa-concierge-bell"></i><p>No services added.</p><a href="services.php?action=add" class="btn btn-primary">Add Service</a></div>
  <?php else: ?>
  <?php foreach ($all as $svc): ?>
  <div class="form-card" style="position:relative;margin-bottom:0">
    <div style="position:absolute;top:12px;right:12px;display:flex;gap:6px">
      <a href="services.php?action=edit&id=<?= $svc['id'] ?>" class="action-btn edit btn-sm"><i class="fas fa-pen"></i></a>
      <a href="services.php?action=delete&id=<?= $svc['id'] ?>" class="action-btn del btn-sm" onclick="return confirm('Delete this service?')"><i class="fas fa-trash"></i></a>
    </div>
    <div style="display:flex;align-items:flex-start;gap:14px">
      <div style="width:44px;height:44px;background:var(--accent-dim);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--accent);flex-shrink:0">
        <i class="fas <?= e($svc['icon']) ?>"></i>
      </div>
      <div>
        <div style="font-weight:700;margin-bottom:4px"><?= e($svc['title']) ?></div>
        <div style="font-size:12px;color:var(--muted);line-height:1.5"><?= e($svc['description']) ?></div>
        <div style="font-size:11px;color:var(--muted2);margin-top:8px">Order: <?= $svc['display_order'] ?></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>
<?php endif; ?>
</div></div></div>
<script>
function previewIcon(v) {
  const pre = document.getElementById('icon_preview');
  pre.innerHTML = `<i class="fas ${v}"></i>`;
}
</script>
</body></html>
