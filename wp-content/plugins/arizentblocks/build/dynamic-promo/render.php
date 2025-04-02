<?php
/**
 * Dynamic Promo Block Template
 */

// Fetch ACF fields
$title = get_field('title') ?: '';
$subtitle = get_field('subtitle') ?: '';
$description = get_field('description') ?: '';
$cta_copy = get_field('cta_copy') ?: '';
$cta_link = get_acf_link(get_field('cta_link'));
$asset_type = get_field('asset_type') ?: '';
$image_asset_url = get_field('image_asset') ?: ''; 
$video_file = get_field('video_file') ?: ''; 
$video_thumbnail = get_field('video_thumbnail') ?: '';
$video_link = get_field('video_link') ?: '';
$youtube_link = get_field('youtube_link') ?: '';
$autoplay_enabled = get_field('autoplay_enabled');

// Get the block anchor ID (if set)
$anchor = !empty($block['anchor']) ? esc_attr($block['anchor']) : '';

// Add a default ID if no anchor is provided
if (!$anchor) {
    $anchor = 'block-' . $block['id'];
}

// Get padding values from the block editor
$padding_top = isset($block['style']['spacing']['padding']['top']) ? esc_attr($block['style']['spacing']['padding']['top']) : '';
$padding_bottom = isset($block['style']['spacing']['padding']['bottom']) ? esc_attr($block['style']['spacing']['padding']['bottom']) : '';

// Get layout options
$layout_style = get_field('layout_style') ?: 'left-content'; // Default to text left, image right
$title_span = get_field('title_span'); // Boolean, true if title should span both columns

// Determine layout class
$layout_class = $layout_style === 'right-content' ? 'promo-layout-reverse' : '';

// Colors
$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';
$accent_overlay_color = get_field('accent_overlay_color') ?: '#FFFFFF';

//BUTTON CSS
$btn_style = get_field('button_style') ?: 'default';
$btn_class = '';
$btn_inline_styles = '';
if ($btn_style === 'custom') {
    
    $custom_bg     = get_field('button_color') ?: '#121212';
    $custom_border = get_field('button_border_color') ?: '#121212';
    $custom_text   = get_field('button_text_color') ?: '#FFFFFF';

    $btn_class = 'btn--custom';

    $btn_inline_styles .= 'background-color: ' . esc_attr($custom_bg) . ';';
    $btn_inline_styles .= 'border: 1px solid ' . esc_attr($custom_border) . ';';
    $btn_inline_styles .= 'color: ' . esc_attr($custom_text) . ';';
           
} elseif ($btn_style) {
    $btn_class = 'btn--' . $btn_style;
}

// Function to get YouTube Thumbnail
if (!function_exists('get_youtube_thumbnail')) {
    function get_youtube_thumbnail($youtube_link) {
        if (preg_match('/(?:https?:\/\/(?:www\.)?youtube\.com\/(?:embed\/|.*[?&]v=)|https?:\/\/(?:www\.)?youtu\.be\/)([^&#]+)/', $youtube_link, $matches)) {
            $video_id = $matches[1];
            return "https://i.ytimg.com/vi/$video_id/hqdefault.jpg";
        }
        return '';
    }
}

$inline_styles = '--module-background-color: ' . esc_attr($background_color) . ';';
$inline_styles .= '--module-text-color: ' . esc_attr($text_color) . ';';
$inline_styles .= '--module-accent-color: ' . esc_attr($accent_color) . ';';
$inline_styles .= '--module-accent-overlay-color: ' . esc_attr($accent_overlay_color) . ';';

// Only add padding if it exists
if (!empty($padding_top)) {
    $inline_styles .= ' padding-top: ' . esc_attr($padding_top) . ';';
}
if (!empty($padding_bottom)) {
    $inline_styles .= ' padding-bottom: ' . esc_attr($padding_bottom) . ';';
}

?>

<section id="<?php echo esc_attr($anchor); ?>" class="dynamic-promo-wrapper" style="<?php echo esc_attr($inline_styles); ?>"> 
    <div class="dynamic-promo-content-wrapper<?php echo (empty($asset_type) || (empty($image_asset_url) && empty($video_file) && empty($video_link) && empty($youtube_link))) ? ' promo-single-col' : ''; ?>">
        <!-- Title spanning both columns -->
        <?php if ($title_span && ($title || $subtitle)) : ?>
            <div class="promo-title-span-wrapper">
                <?php if (!empty($title)): ?>
                <h1 class="dynamic-promo-title"><?php echo esc_html($title); ?></h1>
                <?php endif; ?>
                <?php if (!empty($subtitle)) : ?>
                <div class="dynamic-promo-subtitle"><?php echo esc_html($subtitle); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="dynamic-promo-column-wrapper <?php echo esc_attr($layout_class); ?>">
            <!-- Text Content -->
            <div class="dynamic-promo-copy-wrapper">
                <?php if (!$title_span && $title) : ?>
                    <h1 class="dynamic-promo-title"><?php echo esc_html($title); ?></h1>
                <?php endif; ?>
                <?php if ($description): ?>
                <div class="dynamic-promo-description"><?php echo wp_kses_post($description); ?></div>
                <?php endif; ?>
                <?php if ($cta_link): ?>
                <a class="dynamic-promo-button <?php echo esc_attr($btn_class); ?>" 
                    href="<?php echo esc_url($cta_link['url']); ?>" 
                    target="<?php echo $cta_link['target']; ?>" 
                    <?php if (!empty($btn_inline_styles)): ?>
                        style="<?php echo esc_attr($btn_inline_styles); ?>"
                    <?php endif; ?>>
                    <?php echo esc_html($cta_copy ?: 'Learn More'); ?>
                </a>
                <?php endif; ?>
            </div>

            <!-- Asset Content -->
            <?php if (!empty($asset_type)) : ?>
            <div class="dynamic-promo-asset-wrapper">
                <?php if ($image_asset_url) : ?>
                    <img src="<?php echo esc_url($image_asset_url); ?>" alt="Promo Image">
                <?php endif; ?>

                <!-- MP4 Video Facade -->
                <?php if ($video_file) : ?>
                    <video id="<?php echo esc_attr($anchor) . '-video'; ?>" controls <?php echo $autoplay_enabled ? 'autoplay muted' : ''; ?> poster="<?php echo esc_url($video_thumbnail); ?>" title="<?php echo esc_attr($title); ?>">
                        <source src="<?php echo esc_url($video_file); ?>" type="video/mp4">
                        <p>Your browser does not support this video. You can <a href="<?php echo esc_url($video_file); ?>">download it here</a>.</p>
                    </video>
                <?php endif; ?>

                <!-- YouTube Facade -->
                <?php if ($youtube_link) : 
                    $youtube_thumbnail = get_youtube_thumbnail($youtube_link);
                ?>
                    <div class="promo-youtube-facade" data-youtube-url="<?php echo esc_url($youtube_link); ?>" 
                        style="background: url('<?php echo esc_url($youtube_thumbnail); ?>') center no-repeat; background-size: cover;">
                        <button class="promo-youtube-play-button" aria-label="Play video"></button>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
