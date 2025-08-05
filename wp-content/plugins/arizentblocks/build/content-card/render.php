<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$block_subtitle = get_field('block_subtitle') ?: '';
$cards = get_field('cards') ?: [];
$card_size = get_field('card_size') ?: 'small';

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

// Get the block anchor ID (if set)
$anchor = !empty($block['anchor']) ? esc_attr($block['anchor']) : '';

// Add a default ID if no anchor is provided
if (!$anchor) {
    $anchor = 'block-' . $block['id'];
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

<section id="<?php echo esc_attr($anchor); ?>" class="content-cards-wrapper">
    <?php if ($block_title || $block_subtitle): ?>
        <div class="content-cards-header-wrapper">
            <?php if ($block_title): ?><h1><?php echo esc_html($block_title); ?></h1><?php endif; ?>
            <?php if ($block_subtitle): ?><div><?php echo esc_html($block_subtitle); ?></div><?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="content-cards-cards-flex-wrapper">
        <!-- loop through cards -->
        <?php
        foreach ($cards as $index => $card):
            // Media Asset Variables
            $content_type = $card['content_type'] ?: 'content';

            $asset_type = $card['asset_type'] ?: 'image';
            $image_asset_url = $card['image_asset'] ?: '';
            $video_file = $card['video_file'] ?: '';
            $video_thumbnail = $card['video_thumbnail'] ?: '';
            $video_link = $card['video_link'] ?: '';
            $youtube_link = $card['youtube_link'] ?: '';
            $autoplay_enabled = $card['autoplay_enabled'];

            $subject_tag = $card['subject_tag'] ?: '';
            $card_title = $card['card_title'] ?: '';
            $body_copy = $card['body_copy'] ?: '';
            $name = $card['subject_name'] ?: '';
            $job = $card['subject_job'] ?: '';
            $company = $card['subject_company'] ?: '';
            $cta_copy = $card['cta_copy'] ?: '';
            $cta_link = get_acf_link($card['cta_link']);

        ?>
            <div class="content-card <?= esc_attr($card_size); ?>-card">
                <!-- if promo -->
                <?php if ($content_type === 'promo'): ?>
                    <h3 class="content-card-promo-title"><?= esc_html($card_title); ?></h3>
                <?php endif; ?>
                <!-- endif -->
                <!-- loop through select asset types and return correct inline html -->
                <?php if (!empty($asset_type)) : ?>
                    <div class="content-card-asset-wrapper">
                        <?php if ($image_asset_url) : ?>
                            <img src="<?php echo esc_url($image_asset_url); ?>" alt="<?php echo esc_attr($card_title ?: 'Promo image'); ?>">
                        <?php endif; ?>

                        <!-- MP4 Video Facade -->
                        <?php if ($video_file) : ?>
                            <video id="<?php echo esc_attr($anchor . $index . '-video'); ?>" controls <?php echo $autoplay_enabled ? 'autoplay muted' : ''; ?> poster="<?php echo esc_url($video_thumbnail); ?>" title="<?php echo esc_attr($title); ?>">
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
                <div class="content-card-body-wrapper">
                    <?php if ($content_type === 'content' && $subject_tag): ?>
                        <div class="content-card-subject-tag"><?= esc_html($subject_tag); ?></div>
                    <?php endif; ?>
                    <?php if ($content_type !== 'promo'): ?>
                        <h3 class="content-card-body-title"><?= esc_html($card_title); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($body_copy)): ?>
                        <p class="content-card-body-description"><?= esc_html($body_copy); ?></p>
                    <?php endif; ?>
                    <?php if ($content_type === 'speaker' && ($name || $job || $company)): ?>
                        <div class="content-card-body-subject-details-wrapper">
                            <?php if ($name): ?>
                                <div class="content-card-body-subject-detail-name"><?= esc_html($name); ?></div>
                            <?php endif; ?>
                            <?php if ($job): ?>
                                <div class="content-card-body-subject-detail-job"><?= esc_html($job); ?></div>
                            <?php endif; ?>
                            <?php if ($company): ?>
                                <div class="content-card-body-subject-detail-company"><?= esc_html($company); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($cta_link): ?>
                        <div class="content-card-button-wrapper <?php echo esc_attr($content_type); ?>">
                            <a class="content-card-button <?php echo esc_attr($btn_class); ?>"
                                href="<?php echo esc_url($cta_link['url']); ?>"
                                target="<?php echo esc_attr($cta_link['target'] ?? '_blank'); ?>"
                                <?php if (!empty($btn_inline_styles)): ?>
                                style="<?php echo $btn_inline_styles; ?>"
                                <?php endif; ?>>
                                <?php echo esc_html($cta_copy ?: 'Learn More'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>