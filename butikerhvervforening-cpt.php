<?php
/*
Plugin Name: Butik- Erhverv- og ForeningsPosttypes
Description: Post Types til brug for Dianalund.dk
Version: 2.0.0
Author: Jaxweb
Author URI: https://jaxweb.dk
*/

if (!defined('ABSPATH')) exit;

class DianalundCPT {
    
    private $post_types = [
        'butiksside' => [
            'singular' => 'Tilføj ny Butik',
            'plural' => 'Butikker',
            'icon' => 'dashicons-store',
            'slug' => 'butik',
            'fields' => ['name', 'facebook', 'instagram', 'website', 'email', 'phone', 'address', 'postal', 'city', 'sub-type']
        ],
        'erhvervsside' => [
            'singular' => 'Tilføj nyt Erhverv',
            'plural' => 'Erhverv', 
            'icon' => 'dashicons-building',
            'slug' => 'erhverv',
            'fields' => ['name', 'facebook', 'instagram', 'website', 'email', 'phone', 'address', 'postal', 'city', 'sub-type']
        ],
        'foreningsside' => [
            'singular' => 'Tilføj ny Forening',
            'plural' => 'Foreninger',
            'icon' => 'dashicons-groups',
            'slug' => 'forening',
            'fields' => ['name', 'facebook', 'website', 'email', 'show_email', 'phone', 'address', 'postal', 'city', 'contact_date', 'return_date']
        ]
    ];

    public function __construct() {
        add_action('init', [$this, 'init']);
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post', [$this, 'save_meta']);
        add_action('admin_enqueue_scripts', [$this, 'admin_scripts']);
        add_action('wp_enqueue_scripts', [$this, 'frontend_scripts']);
        add_action('rest_api_init', [$this, 'register_rest_fields']);
        add_action('plugins_loaded', [$this, 'load_textdomain']);
        
        // Template loading
        add_filter('template_include', [$this, 'load_custom_templates']);
        
        // Migration admin menu
        add_action('admin_menu', [$this, 'add_migration_admin_page']);
        
        // Search modifications
        add_action('pre_get_posts', [$this, 'modify_search']);
        add_filter('posts_search_orderby', [$this, 'search_orderby']);
        
        // SEO meta description
        add_filter('wpseo_metadesc', [$this, 'custom_meta_desc'], 100, 1);
    }

    public function load_textdomain() {
        load_plugin_textdomain('butikerhvervforening-cpt', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }

    public function init() {
        $this->register_post_types();
        $this->register_blocks();
    }

    public function register_post_types() {
        foreach ($this->post_types as $post_type => $config) {
            register_post_type($post_type, [
                'labels' => $this->get_labels($config),
                'public' => true,
                'show_in_rest' => true,
                'supports' => ['title', 'editor', 'thumbnail'],
                'menu_icon' => $config['icon'],
                'rewrite' => ['slug' => $config['slug']],
                'has_archive' => true,
                'menu_position' => 20
            ]);
        }
    }

    private function get_labels($config) {
        return [
            'name' => $config['plural'],
            'singular_name' => $config['singular'],
            'add_new_item' => "{$config['singular']}",
            'edit_item' => "Ret {$config['singular']}",
            'view_item' => "Se {$config['singular']}",
            'all_items' => "Alle {$config['plural']}",
            'search_items' => "Søg {$config['plural']}"
        ];
    }

    public function add_meta_boxes() {
        foreach ($this->post_types as $post_type => $config) {
            add_meta_box(
                "{$post_type}_contact_info",
                'Kontaktinformation',
                [$this, 'render_contact_meta_box'],
                $post_type,
                'side',
                'high'
            );
            
            add_meta_box(
                "{$post_type}_opening_hours",
                'Åbningstider',
                [$this, 'render_opening_hours_meta_box'],
                $post_type,
                'normal',
                'high'
            );
            
            add_meta_box(
                "{$post_type}_logo",
                'Logo',
                [$this, 'render_logo_meta_box'],
                $post_type,
                'side',
                'default'
            );
        }
    }

    public function render_contact_meta_box($post) {
        wp_nonce_field('dianalund_cpt_meta', 'dianalund_cpt_nonce');
        $post_type = $post->post_type;
        $config = $this->post_types[$post_type];
        
        echo '<div class="form-table">';
        
        foreach ($config['fields'] as $field) {
            $value = get_post_meta($post->ID, "_{$field}", true);
            $label = $this->get_field_label($field);
            $input_type = $this->get_input_type($field);
            
            echo "<div class='form-group'><label for='{$field}'>{$label}</label>";
            
            if ($field === 'contact_date') {
                echo "<input type='text' id='{$field}' name='{$field}' value='{$value}' class='kontaktdato' />";
            } elseif ($field === 'return_date') {
                echo "<input type='text' id='{$field}' name='{$field}' value='{$value}' class='kontaktdato' />";
            } elseif ($field === 'show_email') {
                echo "<input type='checkbox' id='{$field}' name='{$field}' value='yes' " . checked('yes', $value, false) . " /> Vis email på frontend";
            } elseif ($field === 'sub-type') {
                $options = ['Ingen', 'Sølv', 'Guld', 'Platin', 'Andet'];
                echo "<select id='{$field}' name='{$field}' style='width: 100%;'>";
                echo "<option value=''>Vælg type</option>";
                foreach ($options as $option) {
                    $selected = ($value === $option) ? 'selected' : '';
                    echo "<option value='{$option}' {$selected}>{$option}</option>";
                }
                echo "</select>";
            } else {
                echo "<input type='{$input_type}' id='{$field}' name='{$field}' value='{$value}' style='width: 100%;' />";
            }
            
            echo "</div>";
        }

        echo '</div>';
    }

    public function render_logo_meta_box($post) {
        $logo_id = get_post_meta($post->ID, '_logo_id', true);
        $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'medium') : '';
        
        echo '<div id="logo-container">';
        if ($logo_url) {
            echo "<img src='{$logo_url}' style='max-width: 100%; height: auto;' />";
        }
        echo '</div>';
        
        echo '<input type="hidden" id="logo_id" name="logo_id" value="' . $logo_id . '" />';
        echo '<button type="button" class="button" id="upload-logo">Vælg Logo</button>';
        if ($logo_id) {
            echo ' <button type="button" class="button" id="remove-logo">Fjern Logo</button>';
        }
    }

