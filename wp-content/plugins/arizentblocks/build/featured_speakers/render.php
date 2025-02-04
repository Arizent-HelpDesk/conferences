<?php
// Get block settings
$population_method = get_field('population_method') ?: 'featured'; // Default to 'all'
$manual_speakers = get_field('manual_speakers') ?: [];
$speaker_role = get_field('speaker_role') ?: 'any'; // Block-specific speaker role
$title = get_field('title') ?: 'Speakers';

// Initialize query arguments
$args = array(
    'post_type'      => 'speaker',
    'posts_per_page' => -1, // No limit
);

if ($population_method === 'manual') {
    if (!empty($manual_speakers)) {
        $args['post__in'] = wp_list_pluck($manual_speakers, 'ID');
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
}

// Add taxonomy filter if a specific role is selected
if ($speaker_role !== 'any') {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'speaker_role',
            'field'    => 'slug',
            'terms'    => $speaker_role,
        ),
    );
}

// Query speakers
$query = new WP_Query($args);
?>

<section class="arizent-speaker-module-wrapper">
    <div class="speaker-container">
        <?php if ($query->have_posts()) : ?>
            <div class="arizent-speaker-module-title-wrapper">
				<div class="arizent-speaker-module-title"><?php echo esc_html($title); ?></div>
            </div>
            <div class="speaker-list">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <?php
                    $speaker_id = get_the_ID();
                    $name = get_the_title();
                    $company = get_field('company', $speaker_id) ?: '';
                    $job_title = get_field('job_title', $speaker_id) ?: '';
                    $speaker_image = get_field('speaker_image', $speaker_id) ?: '';
                    $roles = get_the_terms($speaker_id, 'speaker_role');
                    $role_names = $roles && !is_wp_error($roles) ? wp_list_pluck($roles, 'name') : [];
                    ?>
                    <div class="speaker-item" 
                        data-name="<?php echo esc_attr(strtolower($name)); ?>" 
                        data-company="<?php echo esc_attr(strtolower($company)); ?>"
                        data-job-title="<?php echo esc_attr(strtolower($job_title)); ?>">
                        <div class="speaker-image">
                            <?php if ($speaker_image) : ?>
                                <img src="<?php echo esc_url($speaker_image); ?>" alt="<?php echo esc_attr($name); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="speaker-details">
                            <h3 class="speaker-name"><?php echo esc_html($name); ?></h3>
                            <?php if ($job_title) : ?>
                                <p class="speaker-job-title"><?php echo esc_html($job_title); ?></p>
                            <?php endif; ?>
                            <?php if ($company) : ?>
                                <p class="speaker-company"><?php echo esc_html($company); ?></p>
                            <?php endif; ?>
                            <!--
                            <?php if (!empty($role_names)) : ?>
                                <p class="speaker-roles">Roles: <?php echo esc_html(implode(', ', $role_names)); ?></p>
                            <?php endif; ?>
                            -->
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p><?php esc_html_e('No speakers found.', 'arizentblocks'); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php wp_reset_postdata(); ?>
