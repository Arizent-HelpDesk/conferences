<?php
// Fetch ACF fields
$hero_size = get_field('hero_size');
$hero_text_h_align = get_field('horizontal_text_alignment') ?: 'halignleft';
$hero_text_v_align = get_field('vertical_text_alignment') ?: 'valignbottom';
$background_image_h_alignment = get_field('background_image_h_alignment') ?: 'center';
$background_image_v_alignment = get_field('background_image_v_alignment') ?: 'center';
$eyebrow = get_field('eyebrow_unbranded_event_logo') ?: '';
$is_animated_copy = get_field('animated_text');
$animated_text = get_field('animated_copy_options') ?? []; // repeater
$animated_text_color = get_field('animated_word_accent_color');
$title = get_field('hero_title') ?: '';
$subtitle_style = '';
if (!$title) {
    $subtitle_style = "no_title";
}
$subtitle = get_field('hero_subtitle') ?: '';
$details_style = '';
if (!$title && !$subtitle) {
    $details_style = "no_title";
}
$event_dates = get_field('event_dates') ?: '';
$event_venue = get_field('event_venue') ?: '';
$event_location = get_field('event_location') ?: '';
$background_asset_type = get_field('background_asset_type') ?: '';
$background_image = get_field('hero_background_image') ?: ''; // Background image field
$mobile_background_image = get_field('mobile_hero_background_image') ?: '';
$background_gif = get_field('asset_src_link') ?: '';
$background_video = get_field('video_file') ?: '';
$video_poster = get_field('video_placeholder_image') ?: '';
$cta_text = get_field('hero_cta_text') ?: 'Register Now';
$cta_link = get_acf_link(get_field('hero_cta_link'));
$background_color = get_field('background_color') ?: '';

$animated_text_options = [];
foreach ($animated_text as $option) {
    $animated_text_options[] = $option['animated_text_item'];
}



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

// MAX WIDTH CSS
$hero_text_max_width_raw = get_field('hero_copy_max_width');

// Default
$hero_text_max_width_css = '900px';

// If the field isn’t empty, check for px or %
if (!empty($hero_text_max_width_raw)) {
    $val = trim($hero_text_max_width_raw);

    if (str_ends_with($val, 'px') || str_ends_with($val, '%')) {
        $hero_text_max_width_css = $val;
    } elseif (is_numeric($val)) {
        // If editor just types a number, assume px
        $hero_text_max_width_css = $val . 'px';
    }
}

// Append the variable to your inline styles
$style_attr = trim(
    ($inline_styles ?? '') . ' --hero-text-max-width:' . $hero_text_max_width_css . ';'
);
?>

<section class="hero-block hero-block--<?= esc_attr($hero_size ?: 'default'); ?> hero-block--<?= esc_attr($hero_text_h_align ?: 'halignleft'); ?> hero-block--<?= esc_attr($hero_text_v_align ?: 'valignbottom'); ?> hero-block--bg-h-<?= esc_attr($background_image_h_alignment ?: 'center'); ?> hero-block--bg-v-<?= esc_attr($background_image_v_alignment ?: 'center'); ?>" style="<?php if (!empty($inline_styles)) echo esc_attr($inline_styles); ?>" data-animated-options='<?= json_encode($animated_text_options); ?>'>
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
            <div class="hero-title">
                <?php if ($is_animated_copy): 
                    $words = explode(' ', trim($title));
                    $first_word = $words[0] ?? '';
                    $remaining_words = implode(' ', array_slice($words, 1));
                    ?>
                    <span class="nowrap-line">
                    <span class="animated-copy-container" style="<?php echo $animated_text_color ? '--animated-color:' . esc_attr($animated_text_color) . ';' : ''; ?>">
                        <span class="words">
                            <span class="placeholder"><?php echo esc_html($animated_text_options[0]); ?></span>
                        <?php foreach ($animated_text_options as $i => $word): ?>
                            <span class="<?= $i === 0 ? 'current' : ''; ?>" data-word-index="<?= $i ?>">
                            <?php echo esc_html($word); ?>
                            </span>
                        <?php endforeach; ?>
                        </span>
                    </span>
                    <?php echo esc_html($first_word); ?>
                    </span><br>
                    <?php echo esc_html($remaining_words); ?>
                <?php else: ?>
                    <?php echo esc_html($title); ?>
                <?php endif; ?>
            </div>
            <?php if ($subtitle) : ?>
            <div class="hero-subtitle <?php echo esc_attr($subtitle_style) ?>"><?php echo wp_kses_post($subtitle); ?></div>
            <?php endif; ?>
            <?php
                $details = [];

                if ($event_dates) {
                    $details[] = '<span class="date">' . esc_html($event_dates) . '</span>';
                }
                if ($event_venue) {
                    $details[] = '<span class="venue">' . esc_html($event_venue) . '</span>';
                }
                if ($event_location) {
                    $details[] = '<span class="location">' . esc_html($event_location) . '</span>';
                }

                if (!empty($details)): ?>
                <div class="hero-details-wrapper <?php echo esc_attr($details_style) ?>">
                    <?= implode(' <span class="pipe">|</span> ', $details); ?>
                </div>
                <?php endif; ?>
            <?php if ($cta_link): ?>
            <div class="hero-button-wrapper">
                <a class="<?php echo esc_attr($btn_class); ?>"
                    href="<?php echo $cta_link['url']; ?>" 
                    target="<?php echo $cta_link['target']; ?>"
                    <?php if (!empty($btn_inline_styles)): ?>
                        style="<?php echo esc_attr($btn_inline_styles); ?>"
                    <?php endif; ?>>
                    <?php echo esc_html($cta_text); ?>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    </div>
</section>
