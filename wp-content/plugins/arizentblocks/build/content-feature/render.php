<?php
// Fetch ACF fields
$title = get_field('title') ?: '';
$asset_type = get_field('asset_type') ?: '';
$image_asset_url = get_field('image_asset') ?: '';
$video_file = get_field('video_file') ?: '';
$video_thumbnail = get_field('video_thumbnail') ?: '';
$video_link = get_field('video_link') ?: '';
$youtube_link = get_field('youtube_link') ?: '';
$autoplay_enabled = get_field('autoplay_enabled');
$event_dates = get_field('event_dates') ?: '';
$event_venue = get_field('event_venue') ?: '';
$event_city_st = get_field('city_st') ?: '';
$featured_content_description = get_field('featured_content_description') ?: '';
$content_list_title = get_field('content_list_title') ?: '';
$content_list = get_field('content_list') ?: [];
$cta_copy = get_field('cta_copy') ?: '';
$cta_link = get_acf_link(get_field('cta_link'));

// Get the block anchor ID (if set)
$anchor = !empty($block['anchor']) ? esc_attr($block['anchor']) : '';

// Add a default ID if no anchor is provided
if (!$anchor) {
    $anchor = 'block-' . $block['id'];
}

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
    function get_youtube_thumbnail($youtube_link)
    {
        if (preg_match('/(?:https?:\/\/(?:www\.)?youtube\.com\/(?:embed\/|.*[?&]v=)|https?:\/\/(?:www\.)?youtu\.be\/)([^&#]+)/', $youtube_link, $matches)) {
            $video_id = $matches[1];
            return "https://i.ytimg.com/vi/$video_id/hqdefault.jpg";
        }
        return '';
    }
}
?>

<div id="<?php echo esc_attr($anchor); ?>" class="content-feature-block-wrapper">
    <h1><?php echo esc_html($title); ?></h1>
    <div class="content-feature-content-wrapper">
        <div class="content-feature-highlight-wrapper">
            <!-- IMAGE / VIDEO -->
            <?php if (!empty($asset_type)) : ?>
                <div class="content-feature-highlight-asset-wrapper">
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
            <div class="content-feature-highlight-content-wrapper">
                <?php if ($event_dates || $event_venue || $event_city_st): ?>
                <div class="content-feature-highlight-title-wrapper">
                    <?php if ($event_dates): ?>
                    <div class="content-feature-highlight-title"><?php echo esc_html($event_dates); ?></div>
                    <?php endif; ?>
                    <?php if ($event_venue): ?>
                    <div class="content-feature-highlight-title"><?php echo esc_html($event_venue); ?></div>
                    <?php endif; ?>
                    <?php if ($event_city_st): ?>
                    <div class="content-feature-highlight-title"><?php echo esc_html($event_city_st); ?></div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <div class="content-feature-highlight-content"><?php echo wp_kses_post($featured_content_description); ?></div>
            </div>
        </div>
        <div class="content-feature-list-wrapper">
            <div class="content-feature-list-title"><?php echo esc_html($content_list_title); ?></div>
            <div class="content-feature-list-items-wrapper">
                <!-- FOREACH LIST ITEM -->
                <?php foreach ($content_list as $item):
                    $list_item_image = $item['content_thumbnail'];
                    $list_item_copy = $item['content_description'];
                    $list_item_link = $item['content_link'];
                ?>
                    <?php if ($list_item_link): ?>
                        <a href="<?php echo esc_url($list_item_link['url']); ?>" target="<?php echo esc_attr($list_item_link['target']); ?>">
                            <div class="content-feature-list-item<?= empty($list_item_image) ? ' align-start' :''; ?>">
                                <?php if ($list_item_image): ?>
                                <img class="content-feature-list-item-image" src="<?php echo esc_url($list_item_image); ?>" />
                                <?php else: ?>
                                <img class="content-feature-list-item-checkmark" src="https://mpwibdev.wpenginepowered.com/wp-content/uploads/2025/08/check_mark_dark_gray@3x.png" />
                                <?php endif; ?>
                                <p class="content-feature-list-item-copy"><?php echo esc_html($list_item_copy); ?></p>
                            </div>
                        </a>
                    <?php else: ?>
                        <div class="content-feature-list-item<?= empty($list_item_image) ? ' align-start' :''; ?>">
                            <?php if ($list_item_image): ?>
                                <img class="content-feature-list-item-image" src="<?php echo esc_url($list_item_image); ?>" />
                            <?php else: ?>
                                <img class="content-feature-list-item-checkmark" src="https://mpwibdev.wpenginepowered.com/wp-content/uploads/2025/08/check_mark_dark_gray@3x.png" />
                            <?php endif; ?>
                            <p class="content-feature-list-item-copy"><?php echo esc_html($list_item_copy); ?></p>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <!-- ENDFOREACH -->
            </div>
        </div>
    </div>
    <?php if ($cta_link): ?>
        <div class="content-feature-cta-wrapper">
            <a class="content-feature-button <?php echo esc_attr($btn_class); ?>"
                href="<?php echo esc_url($cta_link['url']); ?>"
                target="<?php echo esc_attr($cta_link['target']); ?>"
                <?php if (!empty($btn_inline_styles)): ?>
                style="<?php echo esc_attr($btn_inline_styles); ?>"
                <?php endif; ?>>
                <?php echo esc_html($cta_copy ?: 'Learn More'); ?>
            </a>
        </div>
    <?php endif; ?>
</div>