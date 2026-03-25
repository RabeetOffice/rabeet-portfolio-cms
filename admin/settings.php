<?php
/**
 * Admin — Site Settings (personal info, hero, contact, social, about)
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';
require_login(); init_db();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    save_settings($_POST);
    $msg = 'Settings saved successfully!';
}

$settings = get_all_settings();
$groups   = [
    'general' => ['label'=>'General Info',    'icon'=>'fa-globe'],
    'hero'    => ['label'=>'Hero Section',     'icon'=>'fa-user'],
    'about'   => ['label'=>'About Section',    'icon'=>'fa-id-card'],
    'contact' => ['label'=>'Contact Details',  'icon'=>'fa-envelope'],
    'social'  => ['label'=>'Social Media',     'icon'=>'fa-hashtag'],
];

admin_head('Site Settings');
?>
<body><div class="admin-layout">
<?php admin_sidebar('settings'); ?>
<div class="admin-main">
<?php admin_topbar('Site Settings', 'Edit personal details, hero text, contact & social info'); ?>
<div class="content">
<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i><?= e($msg) ?></div><?php endif; ?>
<form method="POST" action="settings.php">
<?php foreach ($groups as $gkey => $gmeta): ?>
  <?php if (empty($settings[$gkey])) continue; ?>
  <div class="form-card">
    <h3><i class="fas <?= $gmeta['icon'] ?>" style="margin-right:7px;color:var(--muted)"></i><?= $gmeta['label'] ?></h3>
    <div class="form-grid">
    <?php foreach ($settings[$gkey] as $s): ?>
      <div class="fg <?= $s['type'] === 'textarea' ? 'form-full' : '' ?>">
        <label><?= e($s['label']) ?></label>
        <?php if ($s['type'] === 'textarea'): ?>
          <textarea name="<?= e($s['key']) ?>" rows="4"><?= e($s['value']) ?></textarea>
        <?php else: ?>
          <input type="<?= e($s['type']) ?>" name="<?= e($s['key']) ?>" value="<?= e($s['value']) ?>"
            placeholder="<?= e($s['label']) ?>">
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>
  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save All Settings</button>
  </div>
</form>
</div></div></div>
</body></html>
