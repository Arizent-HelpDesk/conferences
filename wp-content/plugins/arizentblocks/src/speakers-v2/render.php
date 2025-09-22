<?php
/* FUNCTIONS */
if (!function_exists('get_speaker_sessions_for_year')) {
    function get_speaker_sessions_for_year($speaker_id, $year_id) {
        $query = new WP_Query([
            'post_type'      => 'session',
            'post_status'    => 'publish',
            'meta_query'     => [
                'relation' => 'AND',
                'speaker_clause' => array(
                    'key' => 'speakers', // ACF field name
                    'value' => '"' . $speaker_id . '"', // Serialized format
                    'compare' => 'LIKE',
                ),
                'year_clause' => array(
                    'key'     => 'session_event_year',
                    'value'   => $year_id,
                    'compare' => '=',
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
            ],
            'orderby' => array(
                'date_clause' => 'ASC',
                'time_clause' => 'ASC',
            ),
        ]);

        $sessions = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $id = get_the_ID();
                $sessions[] = [
                    'title'     => get_the_title(),
                    'id'        => $id,
                    'date'      => get_field('session_date', $id),
                    'startTime' => get_field('start_time', $id),
                    'endTime'   => get_field('end_time', $id),
                    'location'  => get_field('location', $id),
                    'link'      => get_permalink($id),
                ];
            }
            wp_reset_postdata();
        }

        return $sessions;
    }
}

if (!function_exists('get_speaker_background_texture')) {
    function get_speaker_background_texture($primary_term, $highlight_texture, $default_texture) {
        if ($primary_term instanceof WP_Term && strtolower($primary_term->name) === 'keynote') {
            return $highlight_texture;
        }
        return $default_texture;
    }
}

/**
 * Speaker Group Display Block
 */

// === Define block field variables ===
$block_title = get_field('title') ?? null;
$block_subtitle = get_field('subtitle') ?? null;
$block_subtitle_wysiwyg = get_field('subtitle_wysiwyg') ?? null;

// === Button Variables ===
$cta_copy = get_field('cta_text') ?: '';
$cta_link = get_acf_link(get_field('cta_link'));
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

// Get the block anchor ID (if set)
$anchor = !empty($block['anchor']) ? esc_attr($block['anchor']) : '';

// Add a default ID if no anchor is provided
if (!$anchor) {
    $anchor = 'block-' . $block['id'];
}

// Get padding values from the block editor
$padding_top = isset($block['style']['spacing']['padding']['top']) ? esc_attr($block['style']['spacing']['padding']['top']) : '';
$padding_bottom = isset($block['style']['spacing']['padding']['bottom']) ? esc_attr($block['style']['spacing']['padding']['bottom']) : '';
$inline_styles = '';
// Only add padding if it exists
if (!empty($padding_top)) {
    $inline_styles .= ' padding-top: ' . esc_attr($padding_top) . ';';
}
if (!empty($padding_bottom)) {
    $inline_styles .= ' padding-bottom: ' . esc_attr($padding_bottom) . ';';
}


$population_method = get_field('population_method') ?? 'all';
$taxonomy_source = get_field('taxonomy_source') ?? 'none';

$show_year_dropdown = get_field('show_year_dropdown') ?? false;
$target_year = get_field('target_year');
$max_count = get_field('max_count') ?? null;

$click_behavior = get_field('click_behavior') ?? 'modal';
$show_sessions = get_field('show_sessions');
$modal_header_text_color = get_field('modal_header_text_color') ?? '#FFFFFF';
$show_sessions = is_null($show_sessions) ? true : (bool) $show_sessions;
$tabbed_display = get_field('show_tabs') ?? false;
$show_search = get_field('show_search') ?? false;
if ($tabbed_display) {
    $show_search = false;
}

$group_all = get_field('group_all') ?? false;
if ($tabbed_display || $population_method !== 'all' || $taxonomy_source === 'award') {
    $group_all = false;
}
$display_group_header = get_field('display_group_header') ?? true;
$allow_duplicates = get_field('allow_duplicate_roles') ?? false;

$manual_speakers = get_field('manual_speaker_selection') ?? [];
$role_display_groups = ($taxonomy_source === 'role') ? get_field('role_display_groups') : [];
$award_display_groups = ($taxonomy_source === 'award') ? get_field('award_display_groups') : [];

