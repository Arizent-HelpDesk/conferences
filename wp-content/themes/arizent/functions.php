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
        'multisite-menu' => __('Multisite Menu', 'arizent'),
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

// Dynamic Fonts
function arizent_enqueue_fonts() {
    // Get font selections from ACF (or defaults)
    $primary_font   = get_field('primary_font_family', 'option') ?: 'lato';
    $secondary_font = get_field('secondary_font_family', 'option') ?: 'lato';

    // Map fonts to proper Google Fonts strings
    $font_map = [
        'lato' => 'Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900',
        'merriweather' => 'Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900',
        'inter' => 'Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900'
    ];

    // If both fonts are the same, load only once
    if ($primary_font === $secondary_font) {
        $google_fonts_url = 'https://fonts.googleapis.com/css2?family=' 
            . urlencode($font_map[$primary_font]) . '&display=swap';
    } else {
        $google_fonts_url = 'https://fonts.googleapis.com/css2?family=' 
            . urlencode($font_map[$primary_font]) . '&family=' 
            . urlencode($font_map[$secondary_font]) . '&display=swap';
    }

    // Enqueue the combined Google Fonts URL
    wp_enqueue_style('arizent-google-fonts', $google_fonts_url, [], null);
}
add_action('wp_enqueue_scripts', 'arizent_enqueue_fonts');

function arizent_output_font_variables() {
    $primary_font   = get_field('primary_font_family', 'option') ?: 'lato';
    $secondary_font = get_field('secondary_font_family', 'option') ?: 'lato';

    // Map the font keys to proper CSS font-family stacks
    $font_families = [
        'lato'         => "'Lato', serif",
        'merriweather' => "'Merriweather', serif",
        'inter'        => "'Inter', serif",
    ];

    // Ensure valid fonts
    $primary_css   = isset($font_families[$primary_font]) ? $font_families[$primary_font] : "'Lato', sans-serif";
    $secondary_css = isset($font_families[$secondary_font]) ? $font_families[$secondary_font] : "'Lato', sans-serif";

    echo "<style>
        :root {
            --primary-font: {$primary_css};
            --secondary-font: {$secondary_css};
        }
    </style>";
}
add_action('wp_head', 'arizent_output_font_variables');



// Enqueue Styles
function arizent_enqueue_styles() {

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

    // single-session-specific styles
    if (is_singular('session')) {
        wp_enqueue_style(
            'single-session-style',
            get_template_directory_uri() . '/assets/css/single-session/style.css',
            [],
            filemtime(get_template_directory() . '/assets/css/single-session/style.css')
        );
    }

    // single-sponsor-specific styles
    if (is_singular('sponsor')) {
        wp_enqueue_style(
            'single-sponsor-style',
            get_template_directory_uri() . '/assets/css/single-sponsor/style.css',
            [],
            filemtime(get_template_directory() . '/assets/css/single-sponsor/style.css')
        );
    }

}
add_action('wp_enqueue_scripts', 'arizent_enqueue_styles');


// ENQUEUE CSS FOR EDITOR
function arizent_enqueue_editor_styles() {
    // Enqueue the base CSS file so class-based styles still work
    wp_enqueue_style(
        'arizent-editor-style',
        get_stylesheet_uri(),
        [],
        filemtime(get_stylesheet_directory() . '/style.css')
    );

    // Grab ACF options page values
    $event_primary_color = get_field('event_primary_color', 'option');
    $event_secondary_color = get_field('event_secondary_color', 'option');
    $event_tertiary_color = get_field('event_tertiary_color', 'option');

    // Inject root variables as inline styles scoped to editor iframe
    $editor_css = ":root {
            --event-primary-color: {$event_primary_color};
            --event-secondary-color: {$event_secondary_color};
            --event-tertiary-color: {$event_tertiary_color};
        }";

    wp_add_inline_style('arizent-editor-style', $editor_css);
}
add_action('enqueue_block_editor_assets', 'arizent_enqueue_editor_styles');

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
/*
add_action('init', function () {
    $blocks_dir = get_template_directory() . '/build/blocks/';
    $block_folders = glob($blocks_dir . '*', GLOB_ONLYDIR);

    foreach ($block_folders as $folder) {
        $block_json = $folder . '/block.json';

        if (file_exists($block_json)) {
            register_block_type_from_metadata($block_json);
        }
    }
});
*/


