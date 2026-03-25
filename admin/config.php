<?php
/**
 * Admin Panel Configuration
 */

// !! CHANGE THIS PASSWORD BEFORE DEPLOYMENT !!
define('ADMIN_PASSWORD',    'rabeet2025');
define('ADMIN_SESSION_KEY', 'rabeet_admin_auth');

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'rabeet_portfolio');
define('DB_USER', 'root');
define('DB_PASS', '');

// Upload paths
define('UPLOAD_DIR',        dirname(__DIR__) . '/assets/images/projects/');
define('UPLOAD_THUMBNAILS', UPLOAD_DIR . 'thumbnails/');
define('UPLOAD_GALLERY',    UPLOAD_DIR . 'full-website/');
define('UPLOAD_WEB_BASE',   '/rabeet/assets/images/projects/');
define('UPLOAD_BLOG',       dirname(__DIR__) . '/assets/images/blog/');
define('UPLOAD_BLOG_WEB',   '/rabeet/assets/images/blog/');
define('ALLOWED_TYPES',     ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
define('MAX_FILE_SIZE',     5 * 1024 * 1024);

// Site root for absolute paths
define('SITE_ROOT', dirname(__DIR__));
define('ADMIN_ROOT', __DIR__);
