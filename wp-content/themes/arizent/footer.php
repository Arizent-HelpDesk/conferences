<footer class="site-footer">
    <div class="footer-content-wrapper">
        <div class="top-container">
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
            <div class="footer-social-wrapper">
                <a href="<?php the_field('facebook_url', 'option'); ?>" target="_blank">
                    <img src="https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/Facebook_Logo_Primary.png" style="height: 40px; width: auto;">
                </a>
                <a href="<?php the_field('x_url', 'option'); ?>" target="_blank">
                    <img src="https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/logo-white.png" style="height: 40px; width: auto;">
                </a>
                <a href="<?php the_field('linkedin_url', 'option'); ?>" target="_blank">
                    <img src="https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/LI-In-Bug.png" style="height: 40px; width: auto;">
                </a>
            </div>
        </div>
        <div class="middle-container">
            <div class="footer-description-wrapper">
                <p>Upgrade your digital transformation playbook</p>
                <p>DIGITAL BANKING has not authorized the use or sale of its list by any outside organization. Anyone claiming to have our list is not legitimate.</p>
                <p>#DigBanking</p>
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
        <div class="footer-copyrights-wrapper">&copy;<?php echo date( 'Y' ); ?> SourceMedia LLC d/b/a Arizent. All rights reserved.</div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
