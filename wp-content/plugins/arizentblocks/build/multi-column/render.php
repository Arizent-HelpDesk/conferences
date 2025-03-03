<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$block_subtitle = get_field('block_subtitle') ?: '';
$columns = get_field('columns') ?: [];

$background_color = get_field('background_color') ?: '';
$text_color = get_field('text_color') ?: '';
$accent_color = get_field('accent_color') ?: '';


?>

<div class="multi-column-wrapper">
    <div class="multi-column-content-wrapper">
        <?php if (!empty($block_title)): ?><h1 class="multi-column-title"><?php echo esc_html($block_title); ?></h1><?php endif; ?>
        <?php if (!empty($block_subtitle)): ?><div class="multi-column-subtitle"><?php echo esc_html($block_subtitle); ?></div><?php endif; ?>
        <div class="multi-column-cols-wrapper">
            <!-- loop through # col -->
            <?php foreach ($columns as $index => $column):
                $column_header = !empty($column['column_header']) ? esc_html($column['column_header']) : '';
                $column_content = !empty($column['column_content']) ? esc_kses_post($column['column_content']) : '';
                
            ?>
            <div>
                <div><?php echo esc_html($column_header); ?></div>
                <div><?php echo esc_kses_post($column_content); ?></div>
            </div>
             <?php endforeach; ?>
        </div>
        <div>
            <img src="https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/03/download_24dp_333333_FILL0_wght400_GRAD0_opsz24-1.png" alt="download icon" class="download-icon"/>
            <div>Interested in sponsorship opportunities? <a href="">Download&nbsp;the&nbsp;prospectus</a></div>
        </div>
    </div>
</div>
