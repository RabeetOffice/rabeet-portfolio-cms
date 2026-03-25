<?php
global $site_config, $social_links;
if (!isset($site_config) || !isset($social_links)) {
    require_once __DIR__ . '/config.php';
}
?>
</main>

<!-- Footer -->
<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-brand">
                <a href="index.php" class="footer-logo">
                    <span class="logo-text">Rabeet<span class="logo-accent">.</span></span>
                </a>
                <p class="footer-tagline">Building digital experiences that convert and scale.</p>
            </div>

            <div class="footer-links">
                <div class="footer-column">
                    <h4 class="footer-heading">Navigation</h4>
                    <ul class="footer-nav">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="experience.php">Experience</a></li>
                        <li><a href="portfolio.php">Portfolio</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4 class="footer-heading">Connect</h4>
                    <div class="social-links">
                        <a href="<?php echo e($social_links['linkedin']); ?>" target="_blank" rel="noopener"
                            aria-label="LinkedIn" class="social-link">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="<?php echo e($social_links['github']); ?>" target="_blank" rel="noopener"
                            aria-label="GitHub" class="social-link">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="<?php echo e($social_links['twitter']); ?>" target="_blank" rel="noopener"
                            aria-label="Twitter" class="social-link">
                            <i class="fab fa-x-twitter"></i>
                        </a>
                        <a href="<?php echo e($social_links['dribbble']); ?>" target="_blank" rel="noopener"
                            aria-label="Dribbble" class="social-link">
                            <i class="fab fa-dribbble"></i>
                        </a>
                        <a href="<?php echo e($social_links['behance']); ?>" target="_blank" rel="noopener"
                            aria-label="Behance" class="social-link">
                            <i class="fab fa-behance"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="copyright">
                &copy; <?php echo $site_config['year']; ?> <?php echo e($site_config['name']); ?>. All rights reserved.
            </p>
            <p class="footer-note">
                Designed & Developed with <span class="heart">♥</span> in <?php echo e($site_config['location']); ?>
            </p>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button class="back-to-top" aria-label="Back to top">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- Chatbot Widget -->
<div class="chatbot-widget" id="chatbotWidget">
    <!-- Chatbot Toggle Button -->
    <button class="chatbot-toggle" id="chatbotToggle" aria-label="Open chat">
        <i class="fas fa-comments"></i>
        <span class="chatbot-notification" id="chatbotNotification" style="display: none;">1</span>
    </button>

    <!-- Chatbot Container -->
    <div class="chatbot-container" id="chatbotContainer">
        <!-- Chatbot Header -->
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar">
                    <img src="assets/images/my-avatar.webp" alt="<?php echo e($site_config['name']); ?>">
                </div>
                <div class="chatbot-header-text">
                    <h3 class="chatbot-name"><?php echo e($site_config['name']); ?></h3>
                    <div class="chatbot-status">
                        <span
                            class="availability-badge availability-<?php echo e($site_config['availability_status']); ?>">
                            <span class="status-dot"></span>
                            <span class="status-text">
                                <?php
                                $status_text = [
                                    'available' => 'Available',
                                    'busy' => 'Busy',
                                    'away' => 'Away',
                                    'offline' => 'Offline'
                                ];
                                echo $status_text[$site_config['availability_status']] ?? 'Available';
                                ?>
                            </span>
                        </span>
                        <span class="response-time"><?php echo e($site_config['response_time']); ?></span>
                    </div>
                </div>
            </div>
            <button class="chatbot-close" id="chatbotClose" aria-label="Close chat">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Chatbot Messages -->
        <div class="chatbot-messages" id="chatbotMessages">
            <div class="chatbot-message chatbot-message-bot">
                <div class="message-avatar">
                    <img src="assets/images/my-avatar.webp" alt="Rabeet">
                </div>
                <div class="message-content">
                    <p>Hi! I'm <?php echo e($site_config['name']); ?>. How can I help you today?</p>
                    <span class="message-time">Just now</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="chatbot-quick-actions">
            <button class="quick-action-btn" data-action="portfolio">
                <i class="fas fa-briefcase"></i>
                <span>View Portfolio</span>
            </button>
            <button class="quick-action-btn" data-action="services">
                <i class="fas fa-code"></i>
                <span>Services</span>
            </button>
            <button class="quick-action-btn" data-action="contact">
                <i class="fas fa-envelope"></i>
                <span>Get Quote</span>
            </button>
        </div>

        <!-- Chatbot Input -->
        <div class="chatbot-input-container">
            <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Type your message..."
                autocomplete="off">
            <button class="chatbot-send" id="chatbotSend" aria-label="Send message">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<!-- Contact Modal -->
<?php
// Render contact modal if services are available
if (isset($services) && !empty($services)) {
    echo render_contact_modal($services);
}
?>

<!-- Scripts -->
<script src="<?php echo asset('js/main.js'); ?>"></script>
</body>

</html>