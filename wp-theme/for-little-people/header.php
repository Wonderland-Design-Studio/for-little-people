<?php
/**
 * For Little People â€” Header Template
 */
if (!defined('ABSPATH')) {
    exit;
}
$theme_uri  = get_template_directory_uri();
$cart_url   = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$cart_count = function_exists('flp_get_cart_count') ? flp_get_cart_count() : 0;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://www.youtube-nocookie.com" crossorigin>
    <link rel="preconnect" href="https://i.ytimg.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PZ4CPRC8" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<div id="flp-app-wrapper">
    <nav>
        <div class="nav-container">
            <a href="<?php echo esc_url(home_url('/#hero')); ?>" class="logo">
                <img decoding="async" src="<?php echo esc_url($theme_uri . '/flp-assets/final-logo-Trademark-.png'); ?>" alt="For Little People Logo" class="skip-lazy" loading="eager" data-no-lazy="1">
            </a>
            <div class="nav-links">
                <div class="nav-item"><a href="<?php echo esc_url(home_url('/#hero')); ?>">Home</a></div>
                <div class="nav-item">
                    <a href="<?php echo esc_url(home_url('/#our-story')); ?>">Our story</a>
                    <div class="dropdown-menu">
                        <span onclick="openStoryModal()">Our story</span>
                        <span onclick="openMissionModal()">Our mission & vision</span>
                        <span onclick="openDrivesModal()">What drives us</span>
                    </div>
                </div>
                <div class="nav-item">
                    <a href="<?php echo esc_url(home_url('/#our-books')); ?>">Our books</a>
                    <div class="dropdown-menu">
                        <span onclick="openBook4Modal()">The Perfect Christmas</span>
                        <span onclick="openBook1Modal()">I am beautiful</span>
                        <span onclick="openBook2Modal()">The hundred dresses</span>
                        <span onclick="openBook3Modal()">Bumble the bee</span>
                    </div>
                </div>
                <div class="nav-item"><a href="<?php echo esc_url(home_url('/#our-news')); ?>">Our news</a></div>
                <div class="nav-item"><a href="<?php echo esc_url(home_url('/#contact')); ?>">Contact</a></div>
            </div>
            <div class="nav-actions" style="display: flex; align-items: center; gap: 12px;">
                <a href="<?php echo esc_url($cart_url); ?>" class="cart-nav-btn" aria-label="Open Shopping Cart" title="View Cart" style="text-decoration:none;">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span class="cart-text">Cart</span>
                    <span class="cart-badge" id="cartCountBadge"><?php echo esc_html($cart_count); ?></span>
                </a>
                <button onclick="toggleModal()" class="btn btn-primary nav-join-btn">Join our magic</button>
                <button class="burger-btn" id="burgerBtn" onclick="toggleMobileNav()" aria-label="Toggle navigation menu" aria-expanded="false">
                    <span class="burger-line line-1"></span>
                    <span class="burger-line line-2"></span>
                    <span class="burger-line line-3"></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Navigation Overlay & Drawer -->
    <div class="mobile-nav-overlay" id="mobileNavOverlay" onclick="closeMobileNav()"></div>
    <div class="mobile-nav-drawer" id="mobileNavDrawer" aria-hidden="true">
        <div class="mobile-nav-header">
            <div class="mobile-nav-logo">
                <img src="<?php echo esc_url($theme_uri . '/flp-assets/final-logo-Trademark-.png'); ?>" alt="For Little People Logo">
            </div>
            <button class="mobile-nav-close" onclick="closeMobileNav()" aria-label="Close menu">&times;</button>
        </div>

        <div class="mobile-nav-links">
            <a href="<?php echo esc_url(home_url('/#hero')); ?>" class="mobile-nav-link" onclick="closeMobileNav()">
                <span class="mobile-nav-icon">🏠</span>
                <span>Home</span>
            </a>

            <a href="<?php echo esc_url($cart_url); ?>" class="mobile-nav-link" onclick="closeMobileNav()">
                <span class="mobile-nav-icon">🛍️</span>
                <span>Shopping Cart (<span id="mobileCartCount"><?php echo esc_html($cart_count); ?></span>)</span>
            </a>

            <!-- Our Story Mobile Accordion -->
            <div class="mobile-accordion">
                <button class="mobile-accordion-toggle" onclick="toggleMobileAccordion('storyAccordion')" aria-expanded="false">
                    <span style="display:flex; align-items:center; gap:12px;">
                        <span class="mobile-nav-icon">📖</span>
                        <span>Our story</span>
                    </span>
                    <svg class="accordion-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="mobile-accordion-content" id="storyAccordion">
                    <a href="<?php echo esc_url(home_url('/#our-story')); ?>" onclick="openStoryModalFromMobile()" class="mobile-sublink">
                        <span>• Our story</span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/#our-story')); ?>" onclick="openMissionModalFromMobile()" class="mobile-sublink">
                        <span>• Mission &amp; vision</span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/#our-story')); ?>" onclick="openDrivesModalFromMobile()" class="mobile-sublink">
                        <span>• What drives us</span>
                    </a>
                </div>
            </div>

            <!-- Our Books Mobile Accordion -->

            <div class="mobile-accordion">
                <button class="mobile-accordion-toggle" onclick="toggleMobileAccordion('booksAccordion')" aria-expanded="false">
                    <span style="display:flex; align-items:center; gap:12px;">
                        <span class="mobile-nav-icon">📚</span>
                        <span>Our books</span>
                    </span>
                    <svg class="accordion-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="mobile-accordion-content" id="booksAccordion">
                    <a href="<?php echo esc_url(home_url('/#our-books')); ?>" onclick="openBook4ModalFromMobile()" class="mobile-sublink">
                        <span>• The Perfect Christmas</span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/#our-books')); ?>" onclick="openBook1ModalFromMobile()" class="mobile-sublink">
                        <span>• I am beautiful and so are you</span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/#our-books')); ?>" onclick="openBook2ModalFromMobile()" class="mobile-sublink">
                        <span>• The story of a hundred dresses</span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/#our-books')); ?>" onclick="openBook3ModalFromMobile()" class="mobile-sublink">
                        <span>• Bumble the bee</span>
                    </a>
                </div>
            </div>

            <a href="#core-pillars" class="mobile-nav-link" onclick="closeMobileNav()">
                <span class="mobile-nav-icon">⭐</span>
                <span>Core pillars</span>
            </a>

            <a href="#our-animations" class="mobile-nav-link" onclick="closeMobileNav()">
                <span class="mobile-nav-icon">🎬</span>
                <span>Our animations</span>
            </a>

            <a href="<?php echo esc_url(home_url('/#our-news')); ?>" class="mobile-nav-link" onclick="closeMobileNav()">
                <span class="mobile-nav-icon">📰</span>
                <span>Our news</span>
            </a>

            <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="mobile-nav-link" onclick="closeMobileNav()">
                <span class="mobile-nav-icon">💌</span>
                <span>Contact</span>
            </a>
        </div>

        <div class="mobile-nav-footer">
            <button onclick="toggleModalFromMobile()" class="btn btn-primary" style="width: 100%; justify-content: center;">
                Join our magic
            </button>

            <div class="mobile-socials" style="display: flex; gap: 12px; justify-content: center; margin-top: 18px;">
                <a href="https://www.facebook.com/people/For-Little-People/61577402139390/" target="_blank" class="social-icon" style="width: 40px; height: 40px;" title="Facebook">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z"/></svg>
                </a>
                <a href="https://www.instagram.com/for_little_people?igsh=c2t0NjdrOG5rNGho&utm_source=qr" target="_blank" class="social-icon" style="width: 40px; height: 40px;" title="Instagram">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>
                <a href="https://www.tiktok.com/@for.little.people?is_from_webapp=1&sender_device=pc" target="_blank" class="social-icon" style="width: 40px; height: 40px;" title="TikTok">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 15.68a6.34 6.34 0 0 0 6.27 6.36 6.34 6.34 0 0 0 6.27-6.36v-6.9a8.16 8.16 0 0 0 4.46 1.34v-3.43a4.78 4.78 0 0 1-2.41-.01z"/></svg>
                </a>
                <a href="https://www.youtube.com/@for_little_people_sa" target="_blank" class="social-icon" style="width: 40px; height: 40px;" title="YouTube">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                </a>
            </div>
        </div>
    </div>


