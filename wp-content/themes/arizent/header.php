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
        <!-- Multisite Switcher -->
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
        <div class="container">
            <!-- Site Logo / Branding -->
            <div class="site-branding">
                    <?php
                    if ( function_exists( 'the_custom_logo' ) ) {
                        the_custom_logo();
                    } else {
                        bloginfo( 'name' );
                    }
                    ?>
            </div>

            <?php if (!is_page('register')) : ?>
            <!-- Mobile Menu Toggle -->
            <button class="menu-toggle" aria-expanded="false" aria-controls="mobile-navigation">
                <span class="menu-icon"></span>
                <span class="screen-reader-text"><?php _e('Toggle Navigation', 'arizent'); ?></span>
            </button>

            <!-- LEGACY MOBILE NAV POSITION -->

            <!-- Navigation Menu -->
            <nav class="primary-navigation">
            <?php
            global $menu;
            $default_menu_name = 'Primary Menu';
            $menu_name = $default_menu_name;

            $terms = get_the_terms(get_queried_object_id(), 'event-multisite');

            if (!empty($terms) && !is_wp_error($terms)) {
                $slug = sanitize_title($terms[0]->slug);
                $dynamic_menu_name = ucwords(str_replace('-', ' ', $slug)) . ' Menu';
                $maybe_dynamic_menu = wp_get_nav_menu_object($dynamic_menu_name);
                if ($maybe_dynamic_menu) {
                    $maybe_items = wp_get_nav_menu_items($maybe_dynamic_menu->term_id);
                    if (!empty($maybe_items)) {
                        $menu_name = $dynamic_menu_name;
                    }
                }
            }

            $menu = wp_get_nav_menu_object($menu_name);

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

    <!-- Mobile Navigation (Full-Width) -->
    <?php if (!is_page('register')) : ?>
        <div id="mobile-navigation" class="mobile-nav-wrapper">
            <nav class="mobile-navigation">
            <?php
            global $menu;
            $default_menu_name = 'Primary Menu';
            $menu_name = $default_menu_name;

            $terms = get_the_terms(get_queried_object_id(), 'event-multisite');

            if (!empty($terms) && !is_wp_error($terms)) {
                $slug = sanitize_title($terms[0]->slug);
                $dynamic_menu_name = ucwords(str_replace('-', ' ', $slug)) . ' Menu';
                $maybe_dynamic_menu = wp_get_nav_menu_object($dynamic_menu_name);
                if ($maybe_dynamic_menu) {
                    $maybe_items = wp_get_nav_menu_items($maybe_dynamic_menu->term_id);
                    if (!empty($maybe_items)) {
                        $menu_name = $dynamic_menu_name;
                    }
                }
            }

            $menu = wp_get_nav_menu_object($menu_name);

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
        </div>
    <?php endif; ?>
    <!-- SECONDARY NAV -->
    <?php
    // Use the same menu used in the primary nav logic
    global $menu;
    
    if (isset($menu) && $menu instanceof WP_Term) {
        $menu_items = wp_get_nav_menu_items($menu->term_id);
        $current_object_id = get_queried_object_id();

        $top_level_parent_id = 0;
        $has_sub_items = false;

        // Find the top-level parent menu item and check for sub-items
        foreach ($menu_items as $menu_item) {
            if ($menu_item->object_id == $current_object_id) {
                $top_level_parent_id = ($menu_item->menu_item_parent == 0) ? $menu_item->ID : $menu_item->menu_item_parent;
                break;
            }
        }

        // Check for sub-items
        if ($top_level_parent_id) {
            foreach ($menu_items as $menu_item) {
                if ($menu_item->menu_item_parent == $top_level_parent_id) {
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
                        if ($menu_item->menu_item_parent == $top_level_parent_id) {
                            $active_class = ($menu_item->object_id == $current_object_id) ? 'active' : '';
                            echo '<li class="' . esc_attr($active_class) . '"><a href="' . esc_url($menu_item->url) . '">' . esc_html($menu_item->title) . '</a></li>';
                        }
                    }
                    ?>
                </ul>
            </div>
    <?php
        endif;
    }
    ?>