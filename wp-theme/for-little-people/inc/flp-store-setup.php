<?php
/**
 * For Little People — 1-Click WooCommerce Store & Catalog Setup Wizard
 *
 * Automatically creates all 4 books + the 4-Book Collector's Bundle in WooCommerce,
 * imports book cover images into the Media Library, configures ZAR VAT-inclusive pricing,
 * sets up the R50 South Africa Nationwide Courier shipping zone, and adds admin order email CCs.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Show an admin notice with a 1-click setup button until completed.
 */
function flp_store_setup_admin_notice() {
    if (!current_user_can('manage_options')) {
        return;
    }

    if (isset($_GET['flp_setup_done']) && $_GET['flp_setup_done'] === '1') {
        $payfast_url = admin_url('admin.php?page=wc-settings&tab=checkout');
        echo '<div class="notice notice-success is-dismissible"><p><strong>For Little People Store Setup Complete!</strong> All 4 books + Collector\'s Bundle have been created in WooCommerce with VAT-inclusive ZAR pricing, R50 South Africa Nationwide Courier shipping, and order email recipients (<code>admin@forlittlepeople.co.za</code>, <code>tsoanelomodise@gmail.com</code>, <code>tricia.modise@gmail.com</code>).</p><p><a class="button button-primary" href="' . esc_url($payfast_url) . '">Next Step: Enter Live PayFast Credentials &rarr;</a></p></div>';
        return;
    }

    if (get_option('flp_store_setup_completed')) {
        return;
    }

    if (!class_exists('WooCommerce')) {
        $plugins_url = admin_url('plugin-install.php?s=woocommerce&tab=search&type=term');
        echo '<div class="notice notice-warning"><p><strong>For Little People Theme:</strong> Please install and activate <strong>WooCommerce</strong> and <strong>PayFast Payment Gateway</strong> first, then return here to run the 1-Click Store Setup.</p><p><a class="button button-primary" href="' . esc_url($plugins_url) . '">Install WooCommerce &rarr;</a></p></div>';
        return;
    }

    $setup_url = wp_nonce_url(admin_url('admin-post.php?action=flp_run_store_setup'), 'flp_run_store_setup_nonce');
    echo '<div class="notice notice-info"><p><strong>For Little People Theme Ready:</strong> Click below to automatically create your 4 storybooks + Collector\'s Bundle in WooCommerce, import book covers, configure ZAR (VAT-inclusive) pricing, R50 South Africa courier delivery, and order notification emails.</p><p><a class="button button-primary" href="' . esc_url($setup_url) . '">Run 1-Click Store Setup</a></p></div>';
}
add_action('admin_notices', 'flp_store_setup_admin_notice');

/**
 * Add a manual re-run link under Appearance -> FLP Store Setup
 */
function flp_register_setup_submenu() {
    add_theme_page(
        'For Little People Setup',
        'FLP Store Setup',
        'manage_options',
        'flp-store-setup',
        'flp_render_setup_page'
    );
}
add_action('admin_menu', 'flp_register_setup_submenu');

