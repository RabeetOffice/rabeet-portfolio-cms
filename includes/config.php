<?php
/**
 * Configuration File — Loads site settings from DB, falls back to hardcoded defaults.
 *
 * @package RabeetPortfolio
 */

// Prevent direct access
if (!defined('SITE_ROOT')) {
    define('SITE_ROOT', dirname(__DIR__));
}

// Auto-detect web base ('' on live server, '/rabeet' on localhost XAMPP)
if (!defined('SITE_BASE')) {
    $is_local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'])
        || stripos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false;
    define('SITE_BASE', $is_local ? '/rabeet' : '');
}

// ──────────────────────────────────────────────────────────────────────────────
// Load settings from DB (via get_setting helper) — bootstrapped lazily
// ──────────────────────────────────────────────────────────────────────────────
function _cfg(string $key, string $fallback): string
{
    if (!function_exists('get_setting') && file_exists(dirname(__DIR__) . '/admin/helpers.php')) {
        require_once dirname(__DIR__) . '/admin/helpers.php';
        init_db();
    }

    if (function_exists('get_setting')) {
        $v = get_setting($key, '');
        return $v !== '' ? $v : $fallback;
    }
    // DB helpers not loaded yet — try a direct PDO call
    if (function_exists('get_db')) {
        try {
            static $all = null;
            if ($all === null) {
                $all = [];
                $rows = get_db()->query('SELECT `key`,`value` FROM site_settings')->fetchAll(PDO::FETCH_ASSOC);
                foreach ($rows as $r)
                    $all[$r['key']] = $r['value'];
            }
            return ($all[$key] ?? '') !== '' ? $all[$key] : $fallback;
        } catch (\Throwable $e) {
        }
    }
    return $fallback;
}

// Site Configuration — editable from Admin → Site Settings
$site_config = [
    'name' => _cfg('site_name', 'Rabeet Ahmed'),
    'title' => _cfg('site_tagline', 'Full Stack Developer & Head of Production'),
    'description' => _cfg('site_description', 'Building responsive, high-converting digital experiences — from custom PHP & CMS platforms to pixel-perfect UI/UX design.'),
    'url' => _cfg('site_url', 'https://rabeetahmed.com'),
    'email' => _cfg('contact_email', 'rabeet.office.guest@gmail.com'),
    'phone' => _cfg('contact_phone', '+92 311 0846551'),
    'location' => _cfg('contact_location', 'Karachi, Pakistan'),
    'availability' => _cfg('availability', 'Available for Freelance Projects'),
    'availability_status' => _cfg('availability_status', 'available'),
    'response_time' => _cfg('response_time', 'Usually responds within 24 hours'),
    'verified' => _cfg('verified_status', '1'),
    // Hero section
    'hero_greeting' => _cfg('hero_greeting', "Hi, I'm"),
    'hero_name' => _cfg('hero_name', 'Rabeet Ahmed'),
    'hero_role1' => _cfg('hero_role1', 'Full Stack Developer'),
    'hero_role2' => _cfg('hero_role2', 'Head of Production'),
    'hero_bio' => _cfg('hero_bio', 'Building scalable digital products across web, design, and production for 4+ years.'),
    // About section
    'about_text' => _cfg('about_text', 'I am a Full Stack Developer and Head of Production based in Karachi, Pakistan with 4+ years of experience building custom websites, PHP applications, and CMS systems.'),
    'year' => date('Y'),
];

// Social Links — editable from Admin → Site Settings
$social_links = [
    'linkedin' => _cfg('social_linkedin', 'https://linkedin.com/in/rabeetahmed'),
    'github' => _cfg('social_github', 'https://github.com/RabeetOffice'),
    'twitter' => _cfg('social_twitter', 'https://twitter.com/rabeetahmed'),
    'dribbble' => _cfg('social_dribbble', 'https://dribbble.com/rabeetahmed'),
    'behance' => _cfg('social_behance', 'https://behance.net/rabeetahmed'),
    'instagram' => _cfg('social_instagram', ''),
];

// Error Reporting (disable in production)
$is_development = false;
if ($is_development) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
