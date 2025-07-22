<?php

/**
 * Speaker Block Rendering
 * 
 * This block displays speakers grouped by Award or Role.
 * 
 * ---
 * 
 * ✅ AWARD MODE:
 * - Pulls from `awards_received` repeater on Speaker posts.
 * - Each row: `award_name` (term), `year_awarded` (term), `rank` (number).
 * - Only show if `award_name` matches a block tab's taxonomy value **and** `year_awarded` matches one of the `target_years`.
 * - Speakers in each award group are sorted by ascending `rank` (1 = highest).
 * 
 * ✅ ROLE MODE:
 * - Pulls from `primary_speaker_role` (term) and `additional_speaker_roles` (array of term IDs).
 * - Match against block's role `role_display_groups` terms (in order).
 * - Use `primary_speaker_role` if it matches; otherwise, fall back to first matching `additional_speaker_roles`.
 * - Must also match one of the `event_years` (term IDs) selected in `target_years`.
 */

/**
 * Speaker Block Rendering
 */

// Block Component Fields
$block_title       = get_field('title');
$block_subtitle    = get_field('subtitle');
$cta_text = get_field('cta_text');
$cta_link = get_acf_link(get_field('cta_link'));

// Block Dynamic Options
$show_tabs         = get_field('show_tabs');
$allow_duplicates  = get_field('allow_duplicate_roles') === true;
$display_group_header = get_field('display_group_header');
$click_behavior = get_field('click_behavior');
$year_dropdown_enabled = get_field('show_year_dropdown');

// Population Logic Fields
$taxonomy_source   = get_field('taxonomy_source'); // 'award' or 'role'
$display_group_config        = $taxonomy_source === 'award'
    ? get_field('award_display_groups')
    : get_field('role_display_groups');

// used for either year dropdown (multi-year "IN" comparrison) or no year dropdown (single year "LIKE" comparrison)
$meta_year_query = [];
// stored and used for query and post-query speaker array organizing 
$dropdown_years_terms = [];
$available_year_ids = [];
// used as reference for qulifying speaker groups to display on the FE - will always be a single year
$active_year_id = null;

if ($year_dropdown_enabled) {
    $dropdown_years_terms = get_terms([
        'taxonomy'   => 'event-year',
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'DESC',
    ]);

    if (!is_wp_error($dropdown_years_terms)) {
        $available_year_ids = array_map(function($term) {
            return is_object($term) ? $term->term_id : (int) $term;
        }, $dropdown_years_terms);

        $meta_year_query[] = [
            'key'     => 'event_years',
            'value'   => $available_year_ids,
            'compare' => 'IN',
        ];

        $active_year_id = $available_year_ids[0] ?? null;
    }

} else {
    $selected_year_term = get_field('target_year');
    $selected_year_id = is_object($selected_year_term) ? $selected_year_term->term_id : (int) $selected_year_term;

    if ($selected_year_id) {
        $meta_year_query[] = [
            'key'     => 'event_years',
            'value'   => $selected_year_id,
            'compare' => 'LIKE',
        ];

        $available_year_ids = [$selected_year_id];
        $active_year_id = $selected_year_id;
    }
}



// Style Variables
$speaker_background_texture = get_field('speaker_background_texture', 'option');
$highlight_speaker_background_texture = get_field('highlight_speaker_background_texture', 'option');

//BUTTON CSS
$btn_style = get_field('button_style') ?: 'default';
$btn_class = '';
$btn_inline_styles = '';
if ($btn_style === 'custom') {

    $custom_bg     = get_field('button_color') ?: '#121212';
    $custom_border = get_field('button_border_color') ?: '#121212';
    $custom_text   = get_field('button_text_color') ?: '#FFFFFF';

    $btn_class = 'btn--custom';

    $btn_inline_styles .= 'background-color: ' . esc_attr($custom_bg) . ';';
    $btn_inline_styles .= 'border: 1px solid ' . esc_attr($custom_border) . ';';
    $btn_inline_styles .= 'color: ' . esc_attr($custom_text) . ';';
} elseif ($btn_style) {
    $btn_class = 'btn--' . $btn_style;
}

// SPEAKER POPULATION LOGIC
// define the global array that speakers will be filtered into
/* 
if award:
    [award_id][year_id]

if role:
    [role_id][year_id]
*/
// $qualified_speakers = [];
$qualified_speakers_by_year = [];

// Collect all valid term IDs from tab_config
$tab_term_ids = array_map(function ($tab) {
    $val = $tab['taxonomy_value'];
    return is_object($val) && isset($val->term_id) ? $val->term_id : (int) $val;
}, $display_group_config);


