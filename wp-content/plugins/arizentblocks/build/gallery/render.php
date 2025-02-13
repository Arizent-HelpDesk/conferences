<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$gallery_images = get_field('gallery_images') ?: [];

$background_color = get_field('background_color') ?: '#121212';
$text_color = get_field('text_color') ?: '#FFFFFF';

?>

<section class="gallery-module-wrapper" style="--module-background-color: <?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>;">
    <h1 class="gallery-module-block-title"><?php echo esc_html($block_title) ?></h1>
    <div class="gallery-content-wrapper">
        <?php foreach ($gallery_images as $index => $image) : 
            $image_url = $image['image'];
            ?>
        <img src="<?php echo esc_url($image_url) ?>" >
        <?php endforeach; ?>
    </div>
</section>
