<footer class="site-footer">
    <div class="footer-content-wrapper">
        <div class="top-container">
            <div class="footer-logo-wrapper">

                <?php 
                    $multisite_footer = get_multisite_logo('footer');
                    $global_footer_logo = get_field('footer_logo', 'option');
                    if ($multisite_footer && isset($multisite_footer['logo'])): ?>
                        <a class="custom-logo-link" href="<?php echo esc_url($multisite_footer['url']); ?>">
                            <img class="custom-logo"
                                src="<?php echo esc_url($multisite_footer['logo']['url']); ?>"
                                alt="<?php echo esc_attr($multisite_footer['logo']['alt']); ?>" />
                        </a>
                <?php elseif (!empty($global_footer_logo)):?>
                    <a class="custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <img class="custom-logo"
                            src="<?php echo esc_url($global_footer_logo['url']); ?>"
                            alt="<?php echo esc_url($global_footer_logo['alt']); ?>" />
                    </a>
                <?php elseif (function_exists('the_custom_logo') && has_custom_logo()): ?>
                    <a class="custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php the_custom_logo(); ?>
                    </a>
                <?php else: ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-name">
                        <?php bloginfo('name'); ?>
                    </a>
                <?php endif; ?>
            </div>
            <div class="footer-social-wrapper">
                <div class="footer-social-icon-wrapper">
                    <a href="<?php the_field('facebook_url', 'option'); ?>" target="_blank">
                       <img src="<?php the_field('facebook_social_icon', 'option'); ?>" style="height: 32px; width: auto;">
                    </a>
                    <a href="<?php the_field('x_url', 'option'); ?>" target="_blank">
                        <img src="<?php the_field('x_social_icon', 'option'); ?>" style="height: 32px; width: auto;">
                    </a>
                    <a href="<?php the_field('linkedin_url', 'option'); ?>" target="_blank">
                        <img src="<?php the_field('linkedin_social_icon', 'option'); ?>" style="height: 32px; width: auto;">
                    </a>
                </div>
                <div class="footer-social-hash">
                    <p><?php the_field('social_hash', 'option'); ?></p>
                </div>
            </div>
        </div>
        <div class="middle-container">
            <div class="footer-description-wrapper">
                <?php if ($event_tagline = get_field('event_tagline', 'option')): ?>
                <p><?php echo esc_html($event_tagline); ?></p>
                <?php endif; ?>
                <p><span style="text-transform: uppercase;"><?php the_field('event_name', 'option'); ?></span> has not authorized the use or sale of its list by any outside organization. Anyone claiming to have our list is not legitimate.</p>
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
