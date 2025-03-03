<?php 
get_header(); 

// Get speaker details
$speaker_id = get_the_ID();
$primary_speaker_role_id = get_field('primary_speaker_role', $speaker_id);
$primary_role = (!empty($primary_speaker_role_id) && is_object(get_term($primary_speaker_role_id))) 
    ? get_term($primary_speaker_role_id)->name 
    : null;

$speaker_image = get_field('speaker_image', $speaker_id) ?: (
    $primary_role === 'Keynote' 
        ? 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/speaker-background-600x600-2.png' 
        : 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/speaker-background-600x600-1.png'
);

$speaker_name = get_the_title();
$job_title = get_field('job_title', $speaker_id);
$company = get_field('company', $speaker_id);
$speaker_description = get_the_content();

// Query Featured Sessions
$sessions_query = new WP_Query([
    'post_type'      => 'session',
    'posts_per_page' => -1,
    'post_status'    => 'publish', 
    'meta_query'     => [
        [
            'key'     => 'speakers',  
            'value'   => '"' . $speaker_id . '"',  
            'compare' => 'LIKE',
        ],
    ],
    'meta_key'       => 'session_date',
    'orderby'        => ['meta_value' => 'ASC', 'meta_value_time' => 'ASC'],
    'order'          => 'ASC'
]);

// Organize sessions by date
$sessions_by_date = [];

if ($sessions_query->have_posts()) {
    while ($sessions_query->have_posts()) {
        $sessions_query->the_post();

        // Get session fields
        $session_id     = get_the_ID();
        $session_date   = get_field('session_date', $session_id) ?: 'Unknown Date';
        $start_time     = get_field('start_time', $session_id) ?: '';
        $end_time       = get_field('end_time', $session_id) ?: '';
        $location       = get_field('location', $session_id) ?: '';
        $virtual_link   = get_field('virtual_session_link', $session_id) ?: '';
        $is_featured    = get_field('featured_session', $session_id);
        $session_type   = get_field('session_type', $session_id);
        
        // Track Data
        $track = get_field('track_name', $session_id);
        $track_name = $track ? $track->name : '';
        $track_color = $track ? get_field('track_color', 'session-track_' . $track->term_id) : '';
        $track_secondary_color = $track ? get_field('secondary_track_color', 'session-track_' . $track->term_id) : '';

        // Sponsorship Handling
        $is_sponsored = get_field('sponsored_session', $session_id);
        $sponsor_lead_copy = get_field('sponsor_lead_copy', $session_id) ?: 'Sponsored by';
        $sponsor_population_method = get_field('sponsor_population_method', $session_id);

        // Initialize sponsor array
        $sponsor_data = [];

        if ($is_sponsored) {
            if ($sponsor_population_method === 'post') {
                $sponsor_posts = get_field('sponsor_post', $session_id);
                if (!empty($sponsor_posts) && is_array($sponsor_posts)) {
                    foreach ($sponsor_posts as $sponsor_post) {
                        $sponsor_data[] = [
                            'name' => get_the_title($sponsor_post->ID),
                            'logo' => get_field('logo', $sponsor_post->ID) ?: '',
                            'url'  => get_field('company_url', $sponsor_post->ID) ?: '',
                        ];
                    }
                }
            } elseif ($sponsor_population_method === 'manual') {
                $sponsor_data[] = [
                    'name' => get_field('sponsor_name', $session_id) ?: '',
                    'logo' => get_field('sponsor_logo', $session_id) ?: '',
                    'url'  => get_field('sponsor_url', $session_id) ?: '',
                ];
            }
        }

        // Group sessions by date
        if (!isset($sessions_by_date[$session_date])) {
            $sessions_by_date[$session_date] = [];
        }

        $sessions_by_date[$session_date][] = [
            'id'          => $session_id,
            'title'       => get_the_title(),
            'start_time'  => $start_time,
            'end_time'    => $end_time,
            'location'    => $location,
            'virtual_link'=> $virtual_link,
            'is_featured' => $is_featured,
            'session_type'=> $session_type,
            'track'       => $track_name,
            'track_color' => $track_color,
            'sponsor_lead'=> $sponsor_lead_copy,
            'sponsors'    => $sponsor_data
        ];
    }
}

wp_reset_postdata();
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
        <?php if (!empty($sessions_by_date)) : ?>
        <div class="single-speaker-sessions">
            <h2>Featured Sessions</h2>

            <div class="single-sessions-list">
                <?php foreach ($sessions_by_date as $date => $sessions) : ?>
                    <h3><?php echo esc_html(date('l, F j, Y', strtotime($date))); ?></h3>

                    <?php foreach ($sessions as $session) : ?>
                        <div class="single-session-item">
                            <h4>
                                <a href="<?php echo get_permalink($session['id']); ?>">
                                    <?php echo esc_html($session['title']); ?>
                                </a>
                            </h4>
                            <p>
                                <?php echo esc_html($session['start_time'] . ' - ' . $session['end_time']); ?>
                                <?php if (!empty($session['location'])) : ?>
                                    | <?php echo esc_html($session['location']); ?>
                                <?php endif; ?>
                            </p>

                            <!-- Track Display -->
                            <?php if (!empty($session['track'])) : ?>
                                <span class="session-track" style="background-color: <?php echo esc_attr($session['track_color']); ?>;">
                                    <?php echo esc_html($session['track']); ?>
                                </span>
                            <?php endif; ?>

                            <!-- Sponsorship Display -->
                            <?php if (!empty($session['sponsors'])) : ?>
                                <div class="session-sponsors">
                                    <p><?php echo esc_html($session['sponsor_lead']); ?></p>
                                    <ul>
                                        <?php foreach ($session['sponsors'] as $sponsor) : ?>
                                            <li>
                                                <a href="<?php echo esc_url($sponsor['url']); ?>" target="_blank">
                                                    <img src="<?php echo esc_url($sponsor['logo']); ?>" alt="<?php echo esc_attr($sponsor['name']); ?>">
                                                    <span><?php echo esc_html($sponsor['name']); ?></span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
