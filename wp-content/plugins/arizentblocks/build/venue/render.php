<?php
// Fetch ACF fields
$background_image = get_field('venue_background_image') ?: '';
$venue_title = get_field('venue_title') ?: 'Venue';
$venue_address = get_field('venue_address') ?: 'Venue Address';
$venue_brief = get_field('venue_brief') ?: 'Venue Brief';
$cta_copy = get_field('cta_copy') ?: 'Learn More';
$cta_link_arr = get_field('cta_link') ?: [];


?>

<div class="venue-module-wrapper" >
    <div class="venue-module-content-wrapper">
        <div class="venue-copy-block">
            <div class="venue-title"><?php echo esc_html($venue_title) ?></div>
            <div class="venue-location-wrapper"><?php echo esc_html($venue_address) ?></div>
            <div class="venue-brief-wrapper"><?php echo esc_html($venue_brief) ?></div>
        </div>
        <div class="venue-cta-wrapper">
            <a class="venue-cta" href="<?php echo esc_url() ?>"><?php echo esc_html($cta_copy) ?></a>
        </div>
    </div>
</div>