$speaker_query = new WP_Query([
    'post_type'      => 'speaker',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'meta_query'     => $meta_year_query
]);

if ($speaker_query->have_posts()) {
    while ($speaker_query->have_posts()) {
        $speaker_query->the_post();
        $speaker_id = get_the_ID();

        // AWARD FILTRATION
        if ($taxonomy_source === 'award') {
            if (have_rows('awards_received', $speaker_id)) {
                while (have_rows('awards_received', $speaker_id)) {
                    the_row();
                    $award_term = get_sub_field('award_name');
                    $year_term  = get_sub_field('year_awarded');
                    $rank       = (int) get_sub_field('award_rank');

                    $award_id = is_object($award_term) ? $award_term->term_id : (int) $award_term;
                    $year_id  = is_object($year_term) ? $year_term->term_id : (int) $year_term;

                    if (
                        $award_term && $year_term &&
                        in_array($award_id, $tab_term_ids) &&
                        (
                            ($year_dropdown_enabled && in_array($year_id, $available_year_ids)) ||
                            (!$year_dropdown_enabled && $year_id === $selected_year_id)
                        )
                    ) {
                        $qualified_speakers_by_year[$year_id][$award_id][] = [
                            'id' => $speaker_id,
                            'rank' => $rank,
                            'last_name' => get_field('last_name', $speaker_id)
                        ];

                        $speaker_name = get_the_title($speaker_id);
                        error_log("AWARD MATCH | $speaker_name (#$speaker_id) added to year $year_id, award $award_id");
                    }
                }
            }
        }


        // ROLE FILTRATION
        if ($taxonomy_source === 'role') {
            if (have_rows('speaker_roles', $speaker_id)) {
                while (have_rows('speaker_roles', $speaker_id)) {
                    the_row();
                    $year_term = get_sub_field('active_role_year');
                    $year_id = is_object($year_term) ? $year_term->term_id : (int) $year_term;

                    // Skip if year doesn't match current view
                    if (
                        ($year_dropdown_enabled && !in_array($year_id, $available_year_ids)) ||
                        (!$year_dropdown_enabled && $year_id !== $selected_year_id)
                    ) continue;

                    $primary_role = get_sub_field('primary_role');
                    $additional_roles = get_sub_field('additional_roles');

                    $already_assigned = [];

                    $matched = false;

                    // Check primary role first
                    $primary_id = is_object($primary_role) ? $primary_role->term_id : (int) $primary_role;
                    if (in_array($primary_id, $tab_term_ids)) {
                        $qualified_speakers_by_year[$year_id][$primary_id][] = [
                            'id' => $speaker_id,
                            'last_name' => get_field('last_name', $speaker_id),
                        ];
                        $speaker_name = get_the_title($speaker_id);
                        error_log("PRIMARY ROLE MATCH | $speaker_name (#$speaker_id) added to year $year_id, Primary Role $primary_id,");
                        $already_assigned[] = $primary_id;
                        $matched = true;

                        if (!$allow_duplicates) continue 2; // Move to next speaker
                    }

                    // Then check additional roles
                    if (is_array($additional_roles)) {
                        foreach ($additional_roles as $role_term) {
                            $role_id = is_object($role_term) ? $role_term->term_id : (int) $role_term;

                            if (
                                in_array($role_id, $tab_term_ids) &&
                                !in_array($role_id, $already_assigned)
                            ) {
                                $qualified_speakers_by_year[$year_id][$role_id][] = [
                                    'id' => $speaker_id,
                                    'last_name' => get_field('last_name', $speaker_id),
                                ];
                                $speaker_name = get_the_title($speaker_id);
                                error_log("ADDITIONAL ROLE MATCH | $speaker_name (#$speaker_id) added to year $year_id, Additional Role $role_id");
                                $already_assigned[] = $role_id;

                                if (!$allow_duplicates && !$matched) break; // stop after first valid match
                            }
                        }
                    }
                }
            }
        }
    }
    wp_reset_postdata();
}
?>

