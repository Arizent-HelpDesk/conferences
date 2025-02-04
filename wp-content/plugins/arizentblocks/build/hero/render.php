<?php
// Fetch ACF fields
$title = get_field('hero_title') ?: __('Default Hero Title', 'arizentblocks');
$subtitle = get_field('hero_subtitle') ?: __('Default Hero Subtitle', 'arizentblocks');
$event_dates = get_field('event_dates') ?: '';
$background_image = get_field('hero_background_image') ?: ''; // Background image field
$cta_text = get_field('hero_cta_text') ?: 'Register Now';
$cta_link = get_field('hero_cta_link')?: '#';
$background_color = get_field('background_color') ?: '';

// Get alignment from block attributes (supports: align)
$text_alignment = isset($block['align_text']) ? $block['align_text'] : 'center'; // Default alignment is 'center'

// Inline styles for the block
$inline_styles = $background_image ? "background-image: url('" . esc_url($background_image) . "');" : "background-color:" . esc_attr($background_color) . ";";
?>

<div class="hero-block" style="<?php echo esc_attr($inline_styles); ?>">
    <div class="hero-block-inner">
    <div class="hero-content-wrapper align<?php echo esc_attr($text_alignment); ?>">
        <div class="hero-content">
            <div class="hero-title"><?php echo esc_html($title); ?></div>
            <div class="hero-subtitle"><?php echo esc_html($subtitle); ?></div>
            <div class="hero-subtitle"><?php echo esc_html($event_dates); ?></div>
            <div class="hero-button-wrapper">
                <a href="<?php echo esc_html($cta_link); ?>"><?php echo esc_html($cta_text); ?></a>
            </div>
        </div>
    </div>
    </div>
</div>