    private function get_field_label($field) {
        $labels = [
            'name' => 'Navn',
            'facebook' => 'Facebook URL',
            'instagram' => 'Instagram URL',
            'website' => 'Hjemmeside URL',
            'email' => 'Email',
            'show_email' => 'Vis email',
            'phone' => 'Telefon',
            'address' => 'Adresse',
            'postal' => 'Postnummer',
            'city' => 'By',
            'contact_date' => 'Sidst kontaktet',
            'return_date' => 'Vendt tilbage'
        ];
        
        return $labels[$field] ?? ucfirst($field);
    }

    private function get_input_type($field) {
        return in_array($field, ['email']) ? $field : 'text';
    }

    public function save_meta($post_id) {
        if (!isset($_POST['dianalund_cpt_nonce']) || 
            !wp_verify_nonce($_POST['dianalund_cpt_nonce'], 'dianalund_cpt_meta')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!current_user_can('edit_post', $post_id)) return;

        $post_type = get_post_type($post_id);
        if (!array_key_exists($post_type, $this->post_types)) return;

        $config = $this->post_types[$post_type];
        
        // Save contact fields
        foreach ($config['fields'] as $field) {
            if ($field === 'show_email') {
                // Handle checkbox
                $value = isset($_POST[$field]) ? 'yes' : '';
                update_post_meta($post_id, "_{$field}", $value);
            } elseif (isset($_POST[$field])) {
                update_post_meta($post_id, "_{$field}", sanitize_text_field($_POST[$field]));
            }
        }
        
        // Save logo
        if (isset($_POST['logo_id'])) {
            update_post_meta($post_id, '_logo_id', intval($_POST['logo_id']));
        }
        
        // Save opening hours
        if (isset($_POST['dianalund_cpt_opening_hours_nonce']) && 
            wp_verify_nonce($_POST['dianalund_cpt_opening_hours_nonce'], 'dianalund_cpt_opening_hours')) {
            
            if (isset($_POST['show_opening_hours'])) {
                update_post_meta($post_id, '_show_opening_hours', 'skalvises');
            } else {
                update_post_meta($post_id, '_show_opening_hours', '');
            }
            
            if (isset($_POST['opening_hours'])) {
                update_post_meta($post_id, '_opening_hours', wp_kses_post($_POST['opening_hours']));
            }
        }
    }

    public function admin_scripts($hook) {
        global $post_type;
        
        if (!array_key_exists($post_type, $this->post_types)) return;
        
        // jQuery UI Datepicker
        wp_enqueue_script('jquery-ui-datepicker');
        wp_enqueue_style('jquery-ui-datepicker');
        
        // Media uploader
        wp_enqueue_media();
        
        // Custom admin script
        wp_enqueue_script(
            'dianalund-cpt-admin',
            plugins_url('js/admin.js', __FILE__),
            ['jquery', 'jquery-ui-datepicker'],
            '2.0.0',
            true
        );
        
        // Admin styles
        wp_enqueue_style(
            'dianalund-cpt-admin',
            plugins_url('css/admin.css', __FILE__),
            [],
            '2.0.0'
        );
    }

