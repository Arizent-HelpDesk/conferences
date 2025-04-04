<?php 
get_header(); 

// Get sponsor details
$sponsor_id   = get_the_ID();
$sponsor_name = get_the_title();
$sponsor_logo = get_field('logo', $sponsor_id) ?: 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/default-sponsor-logo.png';
$sponsor_url  = get_field('company_url', $sponsor_id) ?: '#';
$sponsor_desc = get_the_content();
$sponsor_lead_copy = get_field('sponsor_lead_copy', $sponsor_id) ?: 'Proudly Sponsored by';

// Added to hide the sponsor fields until business desision can be made
$show_sponsors = false;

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

// Organize sessions by date & time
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
        $session_type   = get_field('session_type', $session_id);
        $is_featured    = get_field('featured_session', $session_id);

        // Track Data
        $track = get_field('track_name', $session_id);
        $track_name = $track ? $track->name : '';
        $track_color = $track ? get_field('track_color', 'session-track_' . $track->term_id) : '';
        $track_secondary_color = $track ? get_field('secondary_track_color', 'session-track_' . $track->term_id) : '';

        // Sponsorship Handling
        $is_sponsored = get_field('sponsored_session', $session_id);
        $sponsor_lead_copy = get_field('sponsor_lead_copy', $session_id) ?: 'Sponsored by';
        $sponsor_population_method = get_field('sponsor_population_method', $session_id);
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

        // Group sessions by date & start time
        if (!isset($sessions_by_date[$session_date])) {
            $sessions_by_date[$session_date] = [];
        }
        if (!isset($sessions_by_date[$session_date][$start_time])) {
            $sessions_by_date[$session_date][$start_time] = [];
        }

        $sessions_by_date[$session_date][$start_time][] = [
            'id'          => $session_id,
            'title'       => get_the_title(),
            'description' => apply_filters('the_content', get_post_field('post_content', $session_id)),
            'end_time'    => $end_time,
            'location'    => $location,
            'virtual_link'=> $virtual_link,
            'is_featured' => $is_featured,
            'session_type'=> $session_type,
            'track'       => $track_name,
            'track_color' => $track_color,
            'track_secondary_color' => $track_secondary_color,
            'sponsors'    => $sponsor_data
        ];
    }
}

wp_reset_postdata();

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
        <?php if ( !empty($sponsor_desc) ) : ?>
            <div class="single-sponsor-description">
                <?php echo wp_kses_post($sponsor_desc); ?>
            </div>
        <?php endif; ?>

        <!-- Featured Sessions -->
        <?php if (!empty($sessions_by_date)) : ?>
        <div class="agenda-container">
            <h3><?php echo esc_html($sponsor_name); ?> Featured Sessions</h3>
            <div class="agenda-list">
                <?php foreach ($sessions_by_date as $date => $sessions_by_time) : ?>
                    <div class="agenda-day-group">
                        <div class="agenda-day-divider">
                            <span><?php echo date('l, F j, Y', strtotime($date)); ?></span>
                        </div>

                        <div class="agenda-session-day-group">
                            <?php foreach ($sessions_by_time as $time => $sessions) : ?>
                                <div class="agenda-time-bucket">
                                    <div class="agenda-time"><?php echo esc_html($time); ?></div>
                                    <div class="agenda-sessions">
                                        <?php foreach ($sessions as $session) : ?>
                                            <div class="agenda-session-item<?php echo $session['is_featured'] ? ' featured' : ''; ?>">
                                                <?php if (!empty($session['track'])) : ?>
                                                <div class="track-chip" style="background-color: <?php echo esc_attr($session['track_color']); ?>; color: <?php echo esc_attr($session['track_secondary_color']); ?>;">
                                                    <?php echo esc_html($session['track']); ?>
                                                </div>
                                                <?php endif; ?>

                                                <div class="agenda-session-title"><a href="<?php echo get_permalink($session['id']); ?>"><?php echo esc_html($session['title']); ?></a></div>
                                    
                                                <?php if (!empty($session['sponsors']) && $show_sponsors) : ?>
                                                    <p class="session-sponsor-text"><?php echo esc_html($sponsor_lead_copy); ?></p>
                                                    <div class="session-sponsors-wrapper">
                                                    <?php foreach ($session['sponsors'] as $sponsor) : ?>
                                                        <a href="<?php echo esc_url($sponsor['url']); ?>" target="_blank">
                                                            <img src="<?php echo esc_url($sponsor['logo']); ?>" alt="<?php echo esc_attr($sponsor['name']); ?>">
                                                        </a>
                                                    <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($session['description']): ?>
                                                    <div class="agenda-session-description"><?php echo wp_kses_post( $session['description'] ); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>
