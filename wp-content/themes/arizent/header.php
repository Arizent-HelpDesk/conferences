<?php
// Determine site menu based on top-level ancestor
$current_id = get_queried_object_id();
$top_ancestor_id = get_top_ancestor_id($current_id);
$ancestor_title = get_the_title($top_ancestor_id);

$default_menu_name = 'Primary Menu';
$site_menu_name = $ancestor_title . ' Menu';

$maybe_dynamic_menu = wp_get_nav_menu_object($site_menu_name);
if ($maybe_dynamic_menu && wp_get_nav_menu_items($maybe_dynamic_menu->term_id)) {
    $menu_name = $site_menu_name;
} else {
    $menu_name = $default_menu_name;
}

global $menu;
$menu = wp_get_nav_menu_object($menu_name);

/* Nav Style Variables */
$logo_height_raw = get_field('primary_menu_logo_height', 'option');
$nav_padding_raw = get_field('primary_menu_padding', 'option');
$nav_breakpoint_raw = get_field('mobile_nav_breakpoint', 'option');
$footer_nav_top_padding_raw = get_field('footer_nav_top_padding', 'option');
$footer_nav_bottom_padding_raw = get_field('footer_nav_bottom_padding', 'option');

$logo_height = ($logo_height_raw !== '') ? intval($logo_height_raw) . 'px' : '55px';
$nav_padding = ($nav_padding_raw !== '') ? intval($nav_padding_raw) . 'px': '32px';
$nav_breakpoint = ($nav_breakpoint_raw !== '') ? intval($nav_breakpoint_raw) . 'px' : '1200px';
$footer_nav_top_padding = ($footer_nav_top_padding_raw !== '') ? intval($footer_nav_top_padding_raw) . 'px' : '82px';
$footer_nav_bottom_padding = ($footer_nav_bottom_padding_raw !== '') ? intval($footer_nav_bottom_padding_raw) . 'px' : '30px';
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-5DXTZXR');</script>
    <!-- End Google Tag Manager -->
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
    <style>
        :root {
            --event-primary-color: <?php the_field('event_primary_color', 'option'); ?>;
            --event-secondary-color: <?php the_field('event_secondary_color', 'option'); ?>;
            --event-tertiary-color: <?php the_field('event_tertiary_color', 'option'); ?>;
            --event-multisite-menu-color: <?php the_field('multisite_menu_color', 'option'); ?>;
            --event-multisite-menu-text-color: <?php the_field('multisite_menu_text_color', 'option'); ?>;
            --event-multisite-menu-active-tab-color: <?php the_field('multisite_active_tab_color', 'option'); ?>;
            --event-multisite-menu-active-tab-text-color: <?php the_field('multisite_active_tab_text_color', 'option'); ?>;
            --event-multisite-menu-inactive-tab-hover-color: <?php the_field('multisite_inactive_tab_hover_color', 'option'); ?>;
            --event-multisite-menu-inactive-tab-hover-text-color: <?php the_field('multisite_inactive_tab_hover_text_color', 'option'); ?>;
            --event-primary-menu-color: <?php the_field('primary_menu_color', 'option'); ?>;
            --event-primary-menu-text-color: <?php the_field('primary_menu_text_color', 'option'); ?>;
            --event-primary-menu-logo-height: <?= esc_attr($logo_height); ?>;
            --event-primary-menu-padding: <?= esc_attr($nav_padding); ?>;
            --event-primary-menu-mobile-breakpoint: <?= esc_attr($nav_breakpoint); ?>;
            --event-footer-menu-top-padding: <?= esc_attr($footer_nav_top_padding); ?>;
            --event-footer-menu-bottom-padding: <?= esc_attr($footer_nav_bottom_padding); ?>;
        }
    </style>
