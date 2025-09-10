<?php
/**
 * Single template for Foreninger
 * Template Name: Single Forening
 */

get_header(); ?>

<main id="primary" class="site-main">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('single-forening'); ?>>
            <?php include plugin_dir_path(__FILE__) . 'bef-cpt-header.php'; ?>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; endif; ?>
</main>



<?php get_footer(); ?>
