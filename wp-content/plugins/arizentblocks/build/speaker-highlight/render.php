<?php
$block_title = get_field('block_title') ?: '';
$population_method = get_field('population_method') ?: 'manual';


$speaker_name = get_field('speaker_name');
$speaker_job_title = get_field('speaker_job_title');
$speaker_company_name = get_field('speaker_company_name');
$speaker_description = get_field('speaker_description');
$speaker_headshot = get_field('speaker_headshot');
$cta_text = get_field('cta_text');
$cta_link = get_field('cta_link');

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';
?>

<div class="speaker-highlight-module-wrapper" style="--module-background-color:<?php echo esc_attr($$background_color) ?>;--module-text-color:<?php echo esc_attr($text_color) ?>;--module-accent-color:<?php echo esc_attr($accent_color) ?>;">
    <div class="speaker-highlight-module-content-wrapper">
        <div class="speaker-highlight-module-title">TITLE</div>
        <div class="speaker-highlight-speaker-content-wrapper">
            <div class="speaker-highlight-content-personal-info-wrapper">
                <div class="speaker-highlight-name">NAME</div>
                <div class="speaker-highlight-job">JOB</div>
                <div class="speaker-highlight-company">COMPANY</div>
                <div class="speaker-highlight-description">DESCRIPTION</div>
                <div class="speaker-highlight-cta-wrapper">
                    <a class="speaker-highlight-cta">CTA TEXT</a>
                </div>
            </div>
            <div class="speaker-highlight-image-wrapper">
                <img src="">
            </div>
        </div>
    </div>
</div>
