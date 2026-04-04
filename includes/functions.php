<?php
/**
 * Helper Functions
 * Reusable functions for rendering components
 *
 * @package RabeetPortfolio
 */

// Load lightweight frontend DB connection
require_once __DIR__ . '/db.php';

/**
 * Sanitize output for HTML display
 */
if (!function_exists('e')) {
    function e($string)
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Get FontAwesome icon class for a social platform
 */
function get_social_icon(string $platform): string
{
    $platform = strtolower(trim($platform));
    return match ($platform) {
        'linkedin'  => 'fab fa-linkedin-in',
        'github'    => 'fab fa-github',
        'twitter'   => 'fab fa-x-twitter',
        'dribbble'  => 'fab fa-dribbble',
        'behance'   => 'fab fa-behance',
        'instagram' => 'fab fa-instagram',
        'facebook'  => 'fab fa-facebook-f',
        'youtube'   => 'fab fa-youtube',
        'whatsapp'  => 'fab fa-whatsapp',
        'telegram'  => 'fab fa-telegram-plane',
        default     => 'fas fa-link'
    };
}

/**
 * Get asset URL with cache busting
 * Uses SITE_BASE for env-agnostic paths
 */
function asset($path)
{
    $file_path = SITE_ROOT . '/assets/' . ltrim($path, '/');
    $version   = file_exists($file_path) ? filemtime($file_path) : time();
    return SITE_BASE . '/assets/' . ltrim($path, '/') . '?v=' . $version;
}

/**
 * Convert a stored image path → correct URL for current environment
 */
function site_img(string $path): string
{
    if (!$path) return '';
    if (str_starts_with($path, 'http')) return $path;
    // Strip any stale /rabeet/ prefix
    $path = preg_replace('#^/rabeet/#i', '', ltrim($path, '/'));
    return SITE_BASE . '/' . ltrim($path, '/');
}

/**
 * Render a service card
 */
function render_service_card($service)
{
    $icon = e($service['icon']);
    $title = e($service['title']);
    $description = e($service['description']);

    return <<<HTML
    <div class="service-card glass-card animate-card">
        <div class="service-icon">
            <i class="{$icon}"></i>
        </div>
        <h3 class="service-title">{$title}</h3>
        <p class="service-description">{$description}</p>
    </div>
    HTML;
}

/**
 * Render a project card
 */
function render_project_card($project)
{
    $raw_img     = $project['image'] ?? $project['thumbnail'] ?? '';
    $image       = site_img($raw_img);
    $title       = e($project['title']);
    $description = e($project['description']);
    $tech_stack  = $project['tech_stack'] ?? [];
    $category    = e($project['category'] ?? '');
    $subcategory = e($project['subcategory'] ?? '');
    $project_id  = e($project['id'] ?? ('project-' . uniqid()));
    $link        = SITE_BASE . '/project.php?id=' . urlencode($project_id);

    $tech_html = '';
    foreach ($tech_stack as $tech) {
        $tech_html .= '<span class="tech-tag">' . e($tech) . '</span>';
    }

    $img_html = $image
        ? '<img src="' . $image . '" alt="' . $title . ' project screenshot" loading="lazy" decoding="async" width="600" height="400">'
        : '<div class="project-img-placeholder"><i class="fas fa-image"></i></div>';

    return <<<HTML
    <div class="project-card glass-card animate-card" data-category="{$category}" data-subcategory="{$subcategory}">
        <div class="project-image">
            {$img_html}
            <div class="project-overlay">
                <a href="{$link}" class="btn btn-small">View Project</a>
            </div>
        </div>
        <div class="project-content">
            <h3 class="project-title">{$title}</h3>
            <p class="project-description">{$description}</p>
            <div class="project-tech">{$tech_html}</div>
        </div>
    </div>
    HTML;
}

/**
 * Render a blog card (used on home slider and blog.php grid)
 */
function render_blog_card($post)
{
    $slug      = e($post['slug']);
    $title     = e($post['title']);
    $excerpt   = e(strip_tags($post['excerpt']));
    $category  = e($post['category'] ?? 'General');
    $cover     = $post['cover_image'] ?? '';
    $read_time = (int)($post['read_time'] ?? 5);
    $date      = isset($post['created_at']) ? date('M j, Y', strtotime($post['created_at'])) : '';
    $dt        = isset($post['created_at']) ? date('Y-m-d', strtotime($post['created_at'])) : '';
    $link      = SITE_BASE . '/blog-post.php?id=' . urlencode($post['slug']);

    $final_cover = site_img($cover);
    $cover_html  = $final_cover
        ? '<img src="' . htmlspecialchars($final_cover) . '" alt="' . $title . '" loading="lazy" decoding="async">'
        : '<div class="blog-card-cover-placeholder"><i class="fas fa-newspaper"></i></div>';

    return <<<HTML
    <article class="blog-card glass-card animate-card">
        <a href="{$link}" class="blog-card-cover-link" aria-label="{$title}" tabindex="-1">
            <div class="blog-card-cover">{$cover_html}</div>
        </a>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <a href="blog.php?cat={$category}" class="blog-card-category">{$category}</a>
                <span class="blog-card-read-time"><i class="fas fa-clock"></i> {$read_time} min</span>
            </div>
            <h3 class="blog-card-title">
                <a href="{$link}">{$title}</a>
            </h3>
            <p class="blog-card-excerpt">{$excerpt}</p>
            <div class="blog-card-footer">
                <time class="blog-card-date" datetime="{$dt}">{$date}</time>
                <a href="{$link}" class="blog-card-read-more" aria-label="Read {$title}">
                    Read More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </article>
    HTML;
}


/**
 * Render a testimonial card
 */
function render_testimonial($testimonial)
{
    $quote   = e($testimonial['quote']);
    $name    = e($testimonial['name']);
    $role    = e($testimonial['role']);
    $company = e($testimonial['company'] ?? '');
    $rating  = max(1, min(5, (int)($testimonial['rating'] ?? 5)));
    // avatar can be a DB path (assets/images/avatars/...) or legacy full path
    $avatar  = !empty($testimonial['avatar'])
        ? e($testimonial['avatar'])
        : (!empty($testimonial['image']) ? e($testimonial['image']) : 'assets/images/my-avatar.webp');

    // Star rating HTML
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        $stars .= $i <= $rating
            ? '<i class="fas fa-star" style="color:#ffb703;font-size:12px"></i>'
            : '<i class="far fa-star" style="color:#ffb70350;font-size:12px"></i>';
    }

    $role_line = $role . ($company ? ' @ ' . $company : '');

    return <<<HTML
    <div class="testimonial-card glass-card animate-card">
        <div class="testimonial-content">
            <svg class="quote-icon" viewBox="0 0 24 24" fill="currentColor">
                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
            </svg>
            <div class="testimonial-stars" style="margin-bottom:10px">{$stars}</div>
            <p class="testimonial-quote">{$quote}</p>
        </div>
        <div class="testimonial-author">
            <img src="{$avatar}" alt="{$name}" class="author-image" loading="lazy">
            <div class="author-info">
                <h4 class="author-name">{$name}</h4>
                <p class="author-role">{$role_line}</p>
            </div>
        </div>
    </div>
    HTML;
}

