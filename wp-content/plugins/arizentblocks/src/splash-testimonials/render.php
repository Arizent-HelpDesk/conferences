<?php
// Fetch ACF fields
$title = get_field('block_title') ?: 'Testimonials';
$testimonials = get_field('testimonials') ?: [];
$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: "#121212";
?>

<div class="splash-testimonial-module-wrapper" style="--module-background-color:<?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>">
    <div class="splash-testimonial-content-wrapper">
        <h1 class="splash-testimonial-title"><?php echo esc_html($title) ?></h1>

        <!-- Carousel Wrapper -->
        <div class="splash-testimonial-carousel">
            <div class="splash-testimonial-items-wrapper">
                <?php foreach ($testimonials as $index => $testimonial) : 
                    $featured_image = !empty($testimonial['attendee_image']) ? esc_url($testimonial['attendee_image']) : '';
                ?>
                <div class="splash-testimonial-item quote">
                    <div class="splash-testimonial-quote-svg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="83" height="61" viewBox="0 0 83 61" fill="none">
                            <g clip-path="url(#clip0_2147_745)">
                                <path d="M0 61V29.5029L15.8181 0H31.2103L22.3957 26.6169H33.8988V61H0ZM49.1012 61V29.5029L64.9193 0H80.1217L71.4969 26.6169H83V61H49.1012Z" fill="#ED1D74"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_2147_745">
                                    <rect width="83" height="61" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div class="splash-testimonial-quote"><?php echo wp_kses_post($testimonial['testimonial_quote']); ?></div>
                    <div class="splash-testimonial-quote-source-name"><?php echo esc_html($testimonial['attendee_name']) ?></div>
                    <div class="splash-testimonial-quote-source-pro-wrapper">
                        <?php if (!empty($testimonial['attendee_jobtitle'])): ?>
                            <?php echo esc_html($testimonial['attendee_jobtitle']) ?>,&nbsp;
                        <?php endif; ?>
                        <?php echo esc_html($testimonial['attendee_company']) ?>
                    </div>
                    <div class="splash-testimonial-quote-source-company-logo-wrapper">
                        <img src="<?php echo esc_url($featured_image)?>" >
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Carousel Controls -->
            <button class="splash-carousel-prev">&#10094;</button>
            <button class="splash-carousel-next">&#10095;</button>

            <!-- Pagination Dots -->
            <div class="splash-testimonial-dots">
                <?php foreach ($testimonials as $index => $testimonial) : ?>
                    <span class="splash-dot" data-index="<?php echo $index; ?>"></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