// GLOBAL VARIABLES
$speaker_background_texture = get_field('speaker_background_texture', 'option');
$highlight_speaker_background_texture = get_field('highlight_speaker_background_texture', 'option');
$speaker_silhouette = get_field('speaker_silhouette', 'option');
$facebook_social_icon = get_field('facebook_social_icon', 'option');
$linkedin_social_icon = get_field('linkedin_social_icon', 'option');
$x_social_icon = get_field('x_social_icon', 'option');
$social_icons = [
    'linkedin' => $linkedin_social_icon,
    'facebook' => $facebook_social_icon,
    'x' => $x_social_icon,
];
$registration_open = get_field('registration_open', 'option');

// Optional global control: denylist of award/year groups (embargo)
// Marketing configures rows with 'embargo_award' (award taxonomy)
// and 'embargo_year' (event-year taxonomy).
$embargoed_award_year_pairs = get_field('embargoed_award_year_groups', 'option') ?: [];

// Prepare a lightweight list of embargoed award/year pairs for front-end filtering (modal)
$embargo_pairs = [];
if (!empty($embargoed_award_year_pairs)) {
    $extract_term_id = function ($value, $taxonomy) {
        if ($value instanceof WP_Term) return intval($value->term_id);
        if (is_object($value) && isset($value->term_id)) return intval($value->term_id);
        if (is_numeric($value)) return intval($value);
        $term = get_term($value, $taxonomy);
        return ($term && !is_wp_error($term)) ? intval($term->term_id) : null;
    };

    foreach ((array) $embargoed_award_year_pairs as $row) {
        $aid = $extract_term_id($row['embargo_award'] ?? null, 'award');
        $yid = $extract_term_id($row['embargo_year'] ?? null, 'event-year');
        if ($aid && $yid) {
            $embargo_pairs[] = ['award' => $aid, 'year' => $yid];
        }
    }
}

/**
 * Returns embargo status for an award/year pair using a denylist.
 */
if (!function_exists('arizentblocks_get_embargo_status')) {
function arizentblocks_get_embargo_status($award_term_id, $year_term_id, $embargoed_pairs = []) {
    $extract_term_id = function ($value, $taxonomy) {
        if ($value instanceof WP_Term) return intval($value->term_id);
        if (is_object($value) && isset($value->term_id)) return intval($value->term_id);
        if (is_numeric($value)) return intval($value);
        $term = get_term($value, $taxonomy);
        return ($term && !is_wp_error($term)) ? intval($term->term_id) : null;
    };

    foreach ((array) $embargoed_pairs as $row) {
        $row_award_id = $extract_term_id($row['embargo_award'] ?? null, 'award');
        $row_year_id  = $extract_term_id($row['embargo_year'] ?? null, 'event-year');
        if (!$row_award_id || !$row_year_id) continue;
        if (intval($row_award_id) === intval($award_term_id) && intval($row_year_id) === intval($year_term_id)) {
            $lift_raw = isset($row['embargo_lift_date']) ? trim((string) $row['embargo_lift_date']) : '';
            $lift_ts = $lift_raw !== '' ? strtotime($lift_raw) : null; // display only
            return ['embargoed' => true, 'lift_ts' => $lift_ts ?: null];
        }
    }

    return ['embargoed' => false, 'lift_ts' => null];
}
}

$display_groups = [];
$allowed_term_ids = [];

// === Build display groups and term filter list ===
if ($taxonomy_source === 'award') {
    foreach ($award_display_groups as $item) {
        $term_id = is_object($item['taxonomy_value']) ? $item['taxonomy_value']->term_id : $item['taxonomy_value'];
        $term_obj = get_term($term_id, 'award');
        if ($term_obj && !is_wp_error($term_obj)) {
            // Capture dedicated CTA fields for this award display group
            $group_cta_link = isset($item['dedicated_tab_page_link']) ? get_acf_link($item['dedicated_tab_page_link']) : null;
            $group_cta_text = $item['dedicated_tab_page_cta_copy'] ?? '';
            $display_groups[$term_id] = [
                'label' => $item['custom_display_title'] ?: $term_obj->name,
                'term_name' => $term_obj->name,
                // Optional per-tab CTA override
                'cta_link' => $group_cta_link,
                'cta_text' => $group_cta_text,
            ];
            $allowed_term_ids[] = $term_id;
        }
    }
} elseif ($taxonomy_source === 'role') {
    foreach ($role_display_groups as $item) {
        $term_id = is_object($item['taxonomy_value']) ? $item['taxonomy_value']->term_id : $item['taxonomy_value'];
        $term_obj = get_term($term_id, 'speaker_role');
        if ($term_obj && !is_wp_error($term_obj)) {
            $display_groups[$term_id] = [
                'label' => $item['custom_display_title'] ?: $term_obj->name,
                'term_name' => $term_obj->name,
            ];
            $allowed_term_ids[] = $term_id;
        }
    }
}