<section class="speaker-block">
    <div class="block-header">
        <?php if ($block_title): ?><div class="block-title"><?php echo esc_html($block_title); ?></div><?php endif; ?>
        <?php if ($block_subtitle): ?><p><?php echo esc_html($block_subtitle); ?></p><?php endif; ?>
    </div>

    <?php if ($year_dropdown_enabled): ?>
        <div class="year-dropdown-wrapper">
            <div>
                Viewing&nbsp;
                <?php echo esc_html($taxonomy_source === 'award' ? 'Honorees' : 'Speakers'); ?>
                &nbsp;from
            </div>
            <select class="year-dropdown" id="speaker-year-selector">
                <?php foreach ($dropdown_years_terms as $dropdown_year): ?>
                    <option value="<?php echo esc_attr($dropdown_year->term_id); ?>">
                        <?php echo esc_html($dropdown_year->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <?php if (!empty($display_group_config)): ?>
        <?php if ($show_tabs): ?>
            <div class="tab-buttons">
                <?php foreach ($display_group_config as $index => $tab): ?>
                    <button class="tab-button" data-tab="<?php echo esc_attr($index); ?>">
                        <?php echo esc_html($tab['custom_display_title']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="<?php echo $show_tabs ? 'tab-panels' : 'taxonomy-groups'; ?>">
            <?php
            foreach ($available_year_ids as $year_id):
                foreach ($display_group_config as $index => $tab):
                    $term      = $tab['taxonomy_value'];
                    $term_id   = (is_object($term) && property_exists($term, 'term_id')) ? $term->term_id : (int) $term;
                    $term_name = (is_object($term) && property_exists($term, 'name')) ? $term->name : '';
                    $term_custom_title = $tab['custom_display_title'] ?: $term_name;

                    $taxonomy_group_metadata = [
                        'term_id' => $term_id,
                        'term_name' => $term_name,
                        'term_custom_title' => $term_custom_title,
                        'taxonomy_source' => $taxonomy_source,
                        'year_id' => $year_id,
                        'click_behavior' => $click_behavior,
                    ];

                    $qualified_speakers = [];
                    $speaker_ranks = [];

                    if (isset($qualified_speakers_by_year[$year_id][$term_id])) {
                        $qualified_speakers = $qualified_speakers_by_year[$year_id][$term_id];

                        if ($taxonomy_source === 'award') {
                            usort($qualified_speakers, function ($a, $b) {
                                return $a['rank'] <=> $b['rank'];
                            });
                            $speaker_ranks = array_column($qualified_speakers, 'rank', 'id');
                            $qualified_speakers = array_column($qualified_speakers, 'id');
                        }

                        if ($taxonomy_source === 'role') {
                            usort($qualified_speakers, function ($a, $b) {
                                return strcmp($a['last_name'], $b['last_name']);
                            });
                            $qualified_speakers = array_column($qualified_speakers, 'id');
                        }
                    }
            ?>
                    <div class="group-wrapper <?php echo $show_tabs ? 'speaker-group-tab' : 'speaker-group-list'; ?>" data-tab-index="<?php echo esc_attr($index); ?>" data-group-info='<?php echo json_encode($taxonomy_group_metadata); ?>'>
                        <?php if ($display_group_header): ?>
                            <div class="list-grid-title">
                                <div class="taxonomy-label"><?php echo esc_html($term_custom_title); ?></div>
                            </div>
                        <?php endif; ?>
                        <div class="speaker-grid">
                            <?php if (!empty($qualified_speakers)): ?>
                                <?php foreach ($qualified_speakers as $speaker_id): ?>
                                    <?php
                                    $acf_fields = get_fields($speaker_id);
                                    $first_name = $acf_fields['first_name'] ?? '';
                                    $last_name = $acf_fields['last_name'] ?? '';
                                    $job_title = $acf_fields['job_title'] ?? '';
                                    $company = $acf_fields['company'] ?? '';
                                    $email = $acf_fields['email'] ?? '';
                                    $linkedin = $acf_fields['linkedin'] ?? '';
                                    $twitter = $acf_fields['twitter'] ?? '';
                                    $description = apply_filters('the_content', get_post_field('post_content', $speaker_id));
                                    $company_logo = !empty($acf_fields['company_logo']) ? esc_url($acf_fields['company_logo']) : null;
                                    $speaker_permalink = get_permalink($speaker_id);
                                    $speaker_slug = get_post_field('post_name', $speaker_id);
                                    $primary_role_id = $acf_fields['primary_speaker_role'] ?? null;
                                    $primary_role_name = $primary_role_id ? get_term($primary_role_id)->name : null;
                                    $background_texture = ($primary_role_name === 'Keynote') ? $highlight_speaker_background_texture : $speaker_background_texture;
                                    $speaker_image_raw = $acf_fields['speaker_image'] ?? '';
                                    $speaker_image = !empty($speaker_image_raw) ? esc_url($speaker_image_raw) : esc_url($background_texture);

                                    $awards_data = [];
                                    if (have_rows('awards_received', $speaker_id)) {
                                        while (have_rows('awards_received', $speaker_id)) {
                                            the_row();
                                            $award_id = get_sub_field('award_name');
                                            $year_id = get_sub_field('year_awarded');
                                            $rank = get_sub_field('award_rank');
                                            $awards_data[] = [
                                                'name' => $award_id ? get_term($award_id)->name : '',
                                                'year' => $year_id ? get_term($year_id)->name : '',
                                                'year_id' => $year_id,
                                                'rank' => $rank ?? null,
                                            ];
                                        }
                                    }

                                    $sessions_data = [];
                                    $linked_sessions = new WP_Query([
                                        'post_type' => 'session',
                                        'post_status' => 'publish',
                                        'meta_query' => [
                                            'relation' => 'AND',
                                            [
                                                'key' => 'speakers',
                                                'value' => '"' . $speaker_id . '"',
                                                'compare' => 'LIKE'
                                            ],
                                            [
                                                'key' => 'session_date',
                                                'compare' => 'EXISTS',
                                                'type' => 'DATE'
                                            ],
                                            [
                                                'key' => 'start_time',
                                                'compare' => 'EXISTS',
                                                'type' => 'TIME'
                                            ],
                                            [
                                                'relation' => 'OR',
                                                [
                                                    'key' => 'hide_from_dynamic_results',
                                                    'compare' => 'NOT EXISTS'
                                                ],
                                                [
                                                    'key' => 'hide_from_dynamic_results',
                                                    'value' => 0,
                                                    'compare' => '=',
                                                    'type' => 'NUMERIC'
                                                ]
                                            ]
                                        ],
                                        'orderby' => [
                                            'session_date' => 'ASC',
                                            'start_time' => 'ASC'
                                        ]
                                    ]);

                                    if ($linked_sessions->have_posts()) {
                                        while ($linked_sessions->have_posts()) {
                                            $linked_sessions->the_post();
                                            $sessions_data[] = [
                                                'title' => get_the_title(),
                                                'id' => get_the_ID(),
                                                'date' => get_field('session_date'),
                                                'startTime' => get_field('start_time'),
                                                'endTime' => get_field('end_time'),
                                                'location' => get_field('location'),
                                                'link' => get_permalink()
                                            ];
                                        }
                                        wp_reset_postdata();
                                    }

                                    $speaker_data = [
                                        'id' => $speaker_id,
                                        'slug' => $speaker_slug,
                                        'name' => get_the_title($speaker_id),
                                        'first_name' => $first_name,
                                        'last_name' => $last_name,
                                        'job_title' => $job_title,
                                        'company' => $company,
                                        'email' => $email,
                                        'linkedin' => $linkedin,
                                        'twitter' => $twitter,
                                        'description' => $description,
                                        'company_logo' => $company_logo,
                                        'image' => $speaker_image,
                                        'background' => $background_texture,
                                        'speaker_type' => $primary_role_name,
                                        'awards' => $awards_data,
                                        'sessions' => $sessions_data,
                                        'permalink' => $speaker_permalink
                                    ];

                                    ?>
                                    <div class="speaker-card" data-speaker-info='<?php echo json_encode($speaker_data); ?>'>
                                        <div class="speaker-image-wrapper" style="background-image: url('<?php echo esc_url($background_texture); ?>');">
                                            <?php if ($speaker_image): ?>
                                                <img src="<?php echo esc_url($speaker_image); ?>" alt="<?php echo esc_attr(get_the_title($speaker_id)); ?>">
                                            <?php endif; ?>

                                            <?php if (!empty($speaker_ranks[$speaker_id])): ?>
                                                <div class="speaker-image-overlay rank-box"><span><?php echo esc_html($speaker_ranks[$speaker_id]); ?></span></div>
                                            <?php elseif ($company_logo): ?>
                                                <div class="speaker-image-overlay company-logo">
                                                    <img src="<?php echo esc_url($company_logo); ?>" alt="Company Logo">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="speaker-info">
                                            <div class="speaker-info-name">
                                                <?php echo esc_html($first_name && $last_name ? "$first_name $last_name" : get_the_title($speaker_id)); ?>
                                            </div>
                                            <div class="speaker-info-job"><?php echo esc_html($job_title); ?></div>
                                            <div class="speaker-info-company"><?php echo esc_html($company); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="no-speakers-msg">No speakers found for this category.</p>
                            <?php endif; ?>
                        </div>
                    </div>
            <?php endforeach;
            endforeach;
            ?>
        </div>
    <?php endif; ?>

    <?php if ($cta_link): ?>
        <div class="cta-wrapper">
            <a class="<?php echo esc_attr($btn_class); ?>" href="<?php echo esc_url($cta_link['url']); ?>" target="<?php echo esc_attr($cta_link['target']); ?>" <?php if (!empty($btn_inline_styles)): ?>style="<?php echo esc_attr($btn_inline_styles); ?>" <?php endif; ?>>
                <?php echo esc_html($cta_text); ?>
            </a>
        </div>
    <?php endif; ?>

    <div class="speaker-modal"></div>
</section>