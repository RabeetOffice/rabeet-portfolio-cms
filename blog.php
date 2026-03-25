<?php
/**
 * Blog Listing Page — with category tabs and full SEO
 */
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once __DIR__ . '/admin/db.php';
require_once __DIR__ . '/admin/helpers.php';

init_db();

$current_page = max(1, (int)($_GET['page'] ?? 1));
$per_page     = 9;
$tab          = $_GET['cat'] ?? 'all';

$db = get_db();

// Fetch all categories
$categories = get_post_categories();

// Count total for pagination
$count_sql = $tab === 'all'
    ? 'SELECT COUNT(*) FROM blog_posts WHERE published=1'
    : 'SELECT COUNT(*) FROM blog_posts WHERE published=1 AND category=?';
if ($tab === 'all') {
    $total = (int)$db->query($count_sql)->fetchColumn();
} else {
    $st = $db->prepare($count_sql); $st->execute([$tab]); $total = (int)$st->fetchColumn();
}
$total_pages = max(1, (int)ceil($total / $per_page));
$offset      = ($current_page - 1) * $per_page;

// Fetch posts
if ($tab === 'all') {
    $st = $db->prepare('SELECT * FROM blog_posts WHERE published=1 ORDER BY created_at DESC LIMIT ? OFFSET ?');
    $st->execute([$per_page, $offset]);
} else {
    $st = $db->prepare('SELECT * FROM blog_posts WHERE published=1 AND category=? ORDER BY created_at DESC LIMIT ? OFFSET ?');
    $st->execute([$tab, $per_page, $offset]);
}
$posts = array_map('decode_post_json', $st->fetchAll());

$page_title       = 'Blog — Web Dev, Design & Tech Insights';
$page_description = 'Articles on web development, UI/UX design, PHP, WordPress, and the digital production world by Rabeet Ahmed.';
$canonical        = ($site_config['url'] ?? 'http://localhost/rabeet') . '/blog.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?> | <?= e($site_config['name']) ?></title>
<meta name="description" content="<?= e($page_description) ?>">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?= e($canonical) ?>">

<!-- Open Graph -->
<meta property="og:type"        content="website">
<meta property="og:title"       content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_description) ?>">
<meta property="og:url"         content="<?= e($canonical) ?>">
<meta property="og:image"       content="<?= e($site_config['url'] ?? '') ?>/assets/images/my-avatar.webp">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=Playfair+Display:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<div class="background-glow"></div>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<main class="main-content">

<!-- ===== Blog Hero ===== -->
<section class="page-hero-section section" id="blog-top">
  <div class="container">
    <div class="section-header">
      <span class="section-label animate-label">Blog</span>
      <h1 class="section-title animate-heading">Thoughts & <span class="accent">Insights</span></h1>
      <p class="section-description animate-description">
        Articles on web development, design, production, and the digital landscape — written from real project experience.
      </p>
    </div>

    <!-- Category Tabs -->
    <?php if (!empty($categories)): ?>
    <div class="blog-tabs" role="tablist" aria-label="Filter posts by category">
      <a href="blog.php" class="blog-tab <?= $tab === 'all' ? 'active' : '' ?>" role="tab" aria-selected="<?= $tab === 'all' ? 'true' : 'false' ?>">
        All Posts
      </a>
      <?php foreach ($categories as $cat): ?>
      <a href="blog.php?cat=<?= urlencode($cat) ?>" class="blog-tab <?= $tab === $cat ? 'active' : '' ?>" role="tab" aria-selected="<?= $tab === $cat ? 'true' : 'false' ?>">
        <?= e($cat) ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ===== Blog Grid ===== -->
<section class="blog-listing-section section">
  <div class="container">
    <?php if (empty($posts)): ?>
      <div class="blog-empty">
        <i class="fas fa-newspaper"></i>
        <h3>No posts yet</h3>
        <p>Check back soon — articles are coming!</p>
      </div>
    <?php else: ?>
    <div class="blog-grid">
      <?php foreach ($posts as $post): ?>
        <?= render_blog_card($post) ?>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav class="blog-pagination" aria-label="Blog pagination">
      <?php if ($current_page > 1): ?>
        <a href="blog.php?<?= $tab !== 'all' ? 'cat='.urlencode($tab).'&' : '' ?>page=<?= $current_page - 1 ?>" class="page-btn" aria-label="Previous page">
          <i class="fas fa-chevron-left"></i>
        </a>
      <?php endif; ?>
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="blog.php?<?= $tab !== 'all' ? 'cat='.urlencode($tab).'&' : '' ?>page=<?= $i ?>"
           class="page-btn <?= $i === $current_page ? 'active' : '' ?>" aria-label="Page <?= $i ?>" <?= $i === $current_page ? 'aria-current="page"' : '' ?>>
          <?= $i ?>
        </a>
      <?php endfor; ?>
      <?php if ($current_page < $total_pages): ?>
        <a href="blog.php?<?= $tab !== 'all' ? 'cat='.urlencode($tab).'&' : '' ?>page=<?= $current_page + 1 ?>" class="page-btn" aria-label="Next page">
          <i class="fas fa-chevron-right"></i>
        </a>
      <?php endif; ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

</main>
<?php
$services = [];
require_once __DIR__ . '/includes/footer.php';
?>
