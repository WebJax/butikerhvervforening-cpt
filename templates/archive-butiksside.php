<?php
/**
 * Archive template for Butikker
 * Template Name: Butikker Archive
 */

get_header(); ?>

<main id="primary" class="site-main">
    <header class="page-header">
        <h1 class="page-title"><?php post_type_archive_title(); ?></h1>
        <?php
        $description = get_the_archive_description();
        if ($description) {
            echo '<div class="archive-description">' . $description . '</div>';
        }
        ?>
    </header>

    <?php if (have_posts()) : ?>
        <div class="butikker-archive-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('butik-card'); ?>>
                    <div class="butik-card-content">
                        <?php 
                        // Logo
                        $logo_id = get_post_meta(get_the_ID(), '_logo_id', true);
                        if ($logo_id) {
                            $logo_url = wp_get_attachment_image_url($logo_id, 'medium');
                            echo '<div class="butik-logo"><img src="' . esc_url($logo_url) . '" alt="' . get_the_title() . ' logo" /></div>';
                        }
                        ?>
                        
                        <h2 class="butik-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        
                        <?php
                        // Kontakt info
                        $address = get_post_meta(get_the_ID(), '_address', true);
                        $postal = get_post_meta(get_the_ID(), '_postal', true);
                        $city = get_post_meta(get_the_ID(), '_city', true);
                        $phone = get_post_meta(get_the_ID(), '_phone', true);
                        
                        if ($address || $postal || $city) {
                            echo '<div class="butik-address">';
                            if ($address) echo '<div>' . esc_html($address) . '</div>';
                            if ($postal || $city) echo '<div>' . esc_html($postal . ' ' . $city) . '</div>';
                            if ($phone) echo '<div>Tlf: ' . esc_html($phone) . '</div>';
                            echo '</div>';
                        }
                        ?>
                        
                        <div class="butik-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <?php
                        // Social links
                        $facebook = get_post_meta(get_the_ID(), '_facebook', true);
                        $instagram = get_post_meta(get_the_ID(), '_instagram', true);
                        $website = get_post_meta(get_the_ID(), '_website', true);
                        $email = get_post_meta(get_the_ID(), '_email', true);
                        
                        if ($facebook || $instagram || $website || $email) {
                            echo '<div class="butik-social-links">';
                            if ($website) echo '<a href="' . esc_url($website) . '" target="_blank" rel="noopener">Website</a>';
                            if ($facebook) echo '<a href="' . esc_url($facebook) . '" target="_blank" rel="noopener">Facebook</a>';
                            if ($instagram) echo '<a href="' . esc_url($instagram) . '" target="_blank" rel="noopener">Instagram</a>';
                            if ($email) echo '<a href="mailto:' . esc_attr($email) . '">Email</a>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        
        <?php the_posts_navigation(); ?>
        
    <?php else : ?>
        <p><?php esc_html_e('Ingen butikker fundet.', 'butikerhvervforening-cpt'); ?></p>
    <?php endif; ?>
</main>

<style>
.butikker-archive-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    margin: 2rem 0;
}

.butik-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 1.5rem;
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.butik-logo img {
    max-width: 100px;
    height: auto;
    margin-bottom: 1rem;
}

.butik-title {
    margin: 0 0 1rem 0;
    font-size: 1.2rem;
}

.butik-title a {
    text-decoration: none;
    color: #333;
}

.butik-address {
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: #666;
}

.butik-social-links {
    margin-top: 1rem;
}

.butik-social-links a {
    display: inline-block;
    margin-right: 0.5rem;
    padding: 0.25rem 0.5rem;
    background: #f0f0f0;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.8rem;
}
</style>

<?php get_footer(); ?>
