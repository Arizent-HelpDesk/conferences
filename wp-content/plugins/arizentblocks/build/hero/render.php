<?php
// Fetch ACF fields
$eyebrow = get_field('eyebrow_unbranded_event_logo') ?: '';
$title = get_field('hero_title') ?: '';
$subtitle = get_field('hero_subtitle') ?: '';
$event_dates = get_field('event_dates') ?: '';
$background_asset_type = get_field('background_asset_type') ?: '';
$background_image = get_field('hero_background_image') ?: ''; // Background image field
$background_gif = get_field('asset_src_link') ?: '';
$background_video = get_field('video_file') ?: '';
$video_poster = get_field('video_placeholder_image') ?: '';
$cta_text = get_field('hero_cta_text') ?: 'Register Now';
$cta_link = get_acf_link(get_field('hero_cta_link'));
$background_color = get_field('background_color') ?: '';

// Get alignment from block attributes (supports: align)
$text_alignment = isset($block['align_text']) ? $block['align_text'] : 'center'; // Default alignment is 'center'

// Inline styles for the block
if ($background_asset_type) {
    switch ($background_asset_type) {
        case 'image':
            $inline_styles = "background-image: url('" . esc_url($background_image) . "');";
            break;
        case 'gif':
            $inline_styles = "background-image: url('" . esc_url($background_gif) . "');";
            break;
        case 'video_file':
            // Video doesn't need inline styles, handled differently below.
            break;
        case 'color':
            $inline_styles = "background-color:" . esc_attr($background_color) . ";";
            break;
        default:
            $inline_styles = "background-color:" . esc_attr($background_color) . ";";
            break;
    }
} else {
    $inline_styles =  "background-color:" . esc_attr($background_color) . ";";
}
?>

<section class="hero-block" style="<?php if (!empty($inline_styles)) echo esc_attr($inline_styles); ?>">
    <?php if ($background_asset_type === 'video_file' && $background_video) : ?>
        <video title="Hero Video" id="hero-block-video" class="hero-background-video" autoplay muted loop playsinline <?php echo !empty($video_poster) ? 'poster="' . esc_url($video_poster) . '"' : '';  ?>>
            <source src="<?php echo esc_url($background_video); ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    <?php endif; ?>
    <div class="hero-block-inner">
    <div class="hero-content-wrapper">
        <div class="hero-content">
            <?php if ($eyebrow) : ?>
            <div class="hero-eyebrow"><img src="<?php echo esc_url($eyebrow) ?>" ></div>
            <?php endif; ?>
            <div class="hero-title"><?php echo esc_html($title); ?></div>
            <?php if ($subtitle) : ?>
            <div class="hero-subtitle"><?php echo wp_kses_post($subtitle); ?></div>
            <?php endif; ?>
            <?php if ($event_dates): ?>
            <div class="hero-date"><?php echo esc_html($event_dates); ?></div>
            <?php endif; ?>
            <?php if ($cta_link): ?>
            <div class="hero-button-wrapper">
                <a href="<?php echo $cta_link['url']; ?>" target="<?php echo $cta_link['target']; ?>"><?php echo esc_html($cta_text); ?></a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    </div>
</section>