// Determine if any award group provides a dedicated CTA link
$any_group_cta = false;
if ($taxonomy_source === 'award' && !empty($display_groups)) {
    foreach ($display_groups as $dg) {
        if (!empty($dg['cta_link']['url'])) { $any_group_cta = true; break; }
    }
}

$available_years = [];
$active_year_ids = [];
$year_mode = 'single';

if ($population_method === 'all' && $show_year_dropdown) {
    $year_mode = 'dropdown';
    $selected_years = get_field('target_dropdown_years') ?: [];

    $available_years = array_map(function ($year) {
        return is_object($year) ? $year : get_term($year, 'event-year');
    }, $selected_years);

    usort($available_years, fn($a, $b) => intval($b->name) - intval($a->name));
    $active_year_ids = array_map(fn($term) => $term->term_id, $available_years);
} elseif ($target_year) {
    $available_years = [$target_year];
    $active_year_ids = [$target_year->term_id];
}

$block_obj = [
    'click_behavior' => $click_behavior,
    'max_count' => $max_count,
    'show_year_dropdown' => $show_year_dropdown,
    'all_targeted_years' => $active_year_ids,
    'show_tabs' => $tabbed_display,
    'show_search' => $show_search,
    'population_method' => $population_method,
    'taxonomy_source' => $taxonomy_source,
    'group_all' => $group_all,
    'allow_duplicates' => $allow_duplicates,
    'social_icons' => $social_icons,
    'regstration_open' => $registration_open,
    'show_sessions' => $show_sessions,
    'modal_header_text_color' => $modal_header_text_color,
    'embargo_pairs' => $embargo_pairs,
];

$qualified_speakers_by_year = [];
$embargo_notices = [];
$all_speakers = get_posts([
    'post_type' => 'speaker',
    'posts_per_page' => -1,
    'post_status' => 'publish',
]);

// Ensure year panels render even if all groups are embargoed (no speakers yet)
if (!empty($active_year_ids)) {
    foreach ($active_year_ids as $yid) {
        if (!isset($qualified_speakers_by_year[$yid])) {
            $qualified_speakers_by_year[$yid] = [];
        }
    }
}

// Pre-populate embargo notices for configured award groups with no speakers yet
if ($taxonomy_source === 'award' && !empty($display_groups) && !empty($active_year_ids)) {
    foreach ($active_year_ids as $yid) {
        foreach ($display_groups as $award_term_id => $group_info) {
            $embargo = arizentblocks_get_embargo_status($award_term_id, $yid, $embargoed_award_year_pairs);
            if ($embargo['embargoed']) {
                if (!isset($embargo_notices[$yid][$award_term_id])) {
                    $embargo_notices[$yid][$award_term_id] = [
                        'lift_ts' => $embargo['lift_ts'],
                        'award_term_name' => $group_info['term_name'] ?? $group_info['label'] ?? '',
                    ];
                }
            }
        }
    }
}

