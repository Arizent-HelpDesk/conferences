<?php
$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';
$stats = get_field('stats_data');
?>

<section class="stats-module-wrapper" style="--module-background-color:<?php echo esc_attr($background_color); ?>; --module-text-color:<?php echo esc_attr($text_color); ?>; --module-accent-color:<?php echo esc_attr($accent_color); ?>;">
    <div class="stats-module-content-wrapper">
        <div class="stats-module-body-wrapper">
            <?php if ($stats): ?>
                <?php foreach ($stats as $stat): 
                    $title = $stat['data_point_title'] ?? '';
                    $value = $stat['numeric_data'] ?? 0;
                    $symbol = $stat['symbol'] ?? '';
                ?>
                    <div class="stats-module-data-item">
                        <div class="stats-module-data-item-num" data-target="<?php echo esc_attr($value); ?>" data-suffix="<?php echo esc_attr($symbol); ?>">
                            <span class="number">0</span><span class="suffix"><?php echo esc_html($symbol); ?></span>
                        </div>
                        <div class="stats-module-data-item-title"><?php echo esc_html($title); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>