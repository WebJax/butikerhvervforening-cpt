            <header class="entry-header">
                <?php edit_post_link('Rediger', '<span class="edit-link">', '</span>'); ?>
                <?php
                // Display featured image if it exists
                if (has_post_thumbnail()) {
                    $featured_image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    if ($featured_image_url) : ?>
                        <div class="bef-cpt-header-image">
                            <img src="<?php echo esc_url($featured_image_url); ?>" alt="<?php the_title(); ?>">
                        </div>
                    <?php endif;
                }
                ?>
                <h1 class="bef-cpt-entry-title"><?php the_title(); ?></h1>
                <div class="bef-cpt-meta-info">
                    <div class="bef-cpt-contact-info">
                        <h3>Kontaktinformation</h3>
                        <?php
                        $name = get_post_meta(get_the_ID(), '_name', true);
                        $address = get_post_meta(get_the_ID(), '_address', true);
                        $postal = get_post_meta(get_the_ID(), '_postal', true);
                        $city = get_post_meta(get_the_ID(), '_city', true);
                        $phone = get_post_meta(get_the_ID(), '_phone', true);
                        $email = get_post_meta(get_the_ID(), '_email', true);
                        $show_email = get_post_meta(get_the_ID(), '_show_email', true);

                        if ($name) echo '<p class="bef-cpt-name">' . esc_html($name) . '</p>';
                        if ($address) echo '<p class="bef-cpt-address">' . esc_html($address) . '</p>';
                        if ($postal || $city) echo '<p class="bef-cpt-location">' . esc_html($postal . ' ' . $city) . '</p>';
                        if ($phone) echo '<p class="bef-cpt-phone"><a href="tel:' . esc_html($phone) . '">' . esc_html($phone) . '</a></p>';
                        if ($email && (get_post_type() !== 'foreningsside' || $show_email === 'yes')) {
                            echo '<p class="bef-cpt-email"><a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></p>';
                        }
                        ?>
                    </div>
                    
                    <?php
                    // Social links with SVG icons
                    $facebook = get_post_meta(get_the_ID(), '_facebook', true);
                    $instagram = get_post_meta(get_the_ID(), '_instagram', true);
                    $website = get_post_meta(get_the_ID(), '_website', true);
                    $email = get_post_meta(get_the_ID(), '_email', true);
                    $show_email = get_post_meta(get_the_ID(), '_show_email', true);
                    
                    if ($facebook || $instagram || $website || ($email && (get_post_type() !== 'foreningsside' || $show_email === 'yes'))) {
                        echo '<div class="bef-cpt-social-section">';
                        echo '<h3>Find os på</h3>';
                        echo '<div class="bef-cpt-social-links">';
                        
                        if ($website) {
                            echo '<a href="' . esc_url($website) . '" target="_blank" rel="noopener" class="social-link website">';
                            echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>';
                            echo 'Website</a>';
                        }
                        
                        if ($facebook) {
                            echo '<a href="' . esc_url($facebook) . '" target="_blank" rel="noopener" class="social-link facebook">';
                            echo '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 26 26"><path d="M23.214,2.25H2.786A2.786,2.786,0,0,0,0,5.036V25.464A2.786,2.786,0,0,0,2.786,28.25h7.965V19.411H7.095V15.25h3.656V12.079c0-3.607,2.147-5.6,5.436-5.6a22.15,22.15,0,0,1,3.222.281V10.3H17.595a2.08,2.08,0,0,0-2.346,2.248v2.7h3.992L18.6,19.411H15.249V28.25h7.965A2.786,2.786,0,0,0,26,25.464V5.036A2.786,2.786,0,0,0,23.214,2.25Z" transform="translate(0 -2.25)" fill="#fff"/></svg>';
                            echo 'Facebook</a>';
                        }
                        
                        if ($instagram) {
                            echo '<a href="' . esc_url($instagram) . '" target="_blank" rel="noopener" class="social-link instagram">';
                            echo '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 26 26"><g transform="translate(0)"><path d="M13,8.572a6.666,6.666,0,1,0,6.665,6.666A6.655,6.655,0,0,0,13,8.572Zm0,11a4.334,4.334,0,1,1,4.333-4.334A4.341,4.341,0,0,1,13,19.572ZM21.489,8.3a1.554,1.554,0,1,1-1.554-1.555A1.551,1.551,0,0,1,21.489,8.3ZM25.9,9.877a7.7,7.7,0,0,0-2.1-5.448,7.742,7.742,0,0,0-5.447-2.1c-2.146-.122-8.579-.122-10.725,0A7.731,7.731,0,0,0,2.186,4.423a7.721,7.721,0,0,0-2.1,5.448c-.122,2.147-.122,8.581,0,10.727a7.7,7.7,0,0,0,2.1,5.448,7.752,7.752,0,0,0,5.447,2.1c2.146.122,8.579.122,10.725,0a7.692,7.692,0,0,0,5.447-2.1A7.746,7.746,0,0,0,25.9,20.6c.122-2.147.122-8.575,0-10.721ZM23.131,22.9a4.387,4.387,0,0,1-2.471,2.471c-1.711.679-5.771.522-7.662.522s-5.957.151-7.662-.522A4.387,4.387,0,0,1,2.864,22.9c-.679-1.711-.522-5.773-.522-7.664s-.151-5.958.522-7.664A4.387,4.387,0,0,1,5.335,5.1C7.046,4.423,11.107,4.58,13,4.58s5.957-.151,7.662.522a4.387,4.387,0,0,1,2.471,2.471c.679,1.711.522,5.773.522,7.664S23.809,21.2,23.131,22.9Z" transform="translate(0.005 -2.238)" fill="#fff"/></g></svg>';
                            echo 'Instagram</a>';
                        }
                        
                        if ($email && (get_post_type() !== 'foreningsside' || $show_email === 'yes')) {
                            echo '<a href="mailto:' . esc_attr($email) . '" class="social-link email">';
                            echo '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="15" viewBox="0 0 34.667 26"><path d="M34.01,13.085a.408.408,0,0,1,.657.318V27.25a3.251,3.251,0,0,1-3.25,3.25H3.25A3.251,3.251,0,0,1,0,27.25V13.41a.4.4,0,0,1,.657-.318c1.517,1.178,3.528,2.674,10.434,7.692,1.429,1.043,3.839,3.236,6.243,3.223,2.417.02,4.875-2.221,6.249-3.223C30.489,15.767,32.493,14.264,34.01,13.085ZM17.333,21.833c1.571.027,3.832-1.977,4.97-2.8,8.985-6.52,9.669-7.089,11.741-8.714a1.62,1.62,0,0,0,.623-1.28V7.75a3.251,3.251,0,0,0-3.25-3.25H3.25A3.251,3.251,0,0,0,0,7.75V9.036a1.63,1.63,0,0,0,.623,1.28c2.072,1.618,2.756,2.194,11.741,8.714C13.5,19.856,15.762,21.86,17.333,21.833Z" transform="translate(0 -4.5)" fill="#fff"/></svg>';
                            echo 'Email</a>';
                        }
                        
                        echo '</div>';
                        echo '</div>';
                    }
                    ?>

                    <?php
                    // Åbningstider
                    $opening_hours = get_post_meta(get_the_ID(), '_opening_hours', true);
                    if ($opening_hours) {
                        echo '<div class="bef-cpt-opening-hours">';
                        echo '<h3>Åbningstider</h3>';
                        echo wp_kses_post($opening_hours);
                        echo '</div>';
                    }
                    ?>

                    <?php 
                    // Logo sektion
                    $logo_id = get_post_meta(get_the_ID(), '_logo_id', true);
                    if ($logo_id) {
                        $logo_url = wp_get_attachment_image_url($logo_id, 'large');
                        echo '<div class="bef-cpt-logo"><img src="' . esc_url($logo_url) . '" alt="' . get_the_title() . ' logo" /></div>';
                    }
                    ?>
                </div>
            </header>