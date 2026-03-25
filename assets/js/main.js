/**
 * Rabeet Ahmed Portfolio - Main JavaScript
 * Handles interactions, animations, and dynamic features
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all modules
    initNavigation();
    initScrollEffects();
    initPortfolioFilter();
    initEntranceAnimations(); // Header and Hero animations (immediate)
    initAnimations(); // Scroll-triggered animations
    initBackToTop();
    initSkillBars();
    initSeeMore(); // Experience description expand/collapse
    initContactModal(); // Contact form modal
    initChatbot(); // Chatbot widget
    initProjectGallery(); // Project detail page gallery
    initTestimonialsSlider(); // Testimonials slider
});

/**
 * Navigation Module
 * Handles mobile menu toggle and smooth scrolling
 */
function initNavigation() {
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    const navLinks = document.querySelectorAll('.nav-link');
    const header = document.querySelector('.main-header');
    
    // Mobile menu toggle
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
            document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
        });
        
        // Close menu on link click
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navToggle.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
        
        // Close menu on outside click
        document.addEventListener('click', function(e) {
            if (!navMenu.contains(e.target) && !navToggle.contains(e.target)) {
                navToggle.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }
    
    // Smooth scroll for anchor links (excluding modal triggers)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        if (anchor.classList.contains('open-contact-modal')) return;
        
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const target = document.querySelector(targetId);
            if (target) {
                const headerHeight = header ? header.offsetHeight : 0;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Active nav link on scroll
    const sections = document.querySelectorAll('section[id]');
    
    function updateActiveNavLink() {
        const scrollPos = window.scrollY + 150;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');
            
            if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }
    
    window.addEventListener('scroll', throttle(updateActiveNavLink, 100));
}

/**
 * Scroll Effects Module
 * Handles header styling on scroll
 */
function initScrollEffects() {
    const header = document.querySelector('.main-header');
    
    function handleScroll() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }
    
    window.addEventListener('scroll', throttle(handleScroll, 50));
    handleScroll(); // Initial check
}

/**
 * Portfolio Filter Module
 * Handles project filtering by category
 */
function initPortfolioFilter() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projects = document.querySelectorAll('.project-card');
    
    if (!filterBtns.length || !projects.length) return;
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const category = this.dataset.filter;
            
            // Filter projects
            projects.forEach(project => {
                if (category === 'all' || project.dataset.category === category) {
                    project.style.display = 'block';
                    project.style.animation = 'fadeInUp 0.5s ease forwards';
                } else {
                    project.style.display = 'none';
                }
            });
        });
    });
}

/**
 * Entrance Animations Module
 * Animates header and hero section immediately on page load
 */
function initEntranceAnimations() {
    // Check for reduced motion preference
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        // Still show elements, just without animation
        document.querySelectorAll('.animate-header, .animate-hero-banner, .animate-hero-profile-image, .animate-hero-name, .animate-hero-title, .animate-hero-tagline, .animate-hero-ctas, .animate-hero-bio, .animate-hero-meta').forEach(el => {
            el.classList.add('animated');
        });
        return;
    }
    
    // Animate header immediately
    const header = document.querySelector('.animate-header');
    if (header) {
        setTimeout(() => {
            header.classList.add('animated');
        }, 50);
    }
    
    // Animate hero banner
    const heroBanner = document.querySelector('.animate-hero-banner');
    if (heroBanner) {
        setTimeout(() => {
            heroBanner.classList.add('animated');
        }, 100);
    }
    
    const heroName = document.querySelector('.animate-hero-name');
    if (heroName) {
        setTimeout(() => {
            heroName.classList.add('animated');
        }, 300);
    }
    
    // Animate hero profile image
    const heroProfileImage = document.querySelector('.animate-hero-profile-image');
    if (heroProfileImage) {
        setTimeout(() => {
            heroProfileImage.classList.add('animated');
        }, 200);
    }
    
    // Animate hero title
    const heroTitle = document.querySelector('.animate-hero-title');
    if (heroTitle) {
        setTimeout(() => {
            heroTitle.classList.add('animated');
        }, 400);
    }
    
    // Animate hero tagline
    const heroTagline = document.querySelector('.animate-hero-tagline');
    if (heroTagline) {
        setTimeout(() => {
            heroTagline.classList.add('animated');
        }, 500);
    }
    
    // Animate hero CTAs
    const heroCTAs = document.querySelector('.animate-hero-ctas');
    if (heroCTAs) {
        setTimeout(() => {
            heroCTAs.classList.add('animated');
        }, 600);
    }
    
    // Animate hero bio
    const heroBio = document.querySelector('.animate-hero-bio');
    if (heroBio) {
        setTimeout(() => {
            heroBio.classList.add('animated');
        }, 700);
    }
    
    // Animate hero meta
    const heroMeta = document.querySelector('.animate-hero-meta');
    if (heroMeta) {
        setTimeout(() => {
            heroMeta.classList.add('animated');
        }, 800);
    }
}

