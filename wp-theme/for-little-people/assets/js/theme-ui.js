function toggleModal() {
            document.getElementById('newsModal').classList.toggle('active');
        }

        // FormSubmit AJAX handling
        function handleSubscribe(e) {
            e.preventDefault();
            const btn = document.getElementById('subscribeBtn');
            const originalText = btn.innerText;
            btn.innerText = 'Subscribing...';
            btn.disabled = true;

            const email = e.target.querySelector('input[name="email"]').value;

            fetch("https://formsubmit.co/ajax/admin@forlittlepeople.co.za", {
                method: "POST",
                headers: { 
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    _subject: "Book Club Subscription - For Little People",
                    email: email
                })
            })
            .then(response => response.json())
            .then(data => {
                alert("Thank you! You've been subscribed to our magic.");
                e.target.reset();
                toggleModal();
            })
            .catch(error => {
                alert("Oops! Something went wrong. Please try again.");
                console.error(error);
            })
            .finally(() => {
                btn.innerText = originalText;
                btn.disabled = false;
            });
        }

        // Story Modal Functions
        function openStoryModal() {
            document.getElementById('storyModal').classList.add('active');
            document.body.style.overflow = 'hidden'; 
        }
        
        function closeStoryModal() {
            document.getElementById('storyModal').classList.remove('active');
            document.body.style.overflow = 'auto'; 
        }

        // Mission Modal Functions
        function openMissionModal() {
            document.getElementById('missionModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeMissionModal() {
            document.getElementById('missionModal').classList.remove('active');
            document.body.style.overflow = 'auto'; 
        }

        // Drives Modal Functions
        function openDrivesModal() {
            document.getElementById('drivesModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeDrivesModal() {
            document.getElementById('drivesModal').classList.remove('active');
            document.body.style.overflow = 'auto'; 
        }

        // Book 1 Modal Functions
        function openBook1Modal() {
            document.getElementById('book1Modal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeBook1Modal() {
            document.getElementById('book1Modal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Book 2 Modal Functions
        function openBook2Modal() {
            document.getElementById('book2Modal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeBook2Modal() {
            document.getElementById('book2Modal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Book 3 Modal Functions
        function openBook3Modal() {
            document.getElementById('book3Modal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeBook3Modal() {
            document.getElementById('book3Modal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Book 4: The Perfect Christmas Modal Functions
        function openBook4Modal() {
            document.getElementById('book4Modal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeBook4Modal() {
            document.getElementById('book4Modal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close modals when clicking outside of the modal content
        document.getElementById('storyModal').addEventListener('click', function(e) {
            if (e.target === this) closeStoryModal();
        });
        
        document.getElementById('missionModal').addEventListener('click', function(e) {
            if (e.target === this) closeMissionModal();
        });
        
        document.getElementById('drivesModal').addEventListener('click', function(e) {
            if (e.target === this) closeDrivesModal();
        });

        document.getElementById('book1Modal').addEventListener('click', function(e) {
            if (e.target === this) closeBook1Modal();
        });

        document.getElementById('book2Modal').addEventListener('click', function(e) {
            if (e.target === this) closeBook2Modal();
        });

        document.getElementById('book3Modal').addEventListener('click', function(e) {
            if (e.target === this) closeBook3Modal();
        });

        const b4Overlay = document.getElementById('book4Modal');
        if (b4Overlay) {
            b4Overlay.addEventListener('click', function(e) {
                if (e.target === this) closeBook4Modal();
            });
        }
    
        // Article Link Click Handler
        function handleArticleClick(event, element) {
            const url = element.getAttribute('data-url') || element.getAttribute('href');
            if (!url || url === '#' || url === '') {
                event.preventDefault();
                alert('Publication Link Coming Soon!\nThis publication link will be updated here shortly.');
            }
        }

    
        // --- Mobile Navigation Handlers ---
        function toggleMobileNav() {
            const drawer = document.getElementById('mobileNavDrawer');
            const overlay = document.getElementById('mobileNavOverlay');
            const burger = document.getElementById('burgerBtn');
            const isOpen = drawer.classList.contains('active');
            
            if (isOpen) {
                closeMobileNav();
            } else {
                drawer.classList.add('active');
                overlay.classList.add('active');
                burger.classList.add('active');
                burger.setAttribute('aria-expanded', 'true');
                drawer.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeMobileNav() {
            const drawer = document.getElementById('mobileNavDrawer');
            const overlay = document.getElementById('mobileNavOverlay');
            const burger = document.getElementById('burgerBtn');
            if (drawer) drawer.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
            if (burger) {
                burger.classList.remove('active');
                burger.setAttribute('aria-expanded', 'false');
            }
            if (drawer) drawer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = 'auto';
        }

        function toggleMobileAccordion(id) {
            const content = document.getElementById(id);
            if (!content) return;
            const parent = content.parentElement;
            parent.classList.toggle('open');
            const btn = parent.querySelector('.mobile-accordion-toggle');
            if (btn) {
                btn.setAttribute('aria-expanded', parent.classList.contains('open') ? 'true' : 'false');
            }
        }

        function openStoryModalFromMobile() {
            closeMobileNav();
            setTimeout(openStoryModal, 250);
        }

        function openMissionModalFromMobile() {
            closeMobileNav();
            setTimeout(openMissionModal, 250);
        }

        function openDrivesModalFromMobile() {
            closeMobileNav();
            setTimeout(openDrivesModal, 250);
        }

        function openBook1ModalFromMobile() {
            closeMobileNav();
            setTimeout(openBook1Modal, 250);
        }

        function openBook2ModalFromMobile() {
            closeMobileNav();
            setTimeout(openBook2Modal, 250);
        }

        function openBook3ModalFromMobile() {
            closeMobileNav();
            setTimeout(openBook3Modal, 250);
        }

        function openBook4ModalFromMobile() {
            closeMobileNav();
            setTimeout(openBook4Modal, 250);
        }

        function toggleModalFromMobile() {
            closeMobileNav();
            setTimeout(toggleModal, 250);
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMobileNav();
            }
        });

    
        // --- Hero Carousel Controller ---
        let currentHeroSlide = 0;
        const totalHeroSlides = 3;
        let heroTimer = null;
        let isHeroHovered = false;
        const heroAutoPlayDelay = 8000;

        function goToHeroSlide(index) {
            currentHeroSlide = (index + totalHeroSlides) % totalHeroSlides;
            const hero = document.getElementById('hero');
            if (hero) {
                hero.setAttribute('data-active-slide', String(currentHeroSlide));
            }

            // Update text slides
            const textSlides = document.querySelectorAll('.hero-text-slide');
            textSlides.forEach((slide, idx) => {
                if (idx === currentHeroSlide) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });

            // Update navigation indicator dots
            const dots = document.querySelectorAll('.hero-dot-btn');
            dots.forEach((dot) => {
                const dotSlide = parseInt(dot.getAttribute('data-slide'), 10);
                if (dotSlide === currentHeroSlide) {
                    dot.classList.add('active');
                    dot.setAttribute('aria-selected', 'true');
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.classList.remove('active');
                    dot.setAttribute('aria-selected', 'false');
                    dot.removeAttribute('aria-current');
                }
            });

            // Reset autoplay timer
            resetHeroTimer();
        }

        function nextHeroSlide() {
            goToHeroSlide(currentHeroSlide + 1);
        }

        function prevHeroSlide() {
            goToHeroSlide(currentHeroSlide - 1);
        }

        function resetHeroTimer() {
            if (heroTimer) clearInterval(heroTimer);
            if (!isHeroHovered) {
                heroTimer = setInterval(nextHeroSlide, heroAutoPlayDelay);
            }
        }

        // Attach explicitly to window so onclick attributes always resolve immediately
        window.goToHeroSlide = goToHeroSlide;
        window.nextHeroSlide = nextHeroSlide;
        window.prevHeroSlide = prevHeroSlide;

        // Initialize Hero Timer and Event Listeners
        window.addEventListener('DOMContentLoaded', () => {
            resetHeroTimer();

            // Wire button click listeners
            const prevBtn = document.getElementById('heroPrevBtn');
            const nextBtn = document.getElementById('heroNextBtn');
            if (prevBtn) {
                prevBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    prevHeroSlide();
                });
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    nextHeroSlide();
                });
            }

            document.querySelectorAll('.hero-dot-btn').forEach((dot) => {
                dot.addEventListener('click', (e) => {
                    e.preventDefault();
                    const slideIdx = parseInt(dot.getAttribute('data-slide'), 10);
                    if (!isNaN(slideIdx)) {
                        goToHeroSlide(slideIdx);
                    }
                });
            });

            const heroHeader = document.getElementById('hero');
            if (heroHeader) {
                // Pause on hover
                heroHeader.addEventListener('mouseenter', () => {
                    isHeroHovered = true;
                    if (heroTimer) clearInterval(heroTimer);
                });
                heroHeader.addEventListener('mouseleave', () => {
                    isHeroHovered = false;
                    resetHeroTimer();
                });

                // Touch swipe support for mobile
                let touchStartX = 0;
                heroHeader.addEventListener('touchstart', (e) => {
                    if (e.changedTouches && e.changedTouches[0]) {
                        touchStartX = e.changedTouches[0].screenX;
                    }
                }, { passive: true });

                heroHeader.addEventListener('touchend', (e) => {
                    if (e.changedTouches && e.changedTouches[0]) {
                        const touchEndX = e.changedTouches[0].screenX;
                        const diff = touchStartX - touchEndX;
                        if (Math.abs(diff) > 40) {
                            if (diff > 0) nextHeroSlide();
                            else prevHeroSlide();
                        }
                    }
                }, { passive: true });
            }

            // Keyboard navigation (ArrowLeft & ArrowRight)
            document.addEventListener('keydown', (e) => {
                const activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
                if (activeTag === 'input' || activeTag === 'textarea') return;
                if (e.key === 'ArrowRight') nextHeroSlide();
                if (e.key === 'ArrowLeft') prevHeroSlide();
            });

            // Battery & Performance Optimization: Pause slide autoplay when tab is hidden
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    if (heroTimer) clearInterval(heroTimer);
                } else {
                    if (!isHeroHovered) resetHeroTimer();
                }
            });

            // Hydrate below-the-fold YouTube iframes seamlessly before they scroll into view
            // so initial hero video & hero YouTube player have 100% dedicated CPU and network bandwidth
            const deferredIframes = document.querySelectorAll('iframe[data-src]');
            const hydrateIframe = (iframe) => {
                const src = iframe.getAttribute('data-src');
                if (src) {
                    iframe.setAttribute('src', src);
                    iframe.removeAttribute('data-src');
                }
            };
            if ('IntersectionObserver' in window && deferredIframes.length > 0) {
                const ytObserver = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            hydrateIframe(entry.target);
                            obs.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '600px 0px' });
                deferredIframes.forEach((iframe) => ytObserver.observe(iframe));
            } else {
                deferredIframes.forEach(hydrateIframe);
            }
        });

// ==========================================================================
// WOOCOMMERCE CART & OFFICIAL PAYFAST CHECKOUT BRIDGE
// ==========================================================================
(function() {
    function showWcToast(message) {
        var cfg = window.FLP_WC || {};
        var toast = document.getElementById('flpWcToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'flpWcToast';
            toast.className = 'flp-wc-toast';
            document.body.appendChild(toast);
        }
        toast.innerHTML = '<span>' + message + '</span><a href="' + (cfg.cartUrl || '/cart/') + '">View Cart &rarr;</a>';
        toast.classList.add('show');
        clearTimeout(window._flpToastTimer);
        window._flpToastTimer = setTimeout(function() {
            toast.classList.remove('show');
        }, 4200);
    }

    function updateCartBadges(count) {
        ['cartCountBadge', 'mobileCartCount', 'floatingCartCount'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.textContent = String(count);
        });
    }

    window.toggleCartDrawer = function() {
        var cfg = window.FLP_WC || {};
        window.location.href = cfg.cartUrl || '/cart/';
    };

    window.openCartFromMobile = function() {
        if (typeof window.closeMobileNav === 'function') window.closeMobileNav();
        var cfg = window.FLP_WC || {};
        window.location.href = cfg.cartUrl || '/cart/';
    };

    window.buyNow = function(bookSlug) {
        var cfg = window.FLP_WC || {};
        var map = cfg.products || {};
        var item = map[bookSlug];
        if (item && item.buy_url) {
            window.location.href = item.buy_url;
            return;
        }
        window.location.href = cfg.shopUrl || '/shop/';
    };

    window.addToCart = function(bookSlug, qty) {
        var cfg = window.FLP_WC || {};
        var map = cfg.products || {};
        var item = map[bookSlug];
        var quantity = qty || 1;

        if (!item || !item.product_id) {
            window.location.href = (item && item.add_url) || cfg.shopUrl || '/shop/';
            return;
        }

        if (cfg.wcAjaxUrl) {
            var endpoint = cfg.wcAjaxUrl.replace('%%endpoint%%', 'add_to_cart');
            var formData = new FormData();
            formData.append('product_id', String(item.product_id));
            formData.append('quantity', String(quantity));

            fetch(endpoint, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data && data.error && data.product_url) {
                    window.location.href = data.product_url;
                    return;
                }
                if (data && data.fragments) {
                    Object.keys(data.fragments).forEach(function(selector) {
                        var el = document.querySelector(selector);
                        if (el) {
                            el.outerHTML = data.fragments[selector];
                        }
                    });
                } else {
                    var badge = document.getElementById('cartCountBadge');
                    var current = badge ? parseInt(badge.textContent, 10) || 0 : 0;
                    updateCartBadges(current + quantity);
                }
                showWcToast('Added to your WooCommerce cart!');
            })
            .catch(function() {
                window.location.href = item.add_url;
            });
        } else {
            window.location.href = item.add_url;
        }
    };
})();
