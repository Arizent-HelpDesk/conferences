<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$block_description = get_field('block_description') ?: '';
$cta_text = get_field('cta_text') ?: '';
$cta_url = get_field('cta_url') ?: '';
$image_url = get_field('image') ?: '';

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';
?>

<section class="sidebyside-module-wrapper" style="--module-background-color: <?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>;">
    <div class="sidebyside-content-wrapper">
        <div class="sidebyside-flex-item sidebyside-image">
            <img src="<?php echo esc_url($image_url) ?>">
        </div>
        <div class="sidebyside-flex-item sidebyside-content">
            <h1 class="sidebyside-item-title"><?php echo esc_html($block_title) ?></h1>
            <p class="sidebyside-item-description"><?php echo esc_html($block_description) ?></p>
            <?php if ($cta_url && $cta_text): ?>
            <div class="sidebyside-item-button-wrapper">
                <a class="sidebyside-item-button" src="<?php echo esc_url($cta_url) ?>"><?php echo esc_html($cta_text) ?></a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