/**
 * Scroll Animations Module
 * Comprehensive animation system for headings, paragraphs, and cards
 */
function initAnimations() {
    // Check for reduced motion preference
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;
    
    // Observer options for better performance
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    // Create observer for all animated elements
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all animated elements (excluding hero entrance animations)
    const allAnimatedElements = document.querySelectorAll(
        '.animate-heading:not(.animate-hero-name), .animate-paragraph:not(.animate-hero-bio), .animate-card, .animate-label, .animate-description'
    );
    
    allAnimatedElements.forEach(el => {
        // Check if element is already in viewport
        const rect = el.getBoundingClientRect();
        const isInViewport = rect.top < window.innerHeight + 200 && rect.bottom > -200;
        
        if (isInViewport && !el.classList.contains('animated')) {
            // If already visible, animate immediately
            setTimeout(() => {
                el.classList.add('animated');
            }, 100);
        } else {
            // Otherwise, observe for scroll
            observer.observe(el);
        }
    });
}

/**
 * Back to Top Button
 */
function initBackToTop() {
    const backToTop = document.querySelector('.back-to-top');
    
    if (!backToTop) return;
    
    function toggleBackToTop() {
        if (window.scrollY > 500) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    }
    
    window.addEventListener('scroll', throttle(toggleBackToTop, 100));
    
    backToTop.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

/**
 * Skill Bars Animation
 * Animate skill progress bars when visible
 */
function initSkillBars() {
    const skillBars = document.querySelectorAll('.skill-progress');
    
    if (!skillBars.length) return;
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const width = entry.target.style.width;
                entry.target.style.width = '0';
                setTimeout(() => {
                    entry.target.style.width = width;
                }, 100);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    skillBars.forEach(bar => observer.observe(bar));
}

/**
 * See More / See Less Functionality
 * Handles expanding and collapsing long role descriptions
 */
function initSeeMore() {
    const seeMoreButtons = document.querySelectorAll('.see-more-btn');
    
    if (!seeMoreButtons.length) return;
    
    seeMoreButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const targetId = this.getAttribute('data-target');
            const descriptionElement = document.getElementById(targetId);
            
            if (!descriptionElement) return;
            
            const isExpanded = descriptionElement.classList.contains('expanded');
            const textParagraph = descriptionElement.querySelector('.role-description-text');
            const expandedContent = descriptionElement.querySelector('.role-description-expanded');
            const textSpan = textParagraph.querySelector('.role-description-text-inner');
            
            if (isExpanded) {
                // Collapse: hide expanded content, show truncated text
                if (expandedContent) {
                    expandedContent.style.display = 'none';
                }
                textParagraph.style.display = 'block';
                descriptionElement.classList.remove('expanded');
                this.innerHTML = '...see more';
            } else {
                // Expand: hide truncated text, show full content
                textParagraph.style.display = 'none';
                if (expandedContent) {
                    expandedContent.style.display = 'block';
                }
                descriptionElement.classList.add('expanded');
                this.innerHTML = ' see less';
            }
            
            // Smooth scroll to keep button in view if needed
            setTimeout(() => {
                const rect = this.getBoundingClientRect();
                if (rect.bottom > window.innerHeight) {
                    this.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }, 100);
        });
    });
}

/**
 * Utility: Throttle function
 * Limits how often a function can be called
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Utility: Debounce function
 * Delays function execution until after wait period
 */
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

/**
 * Future Enhancement: Form Handling
 * Ready for contact form implementation
 */
