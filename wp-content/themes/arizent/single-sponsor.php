<?php 
get_header(); 

// Get sponsor details
$sponsor_id   = get_the_ID();
$sponsor_name = get_the_title();
$sponsor_logo = get_field('logo', $sponsor_id) ?: 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/default-sponsor-logo.png';
$sponsor_url  = get_field('company_url', $sponsor_id) ?: '#';
$sponsor_desc = get_the_content();
$sponsor_lead_copy = get_field('sponsor_lead_copy', $sponsor_id) ?: 'Proudly Sponsored by';

// Query Sessions Sponsored by this Sponsor
$sessions_query = new WP_Query([
    'post_type'      => 'session',
    'posts_per_page' => -1,
    'post_status'    => 'publish', 
    'meta_query'     => [
        [
            'key'     => 'sponsor_post',
            'value'   => '"' . $sponsor_id . '"',  
            'compare' => 'LIKE',
        ],
    ],
    'meta_key'       => 'session_date',
    'orderby'        => ['meta_value' => 'ASC', 'meta_value_time' => 'ASC'],
    'order'          => 'ASC'
]);

?>

<!-- Sponsor Page Wrapper -->
<div class="single-sponsor-page-wrapper">
    <div class="single-sponsor-content">

        <!-- Sponsor Header -->
        <div class="single-sponsor-header">
            <div class="single-sponsor-header-content">
                <img class="single-sponsor-logo" src="<?php echo esc_url($sponsor_logo); ?>" alt="<?php echo esc_attr($sponsor_name); ?>">
                <div class="single-sponsor-info">
                    <h1 class="single-sponsor-name"><?php echo esc_html($sponsor_name); ?></h1>
                    <?php if ($sponsor_url !== '#') : ?>
                        <p class="sponsor-website"><a href="<?php echo esc_url($sponsor_url); ?>" target="_blank">Visit Website</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sponsor Description -->
        <div class="single-sponsor-description"><?php echo wp_kses_post($sponsor_desc); ?></div>

        <!-- Sponsored Sessions -->
        <?php if ($sessions_query->have_posts()) : ?>
        <div class="sponsor-sessions">
            <h3>Sessions Sponsored by <?php echo esc_html($sponsor_name); ?></h3>
            <div class="sponsored-session-list">
                <?php while ($sessions_query->have_posts()) : $sessions_query->the_post(); ?>
                    <div class="sponsored-session-item">
                        <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                        <p><?php echo esc_html(get_field('session_date', get_the_ID())); ?> | <?php echo esc_html(get_field('start_time', get_the_ID())); ?> - <?php echo esc_html(get_field('end_time', get_the_ID())); ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php 
        wp_reset_postdata();
        endif; 
        ?>

    </div>
</div>

<?php get_footer(); ?>