    public function frontend_scripts() {
        wp_enqueue_style(
            'dianalund-cpt-frontend',
            plugins_url('css/frontend.css', __FILE__),
            [],
            '2.0.0'
        );
        
        // Check if any page contains the profile card block
        $has_profile_card = false;
        
        if (is_singular() && function_exists('has_block')) {
            global $post;
            if (has_block('butikerhvervforening-cpt/profile-card', $post->post_content)) {
                $has_profile_card = true;
            }
        }
        
        // Also check for shortcodes or widgets that might contain the block
        if (!$has_profile_card) {
            global $wp_query;
            if (isset($wp_query->posts)) {
                foreach ($wp_query->posts as $post) {
                    if (function_exists('has_block') && has_block('butikerhvervforening-cpt/profile-card', $post->post_content)) {
                        $has_profile_card = true;
                        break;
                    }
                }
            }
        }
        
        // Enqueue profile card styles and scripts if block is present
        if ($has_profile_card) {
            wp_enqueue_style(
                'butikerhvervforening-cpt-blocks-style',
                plugins_url('css/blocks.css', __FILE__),
                [],
                '2.0.0'
            );
            
            wp_enqueue_script(
                'butikerhvervforening-cpt-profile-card',
                plugins_url('js/profile-card.js', __FILE__),
                [],
                '2.0.0',
                true
            );
        }
    }

    public function register_blocks() {
        if (!function_exists('register_block_type')) return;
        
        // Register built blocks script
        wp_register_script(
            'butikerhvervforening-cpt-blocks',
            plugins_url('build/index.js', __FILE__),
            [
                'wp-blocks',
                'wp-i18n',
                'wp-element',
                'wp-components',
                'wp-block-editor',
                'wp-api-fetch'
            ],
            filemtime(plugin_dir_path(__FILE__) . 'build/index.js')
        );

        // Register blocks styles
        wp_register_style(
            'butikerhvervforening-cpt-blocks-style',
            plugins_url('css/blocks.css', __FILE__),
            [],
            '2.0.0'
        );

        // Register Profile Card Block
        register_block_type('butikerhvervforening-cpt/profile-card', [
            'editor_script' => 'butikerhvervforening-cpt-blocks',
            'style' => 'butikerhvervforening-cpt-blocks-style',
            'render_callback' => [$this, 'render_profile_card_block'],
            'attributes' => [
                'postId' => ['type' => 'string', 'default' => ''],
                'postType' => ['type' => 'string', 'default' => 'butiksside'],
                'showLogo' => ['type' => 'boolean', 'default' => true],
                'showFeaturedImage' => ['type' => 'boolean', 'default' => true],
                'showContact' => ['type' => 'boolean', 'default' => true],
                'showSocial' => ['type' => 'boolean', 'default' => true],
                'cardStyle' => ['type' => 'string', 'default' => 'standard']
            ]
        ]);
        
        // Old block for backwards compatibility
        wp_register_script(
            'dianalund-cpt-block',
            plugins_url('blocks/cpt-display/block.js', __FILE__),
            [
                'wp-blocks',
                'wp-i18n',
                'wp-element',
                'wp-components',
                'wp-block-editor',
                'wp-api-fetch'
            ],
            '2.0.0'
        );

        wp_register_style(
            'dianalund-cpt-block-style',
            plugins_url('blocks/cpt-display/style.css', __FILE__),
            [],
            '2.0.0'
        );

        register_block_type('dianalund/cpt-display', [
            'editor_script' => 'dianalund-cpt-block',
            'style' => 'dianalund-cpt-block-style',
            'render_callback' => [$this, 'render_cpt_block'],
            'attributes' => [
                'postId' => ['type' => 'string', 'default' => ''],
                'showLogo' => ['type' => 'boolean', 'default' => true],
                'showName' => ['type' => 'boolean', 'default' => true],
                'showFacebook' => ['type' => 'boolean', 'default' => true],
                'showInstagram' => ['type' => 'boolean', 'default' => true],
                'showWebsite' => ['type' => 'boolean', 'default' => true],
                'showEmail' => ['type' => 'boolean', 'default' => true]
            ]
        ]);
    }

