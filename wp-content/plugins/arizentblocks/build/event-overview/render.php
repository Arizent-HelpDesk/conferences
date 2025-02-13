<?php
// Fetch ACF fields
$title = get_field('title') ?: __('Event Overview', 'arizentblocks');
$description = get_field('description') ?: __('Description', 'arizentblocks');
$overview_cta_copy = get_field('cta_copy') ?: '';
$overview_link = get_field('cta_link') ?: '';
$asset_type = get_field('asset_type') ?: '';
$image_asset_url = get_field('image_asset') ?: ''; // Background image field
$video_file = get_field('video_file') ?: ''; // need to be able to distinguish between files and links
$video_link = get_field('video_link') ?: '';
$youtube_link = get_field('youtube_link') ?: '';
?>

<div class="event-overview-wrapper"> 
    <div class="event-overview-content-wrapper">
        <!-- Text Content -->
        <div class="event-overview-copy-wrapper<?php echo empty($asset_type) ? ' single-col' : ''; ?>">
            <div class="event-overview-title"><?php echo esc_html($title); ?></div>
            <div class="event-overview-description"><?php echo wp_kses_post($description); ?></div>
            <?php if (!empty($overview_link)) : ?>
            <a class="event-overview-button" href="<?php echo esc_url($overview_link); ?>">
                <?php echo esc_html($overview_cta_copy ?: 'Learn More'); ?>
            </a>
            <?php endif; ?>
        </div>
        <!-- UPDATED Asset Content -->
         <?php if (!empty($asset_type)) : ?>
        <div class="event-overview-asset-wrapper">
            <?php if ($image_asset_url) : ?>
                <img src="<?php echo esc_url($image_asset_url); ?>" alt="Event Image">
            <?php endif; ?>
            <?php if ($video_file) : ?>
                <video controls>
                    <source src="<?php echo esc_url($video_file); ?>" type="video/mp4">
                    <p>Your browser does not support this video. You can <a href="<?php echo esc_url($video_file); ?>">download it here</a>.</p>
                </video>
            <?php endif; ?>
            <?php if ($video_link) : ?>
                <video controls>
                    <source src="<?php echo esc_url($video_link); ?>" type="video/mp4">
                </video>
            <?php endif; ?>
            <?php if ($youtube_link) : 
                function get_youtube_thumbnail($youtube_link) {
                    // Use regex to extract the video ID
                    if (preg_match('/(?:https?:\/\/(?:www\.)?youtube\.com\/(?:embed\/|.*[?&]v=)|https?:\/\/(?:www\.)?youtu\.be\/)([^&#]+)/', $youtube_link, $matches)) {
                        $video_id = $matches[1];
                        return "https://i.ytimg.com/vi/$video_id/hqdefault.jpg";
                    }
                    return '';
                }
                
                $youtube_thumbnail = get_youtube_thumbnail($youtube_link);
                
                ?>
                <div class="youtube-facade" data-youtube-url="<?php echo esc_url($youtube_link); ?>" style="background: url('<?php echo esc_url($youtube_thumbnail); ?>') center no-repeat;">
                    <button class="youtube-play-button" aria-label="Play video">
                        <svg height="100%" version="1.1" viewBox="0 0 68 48" width="100%"><path class="ytp-large-play-button-bg" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z" fill="#f00"></path><path d="M 45,24 27,14 27,34" fill="#fff"></path></svg>
                    </button>
                </div>
            <?php endif; ?>
            <!-- 
            <?php // if ($youtube_link) : ?>
                <iframe 
                    src="<?php echo esc_url($youtube_link); ?>"
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            <?php // endif; ?>
            -->
        </div>
        <?php endif; ?>
    </div>
</div>
