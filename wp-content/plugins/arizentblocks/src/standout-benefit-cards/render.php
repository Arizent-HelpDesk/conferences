<?php
// Fetch ACF fields
$block_title    = get_field('block_title') ?: '';
$benefit_cards  = get_field('benefit_cards') ?: [];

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

<?php if (!empty($benefit_cards)) : ?>
<section class="standout-benefit-cards-wrapper">
    <?php if ($block_title) : ?>
        <h1 class="benefit-cards-title"><?php echo esc_html($block_title); ?></h1>
    <?php endif; ?>

    <div class="standout-benefit-cards">
        <?php foreach ($benefit_cards as $card) :
            $logo               = $card['logo'] ?? '';
            $image              = $card['image'] ?? '';
            $card_description   = $card['card_description'] ?? '';
            $date               = $card['date'] ?? '';
            $location           = $card['location'] ?? '';
            $city_state         = $card['city_st'] ?? ''; // fixed typo
            $benefit_list_title = $card['benefit_list_title'] ?? '';
            $checklist_items    = $card['checklist_items'] ?? [];
            $cta_text           = $card['cta_copy'] ?? '';
            $cta_link           = $card['cta_link'] ?? '';
        ?>
        
        <div class="benefit-card">
            <?php if ($cta_link) : ?>
                <a class="benefit-card-link-overlay" href="<?php echo esc_url($cta_link['url']); ?>" target="<?php echo esc_attr($cta_link['target']); ?>"></a>
            <?php endif; ?>
            <?php if ($logo) : ?>
                <div class="benefit-card-logo">
                    <img src="<?php echo esc_url($logo); ?>" alt="" />
                </div>
            <?php endif; ?>

            <?php if ($image) : ?>
                <div class="benefit-card-image">
                    <img src="<?php echo esc_url($image); ?>" alt="" />
                </div>
            <?php endif; ?>

            <div class="benefit-content-wrapper">
                <?php if ($card_description) : ?>
                    <div class="card-description"><?php echo wp_kses_post($card_description); ?></div>
                <?php endif; ?>

                <?php if ($date || $location || $city_state) : ?>
                    <div class="card-event-details">
                        <?php if ($date) : ?><div class="date"><?php echo esc_html($date); ?></div><?php endif; ?>
                        <?php if ($location || $city_state) : ?>
                            <div class="location"><?php echo esc_html($location); ?><?php if ($location && $city_state) echo '  |  '; ?><?php echo esc_html($city_state); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($benefit_list_title || !empty($checklist_items)) : ?>
                    <div class="card-benefit-checklist-wrapper">
                        <?php if ($benefit_list_title) : ?>
                            <div class="card-benefit-title-dropdown-wrapper">
                                <div class="card-benefit-title"><?php echo esc_html($benefit_list_title); ?></div>
                                <svg class="card-benefit-arrow" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="12px" viewBox="0 0 12 8" version="1.1">
                                    <title>down_arrow copy 7</title>
                                    <g id="benefit_arrow" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <g id="01d_AB_Mobiile-320px_4-up_montly_v8" transform="translate(-147, -550)" fill="#121212" fill-rule="nonzero" stroke="#121212">
                                            <g id="Premium-options" transform="translate(1, 280)">
                                                <g id="annual_premium_purchase_box" transform="translate(20, 66)">
                                                    <g id="Group-8" transform="translate(16, 198)">
                                                        <path d="M117.268851,10.0879083 L113.374441,5.94415438 C113.168362,5.72488062 113.171987,5.37314256 113.382538,5.15852546 C113.593088,4.94390835 113.930834,4.94768332 114.136913,5.16695708 L118.777778,10.1049585 L114.128727,14.841566 C113.918128,15.0561315 113.580383,15.0522737 113.374354,14.8329494 C113.168324,14.6136252 113.172028,14.261888 113.382627,14.0473225 L117.268851,10.0879083 Z" id="down_arrow-copy-7" transform="translate(116, 10) rotate(90) translate(-116, -10)"/>
                                                    </g>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($checklist_items)) : ?>
                            <div class="card-benefits-wrapper">
                                <?php foreach ($checklist_items as $item) :
                                    $checklist_item_copy = $item['checklist_item'] ?? '';
                                    if (!$checklist_item_copy) continue;
                                ?>
                                <div class="card-benefit">
                                    <!-- Replace with an actual check icon or SVG -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="16" viewBox="0 0 21 16" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M18.4873 1L7.05077 12.0663L2.51269 7.685L1 9.148L7.03615 15L20 2.463L18.4873 1Z" fill="black" stroke="black" stroke-width="0.5"/>
                                    </svg>
                                    <div><?php echo esc_html($checklist_item_copy); ?></div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($cta_text && $cta_link) : ?>
                    <div class="benefit-card-cta-wrapper">
                        <a class="<?php echo esc_attr($btn_class); ?>" 
                        href="<?php echo esc_url($cta_link['url']); ?>" 
                        target="<?php echo $cta_link['target']; ?>" 
                        <?php if (!empty($btn_inline_styles)): ?>
                            style="<?php echo esc_attr($btn_inline_styles); ?>"
                        <?php endif; ?>>
                            <?php echo esc_html($cta_text); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