    public function render_profile_card_block($attributes) {
        if (empty($attributes['postId'])) {
            return '<div class="bef-profile-card-placeholder"><p>' . __('Vælg et indlæg i block indstillingerne.', 'butikerhvervforening-cpt') . '</p></div>';
        }

        $post_id = intval($attributes['postId']);
        $post = get_post($post_id);
        
        if (!$post || !array_key_exists($post->post_type, $this->post_types)) {
            return '<div class="bef-profile-card-error"><p>' . __('Indlæg ikke fundet eller ugyldig post type.', 'butikerhvervforening-cpt') . '</p></div>';
        }

        $show_logo = $attributes['showLogo'] ?? true;
        $show_featured_image = $attributes['showFeaturedImage'] ?? true;
        $show_contact = $attributes['showContact'] ?? true;
        $show_social = $attributes['showSocial'] ?? true;
        $card_style = $attributes['cardStyle'] ?? 'standard';

        $output = '<div class="bef-profile-card bef-profile-card--' . esc_attr($card_style) . '" data-post-id="' . $post_id . '">';
        
        // Make entire card clickable
        $output .= '<a href="' . get_permalink($post_id) . '" class="bef-profile-card__link">';
        
        // Featured Image first - takes full width at top (30% of card height)
        if ($show_featured_image && has_post_thumbnail($post_id)) {
            $output .= '<div class="bef-profile-card__featured-image">';
            $featured_image = get_the_post_thumbnail($post_id, 'large', [
                'alt' => get_the_title($post_id),
                'class' => 'bef-featured-img'
            ]);
            $output .= $featured_image;
            $output .= '</div>';
        }
        
        // Header section with margins
        $output .= '<div class="bef-profile-card__header">';
        
        // Title container with logo beside title
        $output .= '<div class="bef-profile-card__title-container">';
        
        // Logo beside title
        if ($show_logo) {
            $logo_id = get_post_meta($post_id, '_logo_id', true);
            if ($logo_id) {
                $logo_url = wp_get_attachment_image_url($logo_id, 'thumbnail');
                if ($logo_url) {
                    $output .= '<div class="bef-profile-card__logo">';
                    $output .= '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr(get_the_title($post_id) . ' logo') . '" />';
                    $output .= '</div>';
                }
            }
        }
        
        // Title
        $name = get_post_meta($post_id, '_name', true) ?: get_the_title($post_id);
        $output .= '<h3 class="bef-profile-card__title">' . esc_html($name) . '</h3>';
        
        $output .= '</div>'; // End title container
        
        $output .= '</div>'; // End header
        
        // Contact information
        if ($show_contact) {
            $output .= '<div class="bef-profile-card__contact">';
            
            // Address
            $address = get_post_meta($post_id, '_address', true);
            $postal = get_post_meta($post_id, '_postal', true);
            $city = get_post_meta($post_id, '_city', true);
            
            if ($address && $postal && $city) {
                $output .= '<div class="bef-profile-card__address">';
                $output .= '<strong>' . __('Adresse:', 'butikerhvervforening-cpt') . '</strong><br />';
                $output .= esc_html($address) . '<br />';
                $output .= esc_html($postal) . ' ' . esc_html($city);
                $output .= '</div>';
            }
            
            // Phone
            $phone = get_post_meta($post_id, '_phone', true);
            if ($phone) {
                $output .= '<div class="bef-profile-card__phone">';
                $output .= '<strong>' . __('Telefon:', 'butikerhvervforening-cpt') . '</strong> ';
                $output .= '<a href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a>';
                $output .= '</div>';
            }
            
            // Email
            $email = get_post_meta($post_id, '_email', true);
            $show_email_meta = get_post_meta($post_id, '_show_email', true);
            
            if ($email && ($show_email_meta === 'yes' || $post->post_type !== 'foreningsside')) {
                $output .= '<div class="bef-profile-card__email">';
                $output .= '<strong>' . __('Email:', 'butikerhvervforening-cpt') . '</strong> ';
                $output .= '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
                $output .= '</div>';
            }
            
            $output .= '</div>'; // End contact
        }
        
        $output .= '</a>'; // End main clickable area
        
        // Social links (outside clickable area to allow separate navigation)
        if ($show_social) {
            $social_links = [];
            
            $website = get_post_meta($post_id, '_website', true);
            $facebook = get_post_meta($post_id, '_facebook', true);
            $instagram = get_post_meta($post_id, '_instagram', true);
            
            if ($website || $facebook || $instagram) {
                $output .= '<div class="bef-profile-card__social">';
                
                if ($website) {
                    $output .= '<a href="' . esc_url($website) . '" target="_blank" rel="noopener noreferrer" class="bef-social-link bef-social-link--website" onclick="event.stopPropagation();" title="' . __('Hjemmeside', 'butikerhvervforening-cpt') . '">';
                    $output .= $this->get_website_icon();
                    $output .= '<span>' . __('Hjemmeside', 'butikerhvervforening-cpt') . '</span>';
                    $output .= '</a>';
                }
                
                if ($facebook) {
                    $output .= '<a href="' . esc_url($facebook) . '" target="_blank" rel="noopener noreferrer" class="bef-social-link bef-social-link--facebook" onclick="event.stopPropagation();" title="' . __('Facebook', 'butikerhvervforening-cpt') . '">';
                    $output .= $this->get_facebook_icon();
                    $output .= '<span>' . __('Facebook', 'butikerhvervforening-cpt') . '</span>';
                    $output .= '</a>';
                }
                
                if ($instagram) {
                    $output .= '<a href="' . esc_url($instagram) . '" target="_blank" rel="noopener noreferrer" class="bef-social-link bef-social-link--instagram" onclick="event.stopPropagation();" title="' . __('Instagram', 'butikerhvervforening-cpt') . '">';
                    $output .= $this->get_instagram_icon();
                    $output .= '<span>' . __('Instagram', 'butikerhvervforening-cpt') . '</span>';
                    $output .= '</a>';
                }
                
                $output .= '</div>'; // End social
            }
        }
        
        // Footer
        $output .= '<div class="bef-profile-card__footer">';
        $output .= '<span class="bef-profile-card__cta">' . __('Klik for at se profil', 'butikerhvervforening-cpt') . '</span>';
        $output .= '</div>';
        
        $output .= '</div>'; // End profile card
        
        return $output;
    }