if ($population_method === 'all') {
    foreach ($all_speakers as $speaker) {
        $speaker_id = $speaker->ID;
        $name = get_the_title($speaker_id);
        $slug = get_post_field('post_name', $speaker_id);
        $permalink = get_permalink($speaker_id);
        $first_name = get_field('first_name', $speaker_id);
        $last_name = get_field('last_name', $speaker_id);
        $job_title = get_field('job_title', $speaker_id);
        $company = get_field('company', $speaker_id);
        $company_logo = get_field('company_logo', $speaker_id);
        $speaker_description = apply_filters('the_content', get_post_field('post_content', $speaker->ID));
        $speaker_image_raw = get_field('speaker_image', $speaker_id) ?? '';
        $speaker_image = !empty($speaker_image_raw) ? esc_url($speaker_image_raw) : esc_url($speaker_silhouette);
        $show_email = get_field('display_email_on_website', $speaker_id);
        $email = $show_email ? get_field('email', $speaker_id) : '';
        $show_socials = get_field('show_speaker_socials', $speaker_id);
        $socials = [];
        if ($show_socials) {
            $socials = [
                'linkedin' => get_field('linkedin', $speaker_id),
                'twitter' => get_field('twitter', $speaker_id),
            ];
        }
        $featured = get_field('featured_speaker', $speaker_id);
        $event_years = get_field('event_years', $speaker_id);
        $roles = get_field('speaker_roles', $speaker_id) ?: [];
        $awards = get_field('awards_received', $speaker_id) ?: [];

        $base_speaker_obj = [   
            'id' => $speaker_id,
            'name' => $name,
            'slug' => $slug,
            'permalink' => $permalink,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'job_title' => $job_title,
            'company' => $company,
            'company_logo' => $company_logo,
            'description' => $speaker_description,
            'speaker_image' =>  $speaker_image,
            'background_texture' => $speaker_background_texture,
            'email' => $email,
            'socials' => $socials,
            'featured' => $featured,
            'all_years' => $event_years,
            'all_awards' => $awards,
            'all_roles' => $roles,
        ];

        if ($population_method === 'manual' && !in_array($speaker_id, $manual_speakers)) continue;
        if ($population_method === 'featured' && !$featured) continue;

        $entry_year_ids = ($population_method === 'manual' || $population_method === 'random')
            ? [$target_year->term_id]
            : array_map(fn($y) => is_object($y) ? $y->term_id : (get_term($y, 'event-year')->term_id ?? null), (array) $event_years);

        foreach ($entry_year_ids as $year_id) {
            if (!in_array($year_id, $active_year_ids)) continue;
                if ($taxonomy_source === 'award') {
                    foreach ($awards as $award) {
                        $award_term = $award['award_name'] ?? null;
                        $award_year = $award['year_awarded'] ?? null;
                        $award_rank = $award['award_rank'] ?? null;
                        $award_editorial_link = $award['editorial_brand_award_highlight_link'] ?? null;
                        $award_profile = $award['award_profile'] ?? null;
                        $award_headshot = $award['award_headshot'] ?? null;
                        if (!$award_term || !in_array($award_term->term_id, $allowed_term_ids)) continue;
                        if (!is_object($award_year) || $award_year->term_id !== $year_id) continue;

                        // Global embargo check (with optional scheduled lift)
                        $embargo = arizentblocks_get_embargo_status($award_term->term_id, $year_id, $embargoed_award_year_pairs);
                        if ($embargo['embargoed']) {
                            $embargo_notices[$year_id][$award_term->term_id] = [
                                'lift_ts' => $embargo['lift_ts'],
                                'award_term_name' => $award_term->name,
                            ];
                            continue;
                        }

                        $speaker_obj = $base_speaker_obj;
                        $speaker_obj['award'] = [
                            'award_term' => $award_term,
                            'award_year' => $award_year,
                            'award_rank' => $award_rank,
                            'award_editorial_link' => $award_editorial_link,
                        ];
                        if (!empty($award_profile)) {
                            $speaker_obj['description'] = apply_filters('the_content', $award_profile);
                        }
                        if (!empty($award_headshot)) {
                            $override_url = is_array($award_headshot) ? ($award_headshot['url'] ?? '') : $award_headshot;
                            $override_url = esc_url($override_url);
                            if (!empty($override_url)) {
                                $speaker_obj['speaker_image'] = $override_url;
                            }
                        }

                        $speaker_obj['background_texture'] = $speaker_background_texture;
                        if ($show_sessions) {
                            $speaker_obj['sessions'] = get_speaker_sessions_for_year($speaker_id, $year_id);
                        }

                        $qualified_speakers_by_year[$year_id][$award_term->term_id][] = $speaker_obj;
                    }
                } elseif ($taxonomy_source === 'role') {
                    foreach ($roles as $role_entry) {
                        $primary = $role_entry['primary_role'] ?? null;
                        $additional = $role_entry['additional_roles'] ?? [];
                        $role_year = $role_entry['active_role_year'] ?? null;

                        if (!is_object($role_year) || $role_year->term_id !== $year_id) {
                            continue; // Year mismatch
                        }

                        $assigned = false;

                        // Check primary role
                        if ($primary instanceof WP_Term && in_array($primary->term_id, $allowed_term_ids)) {
                            // check if primary === 'keynote'
                            $speaker_obj = $base_speaker_obj;
                            $speaker_obj['role'] = [
                                'primary' => $primary,
                                'additional' => $additional,
                                'active_year' => $role_year,
                            ];
                            $speaker_obj['background_texture'] = get_speaker_background_texture($primary, $highlight_speaker_background_texture, $speaker_background_texture);
                            if ($show_sessions) {
                                $speaker_obj['sessions'] = get_speaker_sessions_for_year($speaker_id, $year_id);
                            }
                            $qualified_speakers_by_year[$year_id][$primary->term_id][] = $speaker_obj;
                            $assigned = true;
                            if (!$allow_duplicates) break;
                        }

                        // Check additional roles if not assigned yet or allow_duplicates
                        if ($allow_duplicates || !$assigned) {
                            foreach ($additional as $add_term) {
                                if ($add_term instanceof WP_Term && in_array($add_term->term_id, $allowed_term_ids)) {
                                    $speaker_obj = $base_speaker_obj;
                                    $speaker_obj['role'] = [
                                        'primary' => $primary ?? null,
                                        'additional' => $add_term ?? [],
                                        'active_year' => $role_year ?? null,
                                    ];
                                    $speaker_obj['background_texture'] = get_speaker_background_texture($primary, $highlight_speaker_background_texture, $speaker_background_texture);
                                    if ($show_sessions) {
                                        $speaker_obj['sessions'] = get_speaker_sessions_for_year($speaker_id, $year_id);
                                    }
                                    $qualified_speakers_by_year[$year_id][$add_term->term_id][] = $speaker_obj;
                                    if (!$allow_duplicates) break 2; // Exit both loops
                                }
                            }
                        }
                    }
                } else {
                    $speaker_obj = $base_speaker_obj;
                    $speaker_obj['background_texture'] = get_speaker_background_texture($primary, $highlight_speaker_background_texture, $speaker_background_texture);
                    if ($show_sessions) {
                        $speaker_obj['sessions'] = get_speaker_sessions_for_year($speaker_id, $year_id);
                    }
                    $qualified_speakers_by_year[$year_id][0][] = $speaker_obj;
                }
        }
    }
}

