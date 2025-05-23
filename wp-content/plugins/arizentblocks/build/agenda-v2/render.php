<?php
// Get the population method from ACF
$population_method = get_field( 'population_method' ) ?: 'manual';
$manual_sessions = get_field( 'manual_sessions' ) ?: [];
$agenda_year = get_field('agenda_year') ?: date('Y');

$speaker_background_texture = get_field('speaker_background_texture', 'option');
$highlight_speaker_background_texture = get_field('highlight_speaker_background_texture', 'option');

$registrationOpen = false;
// Initialize query
$query = null;

// Query logic based on population method
if ( $population_method === 'all' ) {
    $args = array(
        'post_type'      => 'session',
        'posts_per_page' => -1, // No limit
        'meta_query'     => array(
            'relation'      => 'AND',
            'date_clause'   => array(
                'key'     => 'session_date',
                'value'   => [$agenda_year . '-01-01', $agenda_year . '-12-31'],
                'compare' => 'BETWEEN',
                'type'    => 'DATE',
            ),
            'time_clause'   => array(
                'key'     => 'start_time',
                'compare' => 'EXISTS',
                'type'    => 'TIME',
            ),
            'exclusion_clause' => array(
                'relation' => 'OR', // Ensure both conditions are checked
                array(
                    'key'     => 'hide_from_dynamic_results',
                    'compare' => 'NOT EXISTS', // Include posts where the field is missing
                ),
                array(
                    'key'     => 'hide_from_dynamic_results',
                    'value'   => 0,
                    'compare' => '=', // Exclude posts where the value is '1'
                    'type'    => 'NUMERIC',
                ),
            ),
        ),
        'orderby'        => array(
            'date_clause' => 'ASC',
            'time_clause' => 'ASC',
        ),
    );
    $query = new WP_Query( $args );
} elseif ( $population_method === 'featured' ) {
    $args = array(
        'post_type'      => 'session',
        'posts_per_page' => -1, // No limit
        'meta_query'     => array(
            'relation'       => 'AND',
            'date_clause'    => array(
                'key'     => 'session_date',
                'value'   => [$agenda_year . '-01-01', $agenda_year . '-12-31'],
                'compare' => 'BETWEEN',
                'type'    => 'DATE',
            ),
            'time_clause'    => array(
                'key'     => 'start_time',
                'compare' => 'EXISTS',
                'type'    => 'TIME',
            ),
            'exclusion_clause' => array(
                'relation' => 'OR', // Ensure both conditions are checked
                array(
                    'key'     => 'hide_from_dynamic_results',
                    'compare' => 'NOT EXISTS', // Include posts where the field is missing
                ),
                array(
                    'key'     => 'hide_from_dynamic_results',
                    'value'   => 0,
                    'compare' => '=', // Exclude posts where the value is '1'
                    'type'    => 'NUMERIC',
                ),
            ),
            'featured_clause' => array(
                'key'     => 'featured_session',
                'value'   => 'Featured',
                'compare' => 'LIKE',
            ),
        ),
        'orderby'        => array(
            'date_clause' => 'ASC',
            'time_clause' => 'ASC',
        ),
    );
    $query = new WP_Query( $args );
} elseif ( $population_method === 'manual' && ! empty( $manual_sessions ) ) {
    $args = array(
        'post_type'      => 'session',
        'post__in'       => wp_list_pluck( $manual_sessions, 'ID' ),
        'posts_per_page' => -1,
        'meta_query'     => array(
            'relation'      => 'AND',
            'date_clause'   => array(
                'key'     => 'session_date',
                'value'   => [$agenda_year . '-01-01', $agenda_year . '-12-31'],
                'compare' => 'BETWEEN',
                'type'    => 'DATE',
            ),
            'time_clause'   => array(
                'key'     => 'start_time',
                'compare' => 'EXISTS',
                'type'    => 'TIME',
            ),
        ),
        'orderby'        => array(
            'date_clause' => 'ASC',
            'time_clause' => 'ASC',
        ),
    );
    $query = new WP_Query( $args );
}

