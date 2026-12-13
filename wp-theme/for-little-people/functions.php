<?php
/**
 * For Little People — Theme Functions & WooCommerce Integration
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FLP_THEME_VERSION', '1.0.0');

/**
 * 1. Theme Setup & WooCommerce Support
 */
function flp_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'flp_theme_setup');

/**
 * 2. Enqueue Google Fonts, Main Theme Styles, WooCommerce Overrides & UI Script
 */
function flp_enqueue_assets() {
    wp_enqueue_style(
        'flp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'flp-theme-style',
        get_stylesheet_uri(),
        array('flp-google-fonts'),
        FLP_THEME_VERSION
    );

    wp_enqueue_style(
        'flp-woocommerce-style',
        get_template_directory_uri() . '/assets/css/woocommerce-custom.css',
        array('flp-theme-style'),
        FLP_THEME_VERSION
    );

    wp_enqueue_script(
        'flp-theme-ui',
        get_template_directory_uri() . '/assets/js/theme-ui.js',
        array(),
        FLP_THEME_VERSION,
        true
    );

    wp_localize_script('flp-theme-ui', 'FLP_WC', array(
        'ajaxUrl'     => admin_url('admin-ajax.php'),
        'wcAjaxUrl'   => class_exists('WC_AJAX') ? WC_AJAX::get_endpoint('%%endpoint%%') : '',
        'cartUrl'     => function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/'),
        'checkoutUrl' => function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/'),
        'shopUrl'     => function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/'),
        'homeUrl'     => home_url('/'),
        'products'    => flp_get_book_product_map(),
    ));
}
add_action('wp_enqueue_scripts', 'flp_enqueue_assets');

/**
 * 3. Map Book Slugs to WooCommerce Product IDs by SKU
 */
function flp_get_book_product_map() {
    $sku_map = array(
        'the-perfect-christmas' => 'FLP-CHRISTMAS',
        'i-am-beautiful'        => 'FLP-BEAUTIFUL',
        'the-hundred-dresses'   => 'FLP-DRESSES',
        'bumble-the-bee'        => 'FLP-BUMBLE',
        'complete-bundle-5'     => 'FLP-BUNDLE',
    );

    $result = array();
    foreach ($sku_map as $slug => $sku) {
        $product_id = 0;
        if (function_exists('wc_get_product_id_by_sku')) {
            $product_id = (int) wc_get_product_id_by_sku($sku);
        }
        $result[$slug] = array(
            'sku'        => $sku,
            'product_id' => $product_id,
            'add_url'    => ($product_id > 0 && function_exists('wc_get_cart_url'))
                ? add_query_arg('add-to-cart', $product_id, wc_get_cart_url())
                : (function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')),
            'buy_url'    => ($product_id > 0 && function_exists('wc_get_checkout_url'))
                ? add_query_arg('add-to-cart', $product_id, wc_get_checkout_url())
                : (function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/')),
        );
    }
    return $result;
}

/**
 * 4. Helper: Current WooCommerce Cart Item Count
 */
function flp_get_cart_count() {
    if (function_exists('WC') && WC()->cart) {
        return (int) WC()->cart->get_cart_contents_count();
    }
    return 0;
}

/**
 * 5. Keep Navbar, Mobile & Floating Cart Badges Synced via WooCommerce Fragments
 */
function flp_woocommerce_cart_fragments($fragments) {
    $count = flp_get_cart_count();
    $fragments['#cartCountBadge']    = '<span class="cart-badge" id="cartCountBadge">' . esc_html($count) . '</span>';
    $fragments['#mobileCartCount']   = '<span id="mobileCartCount">' . esc_html($count) . '</span>';
    $fragments['#floatingCartCount'] = '<span class="floating-cart-count" id="floatingCartCount">' . esc_html($count) . '</span>';
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'flp_woocommerce_cart_fragments');

/**
 * 6. Clean Redirect when "Order Now (PayFast)" uses /checkout/?add-to-cart=ID
 */
function flp_prevent_add_to_cart_redirect_on_checkout($url) {
    if (function_exists('is_checkout') && is_checkout() && isset($_REQUEST['add-to-cart'])) {
        return wc_get_checkout_url();
    }
    return $url;
}
add_filter('woocommerce_add_to_cart_redirect', 'flp_prevent_add_to_cart_redirect_on_checkout');

/**
 * 7. Output SEO Meta Tags, Open Graph, JSON-LD Structured Data & GTM (GTM-PZ4CPRC8)
 */
function flp_output_head_seo_and_gtm() {
    $theme_uri = get_template_directory_uri();
    ?>
    <!-- Google Analytics & Tag Manager (GTM-PZ4CPRC8) -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PZ4CPRC8"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'GTM-PZ4CPRC8');
      window.dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
    </script>
    <meta name="theme-color" content="#fbc4d4">
    <meta name="author" content="Thabisile Sambo">
    <?php if (is_front_page()) : ?>
    <meta name="description" content="For Little People creates inclusive South African children's books and animations by Thabisile Sambo. Shop The Perfect Christmas, I am Beautiful and So Are You!, The Story of a Hundred Dresses, and Bumble the Bee with nationwide courier delivery.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_ZA">
    <meta property="og:site_name" content="For Little People">
    <meta property="og:title" content="For Little People | South African Children's Books &amp; Animations">
    <meta property="og:description" content="We are here for the little people with big dreams. Shop inclusive South African children's storybooks by Thabisile Sambo with nationwide courier delivery.">
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>">
    <meta property="og:image" content="<?php echo esc_url($theme_uri . '/flp-assets/ThePerfectChristmas_cover.png'); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Organization",
          "name": "For Little People",
          "url": "<?php echo esc_url(home_url('/')); ?>",
          "logo": "<?php echo esc_url($theme_uri . '/flp-assets/final-logo-Trademark-.png'); ?>",
          "email": "admin@forlittlepeople.co.za",
          "founder": { "@type": "Person", "name": "Thabisile Sambo" },
          "areaServed": "ZA"
        },
        {
          "@type": "WebSite",
          "name": "For Little People",
          "url": "<?php echo esc_url(home_url('/')); ?>"
        }
      ]
    }
    </script>
    <?php endif; ?>
    <link rel="icon" href="<?php echo esc_url($theme_uri . '/flp-assets/cropped-final-logo-Trademark--32x32.png'); ?>" sizes="32x32" />
    <link rel="icon" href="<?php echo esc_url($theme_uri . '/flp-assets/cropped-final-logo-Trademark--192x192.png'); ?>" sizes="192x192" />
    <link rel="apple-touch-icon" href="<?php echo esc_url($theme_uri . '/flp-assets/cropped-final-logo-Trademark--180x180.png'); ?>" />
    <?php
}
add_action('wp_head', 'flp_output_head_seo_and_gtm', 1);

/**
 * 8. Load 1-Click WooCommerce Store Setup Wizard
 */
require_once get_template_directory() . '/inc/flp-store-setup.php';
