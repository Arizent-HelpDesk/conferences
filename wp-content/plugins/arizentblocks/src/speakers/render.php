<?php
// Fetch ACF fields from the block
$block_title = get_field('block_title') ?: 'Our Speakers';
$population_method = get_field('population_method') ?: 'all';
$manual_speakers = get_field('manual_speakers') ?: [];
$selected_roles = get_field('speaker_role') ?: [];
$group_by_role = get_field('group_by_role') ?: false;
$show_search_bar = get_field('show_search_bar') ?: false;
$targeted_event_years = get_field('event_year') ?: [];

$speaker_background_texture = get_field('speaker_background_texture', 'option');
$highlight_speaker_background_texture = get_field('highlight_speaker_background_texture', 'option');

$registrationOpen = false;

// Convert selected role IDs to names
$selected_role_names = [];
if (!empty($selected_roles)) {
    foreach ($selected_roles as $role_id) {
        $role = get_term($role_id);
        if ($role && !is_wp_error($role)) {
            $selected_role_names[] = $role->name;
        }
    }
} 

$role_priorities = [];
if (!empty($selected_roles)) {
    foreach ($selected_roles as $index => $role_id) {
        $role = get_term($role_id);
        if ($role && !is_wp_error($role)) {
            $role_priorities[$role->name] = $index + 1; // Higher index = lower priority
        }
    }
} else {
    $role_priorities = [
        'Keynote' => 1,
        'Speaker' => 2,
        'Demo' => 3,
        'Moderator' => 4,
    ];
}

// Ensure it's an array
if (!is_array($targeted_event_years)) {
    $targeted_event_years = [$targeted_event_years];
}

// Retrieve speakers based on the population method
$speakers_query_args = [
    'post_type' => 'speaker',
    'post_status' => 'publish',
    'numberposts' => -1,
];

if (!empty($targeted_event_years)) {
    $speakers_query_args['tax_query'][] = [
        'taxonomy' => 'event-year',
        'field'    => 'term_id',  // We're using term IDs here
        'terms'    => $targeted_event_years,
        'operator' => 'IN',
    ];
}

if ($population_method === 'featured') {
    $speakers_query_args['meta_query'] = [
        [
            'key' => 'featured_speaker',
            'value' => 'Featured',
            'compare' => 'LIKE',
        ],
    ];
    $speakers_query_args['posts_per_page'] = get_field('number_of_speakers') ?: 8;
} elseif ($population_method === 'random') {
    $speakers_query_args['orderby'] = 'rand';
    $speakers_query_args['posts_per_page'] = get_field('number_of_speakers') ?: 8;
} elseif ($population_method === 'manual') {
    $speakers = $manual_speakers;
} else {
    $speakers = get_posts($speakers_query_args);
}

// Fetch speakers if not set
if (empty($speakers)) {
    $speakers = get_posts($speakers_query_args);
}

// Sort speakers by last name only if not manually selected
if ($population_method !== 'manual') {
    usort($speakers, function($a, $b) {
        $last_name_a = get_field('last_name', $a->ID) ?: '';
        $last_name_b = get_field('last_name', $b->ID) ?: '';
        return strcasecmp($last_name_a, $last_name_b); // Case-insensitive comparison
    });
}

// Organize speakers into groups
$speaker_groups = [];
foreach ($speakers as $speaker) {

    $acf_fields = get_fields($speaker->ID);
    $primary_role_id = $acf_fields['primary_speaker_role'] ?? null;
    $additional_roles = $acf_fields['additional_speaker_roles'] ?? [];
    
    // Determine primary role name
    $primary_role_name = $primary_role_id ? get_term($primary_role_id)->name : null;

    // Prepare an array of potential roles, starting with primary, followed by additional roles
    $all_roles = [];
    if ($primary_role_name) {
        $all_roles[] = $primary_role_name;
    }
    foreach ($additional_roles as $role_id) {
        $role = get_term($role_id);
        if ($role && !is_wp_error($role)) {
            $all_roles[] = $role->name;
        }
    }

    // Find the first matching role based on the block's selected roles and prioritize it
    $matched_role = null;
    foreach ($all_roles as $role_name) {
        if (empty($selected_roles) || in_array($role_name, $selected_role_names)) {
            $matched_role = $role_name;
            break;  // Stop at the first match
        }
    }

    // Add the speaker to the appropriate group if a match is found
    if ($matched_role) {
        if ($group_by_role) {
            $speaker_groups[$matched_role][] = $speaker;
        } else {
            $speaker_groups['Speaker'][] = $speaker;  // Default group if not grouped by role
        }
    }
}

// Sort by role priorities
if ($group_by_role && !empty($role_priorities)) {
    uksort($speaker_groups, function ($a, $b) use ($role_priorities) {
        $priority_a = $role_priorities[$a] ?? PHP_INT_MAX;
        $priority_b = $role_priorities[$b] ?? PHP_INT_MAX;
        return $priority_a <=> $priority_b;
    });
}

