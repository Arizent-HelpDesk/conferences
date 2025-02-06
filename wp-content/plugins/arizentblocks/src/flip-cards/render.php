<?php
// Fetch ACF fields
$title = get_field('block_title') ?: 'TITLE';
$cards = get_field('cards');

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: "#121212";
$accent_color = get_field('accent_color') ?: "#121212";

$image_tint_overlay = get_field('image_tint_overlay_color')?: 'rgba(0,0,0,0)';

if (!empty($cards)) :
?>
<div class="flip-cards-module-wrapper" style="--module-background-color: <?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>;">
    <div class="flip-cards-module-content-wrapper">
        <div class="flip-cards-title"><?php echo esc_html($title); ?></div>
        <div class="flip-cards-wrapper">
            <!-- loop through number of rows added to the block editor -->
            <?php foreach ($cards as $index => $card) : 
                $card_image = !empty($card['card_image']) ? esc_url($card['card_image']) : '';
            ?>
                <div class="flip-card-item">
                    <div class="flip-card-inner">
                        <div class="flip-card-front"  style="background: url('<?php echo $card_image; ?>') <?php echo esc_attr($image_tint_overlay) ?> 50% / cover no-repeat;">
                            <div class="flip-card-title"><?php echo esc_html($card['title']); ?></div>
                        </div>
                        <div class="flip-card-back">
                            <div class="flip-card-back-content-wrapper">
                                <div class="flip-card-back-title"><?php echo esc_html($card['title']); ?></div>
                                <div class="flip-card-back-subtitle-wrapper">
                                    <?php echo wp_kses_post($card['backside_content']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- end loop -->
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php
else :
    echo '<p>No card information available at the moment.</p>';
endif;
?>