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

if ($youtube_link) {
    if (strpos($youtube_link, 'watch?v=') !== false) {
        $youtube_link = preg_replace(
            '/watch\?v=([^\&\?\/]+)/',
            'embed/$1',
            $youtube_link
        );
    } elseif (strpos($youtube_link, 'youtu.be/') !== false) {
        $youtube_link = preg_replace(
            '/youtu\.be\/([^\&\?\/]+)/',
            'www.youtube.com/embed/$1',
            $youtube_link
        );
    }
}

?>

<div class="event-overview-wrapper"> 
    <div class="event-overview-content-wrapper">
        <!-- Text Content -->
        <div class="event-overview-copy-wrapper<?php echo empty($asset_type) ? ' single-col' : ''; ?>">
            <div class="event-overview-title"><?php echo esc_html($title); ?></div>
            <div class="event-overview-description"><?php echo wp_kses_post($description); ?></div>
            <?php if (!empty($overview_link)) : ?>
                <div>
                    <button class="event-overview-button">
                        <a href="<?php echo esc_url($overview_link); ?>" style="text-decoration: none; color: inherit;">
                            <?php echo esc_html($overview_cta_copy ?: 'Learn More'); ?>
                        </a>
                    </button>
                </div>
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
            <?php if ($youtube_link) : ?>
                <iframe 
                    src="<?php echo esc_url($youtube_link); ?>" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen 
                    style="width: 100%; height: 360px;">
                </iframe>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
