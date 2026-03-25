<?php
/**
 * Admin — Experience CRUD
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';
require_login(); init_db();

$action = $_GET['action'] ?? 'list';
$id     = !empty($_GET['id']) ? (int)$_GET['id'] : null;
$db     = get_db();
$msg    = $_GET['msg'] ?? '';

// POST handlers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'delete' && $id) {
        $db->prepare('DELETE FROM experience WHERE id=?')->execute([$id]);
        header('Location: experience.php?msg=Deleted'); exit;
    }
    $roles_raw = [];
    $count = (int)($_POST['role_count'] ?? 0);
    for ($i = 0; $i < $count; $i++) {
        $roles_raw[] = [
            'title'        => trim($_POST["role_title_{$i}"] ?? ''),
            'start_date'   => trim($_POST["role_start_{$i}"] ?? ''),
            'end_date'     => trim($_POST["role_end_{$i}"] ?? ''),
            'current'      => !empty($_POST["role_current_{$i}"]),
            'description'  => trim($_POST["role_desc_{$i}"] ?? ''),
            'achievements' => array_values(array_filter(array_map('trim', explode("\n", $_POST["role_ach_{$i}"] ?? '')))),
        ];
    }
    // Logo upload
    $logo = $action === 'edit' && $id ? ($db->prepare('SELECT company_logo FROM experience WHERE id=?')->execute([$id]) && $db->prepare('SELECT company_logo FROM experience WHERE id=?')->execute([$id]) ? ($db->query("SELECT company_logo FROM experience WHERE id=$id")->fetchColumn() ?? '') : '') : '';
    if (!empty($_FILES['company_logo']['name'])) {
        $uploaded = handle_upload($_FILES['company_logo'], UPLOAD_DIR . 'logos/', 'logos');
        if ($uploaded) $logo = $uploaded;
    }
    $data = [
        'company_name'    => trim($_POST['company_name'] ?? ''),
        'company_logo'    => $logo,
        'website'         => trim($_POST['website'] ?? ''),
        'location'        => trim($_POST['location'] ?? ''),
        'employment_type' => trim($_POST['employment_type'] ?? 'Full-time'),
        'roles'           => json_encode($roles_raw),
        'display_order'   => (int)($_POST['display_order'] ?? 99),
    ];
    if ($action === 'edit' && $id) {
        $db->prepare('UPDATE experience SET company_name=?,company_logo=?,website=?,location=?,employment_type=?,roles=?,display_order=? WHERE id=?')
           ->execute(array_values($data) + [8 => $id]);
        header('Location: experience.php?msg=Updated'); exit;
    } else {
        $db->prepare('INSERT INTO experience (company_name,company_logo,website,location,employment_type,roles,display_order) VALUES (?,?,?,?,?,?,?)')
           ->execute(array_values($data));
        header('Location: experience.php?msg=Added'); exit;
    }
}
if ($action === 'delete' && $id) { $db->prepare('DELETE FROM experience WHERE id=?')->execute([$id]); header('Location: experience.php?msg=Deleted'); exit; }

$all     = $db->query('SELECT * FROM experience ORDER BY display_order ASC, id ASC')->fetchAll();
$editing = $id ? $db->query("SELECT * FROM experience WHERE id=$id")->fetch() : null;
if ($editing) $editing['roles'] = json_decode($editing['roles'] ?? '[]', true) ?: [];

admin_head('Experience');
?>
<body><div class="admin-layout">
<?php admin_sidebar('experience'); ?>
<div class="admin-main">
<?php admin_topbar('Experience', 'Manage your work history', [
    ['label'=>'Add Company','url'=>'experience.php?action=add','icon'=>'plus','class'=>'btn-primary btn-sm'],
]); ?>
<div class="content">
<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i><?= e($msg) ?></div><?php endif; ?>

<?php if (in_array($action, ['add','edit'])): ?>
<form method="POST" action="experience.php?action=<?= $action ?><?= $id ? '&id='.$id : '' ?>" enctype="multipart/form-data">
<div class="form-card">
  <h3>Company Information</h3>
  <div class="form-grid">
    <div class="fg"><label>Company Name *</label><input type="text" name="company_name" value="<?= e($editing['company_name']??'') ?>" required placeholder="e.g. ZEPHTECH"></div>
    <div class="fg"><label>Website</label><input type="url" name="website" value="<?= e($editing['website']??'') ?>" placeholder="https://company.com"></div>
    <div class="fg"><label>Location</label><input type="text" name="location" value="<?= e($editing['location']??'') ?>" placeholder="Karachi, Pakistan"></div>
    <div class="fg"><label>Employment Type</label>
      <select name="employment_type">
        <?php foreach (['Full-time','Part-time','Freelance','Contract','Internship'] as $t): ?>
        <option <?= ($editing['employment_type']??'Full-time')===$t?'selected':'' ?>><?= $t ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="fg"><label>Display Order</label><input type="number" name="display_order" value="<?= (int)($editing['display_order']??99) ?>" min="1"></div>
    <div class="fg"><label>Company Logo</label>
      <div class="upload-zone"><input type="file" name="company_logo" accept="image/*"><i class="fas fa-building"></i><p>Upload company logo</p></div>
      <?php if (!empty($editing['company_logo'])): ?><div style="margin-top:6px"><img src="<?= e(img_url($editing['company_logo'])) ?>" style="max-height:48px;border-radius:6px"></div><?php endif; ?>
    </div>
  </div>
</div>
<div class="form-card">
  <h3>Roles at this Company <span style="font-weight:400;text-transform:none;font-size:12px;color:var(--muted)">(add one or more)</span></h3>
  <div id="roles-container">
  <?php $roles = $editing['roles'] ?? [[]]; foreach ($roles as $ri => $role): ?>
    <div class="role-block" style="background:var(--bg3);border:1px solid var(--border);border-radius:var(--r-sm);padding:16px;margin-bottom:12px;position:relative">
      <input type="hidden" name="role_count" value="0"><!-- updated by JS -->
      <div style="position:absolute;top:10px;right:10px"><button type="button" onclick="removeRole(this)" class="action-btn del"><i class="fas fa-times"></i></button></div>
      <div class="form-grid">
        <div class="fg"><label>Job Title</label><input type="text" name="role_title_<?= $ri ?>" value="<?= e($role['title']??'') ?>" placeholder="Full Stack Developer"></div>
        <div class="fg"><label>Start Date</label><input type="text" name="role_start_<?= $ri ?>" value="<?= e($role['start_date']??'') ?>" placeholder="Jan 2023"></div>
        <div class="fg"><label>End Date</label><input type="text" name="role_end_<?= $ri ?>" value="<?= e($role['current']??false ? '' : ($role['end_date']??'')) ?>" placeholder="Dec 2023 (leave empty if current)"></div>
        <div class="fg"><label style="cursor:pointer;display:flex;gap:6px;align-items:center"><input type="checkbox" name="role_current_<?= $ri ?>" value="1" <?= !empty($role['current'])?'checked':'' ?>> Currently working here</label></div>
        <div class="fg form-full"><label>Role Description</label><textarea name="role_desc_<?= $ri ?>" rows="3" placeholder="What do you do in this role..."><?= e($role['description']??'') ?></textarea></div>
        <div class="fg form-full"><label>Key Achievements (one per line)</label><textarea name="role_ach_<?= $ri ?>" rows="3" placeholder="Led team of 14&#10;Improved speed by 40%"><?= e(implode("\n",$role['achievements']??[])) ?></textarea></div>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
  <button type="button" onclick="addRole()" class="btn btn-ghost btn-sm"><i class="fas fa-plus"></i> Add Another Role</button>
</div>
<div class="form-actions">
  <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i><?= $action==='edit'?'Save Changes':'Add Experience' ?></button>
  <a href="experience.php" class="btn btn-ghost">Cancel</a>
</div>
</form>
<?php else: ?>
<div class="table-card">
  <table>
    <thead><tr><th>Logo</th><th>Company</th><th>Location</th><th>Type</th><th>Roles</th><th>Order</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (empty($all)): ?>
    <tr><td colspan="7" class="page-empty"><i class="fas fa-briefcase"></i><p>No experience added yet.</p><a href="experience.php?action=add" class="btn btn-primary">Add Experience</a></td></tr>
    <?php else: ?>
    <?php foreach ($all as $exp): $roles = json_decode($exp['roles']??'[]',true); ?>
    <tr>
      <td><?php if($exp['company_logo']): ?><img src="<?= e(img_url($exp['company_logo'])) ?>" style="height:36px;border-radius:5px;object-fit:contain"><?php else: ?><div class="thumb-placeholder"><i class="fas fa-building"></i></div><?php endif; ?></td>
      <td><strong><?= e($exp['company_name']) ?></strong><?php if($roles): ?><div style="font-size:11px;color:var(--muted);margin-top:2px"><?= e($roles[0]['title']??'') ?></div><?php endif; ?></td>
      <td style="color:var(--muted);font-size:12px"><?= e($exp['location']) ?></td>
      <td><span class="cat-badge cat-other"><?= e($exp['employment_type']) ?></span></td>
      <td style="color:var(--muted)"><?= count($roles) ?> role<?= count($roles)!==1?'s':'' ?></td>
      <td style="color:var(--muted)"><?= $exp['display_order'] ?></td>
      <td><div class="row-actions">
        <a href="experience.php?action=edit&id=<?= $exp['id'] ?>" class="action-btn edit"><i class="fas fa-pen"></i></a>
        <a href="experience.php?action=delete&id=<?= $exp['id'] ?>" class="action-btn del" onclick="return confirm('Delete this company?')"><i class="fas fa-trash"></i></a>
      </div></td>
    </tr>
    <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
</div></div></div>
<script>
let roleIdx = <?= count($editing['roles']??[[]]) ?>;
function addRole() {
  const ri = roleIdx++;
  const html = `<div class="role-block" style="background:var(--bg3);border:1px solid var(--border);border-radius:10px;padding:16px;margin-bottom:12px;position:relative">
    <div style="position:absolute;top:10px;right:10px"><button type="button" onclick="removeRole(this)" class="action-btn del"><i class="fas fa-times"></i></button></div>
    <div class="form-grid">
      <div class="fg"><label>Job Title</label><input type="text" name="role_title_${ri}" placeholder="Full Stack Developer"></div>
      <div class="fg"><label>Start Date</label><input type="text" name="role_start_${ri}" placeholder="Jan 2023"></div>
      <div class="fg"><label>End Date</label><input type="text" name="role_end_${ri}" placeholder="Dec 2023"></div>
      <div class="fg"><label style="cursor:pointer;display:flex;gap:6px;align-items:center"><input type="checkbox" name="role_current_${ri}" value="1"> Currently working here</label></div>
      <div class="fg form-full"><label>Role Description</label><textarea name="role_desc_${ri}" rows="3"></textarea></div>
      <div class="fg form-full"><label>Key Achievements (one per line)</label><textarea name="role_ach_${ri}" rows="3"></textarea></div>
    </div></div>`;
  document.getElementById('roles-container').insertAdjacentHTML('beforeend', html);
  updateRoleCount();
}
function removeRole(btn) {
  if (document.querySelectorAll('.role-block').length <= 1) return;
  btn.closest('.role-block').remove(); updateRoleCount();
}
function updateRoleCount() {
  document.querySelectorAll('input[name="role_count"]').forEach(i => i.remove());
  const h = document.createElement('input');
  h.type='hidden'; h.name='role_count'; h.value=document.querySelectorAll('.role-block').length;
  document.querySelector('form')?.appendChild(h);
}
updateRoleCount();
</script>
</body></html>
