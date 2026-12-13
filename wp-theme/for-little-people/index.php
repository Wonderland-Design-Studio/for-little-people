<?php
/**
 * Fallback Index Template
 */
if (is_front_page()) {
    get_template_part('front-page');
    return;
}
get_header();
?>
<main class="flp-wp-page-main">
    <div class="container">
        <div class="flp-wp-page-card">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article style="margin-bottom: 36px;">
                        <h2 style="margin-bottom: 12px;"><a href="<?php the_permalink(); ?>" style="color: inherit; text-decoration: none;"><?php the_title(); ?></a></h2>
                        <div><?php the_content(); ?></div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p>No content found.</p>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php
get_footer();
