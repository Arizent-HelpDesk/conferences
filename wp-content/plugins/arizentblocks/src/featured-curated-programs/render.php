<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$programs = get_field('programs') ?: [];

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';



?>

<div class="featured-programs-module-wrapper" style="--module-background-color:<?php echo esc_attr($background_color) ?>; --module-text-color:<?php echo esc_attr($text_color) ?>; --module-accent-color:<?php echo esc_attr($accent_color) ?>">
    <div class="featured-programs-content-wrapper">
        <div class="featured-programs-title">TITLE</div>
        <div class="featured-programs-items-wrapper">
            <?php 
                // loop through repeater items
                foreach ($programs as $index => $program) :
                    $program_image = !empty($program['program_image']) ? esc_url($program['program_image']) : '';
                    $program_name = $program['program_name'] ?: '';
                    $program_benefits = wp_kses_post($program['program_benefits']) ?: '';
                    $program_link = $program['program_link'] ?: '';
            ?>
                <div class="featured-program-item">
                    <img class="featured-program-item-image" src="<?php echo esc_url($program_image) ?>"></img>
                    <div class="featured-program-item-content-wrapper">
                        <div class="featured-program-item-title"><?php echo esc_html($program_name) ?></div>
                        <div class="featured-program-item-benefits-wrapper">
                            <div class="featured-program-item-benefits-lead">Program benefits</div>
                            <div class="featured-program-item-benefits"><?php echo esc_html($program_benefits) ?></div>
                        </div>
                        <div class="featured-program-item-cta-wrapper">
                            <a href="<?php echo esc_url($program_link) ?>">Learn more</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
