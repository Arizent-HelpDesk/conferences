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
function modify_admin_columns($columns) {
    global $post_type;
    error_log("Modifying admin columns for post type: " . $post_type);

    $new_columns = array(
        'cb'    => '<input type="checkbox" />',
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
add_filter('manage_edit-sessions_columns', 'modify_admin_columns');
add_filter('manage_edit-speakers_columns', 'modify_admin_columns');
add_filter('manage_edit-sponsors_columns', 'modify_admin_columns');

function register_screen_option_columns($hidden, $screen) {
    // Ensure this only applies to the correct post type screens
    if (in_array($screen->post_type, ['sessions', 'speakers', 'sponsors'])) {
        error_log("Modifying screen options for: " . $screen->post_type);

        $custom_columns = array(
            'track_name', 'tags', 'speakers', 'hide_from_dynamic_results',
            'session_date', 'start_time', 'first_name', 'last_name',
            'primary_speaker_role', 'additional_speaker_roles',
            'event_years', 'sponsor_type', 'last_updated'
        );

        // Merge custom columns into the default hidden columns array
        $hidden = array_merge($hidden, $custom_columns);
    }

    return $hidden;
}
add_filter('default_hidden_columns', 'register_screen_option_columns', 10, 2);
