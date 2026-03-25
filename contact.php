<?php
/**
 * Contact Page
 * Contact form and information
 */

// Include configuration and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Fetch services for contact form
$services = get_services();

// Include header
require_once __DIR__ . '/includes/header.php';
?>

<!-- =====================================================================
     CONTACT SECTION
     ===================================================================== -->
<section class="contact-page-section section" id="contact">
    <div class="container">
        <div class="section-header">
            <span class="section-label animate-label">Contact</span>
            <h2 class="section-title animate-heading">Let's Work <span class="accent">Together</span></h2>
            <p class="section-description animate-description">
                Have a project in mind? Let's discuss how I can help bring your ideas to life.
            </p>
        </div>

        <div class="contact-content">
            <!-- Contact Information -->
            <div class="contact-info glass-card">
                <h3>Get in Touch</h3>
                <p>I'm currently available for freelance projects and collaborations. Feel free to reach out!</p>

                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Email</h4>
                            <a href="mailto:<?php echo e($site_config['email']); ?>">
                                <?php echo e($site_config['email']); ?>
                            </a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Phone</h4>
                            <a href="tel:<?php echo e($site_config['phone']); ?>">
                                <?php echo e($site_config['phone']); ?>
                            </a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Location</h4>
                            <p>
                                <?php echo e($site_config['location']); ?>
                            </p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Response Time</h4>
                            <p>
                                <?php echo e($site_config['response_time']); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="contact-social">
                    <h4>Connect With Me</h4>
                    <div class="social-links">
                        <a href="<?php echo e($social_links['linkedin']); ?>" target="_blank" rel="noopener"
                            class="social-link">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="<?php echo e($social_links['github']); ?>" target="_blank" rel="noopener"
                            class="social-link">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="<?php echo e($social_links['twitter']); ?>" target="_blank" rel="noopener"
                            class="social-link">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="<?php echo e($social_links['dribbble']); ?>" target="_blank" rel="noopener"
                            class="social-link">
                            <i class="fab fa-dribbble"></i>
                        </a>
                        <a href="<?php echo e($social_links['behance']); ?>" target="_blank" rel="noopener"
                            class="social-link">
                            <i class="fab fa-behance"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-container glass-card">
                <h3>Send Me a Message</h3>
                <form class="simple-contact-form" id="contactForm" method="POST" action="includes/contact-handler.php">
                    <div class="form-group">
                        <label for="name">Full Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" required placeholder="John Doe">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="john@example.com">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="+1 (555) 123-4567">
                    </div>

                    <div class="form-group">
                        <label for="service">Service Interested In</label>
                        <select id="service" name="service" class="form-select">
                            <option value="">Select a service</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?php echo e($service['title']); ?>">
                                    <?php echo e($service['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Message <span class="required">*</span></label>
                        <textarea id="message" name="message" rows="6" required
                            placeholder="Tell me about your project..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-large">
                        <i class="fas fa-paper-plane"></i>
                        Send Message
                    </button>
                </form>

                <!-- Success/Error Messages -->
                <div class="form-message success" id="successMessage" style="display: none;">
                    <i class="fas fa-check-circle"></i>
                    <p>Thank you! Your message has been sent successfully. I'll get back to you soon.</p>
                </div>
                <div class="form-message error" id="errorMessage" style="display: none;">
                    <i class="fas fa-exclamation-circle"></i>
                    <p>Sorry, there was an error sending your message. Please try again or email me directly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Handler Script -->
<script>
    document.getElementById('contactForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const successMsg = document.getElementById('successMessage');
        const errorMsg = document.getElementById('errorMessage');

        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

        // Hide previous messages
        successMsg.style.display = 'none';
        errorMsg.style.display = 'none';

        // Send form data
        fetch('includes/contact-handler.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    successMsg.style.display = 'block';
                    form.reset();
                } else {
                    errorMsg.style.display = 'block';
                }
            })
            .catch(error => {
                errorMsg.style.display = 'block';
            })
            .finally(() => {
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
            });
    });
</script>

<?php
// Include footer
require_once __DIR__ . '/includes/footer.php';
?>