    private function get_facebook_icon() {
        return '<svg class="bef-social-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 26 26"><path d="M23.214,2.25H2.786A2.786,2.786,0,0,0,0,5.036V25.464A2.786,2.786,0,0,0,2.786,28.25h7.965V19.411H7.095V15.25h3.656V12.079c0-3.607,2.147-5.6,5.436-5.6a22.15,22.15,0,0,1,3.222.281V10.3H17.595a2.08,2.08,0,0,0-2.346,2.248v2.7h3.992L18.6,19.411H15.249V28.25h7.965A2.786,2.786,0,0,0,26,25.464V5.036A2.786,2.786,0,0,0,23.214,2.25Z" transform="translate(0 -2.25)" fill="currentColor"/></svg>';
    }

    private function get_instagram_icon() {
        return '<svg class="bef-social-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 26 26"><g transform="translate(0)"><path d="M13,8.572a6.666,6.666,0,1,0,6.665,6.666A6.655,6.655,0,0,0,13,8.572Zm0,11a4.334,4.334,0,1,1,4.333-4.334A4.341,4.341,0,0,1,13,19.572ZM21.489,8.3a1.554,1.554,0,1,1-1.554-1.555A1.551,1.551,0,0,1,21.489,8.3ZM25.9,9.877a7.7,7.7,0,0,0-2.1-5.448,7.742,7.742,0,0,0-5.447-2.1c-2.146-.122-8.579-.122-10.725,0A7.731,7.731,0,0,0,2.186,4.423a7.721,7.721,0,0,0-2.1,5.448c-.122,2.147-.122,8.581,0,10.727a7.7,7.7,0,0,0,2.1,5.448,7.752,7.752,0,0,0,5.447,2.1c2.146.122,8.579.122,10.725,0a7.692,7.692,0,0,0,5.447-2.1A7.746,7.746,0,0,0,25.9,20.6c.122-2.147.122-8.575,0-10.721ZM23.131,22.9a4.387,4.387,0,0,1-2.471,2.471c-1.711.679-5.771.522-7.662.522s-5.957.151-7.662-.522A4.387,4.387,0,0,1,2.864,22.9c-.679-1.711-.522-5.773-.522-7.664s-.151-5.958.522-7.664A4.387,4.387,0,0,1,5.335,5.1C7.046,4.423,11.107,4.58,13,4.58s5.957-.151,7.662.522a4.387,4.387,0,0,1,2.471,2.471c.679,1.711.522,5.773.522,7.664S23.809,21.2,23.131,22.9Z" transform="translate(0.005 -2.238)" fill="currentColor"/></g></svg>';
    }

    private function get_website_icon() {
        return '<svg class="bef-social-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>';
    }