function flp_render_setup_page() {
    $setup_url   = wp_nonce_url(admin_url('admin-post.php?action=flp_run_store_setup'), 'flp_run_store_setup_nonce');
    $payfast_url = admin_url('admin.php?page=wc-settings&tab=checkout');
    $woo_active  = class_exists('WooCommerce');
    ?>
    <div class="wrap">
        <h1>For Little People — WooCommerce &amp; PayFast Setup</h1>
        <p>This tool automatically configures your WordPress + WooCommerce store for <strong>For Little People</strong>.</p>
        <ul style="list-style: disc; margin-left: 20px;">
            <li>Creates / updates all 4 books (R280 / R260 VAT Included) + the Complete 4-Book Collector's Bundle (R940)</li>
            <li>Imports book cover images from the theme into your WordPress Media Library</li>
            <li>Sets Store Country to South Africa (Gauteng) &amp; Currency to <strong>ZAR (R)</strong></li>
            <li>Enables VAT-inclusive pricing (no extra tax added on top of listed prices)</li>
            <li>Creates the <strong>South Africa</strong> Shipping Zone with <strong>Nationwide Courier Delivery — R50.00 (VAT Included)</strong></li>
            <li>Sets WooCommerce New Order admin email recipients to <code>admin@forlittlepeople.co.za, tsoanelomodise@gmail.com, tricia.modise@gmail.com</code></li>
            <li>Assigns your custom Home Page as the site's static Front Page</li>
        </ul>
        <?php if (!$woo_active) : ?>
            <p><strong style="color:#b5141c;">WooCommerce is not active yet.</strong> Install and activate WooCommerce under Plugins &rarr; Add New first.</p>
        <?php else : ?>
            <p>
                <a class="button button-primary button-hero" href="<?php echo esc_url($setup_url); ?>">Run 1-Click Store Setup</a>
                <a class="button button-secondary button-hero" href="<?php echo esc_url($payfast_url); ?>" style="margin-left: 8px;">Configure PayFast Gateway &rarr;</a>
            </p>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Helper: Import an image from the theme folder into the WordPress Media Library (deduplicated by filename).
 */
function flp_import_theme_image($relative_path, $title) {
    $source_file = get_template_directory() . '/' . ltrim($relative_path, '/');
    if (!file_exists($source_file)) {
        return 0;
    }

    $filename = basename($source_file);
    $existing = get_posts(array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'meta_key'       => '_flp_source_file',
        'meta_value'     => $filename,
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ));
    if (!empty($existing)) {
        return (int) $existing[0];
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $upload = wp_upload_bits($filename, null, file_get_contents($source_file));
    if (!empty($upload['error'])) {
        return 0;
    }

    $wp_filetype = wp_check_filetype($filename, null);
    $attachment_id = wp_insert_attachment(array(
        'post_mime_type' => $wp_filetype['type'],
        'post_title'     => sanitize_text_field($title),
        'post_content'   => '',
        'post_status'    => 'inherit',
    ), $upload['file']);

    if (is_wp_error($attachment_id) || !$attachment_id) {
        return 0;
    }

    $attach_data = wp_generate_attachment_metadata($attachment_id, $upload['file']);
    wp_update_attachment_metadata($attachment_id, $attach_data);
    update_post_meta($attachment_id, '_flp_source_file', $filename);

    return (int) $attachment_id;
}

/**
 * Execute the 1-Click Store Setup
 */
function flp_handle_run_store_setup() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    check_admin_referer('flp_run_store_setup_nonce');

    if (!class_exists('WooCommerce') || !class_exists('WC_Product_Simple')) {
        wp_safe_redirect(admin_url('plugins.php'));
        exit;
    }

    // 1. Store Geography, ZAR Currency & VAT-Inclusive Pricing
    update_option('woocommerce_default_country', 'ZA:GP');
    update_option('woocommerce_currency', 'ZAR');
    update_option('woocommerce_currency_pos', 'left_space');
    update_option('woocommerce_price_thousand_sep', ',');
    update_option('woocommerce_price_decimal_sep', '.');
    update_option('woocommerce_price_num_decimals', '2');
    update_option('woocommerce_calc_taxes', 'yes');
    update_option('woocommerce_prices_include_tax', 'yes');
    update_option('woocommerce_tax_display_shop', 'incl');
    update_option('woocommerce_tax_display_cart', 'incl');

    // 2. Order Notification Email Recipients (Admin + CCs)
    $new_order_settings = get_option('woocommerce_new_order_settings', array());
    if (!is_array($new_order_settings)) {
        $new_order_settings = array();
    }
    $new_order_settings['enabled']   = 'yes';
    $new_order_settings['recipient'] = 'admin@forlittlepeople.co.za, tsoanelomodise@gmail.com, tricia.modise@gmail.com';
    $new_order_settings['subject']   = 'New Book Sale Order #{order_number} - For Little People';
    update_option('woocommerce_new_order_settings', $new_order_settings);

    // 3. Create / Update Products
    $catalog = array(
        array(
            'sku'           => 'FLP-CHRISTMAS',
            'name'          => 'The Perfect Christmas',
            'regular_price' => '280.00',
            'sale_price'    => '',
            'short_desc'    => 'A heartwarming South African story of friendship, family, and festive traditions by Thabisile Sambo. (VAT Included)',
            'description'   => 'Christmas is just around the corner, and the excitement is in the air! Join Layla, Mulalo and Jabu as they meet at the park for a fun-filled playdate, sharing their favourite Christmas memories, family traditions and special hopes for the festive season. Rooted in the warmth and joy of South African family life, this heartwarming story celebrates friendship, diversity and the unique traditions that bring families together.',
            'image'         => 'flp-assets/ThePerfectChristmas_cover.png',
        ),
        array(
            'sku'           => 'FLP-BEAUTIFUL',
            'name'          => 'I am Beautiful and So Are You!',
            'regular_price' => '260.00',
            'sale_price'    => '',
            'short_desc'    => 'A joyful celebration of self-love and uniqueness starring Layla, written by Thabisile Sambo. (VAT Included)',
            'description'   => 'Meet Layla — a bright, bold little girl who knows exactly who she is. From deep brown to honey gold, coily crowns to soft twists, wide noses to gap-toothed grins — she sees it all, and she sees it as good. Because to Layla, different does not mean better or worse — it simply means unique.',
            'image'         => 'flp-assets/Iambeautiful_cover.png',
        ),
        array(
            'sku'           => 'FLP-DRESSES',
            'name'          => 'The Story of a Hundred Dresses',
            'regular_price' => '260.00',
            'sale_price'    => '',
            'short_desc'    => 'Interactive South African cultural heritage and counting adventure for young readers. (VAT Included)',
            'description'   => 'This vibrant, interactive book follows Layla as she plays with her animal friends. Designed to engage young readers, it blends early learning with cultural discovery by using the unique patterns and colours of five traditional tribes to teach counting and visual recognition.',
            'image'         => 'flp-assets/HundredDresses_cover.png',
        ),
        array(
            'sku'           => 'FLP-BUMBLE',
            'name'          => 'The Story of Bumble the Bee',
            'regular_price' => '260.00',
            'sale_price'    => '',
            'short_desc'    => 'A gentle tale about self-confidence, friendship, and finding joy within. (VAT Included)',
            'description'   => 'This is the tale of Bumble, a little bee who buzzes from friend to friend searching for fun and laughter. Through his adventures, Bumble learns that being alone does not mean being lonely — sometimes the sweetest happiness comes from enjoying your own company.',
            'image'         => 'flp-assets/BumbleBee_cover.png',
        ),
        array(
            'sku'           => 'FLP-BUNDLE',
            'name'          => "Complete 4-Book Collector's Bundle",
            'regular_price' => '1060.00',
            'sale_price'    => '940.00',
            'short_desc'    => 'All 4 beloved For Little People storybooks in one collector\'s bundle — Save R120! (VAT Included)',
            'description'   => 'Includes all 4 For Little People storybooks by Thabisile Sambo: The Perfect Christmas, I am Beautiful and So Are You!, The Story of a Hundred Dresses, and The Story of Bumble the Bee.',
            'image'         => 'flp-assets/ThePerfectChristmas_cover.png',
        ),
    );

    foreach ($catalog as $item) {
        $existing_id = wc_get_product_id_by_sku($item['sku']);
        $product = $existing_id ? wc_get_product($existing_id) : new WC_Product_Simple();
        if (!$product) {
            $product = new WC_Product_Simple();
        }
        $product->set_name($item['name']);
        $product->set_status('publish');
        $product->set_catalog_visibility('visible');
        $product->set_sku($item['sku']);
        $product->set_regular_price($item['regular_price']);
        if ($item['sale_price'] !== '') {
            $product->set_sale_price($item['sale_price']);
        }
        $product->set_short_description($item['short_desc']);
        $product->set_description($item['description']);
        $product->set_stock_status('instock');
        $product->set_tax_status('taxable');

        $img_id = flp_import_theme_image($item['image'], $item['name']);
        if ($img_id) {
            $product->set_image_id($img_id);
        }
        $product->save();
    }

    // 4. Create South Africa R50.00 Nationwide Courier Shipping Zone if not already created
    if (class_exists('WC_Shipping_Zones') && class_exists('WC_Shipping_Zone')) {
        $zones = WC_Shipping_Zones::get_zones();
        $has_za_zone = false;
        foreach ($zones as $z) {
            if (isset($z['zone_name']) && stripos($z['zone_name'], 'South Africa') !== false) {
                $has_za_zone = true;
                break;
            }
        }
        if (!$has_za_zone) {
            $zone = new WC_Shipping_Zone();
            $zone->set_zone_name('South Africa');
            $zone->add_location('ZA', 'country');
            $zone->save();
            $instance_id = $zone->add_shipping_method('flat_rate');
            if ($instance_id) {
                update_option('woocommerce_flat_rate_' . $instance_id . '_settings', array(
                    'title'      => 'Nationwide Courier Delivery (VAT Included)',
                    'tax_status' => 'none',
                    'cost'       => '50.00',
                ));
            }
        }
    }

    // 5. Ensure a "Home" Page Exists and Is Set as Static Front Page
    $front_page_id = (int) get_option('page_on_front');
    if (!$front_page_id || get_post_status($front_page_id) !== 'publish') {
        $existing_home = get_page_by_path('home');
        if ($existing_home) {
            $front_page_id = (int) $existing_home->ID;
        } else {
            $front_page_id = (int) wp_insert_post(array(
                'post_title'  => 'Home',
                'post_name'   => 'home',
                'post_status' => 'publish',
                'post_type'   => 'page',
            ));
        }
        if ($front_page_id > 0) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $front_page_id);
        }
    }

    // Flush rewrite rules so Shop / Cart / Checkout URLs work cleanly
    flush_rewrite_rules();

    update_option('flp_store_setup_completed', '1');
    wp_safe_redirect(admin_url('themes.php?flp_setup_done=1'));
    exit;
}
add_action('admin_post_flp_run_store_setup', 'flp_handle_run_store_setup');