</head>
<body <?php body_class(); ?>>
    <!-- chilipiper -->
    <script src="https://arizent.chilipiper.com/concierge-js/cjs/concierge.js" crossorigin="anonymous" type="text/javascript"></script>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5DXTZXR"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    
    <header class="site-header">
        <!-- Tier 1: Multisite Switcher -->
        <div class="multisite-switcher-container">
        <?php
        $menu_locations = get_nav_menu_locations();
        if (isset($menu_locations['multisite-menu'])) {
            $multisite_menu = wp_get_nav_menu_object($menu_locations['multisite-menu']);
            if ($multisite_menu && wp_get_nav_menu_items($multisite_menu->term_id)) {
                echo '<div class="multisite-switcher-navigation">';
                wp_nav_menu([
                    'theme_location' => 'multisite-menu',
                    'menu_class'     => 'multisite-menu',
                    'container'      => false,
                ]);
                echo '</div>';
            }
        }
        ?>
        </div>

        <div class="container">
            <!-- Site Branding -->
            <div class="site-branding">
            <?php 
                $multisite_header = get_multisite_logo('header');
                if ($multisite_header && isset($multisite_header['logo'])): ?>
                <a class="custom-logo-link" href="<?php echo esc_url($multisite_header['url']); ?>">
                    <img class="custom-logo"
                        src="<?php echo esc_url($multisite_header['logo']['url']); ?>"
                        alt="<?php echo esc_attr($multisite_header['logo']['alt']); ?>" />
                </a>
            <?php elseif (function_exists('the_custom_logo') && has_custom_logo()): ?>
                <?php the_custom_logo(); ?>
            <?php else: ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-name">
                    <?php bloginfo('name'); ?>
                </a>
            <?php endif; ?>
            </div>

            <?php if (!is_page('register')) : ?>
            <!-- Mobile Toggle -->
            <button class="menu-toggle" aria-expanded="false" aria-controls="mobile-navigation">
                <span class="menu-icon"></span>
                <span class="screen-reader-text"><?php _e('Toggle Navigation', 'arizent'); ?></span>
            </button>

            <!-- Tier 2: Primary Navigation -->
            <nav class="primary-navigation">
            <?php
            if ($menu) {
                wp_nav_menu([
                    'menu'        => $menu,
                    'menu_class'  => 'primary-menu',
                    'container'   => false,
                    'fallback_cb' => false,
                    'walker'      => new TopLevelWalker(),
                ]);
            } else {
                echo '<p>No navigation menu found.</p>';
            }
            ?>
            </nav>
            <?php endif; ?>
        </div>
    </header>

    <!-- Mobile Navigation (Tier 2) -->
    <?php if (!is_page('register')) : ?>
        <div id="mobile-navigation" class="mobile-nav-wrapper">
            <nav class="mobile-navigation">
            <?php
            echo '<!-- Mobile Menu Debug: Menu name is ' . esc_html($menu_name) . ' -->'; 
            if ($menu) {
                wp_nav_menu([
                    'menu'        => $menu,
                    'menu_class'  => 'mobile-menu',
                    'container'   => false,
                    'fallback_cb' => false,
                    'walker'      => new TopLevelWalker(),
                ]);
            }
            ?>
            </nav>
        </div>
    <?php endif; ?>

    <!-- Tier 3: Secondary Navigation -->
    <?php
    if ($menu instanceof WP_Term) {
        $menu_items = wp_get_nav_menu_items($menu->term_id);
        $current_object_id = get_queried_object_id();

        $top_level_parent_id = 0;
        $has_sub_items = false;

        foreach ($menu_items as $menu_item) {
            if ((int)$menu_item->object_id === (int)$current_object_id) {
                $top_level_parent_id = ($menu_item->menu_item_parent == 0) ? $menu_item->ID : $menu_item->menu_item_parent;
                break;
            }
        }

        if ($top_level_parent_id) {
            foreach ($menu_items as $menu_item) {
                if ((int)$menu_item->menu_item_parent === (int)$top_level_parent_id) {
                    $has_sub_items = true;
                    break;
                }
            }
        }

        if ($has_sub_items) :
    ?>
        <div class="secondary-navigation">
            <ul class="secondary-menu">
                <?php
                foreach ($menu_items as $menu_item) {
                    if ((int)$menu_item->menu_item_parent === (int)$top_level_parent_id) {
                        $active_class = ((int)$menu_item->object_id === (int)$current_object_id) ? 'active' : '';
                        echo '<li class="' . esc_attr($active_class) . '"><a href="' . esc_url($menu_item->url) . '">' . esc_html($menu_item->title) . '</a></li>';
                    }
                }
                ?>
            </ul>
        </div>
    <?php endif; } ?>
