<?php
$block_id = 'block-' . (!empty($block['id']) ? $block['id'] : uniqid());
// Get block settings
$block_title = get_field('block_title');
$block_subtitle = get_field('block_subtitle') ?: '';
$population_method = get_field('population_method') ?: 'manual';
$agenda_year = get_field('agenda_year') ?: date('Y');
$show_description = get_field('display_description');
$cta_copy = get_field('cta_copy') ?: '';
$cta_link = get_acf_link(get_field('cta_link'));

// Initialize query arguments
$args = [
    'post_type'      => 'session',
    'posts_per_page' => -1,
    'meta_query'     => [
        'relation'    => 'AND',
        'date_clause' => [
            'key'     => 'session_date',
            'value'   => [$agenda_year . '-01-01', $agenda_year . '-12-31'],
            'compare' => 'BETWEEN',
            'type'    => 'DATE',
        ],
        'time_clause' => [
            'key'     => 'start_time',
            'compare' => 'EXISTS',
            'type'    => 'TIME',
        ],
    ],
    'orderby'        => [
        'date_clause' => 'ASC',
        'time_clause' => 'ASC',
    ],
];

// Exclude hidden sessions **only if NOT manual**
if ($population_method !== 'manual') {
    $args['meta_query'][] = [
        'relation' => 'OR', // Ensure both conditions are checked
        [
            'key'     => 'hide_from_dynamic_results',
            'compare' => 'NOT EXISTS', // Include sessions where the field is missing
        ],
        [
            'key'     => 'hide_from_dynamic_results',
            'value'   => 1,
            'compare' => '!=', // Exclude sessions where the value is '1'
            'type'    => 'NUMERIC',
        ],
    ];
}

// Handle population methods
if ($population_method === 'manual') {
    $manual_sessions = get_field('manual_sessions') ?: [];
    if (!empty($manual_sessions)) {
        $session_ids = wp_list_pluck($manual_sessions, 'ID');
        $args['post__in'] = $session_ids;
        $args['orderby'] = [
            'date_clause' => 'ASC',
            'time_clause' => 'ASC',
        ];
    } else {
        $args = null;
    }
} elseif ($population_method === 'experience') {
    $experiences = get_field('experiences') ?: [];
    if ($experiences) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'session-track',
                'field'    => 'term_id',
                'terms'    => $experiences,
            ],
        ];
    }
} elseif ($population_method === 'type') {
    $session_types = get_field('session_type') ?: [];
    if ($session_types) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'session-types',
                'field'    => 'term_id',
                'terms'    => $session_types,
            ],
        ];
    }
} elseif ($population_method === 'tags') {
    $tags = get_field('tags') ?: [];
    if ($tags) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'session-tag',
                'field'    => 'term_id',
                'terms'    => $tags,
            ],
        ];
    }
} elseif ($population_method === 'featured') {
    $args['meta_query'][] = [
        'key'     => 'featured_session',
        'value'   => 'Featured',
        'compare' => 'LIKE',
    ];
}

// Query sessions
$query = $args ? new WP_Query($args) : null;

// Group sessions by date
$sessions_by_date = [];
if ($query && $query->have_posts()) {
    while ($query->have_posts()) {
        $query->the_post();
        $post_id = get_the_ID();
        $session_date = get_field('session_date', $post_id);

        if ($session_date) {
            $formatted_date = date( 'Y-m-d', strtotime( $session_date ) );

            if ( ! isset( $sessions_by_date[ $formatted_date ] ) ) {
                $sessions_by_date[ $formatted_date ] = array();
            }

            // Need to convert tags to lower case to get filter select working
            $tags = get_field( 'tags', $post_id ) ?: [];
            $tag_names = array_map(
                function ( $tag ) {
                    return $tag->name;
                },
                is_array( $tags ) ? $tags : []
            );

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
                'description' => apply_filters('the_content', get_post_field('post_content', $post_id)),
                'virtual_link'=> get_field( 'virtual_session_link', $post_id),
                'featured'    => get_field( 'featured_session', $post_id ),
                'tags'        => $tag_names,
                'track'       => $track_data,
                'session_type' => $session_type,
                'speakers'    => '',
            );
        }
    }
    ksort($sessions_by_date);
}

wp_reset_postdata();
?>

