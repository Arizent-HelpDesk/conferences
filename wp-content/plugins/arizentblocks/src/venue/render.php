<?php
// Fetch ACF fields
$background_image = get_field('venue_background_image') ?: '';
$venue_title = get_field('venue_title') ?: 'Venue';
$venue_address = get_field('venue_address') ?: 'Venue Address';
$venue_brief = get_field('venue_brief') ?: 'Venue Brief';
$cta_copy = get_field('cta_copy') ?: 'Learn More';
$cta_link_arr = get_field('cta_link');
$background_overlay_filter = get_field('background_overlay_filter');
// Extract CTA link details
$cta_url = $cta_link_arr['url'] ?? '#';
$cta_target = !empty($cta_link_arr['target']) ? 'target="' . esc_attr($cta_link_arr['target']) . '"' : '';

?>

<section class="venue-module-wrapper" style="background-image: url('<?php echo esc_url($background_image) ?>'); <?php echo !empty($background_overlay_filter) ? 'box-shadow: inset 0 0 0 100vmax ' . esc_attr($background_overlay_filter) . ';' : ''; ?>">
    <div class="venue-module-content-wrapper">
        <div class="venue-copy-block">
            <h2 class="venue-title"><?php echo esc_html($venue_title); ?></h2>
            <div class="venue-location-wrapper"><?php echo wp_kses_post($venue_address); ?></div>
            <div class="venue-brief-wrapper"><?php echo wp_kses_post($venue_brief); ?></div>
        </div>
        <?php if (!empty($cta_copy) && !empty($cta_url)) : ?>
            <div class="venue-cta-wrapper">
                <a class="venue-cta" href="<?php echo esc_url($cta_url); ?>" <?php echo $cta_target; ?>>
                    <?php echo esc_html($cta_copy); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
