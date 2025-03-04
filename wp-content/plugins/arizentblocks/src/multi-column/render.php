<?php
/**
 * Multi-Column Block Template
 */

// Get the block ID (anchor)
$block_id = !empty($block['anchor']) ? esc_attr($block['anchor']) : 'block-' . $block['id'];

// Get block editor padding settings
$padding_top = isset($block['style']['spacing']['padding']['top']) ? esc_attr($block['style']['spacing']['padding']['top']) : '';
$padding_bottom = isset($block['style']['spacing']['padding']['bottom']) ? esc_attr($block['style']['spacing']['padding']['bottom']) : '';

// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$block_subtitle = get_field('block_subtitle') ?: '';
$columns = get_field('columns') ?: []; // Array of repeater items
$column_count = count($columns) ?: 2; // Default to 2 columns

// Background and text colors
$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';

// Generate inline styles dynamically
$inline_styles = '--module-bg-color: ' . esc_attr($background_color) . '; ';
$inline_styles .= '--module-text-color: ' . esc_attr($text_color) . '; ';

// Add padding if set
if (!empty($padding_top)) {
    $inline_styles .= 'padding-top: ' . esc_attr($padding_top) . '; ';
}
if (!empty($padding_bottom)) {
    $inline_styles .= 'padding-bottom: ' . esc_attr($padding_bottom) . '; ';
}

?>

<section id="<?php echo esc_attr($block_id); ?>" class="multi-column-wrapper" style="<?php echo esc_attr($inline_styles); ?>">
    <div class="multi-column-content-wrapper">
        
        <?php if (!empty($block_title)): ?>
            <div class="multi-column-title"><?php echo esc_html($block_title); ?></div>
        <?php endif; ?>

        <?php if (!empty($block_subtitle)): ?>
            <div class="multi-column-subtitle"><?php echo esc_html($block_subtitle); ?></div>
        <?php endif; ?>

        <div class="multi-column-cols-wrapper" style="grid-template-columns: repeat(<?php echo esc_attr($column_count); ?>, 1fr);">
            <?php foreach ($columns as $index => $column):
                $column_header = isset($column['column_header']) ? esc_html($column['column_header']) : '';
                $column_content = isset($column['column_content']) ? $column['column_content'] : '';

                // Ensure the content is displayed correctly
                if (!empty($column_content)) {
                    $column_content = apply_filters('the_content', $column_content); // ✅ Fixes formatting for WYSIWYG fields
                }
            ?>
                <div class="multi-column-item">
                    <div class="multi-column-header"><?php echo esc_html($column_header); ?></div>
                    <div class="multi-column-content"><?php echo $column_content; ?></div> <!-- ✅ WYSIWYG Now Displays Correctly -->
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
