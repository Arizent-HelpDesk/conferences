<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$block_subtitle = get_field('block_subtitle') ?: '';
$reg_sponsor_copy = get_field('reg_sponsor_copy') ?: '';
$reg_sponsor_logo = get_field('reg_sponsor_logo') ?: '';
$tickets = get_field('tickets') ?: [];
$anchor_link_copy = get_field('anchor_link_copy') ?: '';
$anchor_link = get_acf_link(get_field('anchor_link'));

$background_color_1 = get_field('linear_background_color_1') ?: '#FFFFFF';
$background_color_2 = get_field('linear_background_color_2') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';
$bug_color = get_field('bug_color') ?: '#D9D9D9';
$bug_text_color = get_field('bug_text_color') ?: '#121212';
?>

<section class="register-module-wrapper" style="--module-background-color-1: <?php echo esc_attr($background_color_1) ?>; --module-background-color-2: <?php echo esc_attr($background_color_2) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>; --module-bug-color: <?php echo esc_attr($bug_color) ?>; --module-bug-text-color: <?php echo esc_attr($bug_text_color); ?>">
    <div class="register-content-wrapper">
        <div class="register-header-content-wrapper">
            <h1 class="register-header-content-title"><?php echo esc_html($block_title) ?></h1>
            <h3 class="register-header-content-subtitle"><?php echo esc_html($block_subtitle) ?></h3>
            <?php if ($anchor_link): ?>
            <a class="register-header-content-anchor-included" href="<?php echo esc_url($anchor_link['url']); ?>"><?php echo esc_html($anchor_link_copy); ?></a>
            <?php endif; ?>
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
                    $cta_link = get_acf_link($ticket['checkout_url']);
                ?>
                <div class="register-box-item<?php echo !empty($ticket_savings) ? ' w-bug' : ''; ?>">
                    <?php if (!empty($ticket_savings)) : ?>
                    <div class="register-box-item-bug">SAVE <?php echo esc_html($ticket_savings) ?></div>
                    <?php endif; ?>
                    <div class="register-box-item-industry"><?php echo esc_html($ticket_industry) ?></div>
                    <div class="register-box-item-price-wrapper">
                        <div class="register-box-item-price"><?php echo esc_html($ticket_price) ?></div>
                        <div class="register-box-item-rack"><?php echo esc_html($ticket_rack) ?></div>
                    </div>
                    <?php if ($cta_link): ?>
                    <div class="register-box-item-cta-wrapper">
                        <a href="<?php echo $cta_link['url']; ?>" target="<?php echo $cta_link['target']; ?>">Register now</a>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
