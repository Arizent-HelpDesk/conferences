<?php
// Fetch ACF fields
$attendee_count = get_field('attendee_count') ?: 0;
$decision_makers_percentage = get_field('decision_makers_percentage') ?: 0;
$anticipated_speaker_count = get_field('anticipated_speakers_count') ?: 0;
$attending_companies = get_field('attending_companies') ?: 0;
?>

<div class="stats-module-wrapper">
    <div class="stats-module-content-wrapper">
        <div class="stats-module-header">
            <div class="stats-module-title">Stats at-a-glance</div>
        </div>
        <div class="stats-module-body-wrapper">
            <div class="stats-module-data-item">
                <div class="stats-module-data-item-num"  data-attendee-number="<?php echo esc_attr($attendee_count); ?>">0<span>+</span></div>
                <div class="stats-module-data-item-title">Attendees</div>
            </div>
            <div class="stats-module-data-item">
                <div class="stats-module-data-item-num"  data-decision-number="<?php echo esc_attr($decision_makers_percentage); ?>">0%</div>
                <div class="stats-module-data-item-title">Decision Makers</div>
            </div>
            <div class="stats-module-data-item">
                <div class="stats-module-data-item-num" data-speaker-number="<?php echo esc_attr($anticipated_speaker_count); ?>">0+</div>
                <div class="stats-module-data-item-title">Anticipated Speakers</div>
            </div>
            <div class="stats-module-data-item">
                <div class="stats-module-data-item-num" data-company-number="<?php echo esc_attr($attending_companies); ?>">0+</div>
                <div class="stats-module-data-item-title">Companies</div>
            </div>
        </div>
    </div>
</div>