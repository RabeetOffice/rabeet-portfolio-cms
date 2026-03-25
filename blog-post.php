<?php
/**
 * Single Blog Post — Full SEO (JSON-LD, OG, canonical, breadcrumbs)
 */
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once __DIR__ . '/admin/db.php';
require_once __DIR__ . '/admin/helpers.php';

init_db();

$slug = trim($_GET['id'] ?? '');
if (!$slug) { header('Location: blog.php'); exit; }

$post = get_post_by_slug($slug);
if (!$post || !$post['published']) {
    http_response_code(404);
    include __DIR__ . '/includes/header.php';
    echo '<main class="main-content"><section class="section"><div class="container" style="text-align:center;padding:100px 20px">
        <h1 style="font-size:3rem;color:var(--accent)">404</h1>
        <p style="color:var(--text-muted);margin:16px 0">Post not found or unpublished.</p>
        <a href="blog.php" class="btn btn-primary">← Back to Blog</a>
    </div></section></main>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

// SEO fields
$meta_title = $post['meta_title'] ?: $post['title'] . ' | ' . $site_config['name'];
$meta_desc  = $post['meta_description'] ?: strip_tags($post['excerpt']);
$base_url   = rtrim($site_config['url'] ?? 'http://localhost/rabeet', '/');
$canonical  = $base_url . '/blog-post.php?id=' . urlencode($post['slug']);
$cover_url  = $post['cover_image'] ? $base_url . $post['cover_image'] : $base_url . '/assets/images/my-avatar.webp';
$pub_date   = date('c', strtotime($post['created_at']));
$tags_joined = implode(', ', $post['tags']);

// Related posts (same category, exclude current)
$st = get_db()->prepare('SELECT id,slug,title,excerpt,cover_image,category,created_at,read_time FROM blog_posts WHERE published=1 AND category=? AND slug!=? ORDER BY created_at DESC LIMIT 3');
$st->execute([$post['category'], $post['slug']]);
$related = $st->fetchAll(PDO::FETCH_ASSOC);

// JSON-LD schemas
$article_schema = json_encode([
    '@context'         => 'https://schema.org',
    '@type'            => 'Article',
    'headline'         => $post['title'],
    'description'      => $meta_desc,
    'image'            => $cover_url,
    'datePublished'    => $pub_date,
    'dateModified'     => date('c', strtotime($post['updated_at'] ?? $post['created_at'])),
    'author'           => ['@type' => 'Person', 'name' => $site_config['name'], 'url' => $base_url],
    'publisher'        => ['@type' => 'Person', 'name' => $site_config['name'], 'logo' => ['@type' => 'ImageObject', 'url' => $cover_url]],
    'url'              => $canonical,
    'keywords'         => $tags_joined,
    'articleSection'   => $post['category'],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

$breadcrumb_schema = json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home',  'item' => $base_url . '/index.php'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog',  'item' => $base_url . '/blog.php'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $canonical],
    ],
], JSON_UNESCAPED_SLASHES);

$read_time_label = $post['read_time'] . ' min read';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($meta_title) ?></title>
<meta name="description" content="<?= e($meta_desc) ?>">
<meta name="robots" content="index, follow">
<meta name="author" content="<?= e($site_config['name']) ?>">
<?php if (!empty($tags_joined)): ?><meta name="keywords" content="<?= e($tags_joined) ?>"><?php endif; ?>
<link rel="canonical" href="<?= e($canonical) ?>">

<!-- Open Graph / Article -->
<meta property="og:type"                   content="article">
<meta property="og:title"                  content="<?= e($meta_title) ?>">
<meta property="og:description"            content="<?= e($meta_desc) ?>">
<meta property="og:url"                    content="<?= e($canonical) ?>">
<meta property="og:image"                  content="<?= e($cover_url) ?>">
<meta property="og:image:width"            content="1200">
<meta property="og:image:height"           content="630">
<meta property="article:published_time"    content="<?= e($pub_date) ?>">
<meta property="article:author"            content="<?= e($site_config['name']) ?>">
<meta property="article:section"           content="<?= e($post['category']) ?>">
<?php foreach ($post['tags'] as $tag): ?>
<meta property="article:tag" content="<?= e($tag) ?>">
<?php endforeach; ?>

<!-- Twitter Card -->
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="<?= e($meta_title) ?>">
<meta name="twitter:description" content="<?= e($meta_desc) ?>">
<meta name="twitter:image"       content="<?= e($cover_url) ?>">

<!-- JSON-LD Structured Data -->
<script type="application/ld+json"><?= $article_schema ?></script>
<script type="application/ld+json"><?= $breadcrumb_schema ?></script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=Playfair+Display:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<div class="background-glow"></div>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<main class="main-content">

<!-- ===== Breadcrumb ===== -->
<section class="breadcrumb-section">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <ol class="breadcrumb-list" itemscope itemtype="https://schema.org/BreadcrumbList">
        <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <a href="index.php" itemprop="item"><span itemprop="name">Home</span></a>
          <meta itemprop="position" content="1">
        </li>
        <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
        <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <a href="blog.php" itemprop="item"><span itemprop="name">Blog</span></a>
          <meta itemprop="position" content="2">
        </li>
        <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
        <li class="breadcrumb-item active" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <span itemprop="name"><?= e($post['title']) ?></span>
          <meta itemprop="position" content="3">
        </li>
      </ol>
    </nav>
  </div>
</section>

