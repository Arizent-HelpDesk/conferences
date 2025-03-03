<?php 
get_header(); 

// Retrieve primary speaker role safely
$primary_speaker_role_id = get_field('primary_speaker_role');
$primary_role = (!empty($primary_speaker_role_id) && is_object(get_term($primary_speaker_role_id))) 
    ? get_term($primary_speaker_role_id)->name 
    : null;

// Assign the correct speaker image
$speaker_image = get_field('speaker_image') ?: (
    $primary_role === 'Keynote' 
        ? 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/speaker-background-600x600-2.png' 
        : 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/speaker-background-600x600-1.png'
);

// Assign other speaker details to variables
$speaker_name = get_the_title();
$job_title = get_field('job_title');
$company = get_field('company');
$speaker_description = get_the_content();

// Query Featured Sessions
$sessions = new WP_Query([
    'post_type'      => 'session',
    'posts_per_page' => -1,
    'post_status'    => 'publish', 
    'meta_query'     => [
        [
            'key'     => 'session_speakers',  
            'value'   => '"' . get_the_ID() . '"',  
            'compare' => 'LIKE',
        ],
    ],
]);
?>

<!-- Speaker Page Wrapper -->
<div class="single-speaker-page-wrapper">
    <div class="single-speaker-content">

        <!-- Speaker Header -->
        <div class="single-speaker-header">
            <div class="single-speaker-header-content">
                <?php if (!empty($speaker_image)) : ?>
                    <img class="single-speaker-image <?php echo ($primary_role === 'Keynote') ? 'keynote-speaker' : ''; ?>" src="<?php echo esc_url($speaker_image); ?>" alt="<?php echo esc_attr($speaker_name); ?>">
                <?php endif; ?>
                <div class="single-speaker-info">
                    <h1 class="single-speaker-name"><?php echo esc_html($speaker_name); ?></h1>
                    <?php if (!empty($job_title)) : ?>
                        <p class="single-speaker-job"><?php echo esc_html($job_title); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($company)) : ?>
                        <p class="single-speaker-company"><?php echo esc_html($company); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Speaker Description -->
        <?php if (!empty($speaker_description)) : ?>
            <div class="single-speaker-description">
                <?php echo wp_kses_post($speaker_description); ?>
            </div>
        <?php endif; ?>

        <!-- Featured Sessions -->
        <?php if ($sessions->have_posts()) : ?>
        <div class="single-speaker-sessions">
            <h2>Featured Sessions</h2>
            <div class="single-sessions-list">
                <?php while ($sessions->have_posts()) : $sessions->the_post(); ?>
                    <div class="single-session-item">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php the_excerpt(); ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php wp_reset_postdata(); ?>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
