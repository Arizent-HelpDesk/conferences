<?php
// Block fields
$block_title = get_field('block_title') ?: '';
$population_method = get_field('population_method') ?: 'manual';
$cta_text = get_field('cta_text') ?: '';
$cta_link = get_field('cta_link') ?: '';
$background_image = get_field('background_image') ?: '';
$quote_copy = get_field('quote_copy') ?: '';

// Color settings
$background_color = get_field('background_color') ?: '#FFFFFF';
$title_color = get_field('title_color') ?: '#121212';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';

// Block Conditional Styling
$full_width_toggle = get_field('full_width_toggle') ?: false; 
$is_full_width = $full_width_toggle ? 'full-width' : '';
$text_v_align = get_field('text_v_align') ?: 'center';
$align_text_v_css = '';
if ($text_v_align === 'top') {
    $align_text_v_css = 'flex-start';
} elseif ($text_v_align === 'bottom') {
    $align_text_v_css = 'flex-end';
} else {
    $align_text_v_css = 'center';
}

// Speaker data handling
$speaker_name = '';
$speaker_job_title = '';
$speaker_company_name = '';
$speaker_description = '';
$speaker_headshot = '';

if ($population_method === 'manual') {
    // Manually entered speaker details
    $speaker_name = get_field('speaker_name') ?: '';
    $speaker_job_title = get_field('speaker_job_title') ?: '';
    $speaker_company_name = get_field('speaker_company_name') ?: '';
    $speaker_description = get_field('speaker_description') ?: '';
    $speaker_headshot = get_field('speaker_headshot') ?: '';
} else {
    // Automatic population from Speaker post object
    $speaker = get_field('speaker');
    
    if ($speaker) {
        $speaker_first_name = get_field('first_name', $speaker->ID) ?: '';
        $speaker_last_name = get_field('last_name', $speaker->ID) ?: '';
        $speaker_name = trim($speaker_first_name . ' ' . $speaker_last_name) ?: get_the_title($speaker->ID);
        $speaker_job_title = get_field('job_title', $speaker->ID) ?: '';
        $speaker_company_name = get_field('company', $speaker->ID) ?: '';
        $speaker_description = get_field('speaker_dek', $speaker->ID) ?: apply_filters('the_content', get_post_field('post_content', $speaker->ID));
        $speaker_headshot = get_field('speaker_image', $speaker->ID) ?: get_the_post_thumbnail_url($speaker->ID, 'medium');
    }
}

?>

<section class="featured-quote-module-wrapper <?php echo esc_attr($is_full_width); ?>" style="--module-background-color:<?php echo esc_attr($background_color); ?>; --module-title-color:<?php echo esc_attr($title_color); ?>; --module-text-color:<?php echo esc_attr($text_color); ?>; --module-accent-color:<?php echo esc_attr($accent_color); ?>; --text-v-align: <?php echo esc_attr($align_text_v_css); ?>; --feature-quote-font-size: clamp(32px, 4vw, 48px); --feature-quote-line-height: clamp(46px, 5vw, 62px);">
    <div class="featured-quote-module-content-wrapper">
        <?php if ($block_title): ?>
            <h1 class="featured-quote-module-title"><?php echo esc_html($block_title); ?></h1>
        <?php endif; ?>
        
        <div class="featured-quote-speaker-background-wrapper" style="background-image: url('<?php echo esc_url($background_image) ?>');">
            <?php if ($is_full_width): ?><div class="featured-quote-full-width-inner-wrapper"><?php endif; ?>
            <div class="featured-quote-speaker-content-wrapper">
                <?php if (!empty($quote_copy)): ?>
                <div class="featured-quote-speaker-quote-wrapper">
                    <div class="featured-quote-quote-svg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="83" height="61" viewBox="0 0 83 61" fill="<?php echo esc_attr($accent_color); ?>">
                            <g clip-path="url(#clip0_2147_745)">
                                <path d="M0 61V29.5029L15.8181 0H31.2103L22.3957 26.6169H33.8988V61H0ZM49.1012 61V29.5029L64.9193 0H80.1217L71.4969 26.6169H83V61H49.1012Z" fill="<?php echo esc_attr($accent_color); ?>"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_2147_745">
                                    <rect width="83" height="61" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div class="featured-quote-speaker-quote"><?php echo esc_html($quote_copy); ?></div>
                </div>
                <?php endif; ?>
                <div class="featured-quote-content-personal-info-wrapper">
                    <?php if ($speaker_name): ?>
                        <div class="featured-quote-name"><?php echo esc_html($speaker_name); ?></div>
                    <?php endif; ?>

                    <?php if ($speaker_job_title): ?>
                        <div class="featured-quote-job"><?php echo esc_html($speaker_job_title); ?></div>
                    <?php endif; ?>

                    <?php if ($speaker_company_name): ?>
                        <div class="featured-quote-company"><?php echo esc_html($speaker_company_name); ?></div>
                    <?php endif; ?>

                    <?php if ($speaker_description): ?>
                        <p class="featured-quote-description"><?php echo esc_html($speaker_description); ?></p>
                    <?php endif; ?>

                    <?php if ($cta_text && $cta_link): ?>
                        <div class="featured-quote-cta-wrapper">
                            <a class="featured-quote-cta" href="<?php echo esc_url($cta_link); ?>"><?php echo esc_html($cta_text); ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="featured-quote-image-wrapper">
                <?php if ($speaker_headshot): ?>
                    <img src="<?php echo esc_url($speaker_headshot); ?>" alt="<?php echo esc_attr($speaker_name); ?>">
                <?php endif; ?>
            </div>
            <?php if ($is_full_width): ?></div><?php endif; ?>
        </div>
    </div>
</section>
