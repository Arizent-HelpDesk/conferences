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

// ====== UTM VALUE COOKIE SET ======
function set_utm_cookies() {
    $utm_params = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];

    foreach ($utm_params as $utm) {
        if (isset($_GET[$utm]) && !isset($_COOKIE['sm_' . $utm])) {
            setcookie('sm_' . $utm, $_GET[$utm], time() + (86400 * 5), "/"); // 5-day expiry
        }
    }
}
add_action('init', 'set_utm_cookies');

// ====== GRAVITY FORM UTM ASSIGNMENT ======
add_filter('gform_field_value_utm_source', 'populate_utm_source');
add_filter('gform_field_value_utm_medium', 'populate_utm_medium');
add_filter('gform_field_value_utm_campaign', 'populate_utm_campaign');
add_filter('gform_field_value_utm_content', 'populate_utm_content');
add_filter('gform_field_value_utm_term', 'populate_utm_term');

function populate_utm_source($value) {
    error_log('UTM_SOURCE SCRIPT FIRED');
    error_log($_COOKIE['sm_utm_source']);
    error_log(sanitize_text_field($_COOKIE['sm_utm_source']));
    return isset($_COOKIE['sm_utm_source']) ? sanitize_text_field($_COOKIE['sm_utm_source']) : '';
}

function populate_utm_medium($value) {
    return isset($_COOKIE['sm_utm_medium']) ? sanitize_text_field($_COOKIE['sm_utm_medium']) : '';
}

function populate_utm_campaign($value) {
    return isset($_COOKIE['sm_utm_campaign']) ? sanitize_text_field($_COOKIE['sm_utm_campaign']) : '';
}

function populate_utm_content($value) {
    return isset($_COOKIE['sm_utm_content']) ? sanitize_text_field($_COOKIE['sm_utm_content']) : '';
}

function populate_utm_term($value) {
    return isset($_COOKIE['sm_utm_term']) ? sanitize_text_field($_COOKIE['sm_utm_term']) : '';
}