function initContactForm() {
    const form = document.querySelector('#contact-form');
    
    if (!form) return;
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        
        try {
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            // Future: Replace with actual form submission endpoint
            // const response = await fetch('/api/contact', {
            //     method: 'POST',
            //     body: formData
            // });
            
            // Simulate success for now
            await new Promise(resolve => setTimeout(resolve, 1000));
            
            showNotification('Message sent successfully!', 'success');
            form.reset();
        } catch (error) {
            showNotification('Something went wrong. Please try again.', 'error');
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}

/**
 * Utility: Show notification
 * For future form feedback
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.add('visible'), 100);
    
    setTimeout(() => {
        notification.classList.remove('visible');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

/**
 * Preloader (optional, for future use)
 */
function initPreloader() {
    const preloader = document.querySelector('.preloader');
    
    if (!preloader) return;
    
    window.addEventListener('load', function() {
        preloader.classList.add('hidden');
        setTimeout(() => preloader.remove(), 500);
    });
}

/**
 * Contact Modal (Multi-Step Form)
 * Handles modal opening/closing and form navigation
 */
function initContactModal() {
    const modal = document.getElementById('contactModal');
    const openButtons = document.querySelectorAll('.open-contact-modal');
    const closeButton = document.querySelector('.modal-close');
    const overlay = document.querySelector('.modal-overlay');
    const form = document.getElementById('contactForm');
    
    if (!modal) {
        console.warn('Contact modal not found in DOM');
        return;
    }
    
    // Open modal
    if (openButtons && openButtons.length > 0) {
        openButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                openModal();
            });
        });
    }
    
    // Close modal
    if (closeButton) {
        closeButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeModal();
        });
    }
    
    // Prevent modal container clicks from closing modal
    const modalContainer = modal.querySelector('.modal-container');
    if (modalContainer) {
        modalContainer.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
    
    if (overlay) {
        overlay.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeModal();
        });
    }
    
    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
            closeModal();
        }
    });
    
    // Form submission
    if (form) {
        form.addEventListener('submit', handleFormSubmit);
    }
    
    // Initialize form step
    if (modal) {
        updateProgress(1);
    }
}

// Global functions for form navigation (called from HTML)
window.openModal = function() {
    const modal = document.getElementById('contactModal');
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        // Prevent body scroll
        document.documentElement.style.overflow = 'hidden';
        resetForm();
    } else {
        console.warn('Contact modal element not found');
    }
};

window.closeModal = function() {
    const modal = document.getElementById('contactModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
        document.documentElement.style.overflow = '';
        setTimeout(() => {
            resetForm();
        }, 300);
    }
};

window.nextStep = function() {
    const currentStep = getCurrentStep();
    const nextStepNum = currentStep + 1;
    
    if (validateStep(currentStep)) {
        if (nextStepNum <= 4) {
            showStep(nextStepNum);
            updateProgress(nextStepNum);
            
            if (nextStepNum === 4) {
                buildReviewSummary();
            }
        }
    }
};

window.prevStep = function() {
    const currentStep = getCurrentStep();
    const prevStepNum = currentStep - 1;
    
    if (prevStepNum >= 1) {
        showStep(prevStepNum);
        updateProgress(prevStepNum);
    }
};

function getCurrentStep() {
    const activeStep = document.querySelector('.form-step.active');
    return activeStep ? parseInt(activeStep.dataset.step) : 1;
}

function showStep(stepNum) {
    // Hide all steps
    document.querySelectorAll('.form-step').forEach(step => {
        step.classList.remove('active');
    });
    
    // Show target step
    const targetStep = document.querySelector(`.form-step[data-step="${stepNum}"]`);
    if (targetStep) {
        targetStep.classList.add('active');
    }
}

function updateProgress(currentStep) {
    // Update progress pills (new design)
    const progressPills = document.querySelectorAll('.progress-pill');
    if (progressPills.length > 0) {
        progressPills.forEach((pill, index) => {
            const stepNum = index + 1;
            pill.classList.remove('active', 'completed');
            
            if (stepNum < currentStep) {
                pill.classList.add('completed');
            } else if (stepNum === currentStep) {
                pill.classList.add('active');
            }
        });
    } else {
        // Fallback for old design (progress-step)
        document.querySelectorAll('.progress-step').forEach((step, index) => {
            const stepNum = index + 1;
            step.classList.remove('active', 'completed');
            
            if (stepNum < currentStep) {
                step.classList.add('completed');
            } else if (stepNum === currentStep) {
                step.classList.add('active');
            }
        });
    }
    
    // Update progress bar
    const progressFill = document.querySelector('.progress-fill');
    if (progressFill) {
        const percentage = (currentStep / 4) * 100;
        progressFill.style.width = percentage + '%';
    }
}

