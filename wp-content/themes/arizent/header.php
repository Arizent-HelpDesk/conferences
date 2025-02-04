<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="site-header">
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

            <!-- Navigation Menu -->
            <nav class="primary-navigation">
                <button class="menu-toggle" aria-expanded="false" aria-controls="primary-menu">
                    <span class="menu-icon"></span>
                    <span class="screen-reader-text"><?php _e( 'Toggle Navigation', 'arizent' ); ?></span>
                </button>
                <?php
                    if ( has_nav_menu( 'primary' ) ) {
                        wp_nav_menu([
                            'theme_location' => 'primary',
                            'menu_class'     => 'primary-menu',
                            'container'      => false,
                            'fallback_cb'    => false
                        ]);
                    } else {
                        echo '<p>Please assign a menu to the Primary Menu location.</p>';
                    }
                    ?>
            </nav>

            <!-- Register Button -->
            <!-- Set up dynamic display -->
        </div>
    </header>
