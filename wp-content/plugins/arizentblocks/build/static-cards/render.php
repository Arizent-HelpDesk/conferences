<?php
// Fetch ACF fields
$title = get_field('block_title') ?: '';
$subtitle = get_field('block_subtitle') ?: '';
$cards = get_field('cards');

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: "#121212";
$accent_color = get_field('accent_color') ?: "#121212";

$image_tint_overlay = get_field('image_tint_color')?: 'rgba(0,0,0,0)';

$cta_copy = get_field('cta_copy') ?: '';
$cta_link = get_acf_link(get_field('cta_link'));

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


if (!empty($cards)) :
?>
<section class="static-cards-module-wrapper" style="--module-background-color: <?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>;">
    <div class="static-cards-module-content-wrapper">
        <?php if (!empty($title)): ?>
        <h1 class="static-cards-title"><?php echo esc_html($title); ?></h1>
        <?php endif; ?>
        <?php if (!empty($subtitle)) : ?>
        <div class="static-cards-subtitle"><?php echo esc_html($subtitle); ?></div>
        <?php endif; ?>
        <div class="static-cards-wrapper">
            <!-- loop through number of rows added to the block editor -->
            <?php foreach ($cards as $index => $card) : 
                $card_image = !empty($card['card_image']) ? esc_url($card['card_image']) : '';
                // Extract CTA link details
                $card_link_arr = $card['card_link'] ?? null;
                $card_link = $card_link_arr['url'] ?? '';
                $card_link_target = !empty($card_link_arr['target']) ? 'target="' . esc_attr($card_link_arr['target']) . '"' : '';
            ?>
                <div class="static-card-item<?php echo empty($card_image) ? ' no-image' : ''; ?><?php echo empty($card_link) ? ' no-link' : ''; ?>">
                    <?php if ($card_link) : ?>
                    <a href="<?php echo esc_url($card_link)?>" <?php echo $card_link_target ?>>
                    <?php endif; ?>
                        <?php if ($card_image): ?>
                        <div class="static-card-item-image-wrapper">
                            <img class="static-card-image" src="<?php echo $card_image; ?>">
                        </div>
                        <?php endif; ?>
                        <div class="static-card-item-content-wrapper">
                            <div class="static-card-title"><?php echo esc_html($card['title']); ?></div>
                            <div class="static-card-subtitle-wrapper"><?php echo wp_kses_post($card['backside_content']); ?></div>
                        </div>
                    <?php if ($card_link) : ?>
                    </a>
                    <?php endif; ?>
                </div>
            <!-- end loop -->
            <?php endforeach; ?>
        </div>
        <?php if ($cta_link): ?>
        <div class="static-cards-button-wrapper">
            <a class="static-cards-button <?php echo esc_attr($btn_class); ?>" 
                href="<?php echo esc_url($cta_link['url']); ?>" 
                target="<?php echo $cta_link['target']; ?>" 
                <?php if (!empty($btn_inline_styles)): ?>
                    style="<?php echo esc_attr($btn_inline_styles); ?>"
                <?php endif; ?>>
                <?php echo esc_html($cta_copy ?: 'Learn More'); ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php
else :
    echo '<p>No card information available at the moment.</p>';
endif;
?>