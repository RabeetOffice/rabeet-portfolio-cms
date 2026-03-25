<?php
/**
 * Experience Page
 * Skills, services, work experience, education, and resume download
 */

// Include configuration and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Fetch data
$core_skills = get_skills('core');
$tools = get_tools();
$experiences = get_experiences();
$educations = get_educations();
$testimonials = get_testimonials();
$stats = get_stats();

// Include header
require_once __DIR__ . '/includes/header.php';
?>



<!-- =====================================================================
     EDUCATION SECTION
     ===================================================================== -->
<section class="education-section section" id="education">
    <div class="container">
        <div class="section-header">
            <span class="section-label animate-label">Education</span>
            <h2 class="section-title animate-heading">Academic <span class="accent">Background</span></h2>
            <p class="section-description animate-description">
                Educational foundation that shaped my technical expertise and problem-solving approach.
            </p>
        </div>

        <div class="education-timeline">
            <?php foreach ($educations as $education): ?>
                <?php echo render_education($education); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<!-- =====================================================================
     SKILLS SECTION
     ===================================================================== -->
<section class="skills-section section" id="skills">
    <div class="container">
        <div class="section-header">
            <span class="section-label animate-label">Expertise</span>
            <h2 class="section-title animate-heading">Skills & <span class="accent">Tools</span></h2>
            <p class="section-description animate-description">
                The technologies and tools I use to bring ideas to life.
            </p>
        </div>

        <div class="skills-container">
            <!-- Core Skills -->
            <div class="skills-column">
                <h3><i class="fas fa-star"></i> Core Skills</h3>
                <?php foreach ($core_skills as $skill): ?>
                    <?php echo render_skill($skill); ?>
                <?php endforeach; ?>
            </div>

            <!-- Tools & Technologies -->
            <div class="skills-column">
                <h3><i class="fas fa-tools"></i> Tools & Technologies</h3>
                <div class="tools-grid">
                    <?php foreach ($tools as $tool): ?>
                        <div class="tool-item animate-card">
                            <i class="<?php echo e($tool['icon']); ?>"></i>
                            <span>
                                <?php echo e($tool['name']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     EXPERIENCE SECTION
     ===================================================================== -->
<section class="experience-section section" id="experience">
    <div class="container">
        <div class="section-header">
            <span class="section-label animate-label">Experience</span>
            <h2 class="section-title animate-heading">Professional <span class="accent">Experience</span></h2>
            <p class="section-description animate-description">
                A journey through my career, showcasing growth, leadership, and technical expertise.
            </p>
        </div>

        <div class="experience-timeline">
            <?php foreach ($experiences as $experience): ?>
                <?php echo render_experience($experience); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- =====================================================================
     RESUME DOWNLOAD SECTION
     ===================================================================== -->
<section class="resume-section section">
    <div class="container">
        <div class="resume-card glass-card">
            <div class="resume-content">
                <div class="resume-icon">
                    <i class="fas fa-file-download"></i>
                </div>
                <div class="resume-text">
                    <h3>Download My Resume</h3>
                    <p>Get a detailed overview of my skills, experience, and qualifications in PDF format.</p>
                </div>
                <a href="assets/files/Rabeet-Ahmed-Resume.pdf" download class="btn btn-primary btn-large">
                    <i class="fas fa-download"></i>
                    Download Resume
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     TESTIMONIALS / SOCIAL PROOF SECTION
     ===================================================================== -->
<section class="testimonials-section section" id="testimonials">
    <div class="container">
        <div class="section-header">
            <span class="section-label animate-label">Testimonials</span>
            <h2 class="section-title animate-heading">What Clients <span class="accent">Say</span></h2>
            <p class="section-description animate-description">
                Don't just take my word for it – hear from the people I've worked with.
            </p>
        </div>

        <div class="testimonials-slider-wrapper">
            <div class="testimonials-slider" id="testimonialsSlider">
                <?php foreach ($testimonials as $testimonial): ?>
                    <div class="testimonial-slide">
                        <?php echo render_testimonial($testimonial); ?>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Slider Navigation -->
            <div class="slider-controls">
                <button class="slider-btn slider-btn-prev" id="testimonialsPrev" aria-label="Previous testimonial">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slider-btn slider-btn-next" id="testimonialsNext" aria-label="Next testimonial">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <!-- Slider Dots (dynamically generated) -->
            <div class="slider-dots" id="testimonialsDots">
                <!-- Dots will be generated by JavaScript -->
            </div>
        </div>

        <!-- Stats Bar -->
        <div class="stats-bar">
            <?php foreach ($stats as $stat): ?>
                <div class="stats-item">
                    <div class="stats-value">
                        <?php echo e($stat['value']); ?>
                    </div>
                    <div class="stats-label">
                        <?php echo e($stat['label']); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
// Include footer
require_once __DIR__ . '/includes/footer.php';
?>