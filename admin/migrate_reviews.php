<?php
/**
 * Migration: Add reviews table
 * Run this ONCE on your live server to add dynamic reviews support.
 * 
 * Usage: http://yoursite.com/admin/migrate_reviews.php?key=rabeet2024
 * Delete this file after running it.
 */

// Simple auth key
if (($_GET['key'] ?? '') !== 'rabeet2024') {
    http_response_code(403);
    die('Forbidden. Add ?key=rabeet2024 to the URL.');
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

init_db(); // This will auto-create the reviews table via CREATE TABLE IF NOT EXISTS
$db = get_db();

// Check if reviews table exists and has data
$count = (int)$db->query('SELECT COUNT(*) FROM reviews')->fetchColumn();

echo "<pre style='font-family:monospace;background:#111;color:#0f0;padding:20px;'>";
echo "✅ Reviews table created/verified.\n";

if ($count === 0) {
    // Seed default reviews
    $rows = [
        ['Rabeet has an excellent understanding of business layout design and fundamental design principles. His work consistently meets — and often exceeds — client expectations with precision and creative flair.','Abdul Wahab','Client','','',5,1,1],
        ['Rabeet turns complex development challenges into seamless solutions. His calm, structured approach gives clients confidence throughout the project, and his delivery is always on point.','Muhammad Ansar Khan','Client','','',5,1,2],
        ['Working with Rabeet was a game-changer. He transformed our concept into a modern, high-performing website that our customers love. The attention to detail and technical expertise is unmatched.','Sarah J.','Business Owner','','',5,1,3],
        ['Professional, communicative, and incredibly skilled. Rabeet delivered exactly what we needed — a fast, beautiful website built to scale. I\'d hire him again without hesitation.','Michael C.','Startup Founder','','',5,1,4],
    ];
    $st = $db->prepare("INSERT INTO reviews (quote,name,role,company,avatar,rating,published,display_order) VALUES (?,?,?,?,?,?,?,?)");
    foreach ($rows as $r) $st->execute($r);
    echo "✅ Seeded " . count($rows) . " default reviews.\n";
} else {
    echo "ℹ️  Reviews table already has {$count} records — skipping seed.\n";
}

echo "\n✅ Migration complete!\n";
echo "\n⚠️  IMPORTANT: Delete this file (admin/migrate_reviews.php) after running it!\n";
echo "</pre>";
