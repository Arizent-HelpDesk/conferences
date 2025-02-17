<footer class="site-footer">
        <div class="container">
            <div class="logo-social-wrapper">
                <div>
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
                <div>SOCIAL ICONS</div>
            </div>
            <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
        </div>
        <div>
            <div>
                <div>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas tempor, magna vel vulputate vulputate, sem sapien viverra dolor.</div>
                <div>#DigitalBanking2025</div>
            </div>
            <div>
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
    </footer>
    <?php wp_footer(); ?>
</body>
</html>