    public function render_cpt_block($attributes) {
        if (empty($attributes['postId'])) return '<p>Vælg et indlæg i block indstillingerne.</p>';

        $post_id = intval($attributes['postId']);
        $post = get_post($post_id);
        
        if (!$post) return '<p>Indlæg ikke fundet.</p>';

        $output = '<div class="dianalund-cpt-display">';
        
        // Logo and name link
        if ($attributes['showLogo'] || $attributes['showName']) {
            $output .= '<a href="' . get_permalink($post_id) . '" class="cpt-main-link">';
            
            if ($attributes['showLogo']) {
                $logo_id = get_post_meta($post_id, '_logo_id', true);
                if ($logo_id) {
                    $logo_url = wp_get_attachment_image_url($logo_id, 'medium');
                    $output .= '<div class="cpt-logo"><img src="' . $logo_url . '" alt="' . get_the_title($post_id) . ' logo" /></div>';
                }
            }
            
            if ($attributes['showName']) {
                $output .= '<div class="cpt-name">' . get_the_title($post_id) . '</div>';
            }
            
            $output .= '</a>';
        }
        
        // Social links with SVG icons
        $social_links = [];
        
        if ($attributes['showFacebook'] && $facebook = get_post_meta($post_id, '_facebook', true)) {
            $facebook_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 26 26"><path d="M23.214,2.25H2.786A2.786,2.786,0,0,0,0,5.036V25.464A2.786,2.786,0,0,0,2.786,28.25h7.965V19.411H7.095V15.25h3.656V12.079c0-3.607,2.147-5.6,5.436-5.6a22.15,22.15,0,0,1,3.222.281V10.3H17.595a2.08,2.08,0,0,0-2.346,2.248v2.7h3.992L18.6,19.411H15.249V28.25h7.965A2.786,2.786,0,0,0,26,25.464V5.036A2.786,2.786,0,0,0,23.214,2.25Z" transform="translate(0 -2.25)" fill="#fff"/></svg>';
            $social_links[] = '<a href="' . esc_url($facebook) . '" class="social-icon facebook" target="_blank" rel="noopener">' . $facebook_svg . 'Facebook</a>';
        }
        
        if ($attributes['showInstagram'] && $instagram = get_post_meta($post_id, '_instagram', true)) {
            $instagram_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 26 26"><g transform="translate(0)"><path d="M13,8.572a6.666,6.666,0,1,0,6.665,6.666A6.655,6.655,0,0,0,13,8.572Zm0,11a4.334,4.334,0,1,1,4.333-4.334A4.341,4.341,0,0,1,13,19.572ZM21.489,8.3a1.554,1.554,0,1,1-1.554-1.555A1.551,1.551,0,0,1,21.489,8.3ZM25.9,9.877a7.7,7.7,0,0,0-2.1-5.448,7.742,7.742,0,0,0-5.447-2.1c-2.146-.122-8.579-.122-10.725,0A7.731,7.731,0,0,0,2.186,4.423a7.721,7.721,0,0,0-2.1,5.448c-.122,2.147-.122,8.581,0,10.727a7.7,7.7,0,0,0,2.1,5.448,7.752,7.752,0,0,0,5.447,2.1c2.146.122,8.579.122,10.725,0a7.692,7.692,0,0,0,5.447-2.1A7.746,7.746,0,0,0,25.9,20.6c.122-2.147.122-8.575,0-10.721ZM23.131,22.9a4.387,4.387,0,0,1-2.471,2.471c-1.711.679-5.771.522-7.662.522s-5.957.151-7.662-.522A4.387,4.387,0,0,1,2.864,22.9c-.679-1.711-.522-5.773-.522-7.664s-.151-5.958.522-7.664A4.387,4.387,0,0,1,5.335,5.1C7.046,4.423,11.107,4.58,13,4.58s5.957-.151,7.662.522a4.387,4.387,0,0,1,2.471,2.471c.679,1.711.522,5.773.522,7.664S23.809,21.2,23.131,22.9Z" transform="translate(0.005 -2.238)" fill="#fff"/></g></svg>';
            $social_links[] = '<a href="' . esc_url($instagram) . '" class="social-icon instagram" target="_blank" rel="noopener">' . $instagram_svg . 'Instagram</a>';
        }
        
        if ($attributes['showWebsite'] && $website = get_post_meta($post_id, '_website', true)) {
            $website_svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>';
            $social_links[] = '<a href="' . esc_url($website) . '" class="social-icon website" target="_blank" rel="noopener">' . $website_svg . 'Website</a>';
        }
        
        if ($attributes['showEmail'] && $email = get_post_meta($post_id, '_email', true)) {
            $email_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="15" viewBox="0 0 34.667 26"><path d="M34.01,13.085a.408.408,0,0,1,.657.318V27.25a3.251,3.251,0,0,1-3.25,3.25H3.25A3.251,3.251,0,0,1,0,27.25V13.41a.4.4,0,0,1,.657-.318c1.517,1.178,3.528,2.674,10.434,7.692,1.429,1.043,3.839,3.236,6.243,3.223,2.417.02,4.875-2.221,6.249-3.223C30.489,15.767,32.493,14.264,34.01,13.085ZM17.333,21.833c1.571.027,3.832-1.977,4.97-2.8,8.985-6.52,9.669-7.089,11.741-8.714a1.62,1.62,0,0,0,.623-1.28V7.75a3.251,3.251,0,0,0-3.25-3.25H3.25A3.251,3.251,0,0,0,0,7.75V9.036a1.63,1.63,0,0,0,.623,1.28c2.072,1.618,2.756,2.194,11.741,8.714C13.5,19.856,15.762,21.86,17.333,21.833Z" transform="translate(0 -4.5)" fill="#fff"/></svg>';
            $social_links[] = '<a href="mailto:' . esc_attr($email) . '" class="social-icon email">' . $email_svg . 'Email</a>';
        }
        
        if (!empty($social_links)) {
            $output .= '<div class="cpt-social-links">' . implode('', $social_links) . '</div>';
        }
        
        $output .= '</div>';
        
        return $output;
    }

    public function register_rest_fields() {
        foreach ($this->post_types as $post_type => $config) {
            // Logo URL
            register_rest_field($post_type, 'logo_url', [
                'get_callback' => function($post) {
                    $logo_id = get_post_meta($post['id'], '_logo_id', true);
                    return $logo_id ? wp_get_attachment_image_url($logo_id, 'medium') : '';
                }
            ]);

            // Contact fields
            foreach ($config['fields'] as $field) {
                register_rest_field($post_type, $field, [
                    'get_callback' => function($post) use ($field) {
                        return get_post_meta($post['id'], "_{$field}", true);
                    }
                ]);
            }
        }
    }

    public function modify_search($query) {
        if ($query->is_search()) {
            $query->set('orderby', 'relevance');
        }
    }

    public function search_orderby($search_orderby) {
        global $wpdb;
        return "{$wpdb->posts}.post_type LIKE 'erhvervsside' DESC, {$search_orderby}";
    }

    public function custom_meta_desc($desc) {
        global $post;
        if (!$post || !array_key_exists($post->post_type, $this->post_types)) {
            return $desc;
        }

        $name = get_post_meta($post->ID, '_name', true) ?: get_the_title($post->ID);
        $address = get_post_meta($post->ID, '_address', true);
        $postal = get_post_meta($post->ID, '_postal', true);
        $city = get_post_meta($post->ID, '_city', true);
        $phone = get_post_meta($post->ID, '_phone', true);

        if ($name && $address && $postal && $city) {
            $custom_desc = "{$name}, {$address}, {$postal} {$city}";
            if ($phone) $custom_desc .= ". Telefon: {$phone}";
            $custom_desc .= ". Du finder virksomheden på Dianalund.dk, byens samlende hjemmeside udviklet af Dianalund Udviklingsråd.";
            
            return $custom_desc;
        }

        return $desc;
    }

