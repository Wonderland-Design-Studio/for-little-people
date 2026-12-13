<?php
/**
 * Standard WordPress Page Template (also renders WooCommerce Cart, Checkout, My Account pages)
 */
get_header();
?>
<main class="flp-wp-page-main">
    <div class="container">
        <div class="flp-wp-page-card">
            <?php while (have_posts()) : the_post(); ?>
                <div class="flp-wp-page-header">
                    <h1><?php the_title(); ?></h1>
                    <a href="<?php echo esc_url(home_url('/#our-books')); ?>" class="btn btn-secondary" style="padding: 9px 20px; font-size: 0.88rem;">&larr; Continue Browsing Books</a>
                </div>
                <div class="flp-wp-page-content">
                    <?php the_content(); ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</main>
<?php
get_footer();