function validateStep(stepNum) {
    let isValid = true;
    
    if (stepNum === 1) {
        // Validate services selection
        const services = document.querySelectorAll('input[name="services[]"]:checked');
        if (services.length === 0) {
            showError('Please select at least one service');
            isValid = false;
        } else {
            clearErrors();
        }
    } else if (stepNum === 2) {
        // Validate contact information
        const fullName = document.getElementById('fullName');
        const email = document.getElementById('email');
        
        clearErrors();
        
        if (!fullName.value.trim()) {
            showFieldError(fullName, 'Full name is required');
            isValid = false;
        }
        
        if (!email.value.trim()) {
            showFieldError(email, 'Email is required');
            isValid = false;
        } else if (!isValidEmail(email.value)) {
            showFieldError(email, 'Please enter a valid email address');
            isValid = false;
        }
    } else if (stepNum === 3) {
        // Validate project details
        const projectDescription = document.getElementById('projectDescription');
        
        clearErrors();
        
        if (!projectDescription.value.trim()) {
            showFieldError(projectDescription, 'Project description is required');
            isValid = false;
        }
    }
    
    return isValid;
}

function showFieldError(field, message) {
    const formGroup = field.closest('.form-group');
    const errorSpan = formGroup.querySelector('.error-message');
    
    formGroup.classList.add('error');
    if (errorSpan) {
        errorSpan.textContent = message;
    }
}

function clearErrors() {
    document.querySelectorAll('.form-group').forEach(group => {
        group.classList.remove('error');
        const errorSpan = group.querySelector('.error-message');
        if (errorSpan) {
            errorSpan.textContent = '';
        }
    });
}

function showError(message) {
    // Show general error (could be enhanced with a toast notification)
    console.error(message);
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function buildReviewSummary() {
    const summaryContainer = document.getElementById('reviewSummary');
    if (!summaryContainer) return;
    
    const formData = {
        services: Array.from(document.querySelectorAll('input[name="services[]"]:checked')).map(cb => cb.value),
        fullName: document.getElementById('fullName').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        company: document.getElementById('company').value,
        budget: document.getElementById('budget').value,
        timeline: document.getElementById('timeline').value,
        projectDescription: document.getElementById('projectDescription').value
    };
    
    const budgetLabels = {
        'under-5k': 'Under $5,000',
        '5k-10k': '$5,000 - $10,000',
        '10k-25k': '$10,000 - $25,000',
        '25k-50k': '$25,000 - $50,000',
        '50k-plus': '$50,000+',
        'discuss': "Let's discuss"
    };
    
    const timelineLabels = {
        'asap': 'ASAP',
        '1-month': 'Within 1 month',
        '2-3-months': '2-3 months',
        '3-6-months': '3-6 months',
        'flexible': 'Flexible'
    };
    
    summaryContainer.innerHTML = `
        <div class="review-item">
            <div class="review-label">Services</div>
            <div class="review-value">
                <div class="review-services">
                    ${formData.services.map(service => `<span class="review-service-tag">${escapeHtml(service)}</span>`).join('')}
                </div>
            </div>
        </div>
        <div class="review-item">
            <div class="review-label">Contact Information</div>
            <div class="review-value">
                <strong>${escapeHtml(formData.fullName)}</strong><br>
                ${escapeHtml(formData.email)}<br>
                ${formData.phone ? escapeHtml(formData.phone) : '<em>Not provided</em>'}<br>
                ${formData.company ? escapeHtml(formData.company) : '<em>Not provided</em>'}
            </div>
        </div>
        <div class="review-item">
            <div class="review-label">Project Details</div>
            <div class="review-value">
                <strong>Budget:</strong> ${formData.budget ? budgetLabels[formData.budget] || 'Not specified' : 'Not specified'}<br>
                <strong>Timeline:</strong> ${formData.timeline ? timelineLabels[formData.timeline] || 'Not specified' : 'Not specified'}<br>
                <strong>Description:</strong><br>
                ${escapeHtml(formData.projectDescription)}
            </div>
        </div>
    `;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

async function handleFormSubmit(e) {
    e.preventDefault();
    
    if (!validateStep(4)) {
        return;
    }
    
    const submitButton = e.target.querySelector('button[type="submit"]');
    const submitText = submitButton.querySelector('.submit-text');
    const submitLoading = submitButton.querySelector('.submit-loading');
    
    // Show loading state
    submitText.style.display = 'none';
    submitLoading.style.display = 'inline-flex';
    submitButton.disabled = true;
    
    // Collect form data
    const formData = new FormData(e.target);
    const data = {
        services: Array.from(document.querySelectorAll('input[name="services[]"]:checked')).map(cb => cb.value),
        fullName: document.getElementById('fullName').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        company: document.getElementById('company').value,
        budget: document.getElementById('budget').value,
        timeline: document.getElementById('timeline').value,
        projectDescription: document.getElementById('projectDescription').value
    };
    
    try {
        // TODO: Replace with actual API endpoint
        // const response = await fetch('/api/contact', {
        //     method: 'POST',
        //     headers: { 'Content-Type': 'application/json' },
        //     body: JSON.stringify(data)
        // });
        
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 1500));
        
        // Show success message
        showSuccessMessage();
        
    } catch (error) {
        console.error('Form submission error:', error);
        alert('Something went wrong. Please try again or contact me directly at hello@rabeetahmed.com');
        
        // Reset button state
        submitText.style.display = 'inline';
        submitLoading.style.display = 'none';
        submitButton.disabled = false;
    }
}

