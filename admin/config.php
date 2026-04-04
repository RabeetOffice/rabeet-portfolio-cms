<?php
/**
 * Admin Panel Configuration
 */

// !! CHANGE THIS PASSWORD BEFORE DEPLOYMENT !!
define('ADMIN_PASSWORD', 'rabeet2025');
define('ADMIN_SESSION_KEY', 'rabeet_admin_auth');

// Auto-detect environment and set DB credentials accordingly
$_is_local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'])
    || stripos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false;

if ($_is_local) {
    // Database — Localhost (XAMPP)
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'rabeet_portfolio');
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    // Database — Live server (Hostinger)
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'u574013069_rabeetpotflio');
    define('DB_USER', 'u574013069_rabeetpotfliou');
    define('DB_PASS', 'Yg;ztbn1');
}
unset($_is_local);

// Upload paths
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/images/projects/');
define('UPLOAD_THUMBNAILS', UPLOAD_DIR . 'thumbnails/');
define('UPLOAD_GALLERY', UPLOAD_DIR . 'full-website/');
define('UPLOAD_WEB_BASE', '/assets/images/projects/');
define('UPLOAD_BLOG', dirname(__DIR__) . '/assets/images/blog/');
define('UPLOAD_BLOG_WEB', '/assets/images/blog/');
define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB

// Site root for absolute paths
define('SITE_ROOT', dirname(__DIR__));
define('ADMIN_ROOT', __DIR__);

// Auto-detect web base path ('' on live, '/rabeet' on localhost)
if (!defined('SITE_BASE')) {
    $is_local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'])
        || stripos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false;
    define('SITE_BASE', $is_local ? '/rabeet' : '');
}