/**
 * Render a skill item
 */
function render_skill($skill)
{
    $name = e($skill['name']);
    $level = intval($skill['level']);

    return <<<HTML
    <div class="skill-item animate-card">
        <div class="skill-header">
            <span class="skill-name">{$name}</span>
            <span class="skill-level">{$level}%</span>
        </div>
        <div class="skill-bar">
            <div class="skill-progress" style="width: {$level}%"></div>
        </div>
    </div>
    HTML;
}

/**
 * Render a workflow step
 */
function render_workflow_step($step, $index)
{
    $title = e($step['title']);
    $description = e($step['description']);
    $number = str_pad($index + 1, 2, '0', STR_PAD_LEFT);

    return <<<HTML
    <div class="workflow-step animate-card">
        <div class="step-number">{$number}</div>
        <div class="step-content">
            <h3 class="step-title">{$title}</h3>
            <p class="step-description">{$description}</p>
        </div>
    </div>
    HTML;
}

/**
 * Render case study card
 */
function render_case_study($study)
{
    $image = e($study['image']);
    $title = e($study['title']);
    $subtitle = e($study['subtitle']);
    $description = e($study['description']);
    $results = $study['results'];
    $link = e($study['link']);

    $results_html = '';
    foreach ($results as $result) {
        $results_html .= '<div class="result-item"><span class="result-value">' . e($result['value']) . '</span><span class="result-label">' . e($result['label']) . '</span></div>';
    }

    return <<<HTML
    <div class="case-study-card glass-card animate-card">
        <div class="case-study-image">
            <img src="{$image}" alt="{$title}" loading="lazy">
        </div>
        <div class="case-study-content">
            <span class="case-study-subtitle">{$subtitle}</span>
            <h3 class="case-study-title">{$title}</h3>
            <p class="case-study-description">{$description}</p>
            <div class="case-study-results">{$results_html}</div>
            <a href="{$link}" class="btn btn-outline">Read Full Case Study</a>
        </div>
    </div>
    HTML;
}

