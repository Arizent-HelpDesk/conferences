<?php
// Fetch ACF fields
$title = get_field('block_title') ?: 'Testimonials';
$testimonials = get_field('testimonials') ?: [];
$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: "#121212";
?>

<section class="testimonial-module-wrapper" style="--module-background-color:<?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>">
    <div class="testimonial-module-content-wrapper">
        <h1 class="testimonial-module-title"><?php echo esc_html($title) ?></h1>
        <div class="testimonial-items-wrapper">
            <!-- loop through testimonials -->
            <?php foreach ($testimonials as $index => $testimonial) : 
                $attendee_image = !empty($testimonial['attendee_image']) ? esc_url($testimonial['attendee_image']) : '';
                $star_count = $testimonial['testimonial_stars'] ?: 0;
                $testimonial_video = $testimonial['testimonial_video'] ?: '';
                ?>
                <div class="testimonial-item">
                    <div class="testimonial-attendee-wrapper">
                        <!-- if attendee image -->
                        <?php if ($attendee_image): ?>
                        <img src="<?php echo esc_url($attendee_image)?>">
                        <?php endif; ?>
                        <!-- end if -->
                        <div class="testimonial-attendee-info-wrapper">
                            <div class="testimonial-attendee-name"><?php echo esc_html($testimonial['attendee_name']) ?></div>
                            <div  class="testimonial-attendee-professional-wrapper"><?php echo esc_html($testimonial['attendee_jobtitle']) ?>,&nbsp;<?php echo esc_html($testimonial['attendee_company']) ?></div>
                        </div>
                    </div>
                    <div class="testimonial-quote"><?php echo wp_kses_post($testimonial['testimonial_quote']); ?></div>
                    <div class="testimonial-bottom-wrapper">
                        
                        <?php if ($star_count > 0): ?>
                        <div class="star-wrapper">
                        <!-- Star forloop -->
                        <?php for ($i = 0; $i < $star_count; $i++) : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M6.0749 20.3999L7.6499 13.7499L2.3999 9.2749L9.2999 8.6749L11.9999 2.3999L14.6999 8.6999L21.5999 9.2749L16.3499 13.7499L17.9249 20.3999L11.9999 16.8749L6.0749 20.3999Z" fill="#333333"/>
                            </svg>
                        <?php endfor; ?>
                        <!-- end forloop -->
                        </div>
                        <?php endif; ?>
                        <!-- if video -->
                        <?php if (!empty($testimonial_video)) : ?>
                        <div class="testimonial-video-btn">
                            <div>Watch video</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M9.5 16.5L16.5 12L9.5 7.5V16.5ZM12 22C10.6167 22 9.31667 21.7375 8.1 21.2125C6.88333 20.6875 5.825 19.975 4.925 19.075C4.025 18.175 3.3125 17.1167 2.7875 15.9C2.2625 14.6833 2 13.3833 2 12C2 10.6167 2.2625 9.31667 2.7875 8.1C3.3125 6.88333 4.025 5.825 4.925 4.925C5.825 4.025 6.88333 3.3125 8.1 2.7875C9.31667 2.2625 10.6167 2 12 2C13.3833 2 14.6833 2.2625 15.9 2.7875C17.1167 3.3125 18.175 4.025 19.075 4.925C19.975 5.825 20.6875 6.88333 21.2125 8.1C21.7375 9.31667 22 10.6167 22 12C22 13.3833 21.7375 14.6833 21.2125 15.9C20.6875 17.1167 19.975 18.175 19.075 19.075C18.175 19.975 17.1167 20.6875 15.9 21.2125C14.6833 21.7375 13.3833 22 12 22ZM12 20C14.2333 20 16.125 19.225 17.675 17.675C19.225 16.125 20 14.2333 20 12C20 9.76667 19.225 7.875 17.675 6.325C16.125 4.775 14.2333 4 12 4C9.76667 4 7.875 4.775 6.325 6.325C4.775 7.875 4 9.76667 4 12C4 14.2333 4.775 16.125 6.325 17.675C7.875 19.225 9.76667 20 12 20Z" fill="#121212"/>
                            </svg>
                        </div>
                        <? endif; ?>
                        <!-- end if -->
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
