/**
 * Expanding Thumbnail Page Transition
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Setup the standard overlay for generic fades
    let overlay = document.querySelector('.page-transition-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'page-transition-overlay page-entering';
        document.body.appendChild(overlay);
    } else {
        overlay.classList.add('page-entering');
    }

    // Default fade in (entry)
    requestAnimationFrame(() => {
        setTimeout(() => {
            overlay.classList.remove('page-entering');
            overlay.classList.add('page-entered');
            setTimeout(() => {
                overlay.classList.remove('page-entered');
            }, 600);
        }, 50);
    });

    // 2. Intercept internal links
    document.querySelectorAll('a').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            if (this.target === '_blank' || this.getAttribute('href')?.startsWith('#') || e.ctrlKey || e.metaKey) {
                return;
            }

            const href = this.getAttribute('href');
            if (href && (href.startsWith('mailto:') || href.startsWith('tel:'))) {
                return; // Let browser handle mailto and tel links
            }

            const destination = this.href;
            if (!destination.startsWith(window.location.origin) || destination.includes('/admin/')) {
                return; // Ignore external and admin links
            }

            e.preventDefault();

            // 3. If it's a project card, do the Expand Thumbnail Transition
            const card = this.closest('.project-card');
            if (card) {
                const img = card.querySelector('.project-image img');
                if (img) {
                    const rect = img.getBoundingClientRect();
                    
                    // Create an expanding clone
                    const clone = document.createElement('img');
                    clone.src = img.src;
                    clone.style.position = 'fixed';
                    clone.style.top = rect.top + 'px';
                    clone.style.left = rect.left + 'px';
                    clone.style.width = rect.width + 'px';
                    clone.style.height = rect.height + 'px';
                    clone.style.objectFit = 'cover';
                    clone.style.borderRadius = '24px'; // Matches standard card radius
                    clone.style.zIndex = '999999';
                    clone.style.transition = 'all 0.6s cubic-bezier(0.77, 0, 0.175, 1)';
                    clone.dataset.isTransitionClone = "true";
                    
                    document.body.appendChild(clone);
                    
                    // Provide a solid backdrop while the image expands
                    overlay.classList.add('dark-solid');
                    overlay.classList.add('page-leaving');

                    // Next frame: animate image to full screen
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            clone.style.top = '0px';
                            clone.style.left = '0px';
                            clone.style.width = '100vw';
                            clone.style.height = '100vh';
                            clone.style.borderRadius = '0px';
                        });
                    });

                    // Wait for expand animation to finish, then redirect!
                    setTimeout(() => {
                        window.location.href = destination;
                    }, 550);
                    return;
                }
            }

            // 4. Fallback: Generic cinematic blur transition for normal links
            overlay.classList.remove('dark-solid');
            overlay.classList.add('page-leaving');
            setTimeout(() => {
                window.location.href = destination;
            }, 500); // 500ms matches the new blur CSS transition
        });
    });
    
    // 5. bfcache handling (back buttons)
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            overlay.classList.remove('page-leaving');
            overlay.classList.remove('dark-solid');
            overlay.classList.add('page-entered');
            
            // Clean up any remaining expanded thumbnail clones
            document.querySelectorAll('img[data-is-transition-clone="true"]').forEach(el => el.remove());

            setTimeout(() => {
                overlay.classList.remove('page-entered');
            }, 800);
        }
    });
});
