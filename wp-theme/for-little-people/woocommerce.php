<?php
/**
 * WooCommerce Shop, Archive & Single Product Template
 */
get_header();
?>
<main class="flp-wp-page-main">
    <div class="container">
        <div class="flp-wp-page-card">
            <?php if (function_exists('woocommerce_content')) : ?>
                <?php woocommerce_content(); ?>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php
get_footer();
