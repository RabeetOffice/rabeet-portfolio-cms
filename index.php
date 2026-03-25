<?php
/**
 * Rabeet Ahmed - Portfolio Website
 * Home Page
 * 
 * @package RabeetPortfolio
 */

// Include configuration and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once __DIR__ . '/admin/db.php';
require_once __DIR__ . '/admin/helpers.php';

// Bootstrap DB and load featured projects
init_db();
$db = get_db();
$featured_rows = $db->query("
    SELECT p.*,
           c.name AS category_name, c.slug AS category_slug,
           s.name AS subcategory_name, s.slug AS subcategory_slug
    FROM projects p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN categories s ON p.subcategory_id = s.id
    WHERE p.featured = 1
    ORDER BY p.display_order ASC, p.id DESC
    LIMIT 3
")->fetchAll();

$featured_projects = array_map(function ($row) {
    $row['tech_stack'] = json_decode($row['tech_stack'] ?? '[]', true) ?: [];
    $row['gallery']    = json_decode($row['gallery']    ?? '[]', true) ?: [];
    $row['features']   = json_decode($row['features']   ?? '[]', true) ?: [];
    $row['image']       = $row['thumbnail'] ?? '';
    $row['id']          = $row['slug'];
    $row['category']    = $row['category_slug']    ?? '';
    $row['subcategory'] = $row['subcategory_slug'] ?? '';
    return $row;
}, $featured_rows);

// Include header

$services = get_services();
$workflow_steps = get_workflow_steps();


require_once __DIR__ . '/includes/header.php';
?>

<!-- =====================================================================
     HERO SECTION (LinkedIn-Style Profile Header)
     ===================================================================== -->
<section class="hero-section" id="home">
    <div class="container">
        <!-- Banner -->
        <div class="hero-banner animate-hero-banner">
            <img src="<?php echo asset('images/banner.jfif'); ?>" alt="Banner" class="banner-image">
        </div>

        <!-- Profile Card -->
        <div class="hero-profile-card">
            <!-- Top Row: Image + Info + CTAs -->
            <div class="profile-top-row">
                <!-- Profile Image -->
                <div class="profile-image-wrapper animate-hero-profile-image">
                    <img src="assets/images/my-avatar.webp" alt="<?php echo e($site_config['name']); ?>"
                        class="profile-image">
                </div>

                <!-- Profile Header Info (beside image) -->
                <div class="profile-header-info">
                    <div class="profile-header">
                        <h1 class="profile-name animate-hero-name">
                            <?php echo e($site_config['name']); ?>
                        </h1>
                        <span class="verified-badge">
                            <i class="fas fa-check-circle"></i>
                            Verified
                        </span>
                    </div>
                    <h2 class="profile-title animate-hero-title">Full Stack Designer & Web Developer</h2>
                    <p class="profile-tagline animate-hero-tagline">
                        <?php echo e($site_config['description']); ?>
                    </p>
                </div>

                <!-- CTAs -->
                <div class="hero-ctas animate-hero-ctas">
                    <a href="contact.php" class="btn btn-primary">
                        Let's Work Together
                    </a>
                    <a href="portfolio.php" class="btn btn-secondary">
                        View Portfolio
                    </a>
                </div>
            </div>

            <!-- Bottom Row: Bio + Meta -->
            <div class="profile-bottom-row">
                <p class="profile-bio animate-hero-bio">
                    I create visually stunning and user-friendly websites that effectively convey a brand's message.
                    Specialising in custom PHP development, CMS architecture, and UI/UX design — I bring responsive,
                    SEO-tuned digital products to life from concept to deployment.
                </p>

                <!-- Meta Info -->
                <div class="profile-meta animate-hero-meta">
                    <span class="status-badge">
                        <span class="dot"></span>
                        Head of Production @ ZEPHTECH DIGITAL
                    </span>
                    <span class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        Remote ·
                        <?php echo e($site_config['location']); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     ABOUT SECTION
     ===================================================================== -->
<section class="about-section section" id="about">
    <div class="container">
        <div class="about-card glass-card">
            <div class="about-content">
                <div class="about-text">
                    <h2 class="animate-heading">About <span class="accent">Me</span></h2>
                    <p class="animate-paragraph">
                        I'm a Full Stack Developer and Head of Production based in Karachi, Pakistan, with 4+ years
                        of experience building custom websites, PHP applications, and CMS systems for clients across
                        multiple industries. My work spans everything from pixel-perfect front-end implementations
                        to robust backend architectures.
                    </p>
                    <p class="animate-paragraph">
                        I have a strong foundation in HTML, CSS, JavaScript, PHP, WordPress, and custom CMS
                        development — complemented by deep expertise in UI/UX design using Figma and Adobe XD.
                        I also handle brand identity, graphic design, and SEO, making me a true end-to-end
                        digital partner for clients and agencies.
                    </p>
                    <p class="animate-paragraph">
                        Currently leading the Production department at ZEPHTECH DIGITAL, where I oversee the
                        full lifecycle of web, design, and e-book production projects — managing teams and
                        maintaining the highest standards across every deliverable.
                    </p>
                </div>

                <!-- Animated SVG Illustration -->
                <div class="about-illustration">
                    <svg viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg" class="animated-svg">
                        <!-- Background Circle -->
                        <circle cx="200" cy="200" r="180" fill="none" stroke="url(#gradient1)" stroke-width="2"
                            opacity="0.3" class="pulse-circle" />

                        <!-- Gradient Definitions -->
                        <defs>
                            <linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#FFB703;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#FB8500;stop-opacity:1" />
                            </linearGradient>
                            <linearGradient id="gradient2" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#FFB703;stop-opacity:0.8" />
                                <stop offset="100%" style="stop-color:#FB8500;stop-opacity:0.6" />
                            </linearGradient>
                        </defs>

                        <!-- Code Brackets -->
                        <g class="code-brackets">
                            <path d="M 120 150 L 100 200 L 120 250" fill="none" stroke="url(#gradient1)"
                                stroke-width="4" stroke-linecap="round" class="bracket-left" />
                            <path d="M 280 150 L 300 200 L 280 250" fill="none" stroke="url(#gradient1)"
                                stroke-width="4" stroke-linecap="round" class="bracket-right" />
                        </g>

                        <!-- Floating Code Lines -->
                        <g class="code-lines">
                            <line x1="140" y1="180" x2="260" y2="180" stroke="url(#gradient2)" stroke-width="3"
                                stroke-linecap="round" class="code-line line1" />
                            <line x1="140" y1="200" x2="240" y2="200" stroke="url(#gradient2)" stroke-width="3"
                                stroke-linecap="round" class="code-line line2" />
                            <line x1="140" y1="220" x2="270" y2="220" stroke="url(#gradient2)" stroke-width="3"
                                stroke-linecap="round" class="code-line line3" />
                        </g>

                        <!-- Floating Dots -->
                        <circle cx="150" cy="120" r="6" fill="#FFB703" class="floating-dot dot1" />
                        <circle cx="250" cy="280" r="5" fill="#FB8500" class="floating-dot dot2" />
                        <circle cx="320" cy="150" r="4" fill="#FFB703" class="floating-dot dot3" />
                        <circle cx="80" cy="250" r="5" fill="#FB8500" class="floating-dot dot4" />

                        <!-- Central Icon - Laptop/Code -->
                        <g class="central-icon">
                            <rect x="160" y="160" width="80" height="60" rx="4" fill="none" stroke="url(#gradient1)"
                                stroke-width="3" class="laptop-base" />
                            <rect x="165" y="165" width="70" height="45" rx="2" fill="url(#gradient2)" opacity="0.3"
                                class="laptop-screen" />
                            <line x1="170" y1="175" x2="220" y2="175" stroke="url(#gradient1)" stroke-width="2"
                                class="screen-line" />
                            <line x1="170" y1="185" x2="210" y2="185" stroke="url(#gradient1)" stroke-width="2"
                                class="screen-line" />
                            <line x1="170" y1="195" x2="200" y2="195" stroke="url(#gradient1)" stroke-width="2"
                                class="screen-line" />
                        </g>

                        <!-- Orbiting Elements -->
                        <g class="orbiting-elements">
                            <circle cx="200" cy="200" r="140" fill="none" stroke="url(#gradient1)" stroke-width="1"
                                stroke-dasharray="5,5" opacity="0.2" class="orbit-path" />
                            <circle cx="340" cy="200" r="8" fill="#FFB703" class="orbit-dot orbit1" />
                            <circle cx="200" cy="60" r="6" fill="#FB8500" class="orbit-dot orbit2" />
                            <circle cx="60" cy="200" r="7" fill="#FFB703" class="orbit-dot orbit3" />
                            <circle cx="200" cy="340" r="6" fill="#FB8500" class="orbit-dot orbit4" />
                        </g>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- =====================================================================
     SERVICES SECTION
     ===================================================================== -->
     <section class="services-section section" id="services">
    <div class="container">
        <div class="section-header">
            <span class="section-label animate-label">Services</span>
            <h2 class="section-title animate-heading">How I Can <span class="accent">Help</span> You</h2>
            <p class="section-description animate-description">
                From concept to launch, I provide end-to-end solutions that help
                your business grow and succeed in the digital landscape.
            </p>
        </div>

        <div class="services-grid">
            <?php foreach ($services as $service): ?>
                <?php echo render_service_card($service); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>




<!-- =====================================================================
     WORKFLOW SECTION
     ===================================================================== -->
     <section class="workflow-section section" id="workflow">
    <div class="container">
        <div class="section-header">
            <span class="section-label animate-label">Process</span>
            <h2 class="section-title animate-heading">How I <span class="accent">Work</span></h2>
            <p class="section-description animate-description">
                A clear, collaborative process that keeps you informed and
                ensures your project is delivered on time and on budget.
            </p>
        </div>

        <div class="workflow-grid">
            <?php foreach ($workflow_steps as $index => $step): ?>
                <?php echo render_workflow_step($step, $index); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<!-- =====================================================================
     FEATURED PROJECTS SECTION
     ===================================================================== -->
<?php if (!empty($featured_projects)): ?>
<section class="featured-projects-section section" id="featured-projects">
    <div class="container">
        <div class="section-header">
            <span class="section-label animate-label">Portfolio</span>
            <h2 class="section-title animate-heading">Featured <span class="accent">Projects</span></h2>
            <p class="section-description animate-description">
                A curated selection of my best work across web development, design, and digital production.
            </p>
        </div>

        <!-- Portfolio Grid -->
        <div class="portfolio-grid" id="portfolioGrid">
            <?php foreach ($featured_projects as $project): ?>
                <?= render_project_card($project) ?>
            <?php endforeach; ?>
        </div>

        <!-- View All Portfolio CTA -->
        <div class="fp-cta-wrap">
            <a href="portfolio.php" class="btn btn-primary btn-large">
                <i class="fas fa-grid"></i>
                View All Portfolio
            </a>
        </div>
    </div>
</section>
<?php endif; ?>











<!-- =====================================================================
     LATEST ARTICLES SECTION
     ===================================================================== -->
<?php $latest_posts = get_latest_posts(3); ?>
<?php if (!empty($latest_posts)): ?>
<section class="latest-blog-section section" id="blog">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Latest <span class="accent">Articles</span></h2>
            <div class="section-line"></div>
        </div>

        <!-- Blog Grid -->
        <div class="blog-grid">
            <?php foreach ($latest_posts as $post): ?>
                <?php echo render_blog_card($post); ?>
            <?php endforeach; ?>
        </div>

        <div class="fp-cta-wrap" style="margin-top: 30px;">
            <a href="blog.php" class="btn btn-outline btn-large">
                <i class="fas fa-newspaper"></i>
                Read All Articles
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- =====================================================================
     FINAL CTA SECTION
     ===================================================================== -->
<section class="cta-section section">
    <div class="container">
        <div class="cta-card glass-card">
            <h2 class="cta-title">
                Looking for a reliable designer & developer to build or
                <span class="accent">scale</span> your digital product?
            </h2>
            <p class="cta-description">
                Let's discuss your project and see how I can help you achieve your goals.
                I'm currently available for freelance projects and collaborations.
            </p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn btn-primary btn-large">
                    <i class="fas fa-rocket"></i>
                    Start a Project
                </a>
                <a href="<?php echo e($social_links['linkedin']); ?>" target="_blank" rel="noopener"
                    class="btn btn-secondary btn-large">
                    <i class="fab fa-linkedin-in"></i>
                    Connect on LinkedIn
                </a>
            </div>
        </div>
    </div>
</section>


<?php
// Include footer
require_once __DIR__ . '/includes/footer.php';
?>