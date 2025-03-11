<?php
// Theme setup
function arizent_setup() {
    // Editor support
    add_theme_support('editor-styles');
    add_theme_support('title-tag');
    add_editor_style('assets/css/editor-style.css');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('custom_spacing');

    // Custom Logo
    $defaults = array(
		'height'               => 100,
		'width'                => 400,
		'flex-height'          => true,
		'flex-width'           => true,
		'header-text'          => array( 'site-title', 'site-description' ),
		'unlink-homepage-logo' => true, 
	);
	add_theme_support( 'custom-logo', $defaults );

    // Custom Color Palette
    add_theme_support('editor-color-palette', [
        [
            'name'  => __('Primary', 'arizent'),
            'slug'  => 'primary',
            'color' => '#0055a5',
        ],
        [
            'name'  => __('Secondary', 'arizent'),
            'slug'  => 'secondary',
            'color' => '#ffd700',
        ],
    ]);

    // Custom Font Sizes
    add_theme_support('editor-font-sizes', [
        [
            'name' => __('Small', 'arizent'),
            'size' => 12,
            'slug' => 'small',
        ],
        [
            'name' => __('Regular', 'arizent'),
            'size' => 16,
            'slug' => 'regular',
        ],
        [
            'name' => __('Large', 'arizent'),
            'size' => 24,
            'slug' => 'large',
        ],
    ]);
}
add_action('after_setup_theme', 'arizent_setup');

//

// Register navigation menus
function arizent_register_menus() {
    register_nav_menus([
        'primary' => __('Primary Menu', 'arizent'),
        'secondary-menu' => __('Secondary Menu', 'arizent'),
        'footer-menu' => __('Footer Menu', 'arizent'),
        'registration' => __('Registration Menu', 'arizent'),
    ]);
}
add_action('init', 'arizent_register_menus');

class TopLevelWalker extends Walker_Nav_Menu {
    public function start_lvl(&$output, $depth = 0, $args = null) {
        // Prevent rendering submenus in the primary menu
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        // Prevent rendering submenus in the primary menu
    }

    public function display_element($element, &$children_elements, $max_depth, $depth = 0, $args = [], &$output = '') {
        if ($depth == 0) {
            parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
        }
    }
}


// Enqueue Styles
function arizent_enqueue_styles() {
    // Enqueue Google Fonts
    wp_enqueue_style(
        'arizent-google-fonts',
        'https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap',
        [],
        null
    );

    // Global theme stylesheet
    wp_enqueue_style(
        'arizent-style',
        get_stylesheet_uri(),
        [],
        filemtime(get_stylesheet_directory() . '/style.css')
    );

    // Header-specific styles
    wp_enqueue_style(
        'header-style',
        get_template_directory_uri() . '/assets/css/header/style.css',
        [],
        filemtime(get_template_directory() . '/assets/css/header/style.css')
    );

    // Footer-specific styles
    wp_enqueue_style(
        'footer-style',
        get_template_directory_uri() . '/assets/css/footer/style.css',
        [],
        filemtime(get_template_directory() . '/assets/css/footer/style.css')
    );

    // single-speaker-specific styles
    if (is_singular('speaker')) {
        wp_enqueue_style(
            'single-speaker-style',
            get_template_directory_uri() . '/assets/css/single-speaker/style.css',
            [],
            filemtime(get_template_directory() . '/assets/css/single-speaker/style.css')
        );
    }

}
add_action('wp_enqueue_scripts', 'arizent_enqueue_styles');

// Enqueue Scripts
function arizent_enqueue_scripts() {
    // Theme JS
    wp_enqueue_script(
        'theme-scripts', 
        get_template_directory_uri() . '/assets/js/theme-scripts.js', 
        [], 
        filemtime(get_template_directory() . '/assets/js/theme-scripts.js'), 
        true 
    );

    // Header-specific JavaScript
    wp_enqueue_script(
        'header-script',
        get_template_directory_uri() . '/assets/js/header/header.js',
        [],
        filemtime(get_template_directory() . '/assets/js/header/header.js'),
        true // Load in footer
    );
}
add_action('wp_enqueue_scripts', 'arizent_enqueue_scripts');

// Load ACF helper functions
require_once get_template_directory() . '/inc/acf-helpers.php';

// Register Blocks Dynamically
add_action('init', function () {
    $blocks_dir = get_template_directory() . '/build/blocks/';
    $block_folders = glob($blocks_dir . '*', GLOB_ONLYDIR);

    foreach ($block_folders as $folder) {
        $block_json = $folder . '/block.json';

        if (file_exists($block_json)) {
            register_block_type_from_metadata($block_json);
            error_log("Block registered: " . basename($folder)); // Debug log
        } else {
            error_log("Block JSON not found in: " . $folder); // Debug log
        }
    }
});

// ====== GRAVITY FORM UTM ASSIGNMENT ======
function get_utm_value($utm) {
    // Step 1: If the UTM is present in the URL, use it immediately
    if (isset($_GET[$utm])) {
        return sanitize_text_field($_GET[$utm]);
    }
    // Step 2: If it's not in the URL, check for a stored cookie
    elseif (isset($_COOKIE['sm_' . $utm])) {
        return sanitize_text_field($_COOKIE['sm_' . $utm]);
    }
    // Step 3: If neither exists, return an empty string
    return '';
}

