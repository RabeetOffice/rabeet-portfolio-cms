<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo e($page_description ?? $site_config['description']); ?>">
    <meta name="keywords" content="<?php echo e($page_keywords ?? 'full stack developer, PHP developer, web designer, UI/UX design, Karachi, freelance developer, CMS development'); ?>">
    <meta name="author" content="<?php echo e($site_config['name']); ?>">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="theme-color" content="#0f0f13">

    <?php
    $canonical_url = $site_config['url'] . '/' . ltrim($_SERVER['PHP_SELF'] ?? '', '/');
    $og_title      = $page_title ?? ($site_config['name'] . ' — ' . $site_config['title']);
    $og_desc       = $page_description ?? $site_config['description'];
    $og_image      = $site_config['url'] . '/assets/images/my-avatar.webp';
    ?>

    <!-- Canonical -->
    <link rel="canonical" href="<?php echo e($canonical_url); ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="<?php echo $page_og_type ?? 'website'; ?>">
    <meta property="og:title" content="<?php echo e($og_title); ?>">
    <meta property="og:description" content="<?php echo e($og_desc); ?>">
    <meta property="og:url" content="<?php echo e($canonical_url); ?>">
    <meta property="og:image" content="<?php echo e($og_image); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="<?php echo e($site_config['name']); ?>">
    <meta property="og:locale" content="en_US">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo e($og_title); ?>">
    <meta name="twitter:description" content="<?php echo e($og_desc); ?>">
    <meta name="twitter:image" content="<?php echo e($og_image); ?>">
    <meta name="twitter:creator" content="<?php echo e($social_links['twitter']); ?>">
    <meta name="twitter:site" content="<?php echo e($social_links['twitter']); ?>">

    <title><?php echo e($page_title ?? ($site_config['name'] . ' | ' . $site_config['title'])); ?></title>

    <!-- DNS Prefetch / Preconnect for performance -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Fonts (display=swap for CLS improvement) -->
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Playfair+Display:ital,wght@1,400;1,500;1,600&display=swap"
        rel="stylesheet">

    <!-- Icons (defer via media trick to avoid render-block) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
          media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>

    <!-- Main Stylesheet (preloaded for critical path) -->
    <link rel="preload" href="<?php echo asset('css/style.css'); ?>" as="style" onload="this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>"></noscript>

    <!-- Page Transitions Stylesheet -->
    <link rel="stylesheet" href="<?php echo asset('css/transitions.css'); ?>">

    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="<?php echo asset('images/favicon.svg'); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo asset('images/favicons/favicon.png'); ?>">
    <link rel="apple-touch-icon" sizes="57x57"   href="<?php echo asset('images/favicons/apple-touch-icon-57x57.png'); ?>">
    <link rel="apple-touch-icon" sizes="72x72"   href="<?php echo asset('images/favicons/apple-touch-icon-72x72.png'); ?>">
    <link rel="apple-touch-icon" sizes="114x114" href="<?php echo asset('images/favicons/apple-touch-icon-114x114.png'); ?>">
    <link rel="apple-touch-icon" sizes="144x144" href="<?php echo asset('images/favicons/apple-touch-icon-144x144.png'); ?>">

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Person",
        "name": "<?php echo $site_config['name']; ?>",
        "jobTitle": "<?php echo $site_config['title']; ?>",
        "url": "<?php echo $site_config['url']; ?>",
        "email": "<?php echo $site_config['email']; ?>",
        "image": "<?php echo $og_image; ?>",
        "sameAs": <?php
            // Filter out empty social links and output as a JSON array
            echo json_encode(array_values(array_filter($social_links, fn($url) => !empty($url))), JSON_UNESCAPED_SLASHES);
        ?>,
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Karachi",
            "addressCountry": "PK"
        }
    }
    </script>
</head>

<body>
    <!-- Gradient Background Glow -->
    <div class="background-glow"></div>

    <!-- Navigation -->
    <header class="main-header animate-header">
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="nav-logo">
                    <span class="logo-text"><?php echo e($site_config['name']); ?><span class="logo-accent">.</span></span>
                </a>

                <button class="nav-toggle" aria-label="Toggle navigation">
                    <span class="hamburger"></span>
                </button>

                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="experience.php" class="nav-link">Experience</a>
                    </li>
                    <li class="nav-item">
                        <a href="portfolio.php" class="nav-link">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a href="blog.php" class="nav-link">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a href="contact.php" class="nav-link">Contact</a>
                    </li>
                    <li class="nav-item nav-cta">
                        <a href="contact.php" class="btn btn-primary btn-small">Hire Me</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="main-content">