/**
 * Render experience item
 */
function render_experience($experience)
{
    $logo = e($experience['logo']);
    $company = e($experience['company']);
    $employment_type = e($experience['employment_type']);
    $duration = e($experience['duration']);
    $location = e($experience['location']);
    $roles = $experience['roles'];
    $skills = $experience['skills'] ?? [];

    $roles_html = '';
    $role_count = count($roles);
    $role_index = 0;
    foreach ($roles as $index => $role) {
        $role_title = e($role['title']);
        $role_dates = e($role['dates']);
        $role_duration = isset($role['duration']) ? '<span class="role-duration">' . e($role['duration']) . '</span>' : '';
        $work_arrangement = isset($role['work_arrangement']) ? '<span class="work-arrangement">' . e($role['work_arrangement']) . '</span>' : '';
        $description = e($role['description']);
        $highlights = isset($role['highlights']) ? $role['highlights'] : [];
        $highlights_title = isset($role['highlights_title']) ? e($role['highlights_title']) : '';
        $unique_id = 'role-desc-' . uniqid();

        // Build highlights HTML
        $highlights_html = '';
        if (!empty($highlights)) {
            $highlights_list = '';
            foreach ($highlights as $highlight) {
                $highlights_list .= '<li class="role-highlight-item"><i class="fas fa-check-circle"></i><span>' . e($highlight) . '</span></li>';
            }
            $highlights_html = '<div class="role-highlights"><h5 class="role-highlights-title">' . $highlights_title . '</h5><ul class="role-highlights-list">' . $highlights_list . '</ul></div>';
        }

        // Check if content is long enough to truncate (more than 200 characters for description only)
        $is_long = strlen($description) > 200 || !empty($highlights);
        $truncated = strlen($description) > 200 ? substr($description, 0, 200) . '...' : $description;

        $see_more_btn = '';
        if ($is_long) {
            $see_more_btn = '<button class="see-more-btn" data-target="' . $unique_id . '" aria-label="Toggle description">...see more</button>';
        }

        $roles_html .= <<<HTML
        <div class="experience-role">
            <div class="timeline-dot"></div>
            <div class="role-content">
                <div class="role-header">
                    <h4 class="role-title">{$role_title}</h4>
                    <div class="role-meta">
                        <span class="role-dates">{$role_dates}</span>
                        {$role_duration}
                        {$work_arrangement}
                    </div>
                </div>
                <div class="role-description-wrapper">
                    <div class="role-description" id="{$unique_id}">
                        <p class="role-description-text">
                            <span class="role-description-text-inner">{$truncated}</span>
                            {$see_more_btn}
                        </p>
                        <div class="role-description-expanded" style="display: none;">
                            <p>{$description}</p>
                            {$highlights_html}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        HTML;

        // Add promotion indicator between roles (except after the last one)
        if ($index < $role_count - 1) {
            $roles_html .= <<<HTML
        <div class="promotion-indicator">
            <div class="promotion-line-left"></div>
            <div class="promotion-badge">
                <i class="fas fa-arrow-up"></i>
                <span>Promoted</span>
            </div>
            <div class="promotion-line-right"></div>
        </div>
        HTML;
        }
    }

    $skills_html = '';
    if (!empty($skills)) {
        $skills_html = '<div class="experience-skills"><i class="fas fa-tags"></i>';
        foreach ($skills as $index => $skill) {
            $skills_html .= '<span class="skill-tag">' . e($skill) . '</span>';
            if ($index < count($skills) - 1) {
                $skills_html .= ', ';
            }
        }
        if (count($skills) > 2) {
            $remaining = count($skills) - 2;
            $skills_html = '<div class="experience-skills"><i class="fas fa-tags"></i>';
            $skills_html .= '<span class="skill-tag">' . e($skills[0]) . '</span>, ';
            $skills_html .= '<span class="skill-tag">' . e($skills[1]) . '</span>';
            $skills_html .= ' <span class="skill-more">and +' . $remaining . ' more</span>';
        }
        $skills_html .= '</div>';
    }

    return <<<HTML
    <div class="experience-item glass-card animate-card">
        <div class="experience-header">
            <div class="company-logo">
                <img src="{$logo}" alt="{$company}" loading="lazy">
            </div>
            <div class="company-info">
                <h3 class="company-name">{$company}</h3>
                <div class="company-meta">
                    <span class="employment-type">{$employment_type}</span>
                    <span class="meta-separator">·</span>
                    <span class="experience-duration">{$duration}</span>
                    <span class="meta-separator">·</span>
                    <span class="experience-location">{$location}</span>
                </div>
            </div>
        </div>
        <div class="experience-roles">
            <div class="timeline-container">
                {$roles_html}
            </div>
        </div>
        {$skills_html}
    </div>
    HTML;
}

