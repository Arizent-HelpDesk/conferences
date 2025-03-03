<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$block_subtitle = get_field('block_subtitle') ?: '';
$columns = get_field('columns');

// Ensure $columns is an array
if (!is_array($columns)) {
    $columns = [];
}

$background_color = get_field('background_color') ?: '';
$text_color = get_field('text_color') ?: '';
$accent_color = get_field('accent_color') ?: '';
?>

<div class="multi-column-wrapper">
    
</div>
