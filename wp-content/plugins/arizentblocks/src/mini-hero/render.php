<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$background_image = get_field('background_image') ?: '';
$background_color = get_field('background_color') ?: '#121212';
$text_color = get_field('text_color') ?: '#FFFFFF';

?>

<section class="mini-hero-module-wrapper" style="<?php if (!empty($background_image)): ?>background-image: url('<?php echo esc_url($background_image) ?>');<?php endif; ?>--module-background-color: <?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>;">
    <div class="mini-hero-content-wrapper">
        <div class="mini-hero-title"><?php echo esc_html($block_title) ?></div>
    </div>
</section>
