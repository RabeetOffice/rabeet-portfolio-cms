<?php
/**
 * Database Connection & Full Schema
 */
require_once __DIR__ . '/config.php';

if (!function_exists('get_db')) {
    function get_db(): PDO {
        static $pdo = null;
        if ($pdo === null) {
            try {
                $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
                $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die('<div style="font-family:sans-serif;padding:40px;background:#0a0a0a;color:#ef4444;min-height:100vh">
                    <h2>Database Error</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <p><a href="setup.php" style="color:#ffb703">Run Setup →</a></p></div>');
            }
        }
        return $pdo;
    }
}

function init_db(): void {
    $db = get_db();

    // ── Categories ──────────────────────────────────────────────────
    $db->exec("CREATE TABLE IF NOT EXISTS `categories` (
        `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name`          VARCHAR(100) NOT NULL,
        `slug`          VARCHAR(100) NOT NULL UNIQUE,
        `display_order` SMALLINT NOT NULL DEFAULT 99,
        `parent_id`     INT UNSIGNED DEFAULT NULL,
        INDEX `idx_parent` (`parent_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // ── Projects ────────────────────────────────────────────────────
    $db->exec("CREATE TABLE IF NOT EXISTS `projects` (
        `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `slug`           VARCHAR(120) NOT NULL UNIQUE,
        `title`          VARCHAR(200) NOT NULL,
        `description`    TEXT NOT NULL DEFAULT '',
        `overview`       TEXT NOT NULL DEFAULT '',
        `thumbnail`      VARCHAR(300) NOT NULL DEFAULT '',
        `gallery`        JSON DEFAULT ('[]'),
        `category_id`    INT UNSIGNED DEFAULT NULL,
        `subcategory_id` INT UNSIGNED DEFAULT NULL,
        `tech_stack`     JSON DEFAULT ('[]'),
        `features`       JSON DEFAULT ('[]'),
        `live_url`       VARCHAR(300) NOT NULL DEFAULT '',
        `display_order`  SMALLINT NOT NULL DEFAULT 99,
        `featured`       TINYINT(1) NOT NULL DEFAULT 0,
        `created_at`     DATE NOT NULL DEFAULT (CURRENT_DATE),
        INDEX `idx_order` (`display_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // ── Site Settings (key-value) ────────────────────────────────────
    $db->exec("CREATE TABLE IF NOT EXISTS `site_settings` (
        `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `key`        VARCHAR(100) NOT NULL UNIQUE,
        `value`      TEXT NOT NULL DEFAULT '',
        `label`      VARCHAR(200) NOT NULL DEFAULT '',
        `group_name` VARCHAR(80)  NOT NULL DEFAULT 'general',
        `type`       ENUM('text','textarea','email','url','tel','toggle') NOT NULL DEFAULT 'text',
        INDEX `idx_group` (`group_name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // ── Experience ──────────────────────────────────────────────────
    $db->exec("CREATE TABLE IF NOT EXISTS `experience` (
        `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `company_name`    VARCHAR(200) NOT NULL,
        `company_logo`    VARCHAR(300) NOT NULL DEFAULT '',
        `website`         VARCHAR(300) NOT NULL DEFAULT '',
        `location`        VARCHAR(200) NOT NULL DEFAULT '',
        `employment_type` VARCHAR(80)  NOT NULL DEFAULT 'Full-time',
        `roles`           JSON DEFAULT ('[]'),
        `display_order`   SMALLINT NOT NULL DEFAULT 99,
        INDEX `idx_order` (`display_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // ── Education ──────────────────────────────────────────────────
    $db->exec("CREATE TABLE IF NOT EXISTS `education` (
        `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `institution`   VARCHAR(200) NOT NULL,
        `degree`        VARCHAR(200) NOT NULL,
        `field`         VARCHAR(200) NOT NULL DEFAULT '',
        `start_year`    YEAR NOT NULL,
        `end_year`      VARCHAR(10)  NOT NULL DEFAULT '',
        `location`      VARCHAR(200) NOT NULL DEFAULT '',
        `logo`          VARCHAR(300) NOT NULL DEFAULT '',
        `description`   TEXT         NOT NULL DEFAULT '',
        `display_order` SMALLINT     NOT NULL DEFAULT 99,
        INDEX `idx_order` (`display_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // ── Services ──────────────────────────────────────────────────
    $db->exec("CREATE TABLE IF NOT EXISTS `services` (
        `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `icon`          VARCHAR(80)  NOT NULL DEFAULT 'fa-code',
        `title`         VARCHAR(200) NOT NULL,
        `description`   TEXT         NOT NULL DEFAULT '',
        `display_order` SMALLINT     NOT NULL DEFAULT 99,
        INDEX `idx_order` (`display_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // ── Reviews / Testimonials ────────────────────────────────────────
    $db->exec("CREATE TABLE IF NOT EXISTS `reviews` (
        `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `quote`         TEXT NOT NULL DEFAULT '',
        `name`          VARCHAR(200) NOT NULL,
        `role`          VARCHAR(200) NOT NULL DEFAULT '',
        `company`       VARCHAR(200) NOT NULL DEFAULT '',
        `avatar`        VARCHAR(300) NOT NULL DEFAULT '',
        `rating`        TINYINT NOT NULL DEFAULT 5,
        `published`     TINYINT(1) NOT NULL DEFAULT 1,
        `display_order` SMALLINT NOT NULL DEFAULT 99,
        INDEX `idx_order` (`display_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // ── Blog Posts ──────────────────────────────────────────────────
    $db->exec("CREATE TABLE IF NOT EXISTS `blog_posts` (
        `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `slug`             VARCHAR(200) NOT NULL UNIQUE,
        `title`            VARCHAR(300) NOT NULL,
        `excerpt`          TEXT         NOT NULL DEFAULT '',
        `content`          LONGTEXT     NOT NULL DEFAULT '',
        `cover_image`      VARCHAR(300) NOT NULL DEFAULT '',
        `category`         VARCHAR(100) NOT NULL DEFAULT 'General',
        `tags`             JSON         DEFAULT ('[]'),
        `read_time`        TINYINT      NOT NULL DEFAULT 5,
        `meta_title`       VARCHAR(300) NOT NULL DEFAULT '',
        `meta_description` VARCHAR(500) NOT NULL DEFAULT '',
        `published`        TINYINT(1)   NOT NULL DEFAULT 0,
        `created_at`       DATE         NOT NULL DEFAULT (CURRENT_DATE),
        `updated_at`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_published` (`published`, `created_at`),
        INDEX `idx_category`  (`category`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // ── Seed defaults ──────────────────────────────────────────────
    _seed_categories($db);
    _seed_settings($db);
    _seed_experience($db);
    _seed_education($db);
    _seed_services($db);
    _seed_reviews($db);
}

function _seed_categories(PDO $db): void {
    if ($db->query('SELECT COUNT(*) FROM categories')->fetchColumn() > 0) return;
    $db->exec("INSERT INTO categories (name,slug,display_order,parent_id) VALUES
        ('All Work','all',0,NULL),('Web Development','web',1,NULL),('Design Work','design',2,NULL)");
    $web = $db->lastInsertId() - 1; $design = $web + 1;
    // Re-query to get correct IDs
    $web_id    = $db->query("SELECT id FROM categories WHERE slug='web'")->fetchColumn();
    $design_id = $db->query("SELECT id FROM categories WHERE slug='design'")->fetchColumn();
    $db->exec("INSERT INTO categories (name,slug,display_order,parent_id) VALUES
        ('WordPress','wordpress',1,{$web_id}),
        ('E-Commerce','ecommerce',2,{$web_id}),
        ('Corporate','corporate',3,{$web_id}),
        ('Custom Application','custom-app',4,{$web_id}),
        ('UI/UX Design','ui-ux',5,{$web_id}),
        ('Branding','branding',1,{$design_id}),
        ('Social Media','social',2,{$design_id}),
        ('Graphics Design','graphics',3,{$design_id})");
}

function _seed_settings(PDO $db): void {
    if ($db->query('SELECT COUNT(*) FROM site_settings')->fetchColumn() > 0) return;
    $rows = [
        // ── General / Brand ───────────────────────────────────────────
        ['site_name',           'Rabeet Ahmed',                              'Site Name',              'general', 'text'],
        ['site_tagline',        'Full Stack Developer & Head of Production', 'Tagline / Sub-title',    'general', 'text'],
        ['site_description',    'Building responsive, high-converting digital experiences — from custom PHP & CMS platforms to pixel-perfect UI/UX design.', 'Meta Description', 'general', 'textarea'],
        ['site_url',            'https://rabeetahmed.com',                   'Site URL (Live)',         'general', 'url'],
        ['availability',        'Available for Freelance Projects',          'Availability Label',      'general', 'text'],
        ['availability_status', 'available',                                 'Status (available/busy/away/offline)', 'general', 'text'],
        ['response_time',       'Usually responds within 24 hours',          'Response Time Text',      'general', 'text'],

        // ── Contact ───────────────────────────────────────────────────
        ['contact_email',       'rabeetahmed0312@gmail.com',                 'Email Address',           'contact', 'email'],
        ['contact_phone',       '+92 312 0000000',                           'Phone Number',            'contact', 'tel'],
        ['contact_location',    'Karachi, Pakistan',                         'Location',                'contact', 'text'],

        // ── Social Media ──────────────────────────────────────────────
        ['social_linkedin',  'https://linkedin.com/in/rabeetahmed',  'LinkedIn URL',   'social', 'url'],
        ['social_github',    'https://github.com/RabeetOffice',      'GitHub URL',     'social', 'url'],
        ['social_twitter',   'https://twitter.com/rabeetahmed',      'Twitter/X URL',  'social', 'url'],
        ['social_dribbble',  'https://dribbble.com/rabeetahmed',     'Dribbble URL',   'social', 'url'],
        ['social_behance',   'https://behance.net/rabeetahmed',      'Behance URL',    'social', 'url'],
        ['social_instagram', '',                                      'Instagram URL',  'social', 'url'],

        // ── Hero Section ──────────────────────────────────────────────
        ['hero_greeting', "Hi, I'm",                               'Hero Greeting',  'hero', 'text'],
        ['hero_name',     'Rabeet Ahmed',                          'Hero Name',      'hero', 'text'],
        ['hero_role1',    'Full Stack Developer',                   'Role Line 1',    'hero', 'text'],
        ['hero_role2',    'Head of Production',                     'Role Line 2',    'hero', 'text'],
        ['hero_bio',      'Building scalable digital products across web, design, and production for 4+ years.', 'Hero Bio', 'hero', 'textarea'],

        // ── About Section ─────────────────────────────────────────────
        ['about_text', 'I am a Full Stack Developer and Head of Production based in Karachi, Pakistan with 4+ years of experience.', 'About Text', 'about', 'textarea'],
    ];
    $st = $db->prepare("INSERT INTO site_settings (`key`,`value`,`label`,`group_name`,`type`) VALUES (?,?,?,?,?)");
    foreach ($rows as $r) $st->execute($r);
}

function _seed_experience(PDO $db): void {
    if ($db->query('SELECT COUNT(*) FROM experience')->fetchColumn() > 0) return;
    $companies = [
        ['ZEPHTECH', '', 'https://zephtech.com', 'Karachi, Pakistan', 'Full-time',
         json_encode([['title'=>'Head of Production','start_date'=>'Nov 2023','end_date'=>'Present','current'=>true,'description'=>'Leading cross-functional production teams.','achievements'=>['Scaled team from 4 to 14 people','Improved delivery speed by 40%']]]),
         1],
        ['techigator', '', 'https://techigator.com', 'Karachi, Pakistan', 'Full-time',
         json_encode([['title'=>'Full Stack Developer','start_date'=>'Jun 2023','end_date'=>'Oct 2023','current'=>false,'description'=>'Built web platforms and client solutions.','achievements'=>['Delivered 8 projects','Integrated 3rd party APIs']]]),
         2],
        ['Pronto Digitals', '', '', 'Karachi, Pakistan', 'Full-time',
         json_encode([['title'=>'Web Developer','start_date'=>'Jan 2023','end_date'=>'May 2023','current'=>false,'description'=>'WordPress and WooCommerce development.','achievements'=>['Built 12 e-commerce stores']]]),
         3],
        ['Tech4Minds', '', 'https://tech4minds.com', 'Karachi, Pakistan', 'Full-time',
         json_encode([['title'=>'Junior Developer','start_date'=>'Jun 2022','end_date'=>'Dec 2022','current'=>false,'description'=>'Frontend development and UI design.','achievements'=>['Built 20+ landing pages']]]),
         4],
    ];
    $st = $db->prepare("INSERT INTO experience (company_name,company_logo,website,location,employment_type,roles,display_order) VALUES (?,?,?,?,?,?,?)");
    foreach ($companies as $c) $st->execute($c);
}

function _seed_education(PDO $db): void {
    if ($db->query('SELECT COUNT(*) FROM education')->fetchColumn() > 0) return;
    $rows = [
        ['Ilma University','Bachelor of Science','Computer Science',2024,'Present','Karachi, Pakistan','','Currently pursuing BSCS.',1],
        ['Aptech Learning Institute','DAE + Intermediate','Information Technology',2021,'2024','Karachi, Pakistan','','Diploma of Associate Engineering in IT.',2],
        ['Top Land School','Matriculation','Computer Science',2018,'2020','Karachi, Pakistan','','Matriculation with Computer Science.',3],
    ];
    $st = $db->prepare("INSERT INTO education (institution,degree,field,start_year,end_year,location,logo,description,display_order) VALUES (?,?,?,?,?,?,?,?,?)");
    foreach ($rows as $r) $st->execute($r);
}

function _seed_services(PDO $db): void {
    if ($db->query('SELECT COUNT(*) FROM services')->fetchColumn() > 0) return;
    $rows = [
        ['fa-code',          'Web Development',    'Custom websites and web apps built with PHP, Laravel, WordPress, and JavaScript.', 1],
        ['fa-shopping-cart', 'E-Commerce',         'WooCommerce and Shopify stores with seamless payment integration.',               2],
        ['fa-paint-brush',   'UI/UX Design',       'Clean, modern designs using Figma with pixel-perfect frontend implementation.',   3],
        ['fa-layer-group',   'Branding & Design',  'Logo design, brand identity, and graphic design for businesses.',                 4],
        ['fa-cogs',          'CMS Development',    'WordPress, custom CMS, and admin panel development for content management.',      5],
        ['fa-rocket',        'Performance & SEO',  'Page speed optimization, technical SEO, and Core Web Vitals improvements.',       6],
    ];
    $st = $db->prepare("INSERT INTO services (icon,title,description,display_order) VALUES (?,?,?,?)");
    foreach ($rows as $r) $st->execute($r);
}

function _seed_reviews(PDO $db): void {
    if ($db->query('SELECT COUNT(*) FROM reviews')->fetchColumn() > 0) return;
    $rows = [
        ['Rabeet has an excellent understanding of business layout design and fundamental design principles. His work consistently meets — and often exceeds — client expectations with precision and creative flair.','Abdul Wahab','Client','','',5,1,1],
        ['Rabeet turns complex development challenges into seamless solutions. His calm, structured approach gives clients confidence throughout the project, and his delivery is always on point.','Muhammad Ansar Khan','Client','','',5,1,2],
        ['Working with Rabeet was a game-changer. He transformed our concept into a modern, high-performing website that our customers love. The attention to detail and technical expertise is unmatched.','Sarah J.','Business Owner','','',5,1,3],
        ['Professional, communicative, and incredibly skilled. Rabeet delivered exactly what we needed — a fast, beautiful website built to scale. I\'d hire him again without hesitation.','Michael C.','Startup Founder','','',5,1,4],
    ];
    $st = $db->prepare("INSERT INTO reviews (quote,name,role,company,avatar,rating,published,display_order) VALUES (?,?,?,?,?,?,?,?)");
    foreach ($rows as $r) $st->execute($r);
}
