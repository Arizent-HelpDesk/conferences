<?php
// Fetch ACF fields
$title = get_field('block_title') ?: 'TITLE';
$cards = get_field('cards');

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: "#121212";
$accent_color = get_field('accent_color') ?: "#121212";

$image_tint_overlay = get_field('image_tint_color')?: 'rgba(0,0,0,0)';

if (!empty($cards)) :
?>
<section class="static-cards-module-wrapper" style="--module-background-color: <?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>;">
    <div class="static-cards-module-content-wrapper">
        <h1 class="static-cards-title"><?php echo esc_html($title); ?></h1>
        <div class="static-cards-wrapper">
            <!-- loop through number of rows added to the block editor -->
            <?php foreach ($cards as $index => $card) : 
                $card_image = !empty($card['card_image']) ? esc_url($card['card_image']) : '';
            ?>
                <div class="static-card-item">
                    <div class="static-card-inner">
                        <div class="static-card-front"  style="background: url('<?php echo $card_image; ?>') <?php echo esc_attr($image_tint_overlay) ?> 50% / cover no-repeat;">
                            <div class="static-card-title"><?php echo esc_html($card['title']); ?></div>
                            <div class="static-card-front-subtitle-wrapper"><?php echo wp_kses_post($card['backside_content']); ?></div>
                        </div>
                    </div>
                </div>
            <!-- end loop -->
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
else :
    echo '<p>No card information available at the moment.</p>';
endif;
?>