if ($population_method === 'random') {
    $qualified_speakers_by_year = [];

    $random_year_id = $target_year ? $target_year->term_id : 0;
    $all = [];

    foreach ($all_speakers as $speaker) {
        $speaker_id = $speaker->ID;
        $featured = get_field('featured_speaker', $speaker_id);
        $event_years = get_field('event_years', $speaker_id);

        // Only include speakers who have a year in the active year list
        $entry_year_ids = array_map(
            fn($y) => is_object($y) ? $y->term_id : (get_term($y, 'event-year')->term_id ?? null),
            (array) $event_years
        );

        if (!in_array($random_year_id, $entry_year_ids, true)) {
            continue;
        }

        $name = get_the_title($speaker_id);
        $slug = get_post_field('post_name', $speaker_id);
        $permalink = get_permalink($speaker_id);
        $first_name = get_field('first_name', $speaker_id);
        $last_name = get_field('last_name', $speaker_id);
        $job_title = get_field('job_title', $speaker_id);
        $company = get_field('company', $speaker_id);
        $company_logo = get_field('company_logo', $speaker_id);
        $speaker_description = apply_filters('the_content', get_post_field('post_content', $speaker_id));
        $speaker_image_raw = get_field('speaker_image', $speaker_id) ?? '';
        $speaker_image = !empty($speaker_image_raw) ? esc_url($speaker_image_raw) : esc_url($speaker_silhouette);
        $show_email = get_field('display_email_on_website', $speaker_id);
        $email = $show_email ? get_field('email', $speaker_id) : '';
        $show_socials = get_field('show_speaker_socials', $speaker_id);
        $socials = [];
        if ($show_socials) {
            $socials = [
                'linkedin' => get_field('linkedin', $speaker_id),
                'twitter' => get_field('twitter', $speaker_id),
            ];
        }
        $roles = get_field('speaker_roles', $speaker_id) ?: [];
        $awards = get_field('awards_received', $speaker_id) ?: [];

        $all[] = [
            'id' => $speaker_id,
            'name' => $name,
            'slug' => $slug,
            'permalink' => $permalink,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'job_title' => $job_title,
            'company' => $company,
            'company_logo' => $company_logo,
            'description' => $speaker_description,
            'speaker_image' =>  $speaker_image,
            'background_texture' => $speaker_background_texture,
            'email' => $email,
            'socials' => $socials,
            'featured' => $featured,
            'all_years' => $event_years,
            'all_awards' => $awards,
            'all_roles' => $roles,
        ];
    }

    shuffle($all);
    $max_count = !empty($max_count) && is_numeric($max_count) ? intval($max_count) : 8;
    $slice = array_slice($all, 0, intval($max_count));
    $qualified_speakers_by_year[$random_year_id][0] = $slice;

    $display_groups = [
        0 => [
            'label' => '',
            'term_name' => '',
        ],
    ];

    $display_group_header = false;
    $show_year_dropdown = false;
} elseif ($population_method === 'manual') {
    $qualified_speakers_by_year = [];
    $group = [];
    foreach ($manual_speakers as $speaker_post) {
        $speaker_id = is_object($speaker_post) ? $speaker_post->ID : $speaker_post;

        $name = get_the_title($speaker_id);
        $slug = get_post_field('post_name', $speaker_id);
        $permalink = get_permalink($speaker_id);
        $first_name = get_field('first_name', $speaker_id);
        $last_name = get_field('last_name', $speaker_id);
        $job_title = get_field('job_title', $speaker_id);
        $company = get_field('company', $speaker_id);
        $company_logo = get_field('company_logo', $speaker_id);
        $speaker_description = apply_filters('the_content', get_post_field('post_content', $speaker_id));
        $speaker_image_raw = get_field('speaker_image', $speaker_id) ?? '';
        $speaker_image = !empty($speaker_image_raw) ? esc_url($speaker_image_raw) : esc_url($speaker_silhouette);
        $show_email = get_field('display_email_on_website', $speaker_id);
        $email = $show_email ? get_field('email', $speaker_id) : '';
        $show_socials = get_field('show_speaker_socials', $speaker_id);
        $socials = [];
        if ($show_socials) {
            $socials = [
                'linkedin' => get_field('linkedin', $speaker_id),
                'twitter' => get_field('twitter', $speaker_id),
            ];
        }
        $featured = get_field('featured_speaker', $speaker_id);
        $event_years = get_field('event_years', $speaker_id);
        $roles = get_field('speaker_roles', $speaker_id) ?: [];
        $awards = get_field('awards_received', $speaker_id) ?: [];

        $group[] = [
            'id' => $speaker_id,
            'name' => $name,
            'slug' => $slug,
            'permalink' => $permalink,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'job_title' => $job_title,
            'company' => $company,
            'company_logo' => $company_logo,
            'description' => $speaker_description,
            'speaker_image' =>  $speaker_image,
            'background_texture' => $speaker_background_texture,
            'email' => $email,
            'socials' => $socials,
            'featured' => $featured,
            'all_years' => $event_years,
            'all_awards' => $awards,
            'all_roles' => $roles,
        ];
    }

    $qualified_speakers_by_year[0][0] = $group;

    $display_groups = [
        0 => [
            'label' => '',
            'term_name' => '',
        ],
    ];
    $display_group_header = false;
    $show_year_dropdown = false;
}

