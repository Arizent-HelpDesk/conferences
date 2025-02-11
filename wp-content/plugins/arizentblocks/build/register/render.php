<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$block_subtitle = get_field('block_subtitle') ?: '';
$reg_sponsor_copy = get_field('reg_sponsor_copy') ?: '';
$reg_sponsor_logo = get_field('reg_sponsor_logo') ?: '';
$tickets = get_field('tickets') ?: [];

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';

?>

<div class="register-module-wrapper" style="--module-background-color: <?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>;">
    <div class="register-content-wrapper">
        <div class="register-header-content-wrapper">
            <div class="register-header-content-title"><?php echo esc_html($block_title) ?></div>
            <div class="register-header-content-subtitle"><?php echo esc_html($block_subtitle) ?></div>
            <a class="register-header-content-anchor-included">See what's included</a>
            <?php if (!empty($reg_sponsor_logo)) : ?>
            <div class="register-header-content-sponsorship-wrapper">
                <div class="register-header-content-sponsorship-lead"><?php echo esc_html($reg_sponsor_copy) ?></div>
                <div class="register-header-content-sponsorship-logo-wrapper">
                    <img src="<?php echo esc_url($reg_sponsor_logo) ?>" >
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="register-boxes-wrapper">
            <?php foreach ($tickets as $index => $ticket) : 
                    $ticket_savings = $ticket['savings'] ?: '';
                    $ticket_industry = $ticket['targeted_industry'] ?: '';
                    $ticket_price = $ticket['ticket_price'] ?: 'TBA';
                    $ticket_rack = $ticket['rack_rate'] ?: '';
                    $ticket_checkout_url = $ticket['checkout_url'] ?: '';

                ?>
                <div class="register-box-item<?php if(!empty($ticket_savings)) ?: ' ' . echo esc_html('w-bug') ?>">
                    <?php if (!empty($ticket_savings)) : ?>
                    <div class="register-box-item-bug">SAVE <?php echo esc_html($ticket_savings) ?></div>
                    <?php endif; ?>
                    <div class="register-box-item-industry"><?php echo esc_html($ticket_industry) ?></div>
                    <div class="register-box-item-price-wrapper">
                        <div class="register-box-item-price"><?php echo esc_html($ticket_price) ?></div>
                        <div class="register-box-item-rack"><?php echo esc_html($ticket_rack) ?></div>
                    </div>
                    <div class="register-box-item-cta-wrapper">
                        <a href="<?php echo esc_url($ticket_checkout_url) ?>">Register now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