    public function load_custom_templates($template) {
        global $post;
        
        // Check if we're on a single page or archive for our post types
        if (is_singular(['butiksside', 'erhvervsside', 'foreningsside'])) {
            $custom_template = plugin_dir_path(__FILE__) . 'templates/single-' . $post->post_type . '.php';
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
        
        if (is_post_type_archive(['butiksside', 'erhvervsside', 'foreningsside'])) {
            $post_type = get_query_var('post_type');
            $custom_template = plugin_dir_path(__FILE__) . 'templates/archive-' . $post_type . '.php';
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
        
        return $template;
    }

    public function add_migration_admin_page() {
        add_submenu_page(
            'edit.php?post_type=butiksside',
            'Migrer Data',
            'Migrer Data', 
            'manage_options',
            'bhef-migrate-data',
            [$this, 'migration_admin_page']
        );
    }

    public function migration_admin_page() {
        if (isset($_POST['migrate_data'])) {
            echo '<div class="wrap"><h1>Migrering af meta data</h1>';
            $this->migrate_meta_data_from_old_plugin();
            echo '</div>';
        } else {
            echo '<div class="wrap">';
            echo '<h1>Migrer meta data fra gammelt plugin</h1>';
            echo '<p>Dette vil kopiere alle meta data fra det gamle dianalund-cpt plugin format til det nye butikerhvervforening-cpt format.</p>';
            echo '<form method="post">';
            echo '<input type="hidden" name="migrate_data" value="1">';
            echo '<p class="submit"><input type="submit" class="button-primary" value="Start Migrering" onclick="return confirm(\'Er du sikker på at du vil migrere alle data?\')"></p>';
            echo '</form>';
            echo '</div>';
        }
    }

    public function migrate_meta_data_from_old_plugin() {
        // Mapping mellem gamle og nye meta keys
        $meta_field_mapping = [
            // Butikker
            'butiksside' => [
                'old_fields' => [
                    'butik_payed_name' => '_name',
                    'butik_payed_adress' => '_address', 
                    'butik_payed_postal' => '_postal',
                    'butik_payed_city' => '_city',
                    'butik_payed_phone' => '_phone',
                    'butik_payed_mail' => '_email',
                    'butik_payed_web' => '_website',
                    'butik_payed_fb' => '_facebook',
                    'butik_payed_insta' => '_instagram',
                    'butik_payed_payedbutik' => '_sub-type',
                    'butik_aabentider' => '_opening_hours',
                    'allround-cpt_logo_id' => '_logo_id'
                ]
            ],
            // Erhverv
            'erhvervsside' => [
                'old_fields' => [
                    'bizz_payed_name' => '_name',
                    'bizz_payed_adress' => '_address',
                    'bizz_payed_postal' => '_postal', 
                    'bizz_payed_city' => '_city',
                    'bizz_payed_phone' => '_phone',
                    'bizz_payed_mail' => '_email',
                    'bizz_payed_web' => '_website',
                    'bizz_payed_fb' => '_facebook',
                    'bizz_payed_insta' => '_instagram',
                    'bizz_payed_payedbizz' => '_sub-type',
                    'erhverv_aabentider' => '_opening_hours',
                    'bizz_aabning_check' => '_show_opening_hours',
                    'allround-cpt_logo_id' => '_logo_id'
                ]
            ],
            // Foreninger
            'foreningsside' => [
                'old_fields' => [
                    'fritid_payed_name' => '_name',
                    'fritid_payed_adress' => '_address',
                    'fritid_payed_postal' => '_postal',
                    'fritid_payed_city' => '_city', 
                    'fritid_payed_phone' => '_phone',
                    'fritid_payed_mail' => '_email',
                    'fritid_payed_show_mail' => '_show_email',
                    'fritid_payed_web' => '_website',
                    'fritid_payed_fb' => '_facebook',
                    'fritid_payed_sidstkontaktet' => '_contact_date',
                    'fritid_payed_vendttilbage' => '_return_date',
                    'fritid_aabentider' => '_opening_hours',
                    'fritid_aabning_check' => '_show_opening_hours',
                    'allround-cpt_logo_id' => '_logo_id'
                ]
            ]
        ];

        foreach ($meta_field_mapping as $post_type => $config) {
            $old_posts = get_posts([
                'post_type' => $post_type,
                'posts_per_page' => -1,
                'post_status' => 'any'
            ]);

            echo "<h3>Migrerer {$post_type} (" . count($old_posts) . " indlæg)</h3>";

            foreach ($old_posts as $old_post) {
                echo "Migrerer: " . $old_post->post_title . "<br>";
                
                foreach ($config['old_fields'] as $old_key => $new_key) {
                    $old_value = get_post_meta($old_post->ID, $old_key, true);
                    if (!empty($old_value)) {
                        update_post_meta($old_post->ID, $new_key, $old_value);
                        echo "  - {$old_key} → {$new_key}: " . substr($old_value, 0, 50) . "...<br>";
                    }
                }
            }
        }
        
        echo "<h3>Migration afsluttet!</h3>";
        echo "<p>Alle meta data er blevet migreret fra det gamle format til det nye format.</p>";
    }
}

new DianalundCPT();

register_activation_hook(__FILE__, function() {
    flush_rewrite_rules();
});

function butikerhvervforening_cpt_register_interactive_map_block() {
    if (!function_exists('register_block_type')) {
        return;
    }

    wp_register_script(
        'butikerhvervforening-cpt-interactive-map-block-editor',
        plugins_url('build/index.js', __FILE__),
        [
            'wp-blocks',
            'wp-i18n',
            'wp-element',
        ],
        file_exists(plugin_dir_path(__FILE__) . 'build/index.js') ? filemtime(plugin_dir_path(__FILE__) . 'build/index.js') : false
    );

    register_block_type('butikerhvervforening-cpt/interaktivt-kort', array(
        'api_version' => 2,
        'editor_script' => 'butikerhvervforening-cpt-interactive-map-block-editor',
        'render_callback' => 'butikerhvervforening_cpt_render_interactive_map_block',
    ));
}
add_action('init', 'butikerhvervforening_cpt_register_interactive_map_block');

function butikerhvervforening_cpt_render_interactive_map_block($attributes) {
    $args = array(
        'post_type' => 'butiksside',
        'post_status' => 'publish',
        'posts_per_page' => -1,
    );

    $query = new WP_Query($args);
    $stores_data = array();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $name = get_post_meta($post_id, '_name', true) ?: get_the_title();
            $facebook = get_post_meta($post_id, '_facebook', true);
            $instagram = get_post_meta($post_id, '_instagram', true);
            $website = get_post_meta($post_id, '_website', true);
            $email = get_post_meta($post_id, '_email', true);
            $phone = get_post_meta($post_id, '_phone', true);
            $address = get_post_meta($post_id, '_address', true);
            $postal = get_post_meta($post_id, '_postal', true);
            $city = get_post_meta($post_id, '_city', true);
            $sub_type = get_post_meta($post_id, '_sub-type', true);

            $full_address = $address . ', ' . $postal . ' ' . $city;

            // Geocoding
            list($latitude, $longitude) = butikerhvervforening_cpt_geocode_address($full_address);

            $stores_data[] = array(
                'name' => $name,
                'facebook' => $facebook,
                'instagram' => $instagram,
                'website' => $website,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'postal' => $postal,
                'city' => $city,
                'sub_type' => $sub_type,
                'latitude' => $latitude,
                'longitude' => $longitude,
            );
        }
    }
    wp_reset_postdata();