/* NAVIGATION FUNCTIONS */
function get_top_ancestor_id($post_id) {
    $ancestor = get_post($post_id);
    while ($ancestor && $ancestor->post_parent) {
        $ancestor = get_post($ancestor->post_parent);
    }
    return $ancestor ? $ancestor->ID : $post_id;
}

add_filter('nav_menu_css_class', 'set_multisite_active_class', 10, 2);
function set_multisite_active_class($classes, $item) {
    if (!is_page()) return $classes;

    $current_id = get_queried_object_id();
    $ancestor_id = get_top_ancestor_id($current_id);
    $ancestor_title = get_the_title($ancestor_id);

    // Always highlight the section tab if it matches ancestor title
    if (trim($item->title) === $ancestor_title) {
        $classes[] = 'current-menu-item';
        return $classes;
    }

    // Determine if the current page is part of a defined section in the multisite nav
    $multisite_menu_id = get_nav_menu_locations()['multisite-menu'] ?? null;

    if ($multisite_menu_id) {
        $multisite_items = wp_get_nav_menu_items($multisite_menu_id);

        $ancestor_found_in_multisite = false;
        foreach ($multisite_items as $multisite_item) {
            if (
                (int) $multisite_item->object_id === (int) $ancestor_id ||
                trim($multisite_item->title) === $ancestor_title
            ) {
                $ancestor_found_in_multisite = true;
                break;
            }
        }

        // If ancestor is NOT found in multisite menu, and this menu item is '/', mark it active
        if (
            !$ancestor_found_in_multisite &&
            $item->url === home_url('/') &&
            $current_id === $ancestor_id // page is not nested
        ) {
            $classes[] = 'current-menu-item';
        }
    }

    return $classes;
}


/* NAVIGATION LOGO ASSIGNMENT - Header & Footer */

function get_multisite_logo($type = 'header') {
    if (!function_exists('get_field')) return null;

    global $post;
    if (!$post) return null;

    $top_ancestor_id = get_top_ancestor_id($post->ID);
    $top_ancestor_title = get_the_title($top_ancestor_id);

    $rows = get_field('multisites', 'option');
    if (!$rows) return null;

    foreach ($rows as $row) {
        if (strcasecmp($row['multisite_name'], $top_ancestor_title) === 0) {
            $logo = $type === 'footer' ? $row['footer_logo'] : $row['header_logo'];
            return [
                'logo' => $logo,
                'url' => get_permalink($top_ancestor_id),
            ];
        }
    }

    return null;
}

/* PAGE TABLE CUSTOM ROWS */

// Add "Parent Section" column to the Pages table
add_filter('manage_page_posts_columns', function ($columns) {
    $columns['parent_section'] = __('Parent Section', 'arizentblocks');
    return $columns;
});

// Populate the "Parent Section" column using the existing get_top_ancestor_id() from your theme
add_action('manage_page_posts_custom_column', function ($column, $post_id) {
    if ($column === 'parent_section') {
        $ancestor_id = get_top_ancestor_id($post_id);
        $ancestor_title = get_the_title($ancestor_id);

        // Debug logging
        error_log("Current Post ID: $post_id | Ancestor ID: $ancestor_id | Title: $ancestor_title");

        // If this is the top-level page (ancestor of itself)
        if ($post_id === $ancestor_id) {
            $children = get_children([
                'post_parent' => $ancestor_id,
                'post_type'   => 'page',
                'post_status' => 'publish',
                'fields'      => 'ids'
            ]);

            error_log("Children found for page $ancestor_id: " . count($children));

            if (!empty($children)) {
                echo esc_html($ancestor_title . ' (Homepage)');
            } else {
                echo 'Global';
            }
        } else {
            echo esc_html($ancestor_title);
        }
    }
}, 10, 2);