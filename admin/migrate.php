<?php
/**
 * Migration — adds category_id & subcategory_id to existing projects table
 * Run once: http://localhost/rabeet/admin/migrate.php
 */
$host = 'localhost'; $db = 'rabeet_portfolio'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
} catch(PDOException $e){ die('DB Error: '.$e->getMessage()); }

$log = []; $errors = 0;

function run(PDO $pdo, string $sql, string $label, array &$log, int &$errors): void {
    try { $pdo->exec($sql); $log[] = ['ok', $label]; }
    catch(PDOException $e) {
        if (str_contains($e->getMessage(), 'Duplicate column') || str_contains($e->getMessage(), 'already exists')) {
            $log[] = ['skip', "$label — already exists, skipped"];
        } else { $log[] = ['err', "$label — ".$e->getMessage()]; $errors++; }
    }
}

// 1. Add category_id INT column if missing
run($pdo, "ALTER TABLE projects ADD COLUMN category_id INT UNSIGNED DEFAULT NULL", "Add category_id column", $log, $errors);

// 2. Add subcategory_id INT column if missing
run($pdo, "ALTER TABLE projects ADD COLUMN subcategory_id INT UNSIGNED DEFAULT NULL", "Add subcategory_id column", $log, $errors);

// 3. Populate category_id from old 'category' ENUM column (if it exists)
$has_old_col = false;
try {
    $cols = $pdo->query("SHOW COLUMNS FROM projects LIKE 'category'")->fetchAll();
    $has_old_col = !empty($cols);
} catch(Exception $e) {}

if ($has_old_col) {
    // Get web_id and design_id from categories
    $web_id    = $pdo->query("SELECT id FROM categories WHERE slug='web' LIMIT 1")->fetchColumn();
    $design_id = $pdo->query("SELECT id FROM categories WHERE slug='design' LIMIT 1")->fetchColumn();
    if ($web_id) {
        run($pdo, "UPDATE projects SET category_id=$web_id WHERE category='web' AND category_id IS NULL", "Migrate web projects", $log, $errors);
    }
    if ($design_id) {
        run($pdo, "UPDATE projects SET category_id=$design_id WHERE category='design' AND category_id IS NULL", "Migrate design projects", $log, $errors);
    }
    $log[] = ['ok', "Migrated existing category data"];
}

// 4. Ensure index
run($pdo, "ALTER TABLE projects ADD INDEX idx_category_id (category_id)", "Add category_id index", $log, $errors);
run($pdo, "ALTER TABLE projects ADD INDEX idx_subcategory_id (subcategory_id)", "Add subcategory_id index", $log, $errors);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Migration</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>*{box-sizing:border-box;margin:0;padding:0}body{background:#0c0c0e;color:#e8e8f0;font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}.card{background:#14141a;border:1px solid #252535;border-radius:16px;padding:40px;max-width:560px;width:100%}h1{font-size:20px;font-weight:800;margin-bottom:20px}.log-item{padding:9px 14px;border-radius:8px;font-size:13px;margin-bottom:7px;display:flex;gap:10px}.ok{background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.15);color:#4ade80}.err{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);color:#f87171}.skip{background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.15);color:#fbbf24}.btn{display:inline-block;padding:11px 24px;border-radius:9px;font-weight:700;font-size:14px;text-decoration:none;margin-top:20px;background:#ffb703;color:#000}.btn-g{background:transparent;border:1px solid #303042;color:#e8e8f0;margin-left:10px}</style>
</head><body><div class="card">
<h1>⚡ Schema Migration</h1>
<?php foreach($log as [$t,$m]): ?>
<div class="log-item <?= $t ?>"><span><?= $t==='ok'?'✓':($t==='skip'?'↷':'✗') ?></span><span><?= htmlspecialchars($m) ?></span></div>
<?php endforeach; ?>
<?php if($errors===0): ?>
<div style="margin-top:18px;padding:14px;background:rgba(34,197,94,.06);border:1px solid rgba(34,197,94,.2);border-radius:10px;color:#4ade80"><strong>✓ Migration complete!</strong></div>
<a href="index.php" class="btn">Go to Admin Panel →</a>
<a href="setup.php" class="btn btn-g">Re-run Setup</a>
<?php else: ?>
<div style="margin-top:18px;padding:14px;background:rgba(239,68,68,.06);border:1px solid rgba(239,68,68,.2);border-radius:10px;color:#f87171">Migration had <?= $errors ?> error(s). Check above.</div>
<?php endif; ?>
</div></body></html>
