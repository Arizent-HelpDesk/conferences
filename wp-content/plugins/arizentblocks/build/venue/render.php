<?php
// Fetch ACF fields
$background_image = get_field('venue_background_image') ?: '';
$venue_title = get_field('venue_title') ?: 'Venue';
$venue_address = get_field('venue_address') ?: 'Venue Address';
$venue_brief = get_field('venue_brief') ?: 'Venue Brief';
$background_overlay_filter = get_field('background_overlay_filter');
// Extract CTA link details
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
?>

<section class="venue-module-wrapper" style="background-image: url('<?php echo esc_url($background_image) ?>'); <?php echo !empty($background_overlay_filter) ? 'box-shadow: inset 0 0 0 100vmax ' . esc_attr($background_overlay_filter) . ';' : ''; ?>">
    <div class="venue-module-content-wrapper">
        <div class="venue-copy-block">
            <h2 class="venue-title"><?php echo esc_html($venue_title); ?></h2>
            <div class="venue-location-wrapper"><?php echo wp_kses_post($venue_address); ?></div>
            <div class="venue-brief-wrapper"><?php echo wp_kses_post($venue_brief); ?></div>
        </div>
        <?php if ($cta_link): ?>
            <div class="venue-cta-wrapper">
                <a class="venue-cta <?php echo esc_attr($btn_class); ?>" 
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
