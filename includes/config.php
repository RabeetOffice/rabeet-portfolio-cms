<?php
/**
 * Configuration File
 * Centralized site settings
 * 
 * @package RabeetPortfolio
 */

// Prevent direct access
if (!defined('SITE_ROOT')) {
    define('SITE_ROOT', dirname(__DIR__));
}

// Site Configuration
$site_config = [
    'name'                => 'Rabeet Ahmed',
    'title'               => 'Full Stack Developer & Head of Production',
    'description'         => 'Building responsive, high-converting digital experiences — from custom PHP & CMS platforms to pixel-perfect UI/UX design.',
    'url'                 => 'https://rabeetahmed.com',
    'email'               => 'rabeetahmed0312@gmail.com',
    'phone'               => '+92 312 0000000',
    'location'            => 'Karachi, Pakistan',
    'availability'        => 'Available for Freelance Projects',
    'availability_status' => 'available', // 'available', 'busy', 'away', 'offline'
    'response_time'       => 'Usually responds within 24 hours',
    'year'                => date('Y'),
];

// Social Links
$social_links = [
    'linkedin' => 'https://linkedin.com/in/rabeetahmed',
    'github'   => 'https://github.com/RabeetOffice',
    'twitter'  => 'https://twitter.com/rabeetahmed',
    'dribbble' => 'https://dribbble.com/rabeetahmed',
    'behance'  => 'https://behance.net/rabeetahmed',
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
