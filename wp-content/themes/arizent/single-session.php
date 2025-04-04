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
                    'sponsorPermalink' => get_permalink($sponsor_post->ID) ?: '',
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
                <?php if ($track_name) : ?>
                <div class="track-chip-wrapper">
                    <div class="track-chip" style="background-color: <?php echo esc_attr($track_color); ?>; color: <?php echo esc_attr($track_secondary_color); ?>;">
                        <?php echo esc_html($track_name); ?>
                    </div>
                </div>
                <?php endif; ?>
                <h1 class="single-session-title"><?php echo esc_html($session_title); ?></h1>
                <div class="single-session-time-wrapper">
                    <div class="date-flex-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M14.5 18C13.8 18 13.2083 17.7583 12.725 17.275C12.2417 16.7917 12 16.2 12 15.5C12 14.8 12.2417 14.2083 12.725 13.725C13.2083 13.2417 13.8 13 14.5 13C15.2 13 15.7917 13.2417 16.275 13.725C16.7583 14.2083 17 14.8 17 15.5C17 16.2 16.7583 16.7917 16.275 17.275C15.7917 17.7583 15.2 18 14.5 18ZM5 22C4.45 22 3.97917 21.8042 3.5875 21.4125C3.19583 21.0208 3 20.55 3 20V6C3 5.45 3.19583 4.97917 3.5875 4.5875C3.97917 4.19583 4.45 4 5 4H6V2H8V4H16V2H18V4H19C19.55 4 20.0208 4.19583 20.4125 4.5875C20.8042 4.97917 21 5.45 21 6V20C21 20.55 20.8042 21.0208 20.4125 21.4125C20.0208 21.8042 19.55 22 19 22H5ZM5 20H19V10H5V20ZM5 8H19V6H5V8Z" fill="black"></path>
                        </svg>
                        <div class="single-session-date"><?php echo esc_html(date('l, F j, Y', strtotime($session_date))); ?></div>
                    </div>
                    <div class="single-session-time"><?php echo esc_html($start_time); ?> - <?php echo esc_html($end_time); ?></div>
                </div>
                <!-- Session Meta -->
                <div class="single-session-meta-wrapper">
                    <p><?php echo esc_html($location); ?></p>
                    <?php if ($virtual_link) : ?>
                        <p><a href="<?php echo esc_url($virtual_link); ?>" target="_blank">Join Here</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Session Description -->
        <?php if ( !empty(get_the_content()) ) : ?>
            <div class="single-session-description">
                <?php echo wp_kses_post(get_the_content()); ?>
            </div>
        <?php endif; ?>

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
                    $primary_role_name = !empty(get_field('primary_speaker_role', $speaker_id)) ? get_term(get_field('primary_speaker_role', $speaker_id))->name : null;
                    $speaker_image = get_field('speaker_image', $speaker_id) ?: '';
                    $speaker_background_texture = get_field('speaker_background_texture', 'option');
                    $highlight_speaker_background_texture = get_field('highlight_speaker_background_texture', 'option');
                    $background_texture = ($primary_role_name === 'Keynote') ? $highlight_speaker_background_texture : $speaker_background_texture;
                ?>
                    <div class="speaker-item">
                        <a href="<?php echo get_permalink($speaker_id); ?>">
                            <img src="<?php echo esc_url($speaker_image); ?>" alt="<?php echo esc_attr($speaker_name); ?>" style="background-image: url('<?php echo esc_url($background_texture); ?>');">
                            <div class="speaker-info">
                                <div class="speaker-name"><?php echo esc_html($speaker_name); ?></div>
                                <div class="speaker-job"><?php echo esc_html($job_title); ?></div>
                                <div class="speaker-company"><?php echo esc_html($company); ?></div>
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
                <?php foreach ($sponsor_data as $sponsor) : 
                    $sponsorLink = !empty($sponsor['sponsorPermalink']) ? $sponsor['sponsorPermalink'] : $sponsor['url'];
                    ?>
                    <a href="<?php echo esc_url($sponsorLink); ?>" target="_blank">
                        <img src="<?php echo esc_url($sponsor['logo']); ?>" alt="<?php echo esc_attr($sponsor['name']); ?>">
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>
