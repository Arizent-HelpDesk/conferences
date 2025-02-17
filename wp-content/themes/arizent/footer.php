<footer class="site-footer">
        <div class="top-container">
            <div class="logo-social-wrapper">
                <div class="footer-logo-wrapper">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php
                        if ( has_custom_logo() ) {
                            the_custom_logo();
                        } else {
                            bloginfo( 'name' );
                        }
                        ?>
                    </a>
                </div>
                <div class="footer-social-wrapper">SOCIAL ICONS</div>
            </div>
        </div>
        <div class="middle-container">
            <div class="footer-description-wrapper">
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas tempor, magna vel vulputate vulputate, sem sapien viverra dolor.</p>
                <p>#DigitalBanking2025</p>
            </div>
            <div class="footer-navigation-wrapper">
                <nav class="footer-nav">
                    <?php
                    if (has_nav_menu('footer-menu')) {
                        wp_nav_menu(array(
                            'theme_location' => 'footer-menu',
                            'container'      => 'div',
                            'container_class'=> 'footer-menu-container',
                            'menu_class'     => 'footer-menu'
                        ));
                    }
                    ?>
                </nav>
            </div>
        </div>
        <div class="footer-copyrights-wrapper">&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</div>
    </footer>
    <?php wp_footer(); ?>
</body>
</html>