add_filter('gform_field_value_utm_source', function($value) { return get_utm_value('utm_source'); });
add_filter('gform_field_value_utm_medium', function($value) { return get_utm_value('utm_medium'); });
add_filter('gform_field_value_utm_campaign', function($value) { return get_utm_value('utm_campaign'); });
add_filter('gform_field_value_utm_content', function($value) { return get_utm_value('utm_content'); });
add_filter('gform_field_value_utm_term', function($value) { return get_utm_value('utm_term'); });

// ====== CUSTOM ADMIN COLUMNS FOR SESSIONS, SPEAKERS, SPONSORS ======
function customize_admin_columns($columns, $post_type) {
    global $post_type;
    error_log("Modifying admin columns for post type: " . $post_type);

    $new_columns = array(
        'cb'    => '<input type="checkbox" />', // Keep the checkbox
        'title' => __('Title'),
    );

    if ($post_type === 'sessions') {
        $new_columns['track_name'] = __('Track Name');
        $new_columns['tags'] = __('Tags');
        $new_columns['speakers'] = __('Speakers');
        $new_columns['hide_from_dynamic_results'] = __('Hidden?');
        $new_columns['session_date'] = __('Session Date');
        $new_columns['start_time'] = __('Start Time');
    } elseif ($post_type === 'speakers') {
        $new_columns['first_name'] = __('First Name');
        $new_columns['last_name'] = __('Last Name');
        $new_columns['primary_speaker_role'] = __('Primary Role');
        $new_columns['additional_speaker_roles'] = __('Additional Roles');
        $new_columns['event_years'] = __('Event Years');
    } elseif ($post_type === 'sponsors') {
        $new_columns['sponsor_type'] = __('Sponsor Type');
        $new_columns['event_years'] = __('Event Years');
    }

    // Add common columns
    $new_columns['last_updated'] = __('Last Updated');
    $new_columns['date'] = __('Date');

    error_log("Columns registered for $post_type: " . print_r(array_keys($new_columns), true));

    return $new_columns;
}

// Hook for each CPT
add_filter('manage_sessions_posts_columns', function($columns) {
    return customize_admin_columns($columns, 'sessions');
});
add_filter('manage_speakers_posts_columns', function($columns) {
    return customize_admin_columns($columns, 'speakers');
});
add_filter('manage_sponsors_posts_columns', function($columns) {
    return customize_admin_columns($columns, 'sponsors');
});

function populate_admin_column_data($column, $post_id) {
    global $post_type;
    error_log("Populating column: $column for post ID: $post_id (Post Type: $post_type)");

    switch ($column) {
        case 'track_name':
            $track_name = get_the_terms($post_id, 'track_name');
            echo !empty($track_name) ? implode(', ', wp_list_pluck($track_name, 'name')) : '—';
            break;

        case 'tags':
            $tags = get_the_terms($post_id, 'tags');
            echo !empty($tags) ? implode(', ', wp_list_pluck($tags, 'name')) : '—';
            break;

        case 'speakers':
            $speakers = get_the_terms($post_id, 'speakers');
            echo !empty($speakers) ? implode(', ', wp_list_pluck($speakers, 'name')) : '—';
            break;

        case 'hide_from_dynamic_results':
            $hidden = get_post_meta($post_id, 'hide_from_dynamic_results', true);
            echo $hidden ? 'Yes' : 'No';
            break;

        case 'session_date':
            $session_date = get_post_meta($post_id, 'session_date', true);
            echo !empty($session_date) ? date('Y-m-d', strtotime($session_date)) : '—';
            break;

        case 'start_time':
            $start_time = get_post_meta($post_id, 'start_time', true);
            echo !empty($start_time) ? date('H:i', strtotime($start_time)) : '—';
            break;

        case 'first_name':
        case 'last_name':
        case 'primary_speaker_role':
        case 'additional_speaker_roles':
        case 'event_years':
        case 'sponsor_type':
            $meta_value = get_post_meta($post_id, $column, true);
            echo !empty($meta_value) ? esc_html($meta_value) : '—';
            break;

        case 'last_updated':
            $post = get_post($post_id);
            echo date('Y-m-d H:i', strtotime($post->post_modified));
            break;
    }
}

// Hook for each CPT
add_action('manage_sessions_posts_custom_column', 'populate_admin_column_data', 10, 2);
add_action('manage_speakers_posts_custom_column', 'populate_admin_column_data', 10, 2);
add_action('manage_sponsors_posts_custom_column', 'populate_admin_column_data', 10, 2);

function make_columns_sortable($sortable_columns) {
    error_log("Making Last Updated sortable for CPTs.");
    $sortable_columns['last_updated'] = 'modified'; // Sort by last modified date
    return $sortable_columns;
}

// Hook for each CPT
add_filter('manage_edit-sessions_sortable_columns', 'make_columns_sortable');
add_filter('manage_edit-speakers_sortable_columns', 'make_columns_sortable');
add_filter('manage_edit-sponsors_sortable_columns', 'make_columns_sortable');
