<?php
/**
 * Admin — Categories CRUD (parent + subcategories)
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';
require_login(); init_db();

$action = $_GET['action'] ?? 'list';
$editing_id = !empty($_GET['id']) ? (int)$_GET['id'] : null;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'delete' && $editing_id) {
        delete_category($editing_id);
        header('Location: categories.php?msg=Deleted'); exit;
    }
    save_category($_POST, $action === 'edit' ? $editing_id : null);
    header('Location: categories.php?msg=' . ($action === 'edit' ? 'Updated' : 'Added')); exit;
}
if ($action === 'delete' && $editing_id) {
    delete_category($editing_id);
    header('Location: categories.php?msg=Deleted'); exit;
}

$msg     = $_GET['msg'] ?? '';
$editing = $editing_id ? get_category_by_id($editing_id) : null;
$all     = get_all_categories();
$parents = array_filter($all, fn($c) => $c['parent_id'] === null);
$byParent = [];
foreach ($all as $c) {
    if ($c['parent_id'] !== null) $byParent[$c['parent_id']][] = $c;
}

admin_head('Categories');
?>
<body><div class="admin-layout">
<?php admin_sidebar('categories'); ?>
<div class="admin-main">
<?php admin_topbar('Categories', 'Manage portfolio categories & subcategories', [
    ['label'=>'Add Category','url'=>'categories.php?action=add','icon'=>'plus','class'=>'btn-primary btn-sm'],
]); ?>
<div class="content">
<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i><?= e($msg) ?></div><?php endif; ?>

<?php if (in_array($action, ['add','edit'])): ?>
<!-- Form -->
<div class="form-card" style="max-width:540px">
  <h3><?= $action === 'edit' ? 'Edit Category' : 'Add Category' ?></h3>
  <form method="POST" action="categories.php?action=<?= $action ?><?= $editing_id ? '&id='.$editing_id : '' ?>">
    <div class="form-grid">
      <div class="fg form-full">
        <label>Category Name *</label>
        <input type="text" name="name" value="<?= e($editing['name']??'') ?>" required placeholder="e.g. WordPress">
      </div>
      <div class="fg form-full">
        <label>Parent Category <span style="font-weight:400;text-transform:none">(leave empty = top-level)</span></label>
        <select name="parent_id">
          <option value="">— Top-level category —</option>
          <?php foreach ($parents as $p): ?>
          <?php if ($p['slug'] === 'all') continue; ?>
          <option value="<?= $p['id'] ?>" <?= ($editing['parent_id']??null) == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg">
        <label>Display Order</label>
        <input type="number" name="display_order" value="<?= (int)($editing['display_order']??99) ?>" min="0">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i><?= $action === 'edit' ? 'Save' : 'Add' ?> Category</button>
      <a href="categories.php" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
<?php else: ?>
<!-- List -->
<div class="table-card">
  <table>
    <thead><tr><th>Name</th><th>Slug</th><th>Type</th><th>Subcategories</th><th>Order</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($parents as $cat): ?>
    <tr style="background:var(--bg3)">
      <td><strong><?= e($cat['name']) ?></strong></td>
      <td style="color:var(--muted);font-family:monospace;font-size:12px"><?= e($cat['slug']) ?></td>
      <td><span style="background:rgba(99,102,241,.12);color:#818cf8;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:600">PARENT</span></td>
      <td style="color:var(--muted)"><?= count($byParent[$cat['id']] ?? []) ?> subcategories</td>
      <td style="color:var(--muted)"><?= $cat['display_order'] ?></td>
      <td>
        <div class="row-actions">
          <a href="categories.php?action=edit&id=<?= $cat['id'] ?>" class="action-btn edit"><i class="fas fa-pen"></i></a>
          <?php if ($cat['slug'] !== 'all'): ?>
          <a href="categories.php?action=delete&id=<?= $cat['id'] ?>" class="action-btn del" onclick="return confirm('Delete this category? Subcategories will become orphaned.')"><i class="fas fa-trash"></i></a>
          <?php endif; ?>
        </div>
      </td>
    </tr>
    <?php foreach ($byParent[$cat['id']] ?? [] as $sub): ?>
    <tr>
      <td style="padding-left:28px"><i class="fas fa-corner-down-right" style="color:var(--muted2);margin-right:8px;font-size:12px"></i><?= e($sub['name']) ?></td>
      <td style="color:var(--muted);font-family:monospace;font-size:12px"><?= e($sub['slug']) ?></td>
      <td><span style="background:rgba(168,85,247,.1);color:#c084fc;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:600">SUB → <?= e($cat['name']) ?></span></td>
      <td style="color:var(--muted)">—</td>
      <td style="color:var(--muted)"><?= $sub['display_order'] ?></td>
      <td>
        <div class="row-actions">
          <a href="categories.php?action=edit&id=<?= $sub['id'] ?>" class="action-btn edit"><i class="fas fa-pen"></i></a>
          <a href="categories.php?action=delete&id=<?= $sub['id'] ?>" class="action-btn del" onclick="return confirm('Delete subcategory?')"><i class="fas fa-trash"></i></a>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
</div></div></div>
</body></html>