<!-- ===== Post Layout ===== -->
<article class="blog-post-article" itemscope itemtype="https://schema.org/Article">
  <div class="container">
    <div class="blog-post-layout">

      <!-- Main Content -->
      <div class="blog-post-main">
        <!-- Category + Read Time -->
        <div class="blog-post-meta-top">
          <a href="blog.php?cat=<?= urlencode($post['category']) ?>" class="blog-category-badge">
            <?= e($post['category']) ?>
          </a>
          <span class="blog-read-time"><i class="fas fa-clock"></i> <?= e($read_time_label) ?></span>
        </div>

        <!-- Title -->
        <h1 class="blog-post-title" itemprop="headline"><?= e($post['title']) ?></h1>

        <!-- Author + Date row -->
        <div class="blog-post-author-row">
          <div class="blog-post-author-info">
            <img src="assets/images/my-avatar.webp" alt="<?= e($site_config['name']) ?>" class="blog-author-avatar">
            <div>
              <span class="blog-author-name" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <span itemprop="name"><?= e($site_config['name']) ?></span>
              </span>
              <time class="blog-post-date" datetime="<?= e($pub_date) ?>" itemprop="datePublished">
                <?= date('F j, Y', strtotime($post['created_at'])) ?>
              </time>
            </div>
          </div>

          <!-- Share buttons -->
          <div class="blog-share-btns">
            <span class="share-label">Share:</span>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($canonical) ?>" target="_blank" rel="noopener" class="share-btn share-linkedin" aria-label="Share on LinkedIn">
              <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?= urlencode($canonical) ?>&text=<?= urlencode($post['title']) ?>" target="_blank" rel="noopener" class="share-btn share-twitter" aria-label="Share on Twitter">
              <i class="fab fa-x-twitter"></i>
            </a>
            <button class="share-btn share-copy" onclick="copyLink()" aria-label="Copy link">
              <i class="fas fa-link"></i>
            </button>
          </div>
        </div>

        <!-- Cover Image -->
        <?php if ($post['cover_image']): ?>
        <div class="blog-post-cover" itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
          <img src="<?= e(img_url($post['cover_image'])) ?>" alt="<?= e($post['title']) ?>" loading="eager" itemprop="url">
        </div>
        <?php endif; ?>

        <!-- Article Body -->
        <div class="blog-post-body prose" itemprop="articleBody">
          <?= $post['content'] /* Already stored as safe HTML from TinyMCE */ ?>
        </div>

        <!-- Tags -->
        <?php if (!empty($post['tags'])): ?>
        <div class="blog-post-tags">
          <span class="tags-label"><i class="fas fa-tags"></i> Tags:</span>
          <?php foreach ($post['tags'] as $tag): ?>
          <a href="blog.php?cat=<?= urlencode($tag) ?>" class="blog-tag-pill" rel="tag"><?= e($tag) ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Share row bottom -->
        <div class="blog-post-share-bottom">
          <p>Found this helpful? Share it:</p>
          <div class="blog-share-btns">
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($canonical) ?>" target="_blank" rel="noopener" class="share-btn share-linkedin" aria-label="Share on LinkedIn">
              <i class="fab fa-linkedin-in"></i> LinkedIn
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?= urlencode($canonical) ?>&text=<?= urlencode($post['title']) ?>" target="_blank" rel="noopener" class="share-btn share-twitter" aria-label="Share on Twitter">
              <i class="fab fa-x-twitter"></i> Twitter
            </a>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <aside class="blog-post-sidebar">
        <!-- Author Card -->
        <div class="sidebar-card">
          <img src="assets/images/my-avatar.webp" alt="<?= e($site_config['name']) ?>" class="sidebar-author-img">
          <h3 class="sidebar-author-name"><?= e($site_config['name']) ?></h3>
          <p class="sidebar-author-role"><?= e($site_config['title']) ?></p>
          <p class="sidebar-author-bio">Full Stack Developer based in Karachi, Pakistan. Writing about web, design, and production.</p>
          <a href="contact.php" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:12px">
            <i class="fas fa-envelope"></i> Get In Touch
          </a>
        </div>

        <!-- Related Posts -->
        <?php if (!empty($related)): ?>
        <div class="sidebar-card">
          <h3 class="sidebar-heading">Related Articles</h3>
          <div class="sidebar-related-list">
            <?php foreach ($related as $rel): ?>
            <a href="blog-post.php?id=<?= urlencode($rel['slug']) ?>" class="sidebar-related-item">
              <?php if ($rel['cover_image']): ?>
              <img src="<?= e(img_url($rel['cover_image'])) ?>" alt="<?= e($rel['title']) ?>" loading="lazy">
              <?php endif; ?>
              <div>
                <span class="sidebar-related-title"><?= e($rel['title']) ?></span>
                <span class="sidebar-related-date"><?= date('M j, Y', strtotime($rel['created_at'])) ?> · <?= (int)$rel['read_time'] ?> min</span>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Back to Blog -->
        <a href="blog.php" class="btn btn-ghost" style="width:100%;justify-content:center">
          <i class="fas fa-arrow-left"></i> All Articles
        </a>
      </aside>

    </div><!-- /.blog-post-layout -->
  </div>
</article>

</main>

<script>
function copyLink() {
  navigator.clipboard.writeText(window.location.href).then(() => {
    const btn = document.querySelector('.share-copy');
    if (btn) { btn.innerHTML = '<i class="fas fa-check"></i>'; setTimeout(() => { btn.innerHTML = '<i class="fas fa-link"></i>'; }, 2000); }
  });
}
</script>

<?php
$services = [];
require_once __DIR__ . '/includes/footer.php';
?>
