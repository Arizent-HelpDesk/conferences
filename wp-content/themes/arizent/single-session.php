<?php 
get_header(); 

// Get session details
$session_id     = get_the_ID();
$session_title  = get_the_title();
$session_date   = get_field('session_date', $session_id) ?: 'Unknown Date';
$start_time     = get_field('start_time', $session_id) ?: '';
$end_time       = get_field('end_time', $session_id) ?: '';
$location       = get_field('location', $session_id) ?: '';
$virtual_link   = get_field('virtual_session_link', $session_id) ?: '';
$session_type   = get_field('session_type', $session_id);
$is_featured    = get_field('featured_session', $session_id);

// Track Information
$track = get_field('track_name', $session_id);
$track_name = $track ? $track->name : '';
$track_color = $track ? get_field('track_color', 'session-track_' . $track->term_id) : '';
$track_secondary_color = $track ? get_field('secondary_track_color', 'session-track_' . $track->term_id) : '';

// Speakers associated with the session
$speakers = get_field('speakers', $session_id);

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
?>

<!-- Session Page Wrapper -->
<div class="single-session-page-wrapper">
    <div class="single-session-content">

        <!-- Session Header -->
        <div class="single-session-header">
            <div class="single-session-info">
                <h1 class="single-session-title"><?php echo esc_html($session_title); ?></h1>
                
                <!-- Session Meta -->
                <div class="single-session-meta">
                    <p><strong>Date:</strong> <?php echo esc_html(date('l, F j, Y', strtotime($session_date))); ?></p>
                    <p><strong>Time:</strong> <?php echo esc_html($start_time); ?> - <?php echo esc_html($end_time); ?></p>
                    <p><strong>Location:</strong> <?php echo esc_html($location); ?></p>
                    <?php if ($virtual_link) : ?>
                        <p><strong>Virtual Session:</strong> <a href="<?php echo esc_url($virtual_link); ?>" target="_blank">Join Here</a></p>
                    <?php endif; ?>
                    <?php if ($track_name) : ?>
                        <p><strong>Track:</strong> 
                            <span class="track-chip" style="background-color: <?php echo esc_attr($track_color); ?>; color: <?php echo esc_attr($track_secondary_color); ?>;">
                                <?php echo esc_html($track_name); ?>
                            </span>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Session Description -->
        <div class="single-session-description"><?php echo wp_kses_post(get_the_content()); ?></div>

        <!-- Speakers Section -->
        <?php if (!empty($speakers)) : ?>
        <div class="session-speakers">
            <h3>Speakers</h3>
            <div class="speaker-list">
                <?php foreach ($speakers as $speaker) : 
                    $speaker_id = $speaker->ID;
                    $speaker_name = get_the_title($speaker_id);
                    $job_title = get_field('job_title', $speaker_id);
                    $company = get_field('company', $speaker_id);
                    $speaker_image = get_field('speaker_image', $speaker_id) ?: 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/speaker-background-600x600-1.png';
                ?>
                    <div class="speaker-item">
                        <a href="<?php echo get_permalink($speaker_id); ?>">
                            <img src="<?php echo esc_url($speaker_image); ?>" alt="<?php echo esc_attr($speaker_name); ?>">
                            <div class="speaker-info">
                                <p class="speaker-name"><?php echo esc_html($speaker_name); ?></p>
                                <p class="speaker-job"><?php echo esc_html($job_title); ?></p>
                                <p class="speaker-company"><?php echo esc_html($company); ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Sponsors Section -->
        <?php if (!empty($sponsor_data)) : ?>
        <div class="session-sponsors">
            <h3><?php echo esc_html($sponsor_lead_copy); ?></h3>
            <div class="sponsor-list">
                <?php foreach ($sponsor_data as $sponsor) : ?>
                    <a href="<?php echo esc_url($sponsor['url']); ?>" target="_blank">
                        <img src="<?php echo esc_url($sponsor['logo']); ?>" alt="<?php echo esc_attr($sponsor['name']); ?>">
                        <span><?php echo esc_html($sponsor['name']); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>
