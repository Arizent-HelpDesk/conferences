<?php
// Fetch ACF fields
$block_title    = get_field('block_title') ?: '';
$benefit_cards  = get_field('benefit_cards') ?: [];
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
            $cta_text           = $card['cta_text'] ?? '';
            $cta_link           = $card['cta_link'] ?? '';
        ?>
        <div class="benefit-card">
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
                            <div class="card-benefit-title"><?php echo esc_html($benefit_list_title); ?></div>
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
                        <a href="<?php echo esc_url($cta_link['url']); ?>" target="<?php echo $cta_link['target']; ?>" ><?php echo esc_html($cta_text); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