// Prepare data
$sessions_by_date = array(); // Group sessions by date
if ( $query && $query->have_posts() ) {
    while ( $query->have_posts() ) {
        $query->the_post();

        $post_id = get_the_ID();
        $session_date = get_field( 'session_date', $post_id );

        if ( $session_date ) {
            $formatted_date = date( 'Y-m-d', strtotime( $session_date ) );

            if ( ! isset( $sessions_by_date[ $formatted_date ] ) ) {
                $sessions_by_date[ $formatted_date ] = array();
            }

            // Prepare speakers and tags
            
            $speakers = get_field('speakers', $post_id) ?: [];
            $speaker_data = [];

            if (!empty($speakers)) {
                foreach ($speakers as $speaker) {
                    if ($speaker) { // Ensure the speaker object exists
                        // Get primary speaker role for this speaker
                        $primary_role_name = !empty(get_field('primary_speaker_role', $speaker->ID)) 
                            ? get_term(get_field('primary_speaker_role', $speaker->ID))->name 
                            : null;

                        
                        $background_texture = ($primary_role_name === 'Keynote') ? esc_url($highlight_speaker_background_texture) : esc_url($speaker_background_texture);

                        // Get speaker image, with fallback based on role
                        $speaker_image = !empty(get_field('speaker_image', $speaker->ID)) ? esc_url(get_field('speaker_image', $speaker->ID)) : esc_url($background_texture);

                        $speaker_data[] = [
                            'id'       => $speaker->ID,
                            'name'     => $speaker->post_title,
                            'firstName' => get_field('first_name', $speaker->ID) ?: '',
                            'lastName' => get_field('last_name', $speaker->ID) ?: '',
                            'headshot' => $speaker_image,
                            'backgroundTexture' => $background_texture,
                            'company'  => get_field('company', $speaker->ID) ?: '',
                            'jobTitle' => get_field('job_title', $speaker->ID) ?: '',
                            'speakerPermalink' => get_permalink($speaker->ID) ?: '',
                            'linkedinURL' => get_field('linkedin_url', $speaker->ID) ?: '',
                            'twitterURL' => get_field('twitter_url', $speaker->ID) ?: '',
                            'speakerType' => $primary_role_name,
                            'featured' => get_field('featured', $speaker->ID) ?: '',
                        ];
                    }
                }
            }


            // Encode the data safely as JSON
            $speaker_json = !empty($speaker_data) 
            ? json_encode($speaker_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)
            : '[]';

            // Check if the session is marked as sponsored
            $is_sponsored = get_field('sponsored_session', $post_id);

            // Initialize sponsor array
            $sponsor_data = [];
            $sponsor_lead_copy = '';
            if ($is_sponsored) {
                $sponsor_population_method = get_field('sponsor_population_method', $post_id);
                $sponsor_lead_copy = get_field('sponsor_lead_copy', $post_id) ?: 'Sponsored by';

                if ($sponsor_population_method === 'post') {
                    $sponsor_posts = get_field('sponsor_post', $post_id); // Now returns an array of objects

                    // Ensure we have an array of sponsor posts
                    if (!empty($sponsor_posts) && is_array($sponsor_posts)) {
                        foreach ($sponsor_posts as $sponsor_post) {
                            if (is_object($sponsor_post)) {
                                $sponsor_data[] = [
                                    'name' => get_the_title($sponsor_post->ID),
                                    'logo' => get_field('logo', $sponsor_post->ID) ?: '',
                                    'url'  => get_field('company_url', $sponsor_post->ID) ?: '',
                                    'sponsorPermalink' => get_permalink($sponsor_post->ID) ?: '',
                                ];
                            }
                        }
                    }
                } elseif ($sponsor_population_method === 'manual') {
                    // Manually entered sponsor
                    $sponsor_data[] = [
                        'name' => get_field('sponsor_name', $post_id) ?: '',
                        'logo' => get_field('sponsor_logo', $post_id) ?: '',
                        'url'  => get_field('sponsor_url', $post_id) ?: '',
                    ];
                }
            }

            $sponsor_json = !empty($sponsor_data) 
            ? json_encode($sponsor_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)
            : '[]';

            // Need to convert tags to lower case to get filter select working
            $tags = get_field( 'tags', $post_id ) ?: [];
            $tag_names = array_map(
                function ( $tag ) {
                    return $tag->name;
                },
                is_array( $tags ) ? $tags : []
            );

            // Get the first tag as eyebrow but keep the full tags array intact
            $eyebrow = !empty($tag_names) ? $tag_names[0] : '';

            // Track Data
            $track = get_field( 'track_name', $post_id);
            $track_data = '';
            $track_data = [
                'name' => $track ? $track->name : '',
                'color' => $track ? get_field('track_color', 'session-track_' . $track->term_id) : '',
                'secondary_color' => $track ? get_field('secondary_track_color', 'session-track_' . $track->term_id) : '',
            ];
            // Session Type
            $session_type_obj = get_field( 'session_type', $post_id);
            $session_type = $session_type_obj ? $session_type_obj->name : '';

            // Fetch the taxonomy term from ACF field - not working rolled back to text field

            // Calculate session duration
            $start_time = get_field( 'start_time', $post_id );
            $end_time = get_field( 'end_time', $post_id );
            $duration = '';

            if ( $start_time && $end_time ) {
                $start_timestamp = strtotime( $start_time );
                $end_timestamp = strtotime( $end_time );

                // Calculate the duration in minutes
                $duration_minutes = ( $end_timestamp - $start_timestamp ) / 60;

                // Handle duration formatting
                if ( $duration_minutes >= 60 ) {
                    $hours = floor( $duration_minutes / 60 );
                    $minutes = $duration_minutes % 60;
                    $duration = $hours . ' hr' . ( $minutes > 0 ? ' ' . $minutes . ' min' : '' );
                } elseif ( $duration_minutes > 0 ) {
                    $duration = $duration_minutes . ' min';
                }
            }

            // Add session to the date group
            $sessions_by_date[ $formatted_date ][] = array(
                'id'          => $post_id,
                'title'       => get_the_title(),
                'start_time'  => $start_time,
                'end_time'    => $end_time,
                'duration'    => $duration,
                'location'    => get_field('location', $post_id),
                'is_sponsored' => $is_sponsored,
                'sponsor_lead' => $sponsor_lead_copy,
                'sponsors'     => $sponsor_json,
                'description' => apply_filters('the_content', get_post_field('post_content', $post_id)),
                'virtual_link'=> get_field( 'virtual_session_link', $post_id),
                'featured'    => get_field( 'featured_session', $post_id ),
                'speakers'    => $speaker_json,
                'eyebrow'     => $eyebrow,
                'tags'        => $tag_names,
                'track'       => $track_data,
                'session_type' => $session_type,
            );

        }
    }
}
wp_reset_postdata();