/**
 * Render education item
 */
function render_education($education)
{
    $institution = e($education['institution']);
    $degree = e($education['degree']);
    $field = isset($education['field']) ? e($education['field']) : '';
    $dates = e($education['dates']);
    $duration = isset($education['duration']) ? '<span class="education-duration">' . e($education['duration']) . '</span>' : '';
    $location = isset($education['location']) ? e($education['location']) : '';
    $description = isset($education['description']) ? e($education['description']) : '';
    $grade = isset($education['grade']) ? e($education['grade']) : '';

    $field_html = $field ? '<span class="meta-separator">·</span><span class="field-name">' . e($field) . '</span>' : '';
    $location_html = $location ? '<span class="meta-separator">·</span><span class="education-location">' . e($location) . '</span>' : '';
    $grade_html = $grade ? '<div class="education-grade">Grade: <strong>' . e($grade) . '</strong></div>' : '';
    $description_html = $description ? '<p class="education-description">' . e($description) . '</p>' : '';

    return <<<HTML
    <div class="education-item glass-card animate-card">
        <div class="education-header">
            <div class="education-info">
                <h3 class="institution-name">{$institution}</h3>
                <div class="education-meta">
                    <span class="degree-name">{$degree}</span>
                    {$field_html}
                    <span class="meta-separator">·</span>
                    <span class="education-dates">{$dates}</span>
                    {$duration}
                    {$location_html}
                </div>
                {$grade_html}
            </div>
        </div>
        {$description_html}
    </div>
    HTML;
}

/**
 * Render contact modal
 * Multi-step contact form modal
 */
