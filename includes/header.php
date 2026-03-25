<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo e($site_config['description']); ?>">
    <meta name="author" content="<?php echo e($site_config['name']); ?>">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Social Media -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo e($site_config['name']); ?> — <?php echo e($site_config['title']); ?>">
    <meta property="og:description" content="<?php echo e($site_config['description']); ?>">
    <meta property="og:url" content="<?php echo e($site_config['url']); ?>">
    <meta property="og:image" content="<?php echo e($site_config['url']); ?>/assets/images/my-avatar.webp">

    <title><?php echo e($site_config['name']); ?> | <?php echo e($site_config['title']); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Playfair+Display:ital,wght@1,400;1,500;1,600&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Styles -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">

    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="<?php echo asset('images/favicon.svg'); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo asset('images/favicons/favicon.png'); ?>">
    <link rel="apple-touch-icon" sizes="57x57"   href="<?php echo asset('images/favicons/apple-touch-icon-57x57.png'); ?>">
    <link rel="apple-touch-icon" sizes="72x72"   href="<?php echo asset('images/favicons/apple-touch-icon-72x72.png'); ?>">
    <link rel="apple-touch-icon" sizes="114x114" href="<?php echo asset('images/favicons/apple-touch-icon-114x114.png'); ?>">
    <link rel="apple-touch-icon" sizes="144x144" href="<?php echo asset('images/favicons/apple-touch-icon-144x144.png'); ?>">
</head>

<body>
    <!-- Gradient Background Glow -->
    <div class="background-glow"></div>

    <!-- Navigation -->
    <header class="main-header animate-header">
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="nav-logo">
                    <span class="logo-text">Rabeet Ahmed<span class="logo-accent">.</span></span>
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