// Output HTML
?>
<div class="speaker-module-wrapper">
    <?php if ($show_search_bar) : ?>
    <div class="speaker-search-wrapper">
        <label class="speaker-search">
            <input type="text" placeholder="<?php esc_attr_e( 'Search speakers...', 'arizentblocks' ); ?>" class="speaker-search-bar" />
        </label>
    </div>
    <div class="speaker-no-results"></div>
    <?php endif; ?>
    <div class="speaker-module-content-wrapper">
        <?php 
         // Fetch section headers from ACF fields
         $section_headers = [
            'Keynote' => get_field('keynote_section_header') ?: 'Keynote Speakers',
            'Advisory Council' => get_field('advisory_council_section_header') ?: 'Advisory Council',
            'Demo' => get_field('demo_section_header') ?: 'Demo Speakers',
            'Moderator' => get_field('moderator_section_header') ?: 'Moderators',
            'Speaker' => get_field('speaker_section_header') ?: 'Speakers',
        ];

        foreach ($speaker_groups as $role => $speakers): 
            $section_title = $section_headers[$role] ?? $role;
        ?>
            <div class="speaker-group">
                <?php
                $is_primary_title = !$group_by_role || in_array($population_method, ['manual', 'featured', 'random']);
                if ($is_primary_title) : ?>
                    <h1 class="speaker-group-title"><?php echo esc_html($block_title); ?></h1>
                <?php else : ?>
                    <h1 class="speaker-group-title"><?php echo esc_html($section_title); ?></h1>
                <?php endif; ?>
                <div class="speaker-list">
                    <?php foreach ($speakers as $speaker): ?>
                        <?php 
                            $acf_fields = get_fields($speaker->ID);
                            $company_logo = !empty($acf_fields['company_logo']) ? esc_url($acf_fields['company_logo']) : null;
                            $primary_role_name = !empty($acf_fields['primary_speaker_role']) ? get_term($acf_fields['primary_speaker_role'])->name : null;
                            $background_texture = ($primary_role_name === 'Keynote') ? $highlight_speaker_background_texture : $speaker_background_texture;
                            $speaker_image = !empty($acf_fields['speaker_image']) ? esc_url($acf_fields['speaker_image']) : $background_texture;
                            // Query sessions linked to this speaker
                            $linked_sessions_query_args = [
                                'post_type' => 'session',
                                'post_status' => 'publish',
                                'meta_query'     => array(
                                    'relation'      => 'AND',
                                    'speaker_clause' => array(
                                        'key' => 'speakers', // ACF field name
                                        'value' => '"' . $speaker->ID . '"', // Serialized format
                                        'compare' => 'LIKE',
                                    ),
                                    'date_clause'   => array(
                                        'key'     => 'session_date',
                                        'compare' => 'EXISTS',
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
                            ];

                            $linked_sessions = new WP_Query($linked_sessions_query_args);

                            // Fetch sessions
                            $sessions_data = [];
                            if ($linked_sessions->have_posts()) {
                                while ($linked_sessions->have_posts()) {
                                    $linked_sessions->the_post();
                                    $session_id = get_the_ID();
                                    // Log the session title and ID

                                    // Collect session details
                                    $sessions_data[] = [
                                        'title' => get_the_title(),
                                        'id' => $session_id,
                                        'date' => get_field('session_date', $session_id), // ACF field
                                        'startTime' => get_field('start_time', $session_id), // ACF field
                                        'endTime' => get_field('end_time', $session_id), // ACF field
                                        'location' => get_field('location', $session_id), // ACF field
                                        'link' => get_permalink($session_id),
                                    ];
                                }
                                wp_reset_postdata();
                            }
                            ?>
                        <div class="speaker-item" 
                             data-id="<?php echo esc_attr($speaker->ID); ?>"
                             data-name="<?php echo esc_attr($speaker->post_title); ?>"
                             data-first-name="<?php echo esc_attr($acf_fields['first_name']); ?>"
                             data-last-name="<?php echo esc_attr($acf_fields['last_name']); ?>"
                             data-job="<?php echo esc_attr($acf_fields['job_title']); ?>"
                             data-company="<?php echo esc_attr($acf_fields['company']); ?>"
                             data-company-logo="<?php echo esc_url($company_logo); ?>"
                             data-image="<?php echo $speaker_image; ?>"
                             data-background-image="<?php echo esc_url($background_texture); ?>"
                             <?php if (!empty($acf_fields['display_email_on_website']) && $acf_fields['display_email_on_website'] !== '0') : ?>
                             data-social-email="<?php echo esc_attr($acf_fields['email'] ?? ''); ?>"
                             <?php endif; ?>
                             <?php if (!empty($acf_fields['show_speaker_socials']) && $acf_fields['show_speaker_socials'] !== '0') : ?>
                             data-social-linkedin="<?php echo esc_attr($acf_fields['linkedin']); ?>"
                             data-social-x="<?php echo esc_attr($acf_fields['twitter']); ?>"
                             <?php endif; ?>
                             data-description="<?php echo esc_attr(apply_filters('the_content', get_post_field('post_content', $speaker->ID))); ?>"
                             data-speaker-type="<?php echo esc_attr($primary_role_name); ?>"
                             data-sessions="<?php echo esc_attr(json_encode($sessions_data)); ?>">
                             <div class="speaker-image-wrapper" style="background-image: url('<?php echo esc_url($background_texture); ?>');">
                                <img src="<?php echo $speaker_image; ?>" alt="<?php echo esc_attr($speaker->post_title); ?>" class="speaker-image">
                                <?php if ($company_logo) : ?>
                                    <div class="company-logo-overlay">
                                        <img src="<?php echo $company_logo; ?>" alt="Company Logo">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="speaker-info">
                                <?php if ( !empty($acf_fields['first_name']) && !empty($acf_fields['last_name']) ) : ?>
                                <div class="speaker-info-name"><?php echo esc_html($acf_fields['first_name'] . ' ' . $acf_fields['last_name']); ?></div>
                                <?php else : ?>
                                <div class="speaker-info-name"><?php echo esc_html($speaker->post_title); ?></div>
                                <?php endif; ?>
                                <div class="speaker-info-job"><?php echo esc_html($acf_fields['job_title']); ?></div>
                                <div class="speaker-info-company"><?php echo esc_html($acf_fields['company']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal Structure -->
<div class="speaker-modal hidden" id="speaker-modal">
    <div class="speaker-modal-content">
        <button class="speaker-modal-close">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                <path d="M8.53268 25.3332L6.66602 23.4665L14.1327 15.9998L6.66602 8.53317L8.53268 6.6665L15.9993 14.1332L23.466 6.6665L25.3327 8.53317L17.866 15.9998L25.3327 23.4665L23.466 25.3332L15.9993 17.8665L8.53268 25.3332Z" fill="#333333"/>
            </svg>
        </button>
        <div class="speaker-modal-header">
            <!-- Modal header injected here -->
        </div>
        <div class="speaker-modal-body">
            <!-- Modal body injected here -->
        </div>
        <div class="speaker-scroll-prompt-arrow at-bottom">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                <path d="M19.9997 26.2778L26.2776 19.9999L19.9997 13.722L18.0551 15.6666L20.9997 18.6112H13.6109V21.3887H20.9997L18.0551 24.3333L19.9997 26.2778ZM19.9997 36.6666C17.7127 36.6666 15.5554 36.2291 13.5276 35.3541C11.4998 34.4791 9.7312 33.287 8.22176 31.7778C6.71259 30.2684 5.52051 28.4998 4.64551 26.472C3.77051 24.4442 3.33301 22.2869 3.33301 19.9999C3.33301 17.6944 3.77051 15.5277 4.64551 13.4999C5.52051 11.4721 6.71259 9.70825 8.22176 8.20825C9.7312 6.70825 11.4998 5.52075 13.5276 4.64575C15.5554 3.77075 17.7127 3.33325 19.9997 3.33325C22.3052 3.33325 24.4719 3.77075 26.4997 4.64575C28.5275 5.52075 30.2913 6.70825 31.7913 8.20825C33.2913 9.70825 34.4788 11.4721 35.3538 13.4999C36.2288 15.5277 36.6663 17.6944 36.6663 19.9999C36.6663 22.2869 36.2288 24.4442 35.3538 26.472C34.4788 28.4998 33.2913 30.2684 31.7913 31.7778C30.2913 33.287 28.5275 34.4791 26.4997 35.3541C24.4719 36.2291 22.3052 36.6666 19.9997 36.6666ZM19.9997 33.8887C23.87 33.8887 27.1523 32.5369 29.8468 29.8333C32.5412 27.1296 33.8884 23.8519 33.8884 19.9999C33.8884 16.1296 32.5412 12.8473 29.8468 10.1528C27.1523 7.45839 23.87 6.11117 19.9997 6.11117C16.1477 6.11117 12.87 7.45839 10.1663 10.1528C7.46273 12.8473 6.11092 16.1296 6.11092 19.9999C6.11092 23.8519 7.46273 27.1296 10.1663 29.8333C12.87 32.5369 16.1477 33.8887 19.9997 33.8887Z" fill="#121212"/>
            </svg>
        </div>
        <?php if ($registrationOpen) : ?>
        <div class="speaker-modal-footer">
            <button>Register now</button>
        </div>
        <?php endif; ?>
    </div>
</div>