function render_contact_modal($services = [])
{
    if (empty($services)) {
        return '';
    }

    $services_html = '';
    foreach ($services as $index => $service) {
        $icon = e($service['icon']);
        $title = e($service['title']);
        $description = e($service['description']);

        $services_html .= <<<HTML
                    <label class="service-option">
                        <input type="checkbox" name="services[]" value="{$title}" class="service-checkbox">
                        <div class="service-card-option">
                            <div class="service-icon">
                                <i class="{$icon}"></i>
                            </div>
                            <div class="service-content">
                                <h4 class="service-title">{$title}</h4>
                                <p class="service-description">{$description}</p>
                            </div>
                            <div class="service-check">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                    </label>
        HTML;
    }

    return <<<HTML
<!-- =====================================================================
     CONTACT MODAL (Multi-Step Form)
     ===================================================================== -->
<div class="contact-modal" id="contactModal">
    <div class="modal-overlay"></div>
    <div class="modal-container">
        <button class="modal-close" aria-label="Close modal">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="modal-header">
            <h2 class="modal-title">Let's Work Together</h2>
            <p class="modal-subtitle">Tell me about your project and I'll get back to you soon</p>
        </div>
        
        <form class="contact-form" id="contactForm" novalidate>
            <!-- Progress Indicator -->
            <div class="form-progress">
                <div class="progress-steps-pill">
                    <div class="progress-pill active" data-step="1">
                        <span class="pill-number">1</span>
                        <span class="pill-label">Services</span>
                    </div>
                    <div class="progress-pill" data-step="2">
                        <span class="pill-number">2</span>
                        <span class="pill-label">Contact</span>
                    </div>
                    <div class="progress-pill" data-step="3">
                        <span class="pill-number">3</span>
                        <span class="pill-label">Project</span>
                    </div>
                    <div class="progress-pill" data-step="4">
                        <span class="pill-number">4</span>
                        <span class="pill-label">Review</span>
                    </div>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 25%"></div>
                </div>
            </div>
            
            <!-- Step 1: Services Selection -->
            <div class="form-step active" data-step="1">
                <h3 class="step-title">What services do you need?</h3>
                <p class="step-description">Select one or more services that match your project needs</p>
                
                <div class="services-selection">
                    {$services_html}
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Next Step</button>
                </div>
            </div>
            
            <!-- Step 2: Contact Information -->
            <div class="form-step" data-step="2">
                <h3 class="step-title">Your Contact Information</h3>
                <p class="step-description">How can I reach you?</p>
                
                <div class="form-group">
                    <label for="fullName">Full Name <span class="required">*</span></label>
                    <input type="text" id="fullName" name="fullName" required placeholder="John Doe">
                    <span class="error-message"></span>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required placeholder="john@example.com">
                    <span class="error-message"></span>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="+1 (555) 123-4567">
                    <span class="error-message"></span>
                </div>
                
                <div class="form-group">
                    <label for="company">Company/Organization</label>
                    <input type="text" id="company" name="company" placeholder="Your Company Name">
                    <span class="error-message"></span>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Next Step</button>
                </div>
            </div>
            
            <!-- Step 3: Project Details -->
            <div class="form-step" data-step="3">
                <h3 class="step-title">Project Details</h3>
                <p class="step-description">Tell me more about your project</p>
                
                <div class="form-group">
                    <label for="budget">Project Budget</label>
                    <select id="budget" name="budget" class="form-select">
                        <option value="">Select a range</option>
                        <option value="under-5k">Under $5,000</option>
                        <option value="5k-10k">$5,000 - $10,000</option>
                        <option value="10k-25k">$10,000 - $25,000</option>
                        <option value="25k-50k">$25,000 - $50,000</option>
                        <option value="50k-plus">$50,000+</option>
                        <option value="discuss">Let's discuss</option>
                    </select>
                    <span class="error-message"></span>
                </div>
                
                <div class="form-group">
                    <label for="timeline">Project Timeline</label>
                    <select id="timeline" name="timeline" class="form-select">
                        <option value="">Select timeline</option>
                        <option value="asap">ASAP</option>
                        <option value="1-month">Within 1 month</option>
                        <option value="2-3-months">2-3 months</option>
                        <option value="3-6-months">3-6 months</option>
                        <option value="flexible">Flexible</option>
                    </select>
                    <span class="error-message"></span>
                </div>
                
                <div class="form-group">
                    <label for="projectDescription">Project Description <span class="required">*</span></label>
                    <textarea id="projectDescription" name="projectDescription" rows="5" required placeholder="Tell me about your project goals, requirements, and any specific features you need..."></textarea>
                    <span class="error-message"></span>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Next Step</button>
                </div>
            </div>
            
            <!-- Step 4: Review & Submit -->
            <div class="form-step" data-step="4">
                <h3 class="step-title">Review Your Information</h3>
                <p class="step-description">Please review your details before submitting</p>
                
                <div class="review-summary" id="reviewSummary">
                    <!-- Dynamically populated -->
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="submit-text">Send Message</span>
                        <span class="submit-loading" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i> Sending...
                        </span>
                    </button>
                </div>
            </div>
        </form>
        
        <!-- Success Message -->
        <div class="form-success" style="display: none;">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>Thank You!</h3>
            <p>Your message has been sent successfully. I'll get back to you within 24 hours.</p>
            <button type="button" class="btn btn-primary" onclick="closeModal()">Close</button>
        </div>
    </div>
</div>
HTML;
}

