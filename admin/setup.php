<?php
/**
 * Admin Setup — Run this once to initialize the database
 * Access: http://localhost/rabeet/admin/setup.php
 */
require_once __DIR__ . '/db.php';

// First, create the database if it doesn't exist
try {
    $pdo_no_db = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $pdo_no_db->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $ok_db = true;
} catch (PDOException $e) {
    $ok_db = false;
    $db_error = $e->getMessage();
}

$log = [];
$has_error = false;

if ($ok_db) {
    try {
        init_db();
        // Ensure upload dirs exist
        $dirs = [UPLOAD_DIR, UPLOAD_THUMBNAILS, UPLOAD_GALLERY, UPLOAD_DIR . 'logos/'];
        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
                $log[] = ['ok', 'Created directory: ' . $dir];
            } else {
                $log[] = ['ok', 'Directory exists: ' . $dir];
            }
        }
        $db = get_db();
        $tables = ['projects','categories','site_settings','experience','education','services'];
        foreach ($tables as $t) {
            $c = $db->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
            $log[] = ['ok', "Table `$t` ready — {$c} rows"];
        }
        $setup_done = true;
    } catch (Exception $e) {
        $log[] = ['err', 'Error: ' . $e->getMessage()];
        $has_error = true;
        $setup_done = false;
    }
} else {
    $setup_done = false;
    $has_error = true;
    $log[] = ['err', 'Cannot connect to MySQL: ' . ($db_error ?? 'Unknown error')];
    $log[] = ['warn', 'Make sure XAMPP MySQL is running and DB_USER/DB_PASS are correct in config.php'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Portfolio Setup</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#0c0c0e;color:#e8e8f0;font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.card{background:#14141a;border:1px solid #252535;border-radius:16px;padding:40px;max-width:560px;width:100%}
h1{font-size:22px;font-weight:800;margin-bottom:4px}p.sub{color:#7070a0;font-size:13px;margin-bottom:24px}
.log-item{padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:8px;display:flex;gap:10px;align-items:flex-start}
.log-ok{background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.15);color:#4ade80}
.log-err{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);color:#f87171}
.log-warn{background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.15);color:#fbbf24}
.btn{display:inline-block;padding:11px 24px;border-radius:9px;font-weight:700;font-size:14px;text-decoration:none;margin-top:20px;cursor:pointer;border:none}
.btn-p{background:#ffb703;color:#000}.btn-ghost{background:transparent;border:1px solid #303042;color:#e8e8f0;margin-left:10px}
</style>
</head>
<body>
<div class="card">
  <h1>⚡ Portfolio CMS Setup</h1>
  <p class="sub">Initializing database: <strong><?= DB_NAME ?></strong> on <strong><?= DB_HOST ?></strong></p>
  <?php foreach ($log as [$type, $text]): ?>
  <div class="log-item log-<?= $type ?>">
    <span><?= $type==='ok'?'✓':($type==='warn'?'⚠':'✗') ?></span>
    <span><?= htmlspecialchars($text) ?></span>
  </div>
  <?php endforeach; ?>
  <?php if ($setup_done): ?>
  <div style="margin-top:20px;padding:14px;background:rgba(34,197,94,.06);border:1px solid rgba(34,197,94,.2);border-radius:10px;color:#4ade80">
    <strong>✓ Setup complete!</strong> Your database is ready. You can now use the admin panel.
  </div>
  <a href="index.php" class="btn btn-p">Go to Admin Panel →</a>
  <a href="../index.php" class="btn btn-ghost">View Portfolio</a>
  <?php elseif ($has_error): ?>
  <div style="margin-top:20px;padding:14px;background:rgba(239,68,68,.06);border:1px solid rgba(239,68,68,.2);border-radius:10px;color:#f87171">
    <strong>Setup failed.</strong> Check your MySQL credentials in <code>admin/config.php</code> and ensure XAMPP MySQL is running.
  </div>
  <a href="setup.php" class="btn btn-p" style="margin-top:16px">Retry Setup</a>
  <?php endif; ?>
</div>
</body>
</html>