// === Flatten groups if population all and no filtering is selected
if ($population_method === 'all' && empty($display_groups)) {
    $display_groups = [
        0 => [
            'label' => '',
            'term_name' => '',
        ],
    ];
    $display_group_header = false;
}


// === Flatten groups if group_all is enabled ===

if ($group_all) {

    $display_groups = [
        0 => [
            'label' => '',
            'term_name' => '',
        ],
    ];

    foreach ($qualified_speakers_by_year as $year_id => $grouped_terms) {
        $merged_speakers = [];
        foreach ($grouped_terms as $speakers) {
            $merged_speakers = array_merge($merged_speakers, $speakers);
        }
        $qualified_speakers_by_year[$year_id] = [0 => $merged_speakers];
    }
}

// Then sort groups once
if (!in_array($population_method, ['manual', 'random'])) {
    foreach ($qualified_speakers_by_year as $year_id => &$grouped_terms) {
        foreach ($grouped_terms as $term_id => &$speakers) {
            if ($taxonomy_source === 'award') {
                usort($speakers, fn($a, $b) => ($a['award']['award_rank'] ?? 9999) <=> ($b['award']['award_rank'] ?? 9999));
            } else {
                usort($speakers, fn($a, $b) => strcasecmp($a['last_name'] ?? '', $b['last_name'] ?? ''));
            }

            if (!empty($max_count) && is_numeric($max_count)) {
                $speakers = array_slice($speakers, 0, intval($max_count));
            }
        }
    }
    unset($grouped_terms, $speakers); // avoid lingering references
}
?>