<section id="<?php echo esc_attr($block_id); ?>" class="glance-agenda-block">
    <div class="glance-agenda-block-content">
        <div class="glance-agenda-header">
            <?php if ($block_title): ?>
            <h1 class="glance-agenda-header-title"><?php echo esc_html($block_title); ?></h1>
            <?php endif; ?>
            <?php if ($block_subtitle) : ?>
                <div class="glance-agenda-header-subtitle"><?php echo wp_kses_post($block_subtitle); ?></div>
            <?php endif; ?>
        </div>

        <?php if (!empty($sessions_by_date)) : ?>
            <div class="glance-agenda-tabs">
                <?php $first = true; foreach ($sessions_by_date as $date => $sessions) : ?>
                    <button class="glance-agenda-tab<?php echo $first ? ' active' : ''; ?>" data-date="<?php echo esc_attr($date); ?>">
                        <?php echo date('l, F j, Y', strtotime($date)); ?>
                    </button>
                    <?php $first = false; ?>
                <?php endforeach; ?>
            </div>

            <div class="glance-agenda-content">
                <?php $first = true; foreach ($sessions_by_date as $date => $sessions) : ?>
                    <div class="glance-agenda-day<?php echo $first ? ' active' : ''; ?>" data-date="<?php echo esc_attr($date); ?>">
                        <?php foreach ($sessions as $index => $session) : ?>
                            <div class="glance-session-item" 
                            data-id="<?php echo esc_attr( $session['id'] ); ?>"
                            data-title="<?php echo esc_attr( $session['title'] ); ?>"
                            data-description="<?php echo esc_attr( $session['description'] ); ?>"
                            data-session-virtual-link="<?php echo esc_attr( $session['virtual_link'] ); ?>"  
                            data-speakers="<?php echo esc_attr( $session['speakers'] ); ?>"
                            data-tags="<?php echo esc_attr( implode( ',', $session['tags'] ) ); ?>" 
                            data-location="<?php echo esc_attr( $session['location'] ); ?>" 
                            data-duration="<?php echo esc_attr( $session['duration'] ); ?>" 
                            data-start-time="<?php echo esc_attr( $session['start_time'] ); ?>"
                            data-end-time="<?php echo esc_attr( $session['end_time'] ); ?>"
                            data-date="<?php echo esc_attr( $date ); ?>" 
                            data-track-name="<?php echo esc_attr($session['track']['name']); ?>"
                            data-session-type="<?php echo esc_attr( $session['session_type'] ); ?>"
                            data-track-color="<?php echo esc_attr($session['track']['color']); ?>"
                            data-track-secondary-color="<?php echo esc_attr($session['track']['secondary_color']); ?>"
                            style="--track-color: <?php echo esc_attr($session['track']['color']); ?>; --track-secondary-color: <?php echo esc_attr($session['track']['secondary_color']); ?>;<?php echo ($index < count($sessions) - 1) ? 'border-bottom: 1px solid #ccc;' : ''; ?>">
                                <div class="glance-session-item-content-wrapper">
                                    <div class="glance-session-time"><?php echo esc_html($session['start_time']); ?></div>
                                    <div class="glance-session-info-wrapper">
                                        <?php
                                        if (
                                            ($population_method === 'experience' && !empty($experiences) && count($experiences) > 1) ||
                                            ($population_method === 'type' && !empty($session_types) && count($session_types) > 1) ||
                                            in_array($population_method, ['tags', 'featured', 'manual'])
                                        ) : ?>
                                            <div class="glance-session-meta">
                                                <?php if (!empty($session['track']['name'])) : ?>
                                                    <div class="session-chip experience-chip"><?php echo esc_html($session['track']['name'])?></div>
                                                <?php endif; ?>
                                                <!-- REMOVED TAG AND TYPE CHIP DISPLAY -->
                                            </div>
                                        <?php endif; ?>
                                        <h2 class="glance-session-title"><?php echo esc_html($session['title']); ?></h2>
                                        <?php if ( ! empty( $session['duration'] ) || ! empty( $session['location'] )) : ?>
                                        <div class="glance-session-details-wrapper">
                                            <?php if ( ! empty( $session['duration'] ) ) : ?>
                                            <div class="glance-session-detail-item">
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
                                                <div style="padding-top: 18px; font-size: 18px; line-height: 28px;"><?php echo esc_html( $session['location'] ); ?></div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($show_description && $session['description']): ?>
                                            <div class="glance-session-description"><?php echo wp_kses_post($session['description']); ?></div>
                                        <? endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php $first = false; ?>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p>No sessions found.</p>
        <?php endif; ?>
        <?php if ($cta_link): ?>
        <div class="glance-agenda-footer">
            <a  href="<?php echo $cta_link['url']; ?>" target="<?php echo $cta_link['target']; ?>"><?php echo esc_html($cta_copy); ?></a>
        </div>
        <?php endif; ?>
    </div>
</section>
