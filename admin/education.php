<?php
/**
 * Admin — Education CRUD
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';
require_login(); init_db();

$action = $_GET['action'] ?? 'list';
$id     = !empty($_GET['id']) ? (int)$_GET['id'] : null;
$db     = get_db();
$msg    = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'delete' && $id) { $db->prepare('DELETE FROM education WHERE id=?')->execute([$id]); header('Location: education.php?msg=Deleted'); exit; }
    $logo = '';
    if ($action === 'edit' && $id) $logo = $db->query("SELECT logo FROM education WHERE id=$id")->fetchColumn() ?: '';
    if (!empty($_FILES['logo']['name'])) { $u = handle_upload($_FILES['logo'], UPLOAD_DIR . 'logos/', 'logos'); if ($u) $logo = $u; }
    $vals = [
        trim($_POST['institution']??''), trim($_POST['degree']??''), trim($_POST['field']??''),
        (int)($_POST['start_year']??date('Y')), trim($_POST['end_year']??''),
        trim($_POST['location']??''), $logo, trim($_POST['description']??''),
        (int)($_POST['display_order']??99),
    ];
    if ($action === 'edit' && $id) {
        $db->prepare('UPDATE education SET institution=?,degree=?,field=?,start_year=?,end_year=?,location=?,logo=?,description=?,display_order=? WHERE id=?')
           ->execute(array_merge($vals, [$id]));
        header('Location: education.php?msg=Updated'); exit;
    } else {
        $db->prepare('INSERT INTO education (institution,degree,field,start_year,end_year,location,logo,description,display_order) VALUES (?,?,?,?,?,?,?,?,?)')
           ->execute($vals);
        header('Location: education.php?msg=Added'); exit;
    }
}
if ($action === 'delete' && $id) { $db->prepare('DELETE FROM education WHERE id=?')->execute([$id]); header('Location: education.php?msg=Deleted'); exit; }

$all     = $db->query('SELECT * FROM education ORDER BY display_order ASC, id ASC')->fetchAll();
$editing = $id ? $db->query("SELECT * FROM education WHERE id=$id")->fetch() : null;

admin_head('Education');
?>
<body><div class="admin-layout">
<?php admin_sidebar('education'); ?>
<div class="admin-main">
<?php admin_topbar('Education', 'Manage your academic background', [
    ['label'=>'Add Education','url'=>'education.php?action=add','icon'=>'plus','class'=>'btn-primary btn-sm'],
]); ?>
<div class="content">
<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i><?= e($msg) ?></div><?php endif; ?>

<?php if (in_array($action,['add','edit'])): ?>
<form method="POST" action="education.php?action=<?= $action ?><?= $id?'&id='.$id:'' ?>" enctype="multipart/form-data">
<div class="form-card">
  <h3><?= $action==='edit'?'Edit':'Add' ?> Education</h3>
  <div class="form-grid">
    <div class="fg form-full"><label>Institution Name *</label><input type="text" name="institution" value="<?= e($editing['institution']??'') ?>" required placeholder="e.g. Ilma University"></div>
    <div class="fg"><label>Degree / Qualification</label><input type="text" name="degree" value="<?= e($editing['degree']??'') ?>" placeholder="Bachelor of Science"></div>
    <div class="fg"><label>Field of Study</label><input type="text" name="field" value="<?= e($editing['field']??'') ?>" placeholder="Computer Science"></div>
    <div class="fg"><label>Start Year</label><input type="number" name="start_year" value="<?= e($editing['start_year']??date('Y')) ?>" min="1990" max="2030"></div>
    <div class="fg"><label>End Year / Status</label><input type="text" name="end_year" value="<?= e($editing['end_year']??'') ?>" placeholder="2024 or Present"></div>
    <div class="fg"><label>Location</label><input type="text" name="location" value="<?= e($editing['location']??'') ?>" placeholder="Karachi, Pakistan"></div>
    <div class="fg"><label>Display Order</label><input type="number" name="display_order" value="<?= (int)($editing['display_order']??99) ?>" min="1"></div>
    <div class="fg"><label>Institution Logo</label>
      <div class="upload-zone"><input type="file" name="logo" accept="image/*"><i class="fas fa-university"></i><p>Upload logo</p></div>
      <?php if(!empty($editing['logo'])): ?><div style="margin-top:6px"><img src="<?= e($editing['logo']) ?>" style="max-height:48px;border-radius:6px"></div><?php endif; ?>
    </div>
    <div class="fg form-full"><label>Description</label><textarea name="description" rows="3" placeholder="Brief note about this qualification..."><?= e($editing['description']??'') ?></textarea></div>
  </div>
</div>
<div class="form-actions">
  <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i><?= $action==='edit'?'Save Changes':'Add Education' ?></button>
  <a href="education.php" class="btn btn-ghost">Cancel</a>
</div>
</form>
<?php else: ?>
<div class="table-card">
  <table>
    <thead><tr><th>Logo</th><th>Institution</th><th>Degree</th><th>Field</th><th>Period</th><th>Order</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (empty($all)): ?>
    <tr><td colspan="7" class="page-empty"><i class="fas fa-graduation-cap"></i><p>No education added.</p><a href="education.php?action=add" class="btn btn-primary">Add Education</a></td></tr>
    <?php else: ?>
    <?php foreach ($all as $edu): ?>
    <tr>
      <td><?php if($edu['logo']): ?><img src="<?= e($edu['logo']) ?>" style="height:36px;border-radius:5px;object-fit:contain"><?php else: ?><div class="thumb-placeholder"><i class="fas fa-university"></i></div><?php endif; ?></td>
      <td><strong><?= e($edu['institution']) ?></strong></td>
      <td style="color:var(--muted)"><?= e($edu['degree']) ?></td>
      <td style="color:var(--muted);font-size:12px"><?= e($edu['field']) ?></td>
      <td style="font-size:12px;color:var(--muted)"><?= $edu['start_year'] ?> — <?= e($edu['end_year']) ?></td>
      <td style="color:var(--muted)"><?= $edu['display_order'] ?></td>
      <td><div class="row-actions">
        <a href="education.php?action=edit&id=<?= $edu['id'] ?>" class="action-btn edit"><i class="fas fa-pen"></i></a>
        <a href="education.php?action=delete&id=<?= $edu['id'] ?>" class="action-btn del" onclick="return confirm('Delete this entry?')"><i class="fas fa-trash"></i></a>
      </div></td>
    </tr>
    <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
</div></div></div>
</body></html>