// Extract unique tracks and session types
$all_tracks = [];
$all_tags = [];

foreach ($sessions_by_date as $sessions) {
    foreach ($sessions as $session) {
        if ( ! empty( $session['track']['name'] ) ) {
            $all_tracks[$session['track']['name']] = [
                'name' => $session['track']['name'],
                'color' => $session['track']['color'],
                'secondary_color' => $session['track']['secondary_color'],
            ];
        }
        if ( ! empty( $session['tags'] ) ) {
            $all_tags = array_merge( $all_tags, $session['tags'] );
        }
    }
}

$unique_tracks = array_values( $all_tracks );
// $unique_session_types = array_unique($all_session_types);
$unique_tags = array_unique( $all_tags );

// Render the agenda block
?>
<div class="arizent-agenda-block-wrapper">
    <div class="agenda-dates-buttons-wrapper">
        <div class="agenda-dates-buttons">
            <button class="agenda-date-button selected" data-date="all"><?php esc_html_e( 'All Sessions', 'arizentblocks' ); ?></button>
            <?php foreach ( array_keys( $sessions_by_date ) as $date ) : ?>
                <button class="agenda-date-button" data-date="<?php echo esc_attr( $date ); ?>">
                    <?php echo esc_html( date( 'l, F j, Y', strtotime( $date ) ) ); ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
    <div style="border-bottom: 1px solid #C0C0C0; width: 100%; height: 1px;">&nbsp;</div>
    <div class="arizent-agenda-content-wrapper">
    <!-- Date Buttons -->
        <div class="agenda-filters-wrapper">
            <div class="filter-bar-container">
                <!-- Filter Bar -->
                <button class="filter-bar-toggle" aria-expanded="false">
                <div class="arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M10 18V16H14V18H10ZM6 13V11H18V13H6ZM3 8V6H21V8H3Z" fill="#333333"/>
                    </svg>
                </div>
                <div class="close-x">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M6.4 19L5 17.6L10.6 12L5 6.4L6.4 5L12 10.6L17.6 5L19 6.4L13.4 12L19 17.6L17.6 19L12 13.4L6.4 19Z" fill="#333333"/>
                    </svg>
                </div>
                    <span>Filter</span>
                </button>
                <!-- Search Bar -->
                <label class="agenda-search">
                    <input type="text" placeholder="<?php esc_attr_e( 'Search sessions...', 'arizentblocks' ); ?>" class="agenda-search-bar" id="agenda-search-bar"/>
                </label>
            </div>
            <!-- Filter parameters Dropdown Container -->
            <div class="filter-parameters hidden">
               <!-- Extract unique tracks and session types -->
                <!-- REMOVED script & Placed above -->
                <!-- Removed Track container -->
                <div class="filter-section">
                    <h3>Topic Tags</h3>
                    <!-- Tag Filters -->
                    <div class="filter-buttons">
                        <button class="agenda-tag-button selected" data-tag="all"><?php esc_html_e( 'All Tags', 'arizentblocks' ); ?></button>
                        <?php foreach ( $unique_tags as $tag ) : ?>
                            <button class="agenda-tag-button" data-tag="<?php echo esc_attr( $tag ); ?>">
                                <?php echo esc_html( $tag ); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Track Select Module -->
        <div class="agenda-sticky-track-bar">
                <div class="bar-copy">Browse by Track</div>
                <div class="sticky-track-bar-filter-buttons">
                    <button class="sticky-track-bar-button selected" data-track-name="all"><?php esc_html_e('All Tracks', 'arizentblocks'); ?></button>
                    <?php foreach ($unique_tracks as $track) : ?>
                        <button class="sticky-track-bar-button" data-track-name="<?php echo esc_attr($track['name']); ?>" style="--track-color: <?php echo esc_attr($track['color']); ?>; --track-secondary-color: <?php echo esc_attr($track['secondary_color']); ?>">
                            <?php echo esc_html($track['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Sticky Track Select Module -->
        <!-- <div class="agenda-sticky-track-bar">
                <div class="bar-copy">Browse by Track</div>
                <div class="sticky-track-bar-filter-buttons">
                    <button class="sticky-track-bar-button selected" data-track-name="all">All tracks</button>
                    <button class="sticky-track-bar-button" data-track-name="name">Tech</button>
                    <button class="sticky-track-bar-button" data-track-name="name">Data</button>
                </div>
            </div>
        </div> -->

        <!-- Applied Filters Display -->
        <div class="agenda-active-filters">
            <div class="active-filters-wrapper">
                <div>Filtering by</div>
                <span class="active-date" style="display: none;"></span>
                <span class="active-tracks" style="display: none;"></span>
                <span class="active-tags" style="display: none;"></span>
                <!-- <span class="active-session-types" style="display: none;"></span>-->
            </div>
            <button class="clear-filters" style="display: none;">Clear Filters</button>
        </div>

        <div class="agenda-container">
            <?php if ( ! empty( $sessions_by_date ) ) : ?>
                <div class="agenda-list">
                    <?php foreach ( $sessions_by_date as $date => $sessions ) : ?>
                        <div class="agenda-day-group" data-date="<?php echo esc_attr( $date ); ?>">
                            <div class="agenda-day-divider">
                                <span><?php echo date( 'l, F j, Y', strtotime( $date ) ); ?></span>
                            </div>
                            <?php
                            // Group sessions by start time
                            $sessions_by_time = [];
                            foreach ( $sessions as $session ) {
                                $start_time = $session['start_time'];
                                if ( ! isset( $sessions_by_time[ $start_time ] ) ) {
                                    $sessions_by_time[ $start_time ] = [];
                                }
                                $sessions_by_time[ $start_time ][] = $session;
                            }
                            ?>
                            <div class="agenda-session-day-group">
                            <?php foreach ( $sessions_by_time as $time => $sessions_in_time ) : ?>
                                <?php if ( ! empty( $sessions_in_time ) ) : ?>
                                    <div class="agenda-time-bucket" data-time="<?php echo esc_attr( $time ); ?>" data-date="<?php echo esc_attr( $date ); ?>">
                                        <div class="agenda-time">
                                            <?php echo esc_html( $time ); ?>
                                        </div>
                                        <div class="agenda-sessions">
                                            <?php foreach ( $sessions_in_time as $session ) : ?>
                                                <div class="agenda-session-item<?php echo $session['featured'] ? ' featured' : ''; ?>" 
                                                    data-id="<?php echo esc_attr( $session['id'] ); ?>"
                                                    data-title="<?php echo esc_attr( $session['title'] ); ?>"
                                                    data-description="<?php echo esc_attr( $session['description'] ); ?>"
                                                    data-session-virtual-link="<?php echo esc_attr( $session['virtual_link'] ); ?>"  
                                                    data-speakers="<?php echo esc_attr( $session['speakers'] ); ?>"
                                                    data-sponsor-lead="<?php echo esc_attr( $session['sponsor_lead'] ); ?>"
                                                    data-sponsors="<?php echo esc_attr($session['sponsors']); ?>"
                                                    data-eyebrow="<?php echo esc_attr( $session['eyebrow'] ); ?>"
                                                    data-tags="<?php echo esc_attr( implode( ',', $session['tags'] ) ); ?>" 
                                                    data-location="<?php echo esc_attr( $session['location'] ); ?>" 
                                                    data-duration="<?php echo esc_attr( $session['duration'] ); ?>" 
                                                    data-start-time="<?php echo esc_attr( $session['start_time'] ); ?>"
                                                    data-end-time="<?php echo esc_attr( $session['end_time'] ); ?>"
                                                    data-date="<?php echo esc_attr( $date ); ?>" 
                                                    data-track-name="<?php echo esc_attr($session['track']['name']); ?>"
                                                    data-session-type="<?php echo esc_attr( $session['session_type'] ); ?>"
                                                    <?php if (!empty($session['track']['name'])) : ?>
                                                    data-track-color="<?php echo esc_attr($session['track']['color']); ?>"
                                                    data-track-secondary-color="<?php echo esc_attr($session['track']['secondary_color']); ?>"
                                                    style="--track-color: <?php echo esc_attr($session['track']['color']); ?>; --track-secondary-color: <?php echo esc_attr($session['track']['secondary_color']); ?>;"
                                                    <?php endif; ?>
                                                    >
                                                    <?php if (!empty($session['track']['name'])) : ?>
                                                    <div class="track-chip-wrapper">
                                                        <div class="track-chip"><?php echo esc_html($session['track']['name']) ?></div>
                                                    </div>
                                                    <?php endif; ?>
                                                    <!-- REMOVED EYEBROW -->
                                                    <?php //  if (!empty($session['eyebrow'])) : ?>
                                                       <!--  <div class="track-eyebrow-wrapper">
                                                            <div class="track-eyebrow"><?php // echo esc_html($session['eyebrow']); ?></div>
                                                        </div> -->
                                                    <?php // endif; ?>
                                                    <div class="agenda-session-content-wrapper">
                                                    <div class="agenda-session-title"><?php if (! empty($session['session_type'])) :?><span class="type-label"><?php echo esc_html( $session['session_type'] ); ?>&nbsp;&nbsp;</span><?php endif; ?><?php echo esc_html( $session['title'] ); ?></div>
                                                    <div class="agenda-session-details-wrapper">
                                                        <?php if ( ! empty( $session['duration'] ) ) : ?>
                                                        <div class="agenda-session-detail-item">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                <path d="M9 3V1H15V3H9ZM11 14H13V8H11V14ZM12 22C10.7667 22 9.60417 21.7625 8.5125 21.2875C7.42083 20.8125 6.46667 20.1667 5.65 19.35C4.83333 18.5333 4.1875 17.5792 3.7125 16.4875C3.2375 15.3958 3 14.2333 3 13C3 11.7667 3.2375 10.6042 3.7125 9.5125C4.1875 8.42083 4.83333 7.46667 5.65 6.65C6.46667 5.83333 7.42083 5.1875 8.5125 4.7125C9.60417 4.2375 10.7667 4 12 4C13.0333 4 14.025 4.16667 14.975 4.5C15.925 4.83333 16.8167 5.31667 17.65 5.95L19.05 4.55L20.45 5.95L19.05 7.35C19.6833 8.18333 20.1667 9.075 20.5 10.025C20.8333 10.975 21 11.9667 21 13C21 14.2333 20.7625 15.3958 20.2875 16.4875C19.8125 17.5792 19.1667 18.5333 18.35 19.35C17.5333 20.1667 16.5792 20.8125 15.4875 21.2875C14.3958 21.7625 13.2333 22 12 22ZM12 20C13.9333 20 15.5833 19.3167 16.95 17.95C18.3167 16.5833 19 14.9333 19 13C19 11.0667 18.3167 9.41667 16.95 8.05C15.5833 6.68333 13.9333 6 12 6C10.0667 6 8.41667 6.68333 7.05 8.05C5.68333 9.41667 5 11.0667 5 13C5 14.9333 5.68333 16.5833 7.05 17.95C8.41667 19.3167 10.0667 20 12 20Z" fill="black"/>
                                                            </svg>
                                                            <div><?php echo esc_html( $session['duration'] ); ?></div>
                                                        </div>
                                                        <?php endif; ?>
                                                        <?php if ( ! empty( $session['location'] ) ) : ?>
                                                        <div class="agenda-session-detail-item">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                <path d="M12 12C12.55 12 13.0208 11.8042 13.4125 11.4125C13.8042 11.0208 14 10.55 14 10C14 9.45 13.8042 8.97917 13.4125 8.5875C13.0208 8.19583 12.55 8 12 8C11.45 8 10.9792 8.19583 10.5875 8.5875C10.1958 8.97917 10 9.45 10 10C10 10.55 10.1958 11.0208 10.5875 11.4125C10.9792 11.8042 11.45 12 12 12ZM12 19.35C14.0333 17.4833 15.5417 15.7875 16.525 14.2625C17.5083 12.7375 18 11.3833 18 10.2C18 8.38333 17.4208 6.89583 16.2625 5.7375C15.1042 4.57917 13.6833 4 12 4C10.3167 4 8.89583 4.57917 7.7375 5.7375C6.57917 6.89583 6 8.38333 6 10.2C6 11.3833 6.49167 12.7375 7.475 14.2625C8.45833 15.7875 9.96667 17.4833 12 19.35ZM12 22C9.31667 19.7167 7.3125 17.5958 5.9875 15.6375C4.6625 13.6792 4 11.8667 4 10.2C4 7.7 4.80417 5.70833 6.4125 4.225C8.02083 2.74167 9.88333 2 12 2C14.1167 2 15.9792 2.74167 17.5875 4.225C19.1958 5.70833 20 7.7 20 10.2C20 11.8667 19.3375 13.6792 18.0125 15.6375C16.6875 17.5958 14.6833 19.7167 12 22Z" fill="#333333"/>
                                                            </svg>
                                                            <div><?php echo esc_html( $session['location'] ); ?></div>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <!-- Sponsorship feature -->
                                                    <?php 
                                                    $decoded_sponsors = json_decode($session['sponsors'], true); 
                                                    if (!empty($decoded_sponsors)) : ?>
                                                        <div class="session-sponsors">
                                                            <div class="session-sponsor-text"><?php echo esc_html( $session['sponsor_lead'] ); ?></div>
                                                            <div class="session-sponsors-wrapper">
                                                            <?php foreach ($decoded_sponsors as $sponsor) : 
                                                                    $sponsorLink = !empty($sponsor['sponsorPermalink']) ? $sponsor['sponsorPermalink'] : $sponsor['url'];
                                                                ?>
                                                                <a href="<?php echo esc_url($sponsorLink); ?>" target="_blank">
                                                                    <img src="<?php echo esc_url($sponsor['logo']); ?>" alt="<?php echo esc_attr($sponsor['name']); ?>" />
                                                                </a>
                                                            <?php endforeach; ?>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if ($session['description']): ?>
                                                    <div style="padding-top: 18px; font-size: 18px; line-height: 28px;"><?php echo wp_kses_post( $session['description'] ); ?></div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($session['speakers'])) : ?>
                                                    <?php 
                                                    $decoded_speakers = json_decode($session['speakers'], true); 
                                                    if (!empty($decoded_speakers)) : ?>
                                                        <div class="agenda-session-speakers">
                                                            <?php foreach ($decoded_speakers as $speaker) : ?>
                                                                <a href="<?php echo get_permalink($speaker['id']); ?>" target="_blank">
                                                                    <div class="agenda-speaker" data-speaker-id="<?php echo esc_attr($speaker['id']); ?>">
                                                                        <?php if (!empty($speaker['headshot'])) : ?>
                                                                            <img src="<?php echo esc_url($speaker['headshot']); ?>" alt="<?php echo esc_attr($speaker['name']); ?>" class="agenda-speaker-headshot" style="background-image: url('<?php echo esc_url($background_texture); ?>');"/>
                                                                        <?php endif; ?>
                                                                        <div class="agenda-speaker-details">
                                                                            <?php if (!empty($speaker['firstName']) && !empty($speaker['lastName'])) : ?>
                                                                                <div class="agenda-speaker-name"><?php echo esc_html($speaker['firstName'] . ' ' . $speaker['lastName'] )  ?></div>
                                                                            <?php else : ?>
                                                                                <div class="agenda-speaker-name"><?php echo esc_html($speaker['name']) ?></div>
                                                                            <?php endif; ?>
                                                                            <?php if (!empty($speaker['jobTitle'])) : ?>
                                                                                <div class="agenda-speaker-jobtitle"><?php echo esc_html($speaker['jobTitle']); ?></div>
                                                                            <?php endif; ?>
                                                                            <?php if (!empty($speaker['company'])) : ?>
                                                                                <div class="agenda-speaker-company"><?php echo esc_html($speaker['company']); ?></div>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <?php if (!empty($session['virtual_link']) || !empty($session['description'])) : ?>
                                                <div class="agenda-session-button-wrapper">
                                                    <?php if (!empty($session['virtual_link'])) : ?>
                                                    <a class="virtual-meeting-link" target="_blank" href="<?php echo esc_html($session['virtual_link']) ?>">Join Virtually</a>
                                                    <?php endif; ?>
                                                    <?php if (!empty($session['description'])) : ?>
                                                    <button class="agenda-session-details-button">See the details &rarr;</button>
                                                    <?php endif; ?>
                                                </div>
                                                <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p><?php esc_html_e( 'No sessions available.', 'arizentblocks' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="agenda-session-modal hidden">
    <div class="agenda-modal-content">
        <button class="agenda-session-modal-close">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                <path d="M8.53268 25.3332L6.66602 23.4665L14.1327 15.9998L6.66602 8.53317L8.53268 6.6665L15.9993 14.1332L23.466 6.6665L25.3327 8.53317L17.866 15.9998L25.3327 23.4665L23.466 25.3332L15.9993 17.8665L8.53268 25.3332Z" fill="#333333"/>
            </svg>
        </button>
        <div class="agenda-modal-header">
            <!-- The modal header will be injected here -->
        </div>
        <div class="agenda-modal-body">
            <!-- The modal content will be injected here -->
        </div>
        <div class="scroll-prompt-arrow at-bottom">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                <path d="M19.9997 26.2778L26.2776 19.9999L19.9997 13.722L18.0551 15.6666L20.9997 18.6112H13.6109V21.3887H20.9997L18.0551 24.3333L19.9997 26.2778ZM19.9997 36.6666C17.7127 36.6666 15.5554 36.2291 13.5276 35.3541C11.4998 34.4791 9.7312 33.287 8.22176 31.7778C6.71259 30.2684 5.52051 28.4998 4.64551 26.472C3.77051 24.4442 3.33301 22.2869 3.33301 19.9999C3.33301 17.6944 3.77051 15.5277 4.64551 13.4999C5.52051 11.4721 6.71259 9.70825 8.22176 8.20825C9.7312 6.70825 11.4998 5.52075 13.5276 4.64575C15.5554 3.77075 17.7127 3.33325 19.9997 3.33325C22.3052 3.33325 24.4719 3.77075 26.4997 4.64575C28.5275 5.52075 30.2913 6.70825 31.7913 8.20825C33.2913 9.70825 34.4788 11.4721 35.3538 13.4999C36.2288 15.5277 36.6663 17.6944 36.6663 19.9999C36.6663 22.2869 36.2288 24.4442 35.3538 26.472C34.4788 28.4998 33.2913 30.2684 31.7913 31.7778C30.2913 33.287 28.5275 34.4791 26.4997 35.3541C24.4719 36.2291 22.3052 36.6666 19.9997 36.6666ZM19.9997 33.8887C23.87 33.8887 27.1523 32.5369 29.8468 29.8333C32.5412 27.1296 33.8884 23.8519 33.8884 19.9999C33.8884 16.1296 32.5412 12.8473 29.8468 10.1528C27.1523 7.45839 23.87 6.11117 19.9997 6.11117C16.1477 6.11117 12.87 7.45839 10.1663 10.1528C7.46273 12.8473 6.11092 16.1296 6.11092 19.9999C6.11092 23.8519 7.46273 27.1296 10.1663 29.8333C12.87 32.5369 16.1477 33.8887 19.9997 33.8887Z" fill="#121212"/>
            </svg>
        </div>
        <?php if ($registrationOpen) : ?>
        <div class="agenda-modal-footer">
            <div class="agenda-modal-reg-btn-wrapper">
                <button>REGISTER NOW</button>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>