function showSuccessMessage() {
    const form = document.getElementById('contactForm');
    const successDiv = document.querySelector('.form-success');
    
    if (form && successDiv) {
        form.style.display = 'none';
        successDiv.style.display = 'block';
    }
}

function resetForm() {
    const form = document.getElementById('contactForm');
    const successDiv = document.querySelector('.form-success');
    
    if (form) {
        form.reset();
        form.style.display = 'block';
        clearErrors();
        showStep(1);
        updateProgress(1);
    }
    
    if (successDiv) {
        successDiv.style.display = 'none';
    }
    
    // Reset submit button
    const submitButton = form?.querySelector('button[type="submit"]');
    if (submitButton) {
        const submitText = submitButton.querySelector('.submit-text');
        const submitLoading = submitButton.querySelector('.submit-loading');
        if (submitText) submitText.style.display = 'inline';
        if (submitLoading) submitLoading.style.display = 'none';
        submitButton.disabled = false;
    }
}

/**
 * Chatbot Widget
 * Interactive chatbot with availability badge and quick actions
 */
function initChatbot() {
    const chatbotWidget = document.getElementById('chatbotWidget');
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotClose = document.getElementById('chatbotClose');
    const chatbotContainer = document.getElementById('chatbotContainer');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotSend = document.getElementById('chatbotSend');
    const quickActionBtns = document.querySelectorAll('.quick-action-btn');
    
    if (!chatbotWidget) return;
    
    // Toggle chatbot
    if (chatbotToggle) {
        chatbotToggle.addEventListener('click', function() {
            chatbotWidget.classList.add('active');
            chatbotInput.focus();
        });
    }
    
    if (chatbotClose) {
        chatbotClose.addEventListener('click', function() {
            chatbotWidget.classList.remove('active');
        });
    }
    
    // Close on overlay click (outside container)
    chatbotWidget.addEventListener('click', function(e) {
        if (e.target === chatbotWidget) {
            chatbotWidget.classList.remove('active');
        }
    });
    
    // Send message
    function sendMessage() {
        const message = chatbotInput.value.trim();
        if (!message) return;
        
        // Add user message
        addMessage(message, 'user');
        chatbotInput.value = '';
        
        // Simulate bot response (replace with actual API call)
        setTimeout(() => {
            const response = getBotResponse(message);
            addMessage(response, 'bot');
        }, 1000);
    }
    
    if (chatbotSend) {
        chatbotSend.addEventListener('click', sendMessage);
    }
    
    if (chatbotInput) {
        chatbotInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    }
    
    // Quick action buttons
    if (quickActionBtns && quickActionBtns.length > 0) {
        quickActionBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const action = this.dataset.action;
                if (action) {
                    handleQuickAction(action);
                }
            });
        });
    }
    
    // Add message to chat
    function addMessage(text, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chatbot-message chatbot-message-${type}`;
        
        const time = new Date().toLocaleTimeString('en-US', { 
            hour: 'numeric', 
            minute: '2-digit' 
        });
        
        if (type === 'bot') {
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <img src="assets/images/my-avatar.webp" alt="Rabeet">
                </div>
                <div class="message-content">
                    <p>${escapeHtml(text)}</p>
                    <span class="message-time">${time}</span>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <img src="assets/images/my-avatar.webp" alt="You">
                </div>
                <div class="message-content">
                    <p>${escapeHtml(text)}</p>
                    <span class="message-time">${time}</span>
                </div>
            `;
        }
        
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }
    
    // Get bot response (simple rule-based, can be replaced with API)
    function getBotResponse(message) {
        const lowerMessage = message.toLowerCase();
        
        // Portfolio related
        if (lowerMessage.includes('portfolio') || lowerMessage.includes('project') || lowerMessage.includes('work')) {
            return "Great! I'd love to show you my portfolio. You can scroll to the Portfolio section or click the 'View Portfolio' button below. What type of projects are you interested in?";
        }
        
        // Services related
        if (lowerMessage.includes('service') || lowerMessage.includes('what can you do') || lowerMessage.includes('help')) {
            return "I offer a range of services including Web Development, UI/UX Design, CMS Development, Front-End Development, SEO Optimization, and Performance Optimization. Would you like to know more about any specific service?";
        }
        
        // Contact/Quote related
        if (lowerMessage.includes('quote') || lowerMessage.includes('price') || lowerMessage.includes('cost') || lowerMessage.includes('hire')) {
            return "I'd be happy to provide a quote! Click the 'Get Quote' button below to open the contact form, or tell me about your project and I can give you a rough estimate.";
        }
        
        // Availability related
        if (lowerMessage.includes('available') || lowerMessage.includes('busy') || lowerMessage.includes('when')) {
            return "I'm currently available for new projects! I usually respond within 24 hours. Feel free to share your project details and I'll get back to you soon.";
        }
        
        // Experience related
        if (lowerMessage.includes('experience') || lowerMessage.includes('background') || lowerMessage.includes('skill')) {
            return "I have over 5 years of experience in full-stack development and design. I'm currently Head of Production at ZephTech Digital. You can check out my Experience section for more details!";
        }
        
        // Default response
        return "Thanks for your message! I'm here to help. You can ask me about my services, portfolio, experience, or request a quote. Or use the quick action buttons below for faster navigation.";
    }
    
    // Handle quick actions
    function handleQuickAction(action) {
        switch(action) {
            case 'portfolio':
                addMessage("Let me show you my portfolio!", 'bot');
                setTimeout(() => {
                    chatbotWidget.classList.remove('active');
                    // Navigate to portfolio page
                    window.location.href = 'portfolio.php';
                }, 500);
                break;
            case 'services':
                addMessage("Here are my services!", 'bot');
                setTimeout(() => {
                    chatbotWidget.classList.remove('active');
                    // Navigate to contact page where services are listed
                    window.location.href = 'experience.php';
                }, 500);
                break;
            case 'contact':
                addMessage("Opening the contact form for you!", 'bot');
                setTimeout(() => {
                    chatbotWidget.classList.remove('active');
                    // Check if openModal exists and call it, otherwise navigate to contact page
                    if (typeof window.openModal === 'function') {
                        window.openModal();
                    } else {
                        window.location.href = 'contact.php';
                    }
                }, 500);
                break;
        }
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

/**
 * Project Gallery
 * Handles image gallery on project detail page
 */
function initProjectGallery() {
    const galleryThumbs = document.querySelectorAll('.gallery-thumb');
    const mainImage = document.getElementById('mainGalleryImage');
    
    if (!galleryThumbs.length || !mainImage) return;
    
    galleryThumbs.forEach(thumb => {
        thumb.addEventListener('click', function() {
            const imageUrl = this.dataset.image;
            
            if (imageUrl) {
                // Update main image with fade effect
                mainImage.style.opacity = '0';
                
                setTimeout(() => {
                    mainImage.src = imageUrl;
                    mainImage.style.opacity = '1';
                }, 150);
                
                // Update active state
                galleryThumbs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });
    
    // Smooth image load
    if (mainImage) {
        mainImage.style.transition = 'opacity 0.3s ease';
    }
}

/**
 * Testimonials Slider
 * Auto-playing slider with loop functionality - shows 3 slides on desktop
 */
function initTestimonialsSlider() {
    const slider = document.getElementById('testimonialsSlider');
    const prevBtn = document.getElementById('testimonialsPrev');
    const nextBtn = document.getElementById('testimonialsNext');
    const dotsContainer = document.getElementById('testimonialsDots');
    const slides = document.querySelectorAll('.testimonial-slide');
    
    if (!slider || slides.length === 0) return;
    
    let currentIndex = 0;
    let autoplayInterval = null;
    const autoplayDelay = 5000; // 5 seconds
    let dots = [];
    
    // Get how many slides to show based on screen size
    function getSlidesToShow() {
        if (window.innerWidth <= 640) return 1; // Mobile
        if (window.innerWidth <= 1024) return 2; // Tablet
        return 3; // Desktop
    }
    
    let slidesToShow = getSlidesToShow();
    
    // Function to calculate number of pages
    function getNumberOfPages() {
        return Math.max(1, slides.length - slidesToShow + 1);
    }
    
    // Function to create/update dots based on number of pages
    function updateDots() {
        if (!dotsContainer) return;
        
        const numberOfPages = getNumberOfPages();
        
        // Clear existing dots
        dotsContainer.innerHTML = '';
        dots = [];
        
        // Create dots for each page
        for (let i = 0; i < numberOfPages; i++) {
            const dot = document.createElement('button');
            dot.className = 'slider-dot';
            if (i === 0) dot.classList.add('active');
            dot.setAttribute('data-page', i);
            dot.setAttribute('aria-label', `Go to page ${i + 1}`);
            dot.addEventListener('click', function(e) {
                e.preventDefault();
                goToSlide(i);
                resetAutoplay();
            });
            dotsContainer.appendChild(dot);
            dots.push(dot);
        }
    }
    
    // Update on resize
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            const oldSlidesToShow = slidesToShow;
            slidesToShow = getSlidesToShow();
            
            // Recalculate current index if needed
            if (oldSlidesToShow !== slidesToShow) {
                const maxIndex = Math.max(0, slides.length - slidesToShow);
                currentIndex = Math.min(currentIndex, maxIndex);
                updateDots();
                updateSliderPosition();
            }
        }, 250);
    });
    
    // Function to update slider position
    function updateSliderPosition() {
        const slideWidth = 100 / slidesToShow;
        const translateX = -(currentIndex * slideWidth);
        slider.style.transform = `translateX(${translateX}%)`;
        
        // Update dots
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentIndex);
        });
    }
    
    // Function to go to next slide
    function nextSlide() {
        const maxIndex = Math.max(0, slides.length - slidesToShow);
        currentIndex = (currentIndex + 1) % (maxIndex + 1);
        updateSliderPosition();
    }
    
    // Function to go to previous slide
    function prevSlide() {
        const maxIndex = Math.max(0, slides.length - slidesToShow);
        currentIndex = (currentIndex - 1 + (maxIndex + 1)) % (maxIndex + 1);
        updateSliderPosition();
    }
    
    // Function to go to specific slide
    function goToSlide(index) {
        const maxIndex = Math.max(0, slides.length - slidesToShow);
        if (index >= 0 && index <= maxIndex) {
            currentIndex = index;
            updateSliderPosition();
        }
    }
    
    // Initialize dots and position
    updateDots();
    updateSliderPosition();
    
    // Next button event
    if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
            e.preventDefault();
            nextSlide();
            resetAutoplay();
        });
    }
    
    // Previous button event
    if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
            e.preventDefault();
            prevSlide();
            resetAutoplay();
        });
    }
    
    // Autoplay function
    function startAutoplay() {
        autoplayInterval = setInterval(nextSlide, autoplayDelay);
    }
    
    // Reset autoplay
    function resetAutoplay() {
        clearInterval(autoplayInterval);
        startAutoplay();
    }
    
    // Pause autoplay on hover
    if (slider) {
        slider.addEventListener('mouseenter', function() {
            clearInterval(autoplayInterval);
        });
        
        slider.addEventListener('mouseleave', function() {
            startAutoplay();
        });
    }
    
    // Start autoplay
    startAutoplay();
    
    // Pause when tab is hidden
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            clearInterval(autoplayInterval);
        } else {
            startAutoplay();
        }
    });
    
    // Touch/swipe support (optional - basic implementation)
    let touchStartX = 0;
    let touchEndX = 0;
    
    if (slider) {
        slider.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        
        slider.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });
    }
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swipe left - next slide
                nextSlide();
            } else {
                // Swipe right - previous slide
                prevSlide();
            }
            resetAutoplay();
        }
    }
}

// Export functions for potential module use
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        initNavigation,
        initScrollEffects,
        initPortfolioFilter,
        initAnimations,
        initContactModal,
        initChatbot,
        initProjectGallery,
        initTestimonialsSlider,
        throttle,
        debounce
    };
}

