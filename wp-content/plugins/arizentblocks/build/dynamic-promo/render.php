<?php
/**
 * Dynamic Promo Block Template
 */

// Fetch ACF fields
$title = get_field('title') ?: __('Dynamic Promo', 'arizentblocks');
$description = get_field('description') ?: __('Description', 'arizentblocks');
$cta_copy = get_field('cta_copy') ?: '';
$cta_link = get_field('cta_link') ?: '';
$asset_type = get_field('asset_type') ?: '';
$image_asset_url = get_field('image_asset') ?: ''; 
$video_file = get_field('video_file') ?: ''; 
$video_link = get_field('video_link') ?: '';
$youtube_link = get_field('youtube_link') ?: '';

// Get layout options
$layout_style = get_field('layout_style') ?: 'left-content'; // Default to text left, image right
$title_span = get_field('title_span'); // Boolean, true if title should span both columns

// Determine layout class
$layout_class = $layout_style === 'right-content' ? 'promo-layout-reverse' : ($layout_style === 'stacked' ? 'promo-layout-stacked' : '');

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

// Function to get MP4 Thumbnail (Uses a placeholder since PHP cannot extract actual thumbnails)
if (!function_exists('get_mp4_thumbnail')) {
    function get_mp4_thumbnail($video_file) {
        return 'https://via.placeholder.com/640x360/000/fff?text=Play+Video';
    }
}
?>

<section class="dynamic-promo-wrapper <?php echo esc_attr($layout_class); ?>"> 
    <div class="dynamic-promo-content-wrapper">
        
        <!-- Title spanning both columns -->
        <?php if ($title_span) : ?>
            <h1 class="dynamic-promo-title promo-title-span"><?php echo esc_html($title); ?></h1>
        <?php endif; ?>
        
        <!-- Text Content -->
        <div class="dynamic-promo-copy-wrapper<?php echo empty($asset_type) ? ' promo-single-col' : ''; ?>">
            <?php if (!$title_span) : ?>
                <h1 class="dynamic-promo-title"><?php echo esc_html($title); ?></h1>
            <?php endif; ?>
            <div class="dynamic-promo-description"><?php echo wp_kses_post($description); ?></div>
            <?php if (!empty($cta_link)) : ?>
            <a class="dynamic-promo-button" href="<?php echo esc_url($cta_link); ?>">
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
            <?php if ($video_file) : 
                $mp4_thumbnail = get_mp4_thumbnail($video_file);
            ?>
                <div class="promo-mp4-facade" data-mp4-url="<?php echo esc_url($video_file); ?>" 
                    style="background: url('<?php echo esc_url($mp4_thumbnail); ?>') center no-repeat; background-size: cover;">
                    <button class="promo-mp4-play-button" aria-label="Play video"></button>
                </div>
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
</section>
