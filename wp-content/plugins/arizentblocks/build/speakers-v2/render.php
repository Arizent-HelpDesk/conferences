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
    
    // Determine selected year to filter by
    $selected_year_id = null;

    if ($year_dropdown_enabled) {
        // Get selected year ID from frontend (via query string or JS param)
        $dropdown_years_terms = get_terms([
            'taxonomy'   => 'event-year',
            'hide_empty' => true, // only get years assigned to speakers
            'orderby'    => 'name', // name should be numeric (e.g. "2023")
            'order'      => 'DESC', // most recent first
          ]);

          if (!empty($_GET['year'])) {
            $requested_year_id = intval($_GET['year']);
            $selected_year_id = term_exists($requested_year_id, 'event-year') ? $requested_year_id : $year_terms[0];
          }
          
          if (!$selected_year_id && !empty($dropdown_years_terms)) {
            $selected_year_id = $year_terms[0]->term_id; // fallback to most recent year
          }
    } else {
        // Static year selection (no dropdown)
        $target_year = get_field('target_year');
        if (!empty($target_year)) {
            $selected_year_id = is_object($target_year) ? $target_year->term_id : (int) $target_year;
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
  $qualified_speakers_by_term = [];
  
  // Collect all valid term IDs from tab_config
  $tab_term_ids = array_map(function($tab) {
    $val = $tab['taxonomy_value'];
    return is_object($val) && isset($val->term_id) ? $val->term_id : (int) $val;
  }, $display_group_config);
  
  $speaker_query = new WP_Query([
    'post_type' => 'speaker',
    'posts_per_page' => -1,
    'post_status' => 'publish',
    'meta_query' => [
        [
        'key'     => 'event_years', // ACF field name
        'value'   => '"' . $selected_year_id . '"', // wrap in quotes
        'compare' => 'LIKE'
        ],
    ],
  ]);
  
  if ($speaker_query->have_posts()) {
    while ($speaker_query->have_posts()) {
      $speaker_query->the_post();
      $speaker_id = get_the_ID();
  
      if ($taxonomy_source === 'award') {
        if (have_rows('awards_received', $speaker_id)) {
          while (have_rows('awards_received', $speaker_id)) {
            the_row();
            $award_term = get_sub_field('award_name');
            $year_term  = get_sub_field('year_awarded');
            $rank       = (int) get_sub_field('award_rank');
  
            $award_id = is_object($award_term) ? $award_term->term_id : (int) $award_term;
            $year_id  = is_object($year_term) ? $year_term->term_id : (int) $year_term;
  
            if ($award_term && $year_term && in_array($award_id, $tab_term_ids) && $year_id === $selected_year_id) {
              $qualified_speakers_by_term[$award_id][$year_id][] = [
                'id' => $speaker_id,
                'rank' => $rank,
                'last_name' => get_field('last_name', $speaker_id)
              ];
            }

            /* NEW YEAR LOGIC */
            /* 
            if ($award_term && $year_term && in_array($award_id, $tab_term_ids) && in_array($year_id, $target_year_ids)) {
              $qualified_speakers_by_term[$award_id][$year_id][] = [
                'id' => $speaker_id,
                'rank' => $rank,
                'last_name' => get_field('last_name', $speaker_id)
              ];
            }
              */
          }
        }
      }
  
      if ($taxonomy_source === 'role') {
        $primary_role      = get_field('primary_speaker_role', $speaker_id); // Term ID
        $additional_roles  = get_field('additional_speaker_roles', $speaker_id); // Array of Term IDs
      
        $matched = false;
        $already_assigned = []; // To track term_id + year_id pairs
      
        // Primary role first
        $primary_id = is_object($primary_role) ? $primary_role->term_id : (int) $primary_role;
        if (in_array($primary_id, $tab_term_ids)) {
            if (!in_array($primary_id, $already_assigned)) {
              $qualified_speakers_by_term[$primary_id][$selected_year_id][] = [
                'id' => $speaker_id,
                'last_name' => get_field('last_name', $speaker_id)
              ];
              $already_assigned[] = $primary_id;
            }
          $matched = true;
          if (!$allow_duplicates) continue;
        }
      
        // Additional roles (in order)
        if ((!$matched || $allow_duplicates) && is_array($additional_roles)) {
          foreach ($additional_roles as $role_id) {
            $role_id = (int) $role_id;
            if (in_array($role_id, $tab_term_ids)) {
                if (!in_array($role_id, $already_assigned)) {
                  $qualified_speakers_by_term[$role_id][$selected_year_id][] = [
                    'id' => $speaker_id,
                    'last_name' => get_field('last_name', $speaker_id)
                  ];
                  $already_assigned[] = $role_id;
                }
              $matched = true;
              if (!$allow_duplicates) break;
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
    <select class="year-dropdown">
        <?php foreach ($dropdown_years_terms as $dropdown_year): ?>
            <option value="<?php echo esc_attr($dropdown_year->term_id); ?>" <?php selected($selected_year_id, $dropdown_year->term_id); ?>>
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
      <?php foreach ($display_group_config as $index => $tab):
        $term      = $tab['taxonomy_value'];
        $term_id   = (is_object($term) && property_exists($term, 'term_id')) ? $term->term_id : (int) $term;
        $term_name = (is_object($term) && property_exists($term, 'name')) ? $term->name : '';
        $term_custom_title     = $tab['custom_display_title'] ?: $term_name;

        $taxonomy_group_metadata = [
            'term_id' => $term_id,
            'term_name' => $term_name,
            'term_custom_title' => $term_custom_title,
            'taxonomy_source' => $taxonomy_source,
            'target_year_id' => $selected_year_id ,
            'click_behavior' => $click_behavior,
        ];

        $qualified_speakers = [];
        $speaker_ranks = [];

        if (isset($qualified_speakers_by_term[$term_id])) {
          $term_bucket = $qualified_speakers_by_term[$term_id];

          if (!empty($term_bucket[$selected_year_id])) {
            $qualified_speakers = $term_bucket[$selected_year_id];
          }

          if ($taxonomy_source === 'award') {
            usort($qualified_speakers, function($a, $b) {
              return $a['rank'] <=> $b['rank'];
            });
            $speaker_ranks = array_column($qualified_speakers, 'rank', 'id');
            $qualified_speakers = array_column($qualified_speakers, 'id');
          }

          if ($taxonomy_source === 'role') {
            usort($qualified_speakers, function($a, $b) {
              return strcmp($a['last_name'], $b['last_name']);
            });
            $qualified_speakers = array_column($qualified_speakers, 'id');
          }
        }
      ?>
        <div class="group-wrapper <?php echo $show_tabs ? 'speaker-group-tab' : 'speaker-group-list'; ?>" data-tab-index="<?php echo esc_attr($index); ?>" data-group-info='<?php echo json_encode($taxonomy_group_metadata); ?>'>
          <?php if ($display_group_header): ?>
            <?php if ($taxonomy_source === 'role'): ?>
                <div class="list-grid-title">
                    <div class="taxonomy-label"><?php echo esc_html($term_custom_title); ?></div>
                </div>
                <?php else: ?>
                <div class="list-grid-title">
                    <div class="taxonomy-label"><?php echo esc_html($term_name); ?></div>
                </div>
            <?php endif; ?>
          <?php endif; ?>
          <div class="speaker-grid">
            <?php if (!empty($qualified_speakers)): ?>
              <?php foreach ($qualified_speakers as $speaker_id): ?>
                <?php
                    $acf_fields = get_fields($speaker_id);

                    // Core info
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
                    $speaker_slug = get_post_field( 'post_name', $speaker_id );
                    $primary_role_id = $acf_fields['primary_speaker_role'] ?? null;
                    $primary_role_name = $primary_role_id ? get_term($primary_role_id)->name : null;
                    $background_texture = ($primary_role_name === 'Keynote') ? $highlight_speaker_background_texture : $speaker_background_texture;
                    $speaker_image_raw = $acf_fields['speaker_image'] ?? '';
                    $speaker_image = !empty($speaker_image_raw) ? esc_url($speaker_image_raw) : esc_url($background_texture);

                    // Award info
                    $awards_data = [];
                    if (have_rows('awards_received', $speaker_id)) {
                        while (have_rows('awards_received', $speaker_id)) {
                            the_row();
                            $award_id = get_sub_field('award_name');
                            $year_id = get_sub_field('year_awarded');
                            $rank = get_sub_field('award_rank');

                            $awards_data [] = [
                                'name' => $award_id ? get_term($award_id)->name : '',
                                'year' => $year_id ? get_term($year_id)->name : '',
                                'year_id' => $year_id,
                                'rank' => $rank ?? null,
                            ];
                        }
                    }

                    // Linked sessions
                    $linked_sessions_query_args = [
                        'post_type' => 'session',
                        'post_status' => 'publish',
                        'meta_query' => [
                            'relation' => 'AND',
                            'speaker_clause' => [
                                'key' => 'speakers',
                                'value' => '"' . $speaker_id . '"',
                                'compare' => 'LIKE',
                            ],
                            'date_clause' => [
                                'key' => 'session_date',
                                'compare' => 'EXISTS',
                                'type' => 'DATE',
                            ],
                            'time_clause' => [
                                'key' => 'start_time',
                                'compare' => 'EXISTS',
                                'type' => 'TIME',
                            ],
                            'exclusion_clause' => [
                                'relation' => 'OR',
                                [
                                    'key' => 'hide_from_dynamic_results',
                                    'compare' => 'NOT EXISTS',
                                ],
                                [
                                    'key' => 'hide_from_dynamic_results',
                                    'value' => 0,
                                    'compare' => '=',
                                    'type' => 'NUMERIC',
                                ],
                            ],
                        ],
                        'orderby' => [
                            'date_clause' => 'ASC',
                            'time_clause' => 'ASC',
                        ],
                    ];

                    $linked_sessions = new WP_Query($linked_sessions_query_args);

                    $sessions_data = [];
                    if ($linked_sessions->have_posts()) {
                        while ($linked_sessions->have_posts()) {
                            $linked_sessions->the_post();
                            $session_id = get_the_ID();
                            $sessions_data[] = [
                                'title' => get_the_title(),
                                'id' => $session_id,
                                'date' => get_field('session_date', $session_id),
                                'startTime' => get_field('start_time', $session_id),
                                'endTime' => get_field('end_time', $session_id),
                                'location' => get_field('location', $session_id),
                                'link' => get_permalink($session_id),
                            ];
                        }
                        wp_reset_postdata();
                    }

                    // JSON data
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
                        'permalink' => $speaker_permalink,
                    ];

                    $data_attribute = htmlspecialchars(json_encode($speaker_data), ENT_QUOTES, 'UTF-8');

                    ?>
                    <div class="speaker-card"
                        data-speaker-info='<?php echo $data_attribute; ?>'>
                        <div class="speaker-image-wrapper" style="background-image: url('<?php echo esc_url($background_texture); ?>');">
                            <?php if ($speaker_image): ?>
                                <img src="<?php echo esc_url($speaker_image); ?>" alt="<?php echo esc_attr(get_the_title($speaker_id)); ?>">
                            <?php endif; ?>

                            <?php 
                                $rank = $speaker_ranks[$speaker_id] ?? null;
                                if ($rank): ?>
                                <div class="speaker-image-overlay rank-box"><span><?php echo esc_html($rank); ?></span></div>
                            <?php elseif ($company_logo): ?>
                                <div class="speaker-image-overlay company-logo">
                                    <img src="<?php echo esc_url($company_logo); ?>" alt="Company Logo">
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="speaker-info">
                            <div class="speaker-info-name">
                                <?php echo esc_html($first_name && $last_name ? "$first_name $last_name" : $speaker->post_title); ?>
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
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if ($cta_link): ?>
    <div class="cta-wrapper">
        <a class="<?php echo esc_attr($btn_class); ?>" 
        href="<?php echo esc_url($cta_link['url']); ?>" 
        target="<?php echo $cta_link['target']; ?>" 
        <?php if (!empty($btn_inline_styles)): ?>
        style="<?php echo esc_attr($btn_inline_styles); ?>"
        <?php endif; ?>
        >
            <?php echo esc_html($cta_text); ?>
        </a>
    </div>
  <?php endif; ?>
  <div class="speaker-modal"></div>
</section>
