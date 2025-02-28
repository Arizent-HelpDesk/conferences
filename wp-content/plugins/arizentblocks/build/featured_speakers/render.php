<?php
// Get block settings
$population_method = get_field('population_method') ?: 'manual'; // Default to 'all'
$manual_speakers = get_field('manual_speakers') ?: [];
$title = get_field('block_title') ?: 'Speakers';
$cta_copy = get_field('cta_copy') ?: '';
$cta_link = get_acf_link(get_field('cta_link'));

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';
$accent_color = get_field('accent_color') ?: '#121212';
// Initialize query arguments
$args = array(
    'post_type'      => 'speaker',
    'posts_per_page' => -1, // No limit
);

if ($population_method === 'manual') {
    if (!empty($manual_speakers)) {
        $speaker_ids = wp_list_pluck($manual_speakers, 'ID'); // Extract speaker IDs
        $args['post__in'] = $speaker_ids;
        $args['orderby'] = 'post__in'; // Maintain manual order
    } else {
        // If no manual speakers selected, set query to null
        $args = null;
    }
} elseif ($population_method === 'featured') {
    $args['meta_query'] = array(
        array(
            'key'     => 'featured_speaker',
            'value'   => 'Featured',
            'compare' => 'LIKE',
        ),
    );
} elseif ($population_method === 'random') {
    $args['orderby'] = 'rand'; // Random order for random population method
}

// Query speakers if args are valid
$query = $args ? new WP_Query($args) : null;
?>

<section class="arizent-speaker-module-wrapper" style="--module-background-color:<?php echo esc_attr($background_color) ?>; --module-text-color:<?php echo esc_attr($text_color) ?>; --module-accent-color:<?php echo esc_attr($accent_color) ?>;">
    <div class="speaker-container">
        <?php if ($query->have_posts()) : ?>
            <div class="arizent-speaker-module-title-wrapper">
				<h1 class="arizent-speaker-module-title"><?php echo esc_html($title); ?></h1>
            </div>
            <div class="speaker-list">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <?php
                    $speaker_id = get_the_ID();
                    $acf_fields = get_fields($speaker_id);
                    $name = get_the_title();
                    $company = get_field('company', $speaker_id) ?: '';
                    $job_title = get_field('job_title', $speaker_id) ?: '';
                    /* $speaker_image = get_field('speaker_image', $speaker_id) ?: ''; */
                    $primary_role_name = !empty($acf_fields['primary_speaker_role']) ? get_term($acf_fields['primary_speaker_role'])->name : null;
                    $speaker_image = !empty($acf_fields['speaker_image']) 
                        ? esc_url($acf_fields['speaker_image']) 
                        : ($primary_role_name === 'Keynote' 
                            ? 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/speaker-background-600x600-2.png' 
                            : 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/speaker-background-600x600-1.png'
                        );
                    ?>
                    <div class="speaker-item" 
                        data-name="<?php echo esc_attr(strtolower($name)); ?>" 
                        data-company="<?php echo esc_attr(strtolower($company)); ?>"
                        data-job-title="<?php echo esc_attr(strtolower($job_title)); ?>">
                        <div class="speaker-image <?php echo ($primary_role_name === 'Keynote') ? 'keynote-speaker' : ''; ?>">
                            <?php if ($speaker_image) : ?>
                                <img src="<?php echo esc_url($speaker_image); ?>" alt="<?php echo esc_attr($name); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="speaker-details">
                            <h3 class="speaker-name"><?php echo esc_html($name); ?></h3>
                            <?php if ($job_title) : ?>
                                <div class="speaker-job-title"><?php echo esc_html($job_title); ?></div>
                            <?php endif; ?>
                            <?php if ($company) : ?>
                                <div class="speaker-company"><?php echo esc_html($company); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php if ($cta_link): ?>
            <div class="featured-speakers-footer">
                <a class="featured-speakers-cta" href="<?php echo $cta_link['url']; ?>" target="<?php echo $cta_link['target']; ?>"><?php echo esc_html($cta_copy); ?></a>
            </div>
            <?php endif; ?>
        <?php else : ?>
            <p><?php esc_html_e('No speakers found.', 'arizentblocks'); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php wp_reset_postdata(); ?>