/**
 * ============================================================================
 * DATA FETCHING FUNCTIONS (PHP Config Files)
 * ============================================================================
 */

/**
 * Fetch all services
 */
function get_services()
{
    static $services = null;
    if ($services === null) {
        $services = require __DIR__ . '/data/services.php';
    }
    return $services;
}

/**
 * Fetch workflow steps
 */
function get_workflow_steps()
{
    static $workflow_steps = null;
    if ($workflow_steps === null) {
        $workflow_steps = require __DIR__ . '/data/workflow.php';
    }
    return $workflow_steps;
}

/**
 * Fetch projects (kept static - not in config)
 */
function get_projects()
{
    // Projects remain hardcoded as they have custom pages
    return [];
}

/**
 * Fetch case studies (kept static - not in config)
 */
function get_case_studies()
{
    // Case studies remain hardcoded as they have custom layouts
    return [];
}

/**
 * Fetch skills by category
 */
function get_skills($category = 'core')
{
    static $skills_data = null;
    if ($skills_data === null) {
        $skills_data = require __DIR__ . '/data/skills.php';
    }

    if ($category === 'core') {
        return $skills_data['core_skills'] ?? [];
    }

    return [];
}

/**
 * Fetch tools
 */
function get_tools()
{
    static $skills_data = null;
    if ($skills_data === null) {
        $skills_data = require __DIR__ . '/data/skills.php';
    }
    return $skills_data['tools'] ?? [];
}

/**
 * Fetch testimonials — from DB reviews table if available, otherwise static file.
 *
 * DB columns: id, quote, name, role, company, avatar, rating, published, display_order
 * render_testimonial() expects: quote, name, role, company, avatar, rating
 */
function get_testimonials(): array
{
    static $testimonials = null;
    if ($testimonials !== null) return $testimonials;

    // ── Try the reviews table ────────────────────────────────────────────
    $db = get_frontend_db();
    if ($db !== null) {
        try {
            $rows = $db
                ->query('SELECT * FROM reviews WHERE published = 1 ORDER BY display_order ASC, id ASC')
                ->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($rows)) {
                // Normalise DB rows → shape expected by render_testimonial()
                $testimonials = array_map(function (array $r): array {
                    // avatar may be stored as a relative web path (assets/images/...)
                    // site_img() makes it env-agnostic
                    $avatar = !empty($r['avatar'])
                        ? site_img($r['avatar'])
                        : SITE_BASE . '/assets/images/my-avatar.webp';

                    return [
                        'quote'   => $r['quote']   ?? '',
                        'name'    => $r['name']    ?? '',
                        'role'    => $r['role']    ?? '',
                        'company' => $r['company'] ?? '',
                        'avatar'  => $avatar,
                        'rating'  => (int)($r['rating'] ?? 5),
                    ];
                }, $rows);

                return $testimonials;
            }
        } catch (Throwable $e) {
            // DB query failed — fall through to static file
        }
    }

    // ── Static fallback ─────────────────────────────────────────────────
    $testimonials = require __DIR__ . '/data/testimonials.php';
    return $testimonials;
}

/**
 * Fetch experiences
 */
function get_experiences()
{
    static $experiences = null;
    if ($experiences === null) {
        $experiences_data = require __DIR__ . '/data/experience.php';

        // Process roles and skills from JSON if needed
        foreach ($experiences_data as &$exp) {
            // Roles and skills are already arrays in config
            if (!isset($exp['roles'])) {
                $exp['roles'] = [];
            }
            if (!isset($exp['skills'])) {
                $exp['skills'] = [];
            }
        }
        $experiences = $experiences_data;
    }
    return $experiences;
}

/**
 * Fetch education
 */
function get_educations()
{
    static $educations = null;
    if ($educations === null) {
        $educations = require __DIR__ . '/data/education.php';
    }
    return $educations;
}

/**
 * Fetch stats
 */
function get_stats()
{
    static $stats = null;
    if ($stats === null) {
        $stats = require __DIR__ . '/data/stats.php';
    }
    return $stats;
}