<section id="<?php echo esc_attr($anchor); ?>" class="speaker-block<?= $tabbed_display ? ' tabbed' : ' list'; ?>" data-click-behavior="<?= esc_attr($click_behavior); ?>" data-block-config=<?= esc_attr(json_encode($block_obj)); ?> style="--modal-header-text-color: <?= esc_attr($modal_header_text_color); ?>;<?php echo esc_attr($inline_styles); ?>">
    <?php if ($block_title || $block_subtitle) : ?>
        <div class="header-wrapper">
            <?php if ($block_title) : ?>
                <h1 class="block-title"><?= esc_html($block_title); ?></h1>
            <?php endif; ?>
            <?php if ($block_subtitle) : ?>
                <p class="block-subtitle"><?= esc_html($block_subtitle); ?></p>
            <?php endif; ?>
            <?php if ($block_subtitle_wysiwyg) : ?>
                <div class="block-subtitle"><?= wp_kses_post($block_subtitle_wysiwyg); ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($show_search): ?>
        <div class="speaker-search-wrapper">
            <label class="speaker-search">
                <input type="text" class="speaker-search-bar" placeholder="Search speakers..." />
            </label>
        </div>
    <?php endif; ?>

    <?php if ($show_year_dropdown && count($available_years) > 1): ?>
        <div class="year-dropdown-wrapper">
            <div class="year-dropdown-copy">Viewing <?php echo esc_html($taxonomy_source === 'award' ? 'Honorees' : 'Speakers'); ?> from </div>
            <select class="speaker-year-select" name="years" id="year-dropdown">
                <?php foreach ($available_years as $year): ?>
                    <option value="<?= esc_attr($year->term_id); ?>">
                        <?= esc_html($year->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <?php if ($tabbed_display && !empty($display_groups)): ?>
        <div class="tab-navigation">
            <?php foreach ($display_groups as $group_id => $group_info): ?>
                <?php
                    // For award taxonomy, show tab if this group has speakers OR is embargoed for current view
                    if ($taxonomy_source === 'award') {
                        $has_content = false;
                        foreach ($active_year_ids as $y_id) {
                            $has_speakers = !empty($qualified_speakers_by_year[$y_id][$group_id]);
                            $is_embargoed = isset($embargo_notices[$y_id][$group_id]);
                            if ($has_speakers || $is_embargoed) { $has_content = true; break; }
                        }
                        if (!$has_content) continue;
                    } else {
                        // Default behavior for non-award taxonomy
                        $has_any = false;
                        foreach ($active_year_ids as $y_id) {
                            if (!empty($qualified_speakers_by_year[$y_id][$group_id])) { $has_any = true; break; }
                        }
                        if (!$has_any) continue;
                    }
                ?>
                <?php
                    $data_attrs = '';
                    if ($taxonomy_source === 'award') {
                        $cta = $group_info['cta_link'] ?? null;
                        $cta_text = $group_info['cta_text'] ?? '';
                        if (!empty($cta['url'])) {
                            $data_attrs .= ' data-cta-url="' . esc_attr($cta['url']) . '"';
                            $data_attrs .= ' data-cta-target="' . esc_attr($cta['target'] ?? '_top') . '"';
                            if (!empty($cta_text)) {
                                $data_attrs .= ' data-cta-text="' . esc_attr($cta_text) . '"';
                            }
                        }
                    }
                ?>
                <button class="taxonomy-tab" data-group-id="<?= esc_attr($group_id); ?>"<?= $data_attrs; ?>>
                    <?= esc_html($group_info['label']); ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="taxonomy-groups tab-panels">
        <?php foreach ($qualified_speakers_by_year as $year_id => $groups): ?>
            <div class="speaker-year-group" data-year-id="<?= esc_attr($year_id); ?>">
                <?php foreach ($display_groups as $group_id => $group_info): ?>
                    <?php 
                        $speakers = $groups[$group_id] ?? [];
                        $embargo_notice = $embargo_notices[$year_id][$group_id] ?? null;
                        if (empty($speakers) && !$embargo_notice) continue; 
                    ?>
                    <div class="group-wrapper<?= (($show_year_dropdown || $tabbed_display) ? ' js-hidden' : ''); ?>" data-group-id="<?= esc_attr($group_id); ?>">
                        <?php if ($display_group_header && !$group_all): ?>
                            <h3 class="group-title">
                                <?= esc_html(
                                    $taxonomy_source === 'award'
                                        ? $group_info['term_name']  // Award = actual taxonomy name
                                        : $group_info['label']      // Role/default = custom label
                                ); ?>
                            </h3>
                        <?php endif; ?>
                        <?php if ($embargo_notice && empty($speakers)): ?>
                            <?php 
                                $lift_ts = $embargo_notice['lift_ts'] ?? null;
                                $date_str = $lift_ts ? date_i18n('F j, Y', $lift_ts) : '';
                            ?>
                            <div class="speaker-embargo-notice" role="status">
                                <?php if ($date_str): ?>
                                    <span><?= esc_html(sprintf('Honorees will be announced on %s.', $date_str)); ?></span>
                                <?php else: ?>
                                    <span><?= esc_html('Honorees will be announced soon.'); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="speaker-list">
                                <?php foreach ($speakers as $speaker): ?>
                                    <div class="speaker-card" data-speaker-id="<?= esc_attr($speaker['id']); ?>" data-speaker-info='<?= esc_attr(json_encode($speaker)); ?>'>
                                        <div class="speaker-image-wrapper" style="background-image: url('<?php echo esc_url($speaker['background_texture']); ?>');">
                                            <?php if (!empty($speaker['speaker_image'])): ?>
                                                <img src="<?php echo esc_url($speaker['speaker_image']); ?>" alt="<?php echo esc_attr($speaker['name']); ?>">
                                            <?php endif; ?>
                                            <?php if ($taxonomy_source === 'award' && $speaker['award']['award_rank']): ?>
                                                <div class="speaker-image-overlay rank-box">
                                                    <span><?php echo esc_html($speaker['award']['award_rank']); ?></span>
                                                </div>
                                            <?php elseif ($speaker['company_logo']): ?>
                                                <div class="speaker-image-overlay company-logo">
                                                    <img src="<?php echo esc_url($speaker['company_logo']); ?>" alt="<?php echo esc_html($speaker['company']); ?>">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="speaker-info">
                                            <?php if (!empty($speaker['first_name']) && !empty($speaker['last_name'])) : ?>
                                                <div class="speaker-info-name"><?php echo esc_html($speaker['first_name'] . ' ' . $speaker['last_name']); ?></div>
                                            <?php else : ?>
                                                <div class="speaker-info-name"><?php echo esc_html($speaker['name']); ?></div>
                                            <?php endif; ?>
                                            <div class="speaker-info-job"><?php echo esc_html($speaker['job_title']); ?></div>
                                            <div class="speaker-info-company"><?php echo esc_html($speaker['company']); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="speaker-no-results"></div>
    <?php
        // We render the CTA wrapper if either a global CTA is configured OR any award group provides a dedicated link.
        $should_render_cta_wrapper = !empty($cta_link) || (!empty($any_group_cta) && $taxonomy_source === 'award');
    ?>
    <?php if ($should_render_cta_wrapper): ?>
        <div class="speaker-block-cta-wrapper"<?php echo empty($cta_link) ? ' style="display:none;"' : ''; ?>>
            <?php if ($cta_link): ?>
            <a class="speaker-block-button <?php echo esc_attr($btn_class); ?>"
                href="<?php echo esc_url($cta_link['url']); ?>"
                target="<?php echo esc_attr($cta_link['target']); ?>"
                data-global-cta-url="<?php echo esc_attr($cta_link['url']); ?>"
                data-global-cta-target="<?php echo esc_attr($cta_link['target']); ?>"
                data-global-cta-text="<?php echo esc_attr($cta_copy ?: 'Learn More'); ?>"
                <?php if (!empty($btn_inline_styles)): ?>
                style="<?php echo esc_attr($btn_inline_styles); ?>"
                <?php endif; ?>>
                <?php echo esc_html($cta_copy ?: 'Learn More'); ?>
            </a>
            <?php else: ?>
            <a class="speaker-block-button <?php echo esc_attr($btn_class); ?>"
                href="#"
                data-global-cta-url=""
                data-global-cta-target="_top"
                data-global-cta-text=""
                <?php if (!empty($btn_inline_styles)): ?>
                style="<?php echo esc_attr($btn_inline_styles); ?>"
                <?php endif; ?>>
                <!-- Text will be set by JS when a tab with a dedicated CTA is selected -->
            </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>