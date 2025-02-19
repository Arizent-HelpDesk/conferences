<?php
// Fetch ACF fields
$attendee_count = get_field('attendee_count') ?: 0;
$decision_makers_percentage = get_field('decision_makers_percentage') ?: 0;
$anticipated_speaker_count = get_field('anticipated_speakers_count') ?: 0;
$attending_companies = get_field('attending_companies') ?: 0;

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';
?>

<section class="stats-module-wrapper" style="--module-background-color:<?php echo esc_attr($background_color) ?>; --module-text-color: <?php echo esc_attr($text_color) ?>; --module-accent-color: <?php echo esc_attr($accent_color) ?>;">
    <div class="stats-module-content-wrapper">
        <!-- <div class="stats-module-header">
            <div class="stats-module-title">Stats at-a-glance</div>
        </div> -->
        <div class="stats-module-body-wrapper">
            <div class="stats-module-data-item">
                <div class="stats-module-data-item-num" data-target="<?php echo esc_attr($attendee_count); ?>" data-suffix="+">
                    <span class="number">0</span><span class="suffix">+</span>
                </div>
                <div class="stats-module-data-item-title">Attendees</div>
            </div>
            <div class="stats-module-data-item">
                <div class="stats-module-data-item-num" data-target="<?php echo esc_attr($decision_makers_percentage); ?>" data-suffix="%">
                    <span class="number">0</span><span class="suffix">%</span>
                </div>
                <div class="stats-module-data-item-title">Decision Makers</div>
            </div>
            <div class="stats-module-data-item">
                <div class="stats-module-data-item-num" data-target="<?php echo esc_attr($anticipated_speaker_count); ?>" data-suffix="+">
                    <span class="number">0</span><span class="suffix">+</span>
                </div>
                <div class="stats-module-data-item-title">Anticipated Speakers</div>
            </div>
            <div class="stats-module-data-item">
                <div class="stats-module-data-item-num" data-target="<?php echo esc_attr($attending_companies); ?>" data-suffix="+">
                    <span class="number">0</span><span class="suffix">+</span>
                </div>
                <div class="stats-module-data-item-title">Companies</div>
            </div>
        </div>
    </div>
</section>