    wp_enqueue_script(
        'interaktivt-kort-view-script',
        plugins_url('build/view.js', __FILE__),
        array(),
        file_exists(plugin_dir_path(__FILE__) . 'build/view.js') ? filemtime(plugin_dir_path(__FILE__) . 'build/view.js') : false,
        true
    );

    wp_localize_script('interaktivt-kort-view-script', 'mapData', array('stores' => $stores_data));

    $block_id = 'map-container-' . uniqid();
    return '<div id="' . esc_attr($block_id) . '" class="map-container" style="height: 500px; width: 100%;"></div>';
}

function butikerhvervforening_cpt_geocode_address($address) {
    if (!defined('MONTH_IN_SECONDS')) {
        define('MONTH_IN_SECONDS', 30 * 24 * 60 * 60);
    }

    $transient_key = 'bef_geocode_' . md5($address);
    $cached_coords = get_transient($transient_key);

    if (false !== $cached_coords) {
        return $cached_coords;
    }

    $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($address) . '&format=json&limit=1';
    
    $args = array(
        'headers' => array(
            'User-Agent' => 'Butikerhvervforening-CPT-Plugin/1.0; ' . home_url()
        )
    );

    $response = wp_remote_get($url, $args);

    if (is_wp_error($response)) {
        return [0, 0]; // Return default on error
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (!empty($data) && isset($data[0]['lat'], $data[0]['lon'])) {
        $coords = [ (float)$data[0]['lat'], (float)$data[0]['lon'] ];
        set_transient($transient_key, $coords, MONTH_IN_SECONDS); // Cache for a month
        return $coords;
    }

    return [0, 0]; // Return default if no result
}

function butikerhvervforening_cpt_enqueue_leaflet_scripts() {
    if (is_singular()) {
        global $post;
        if (has_block('butikerhvervforening-cpt/interaktivt-kort', $post->post_content)) {
            wp_enqueue_style('leaflet-css', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', array(), '1.9.4');
            wp_enqueue_script('leaflet-js', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', array(), '1.9.4', true);
        }
    }
}
add_action('wp_enqueue_scripts', 'butikerhvervforening_cpt_enqueue_leaflet_scripts');
