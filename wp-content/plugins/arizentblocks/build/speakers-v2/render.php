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
 
  $block_title       = get_field('title');
  $block_subtitle    = get_field('subtitle');
  $show_tabs         = get_field('show_tabs');
  $taxonomy_source   = get_field('taxonomy_source'); // 'award' or 'role'
  $allow_duplicates  = get_field('allow_duplicate_roles') === true;
  
  $tab_config        = $taxonomy_source === 'award'
      ? get_field('award_display_groups')
      : get_field('role_display_groups');
  
  $target_year_terms = get_field('target_years');
  $target_year_ids   = $target_year_terms ? wp_list_pluck($target_year_terms, 'term_id') : [];

  // Style Variables
  $speaker_background_texture = get_field('speaker_background_texture', 'option');
  $highlight_speaker_background_texture = get_field('highlight_speaker_background_texture', 'option');
  
  $qualified_speakers_by_term = [];
  
  // Collect all valid term IDs from tab_config
  $tab_term_ids = array_map(function($tab) {
    $val = $tab['taxonomy_value'];
    return is_object($val) && isset($val->term_id) ? $val->term_id : (int) $val;
  }, $tab_config);
  
  $speaker_query = new WP_Query([
    'post_type' => 'speaker',
    'posts_per_page' => -1,
    'post_status' => 'publish',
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
  
            if ($award_term && $year_term && in_array($award_id, $tab_term_ids) && in_array($year_id, $target_year_ids)) {
              $qualified_speakers_by_term[$award_id][$year_id][] = [
                'id' => $speaker_id,
                'rank' => $rank,
                'last_name' => get_field('last_name', $speaker_id)
              ];
            }
          }
        }
      }
  
      if ($taxonomy_source === 'role') {
        $primary_role      = get_field('primary_speaker_role', $speaker_id); // Term ID
        $additional_roles  = get_field('additional_speaker_roles', $speaker_id); // Array of Term IDs
        $event_year_terms  = get_the_terms($speaker_id, 'event-year');
        $event_year_ids    = $event_year_terms && !is_wp_error($event_year_terms)
            ? wp_list_pluck($event_year_terms, 'term_id')
            : [];
        $valid_year_ids    = array_intersect($event_year_ids, $target_year_ids);
      
        if (empty($valid_year_ids)) continue;
      
        $matched = false;
        $already_assigned = []; // To track term_id + year_id pairs
      
        // Primary role first
        $primary_id = is_object($primary_role) ? $primary_role->term_id : (int) $primary_role;
        if (in_array($primary_id, $tab_term_ids)) {
          foreach ($valid_year_ids as $year_id) {
            $key = $primary_id . '-' . $year_id;
            if (!in_array($key, $already_assigned)) {
              $qualified_speakers_by_term[$primary_id][$year_id][] = [
                'id' => $speaker_id,
                'last_name' => get_field('last_name', $speaker_id)
              ];
              $already_assigned[] = $key;
            }
          }
          $matched = true;
          if (!$allow_duplicates) continue;
        }
      
        // Additional roles (in order)
        if ((!$matched || $allow_duplicates) && is_array($additional_roles)) {
          foreach ($additional_roles as $role_id) {
            $role_id = (int) $role_id;
            if (in_array($role_id, $tab_term_ids)) {
              foreach ($valid_year_ids as $year_id) {
                $key = $role_id . '-' . $year_id;
                if (!in_array($key, $already_assigned)) {
                  $qualified_speakers_by_term[$role_id][$year_id][] = [
                    'id' => $speaker_id,
                    'last_name' => get_field('last_name', $speaker_id)
                  ];
                  $already_assigned[] = $key;
                }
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

  <?php if (!empty($tab_config)): ?>
    <?php if ($show_tabs): ?>
      <div class="tab-buttons">
        <?php foreach ($tab_config as $index => $tab): ?>
          <button class="tab-button" data-tab="<?php echo esc_attr($index); ?>">
            <?php echo esc_html($tab['custom_display_title']); ?>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="<?php echo $show_tabs ? 'tab-panels' : 'taxonomy-groups'; ?>">
      <?php foreach ($tab_config as $index => $tab):
        $term      = $tab['taxonomy_value'];
        $term_id   = (is_object($term) && property_exists($term, 'term_id')) ? $term->term_id : (int) $term;
        $term_name = (is_object($term) && property_exists($term, 'name')) ? $term->name : '';
        $title     = $tab['custom_display_title'] ?: $term_name;

        $qualified_speakers = [];
        $speaker_ranks = [];

        if (isset($qualified_speakers_by_term[$term_id])) {
          $term_bucket = $qualified_speakers_by_term[$term_id];

          foreach ($target_year_ids as $year_id) {
            if (!empty($term_bucket[$year_id])) {
              $qualified_speakers = array_merge($qualified_speakers, $term_bucket[$year_id]);
            }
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
        <div class="<?php echo $show_tabs ? 'speaker-tab-panel' : 'speaker-taxonomy-group'; ?>" data-tab-index="<?php echo esc_attr($index); ?>">
          <?php if (!$show_tabs): ?>
            <div class="list-grid-title">
                <div class="taxonomy-label"><?php echo esc_html($title); ?></div>
            </div>
            <?php else: ?>
            <div class="list-grid-title">
                <div class="taxonomy-label"><?php echo esc_html($term_name); ?></div>
            </div>
          <?php endif; ?>
          <div class="speaker-grid">
            <?php if (!empty($qualified_speakers)): ?>
              <?php foreach ($qualified_speakers as $speaker_id):
                $acf_fields = get_fields($speaker_id);
                $full_name = get_the_title($speaker_id);
                $first_name = $acf_fields['first_name'] ?? '';
                $last_name = $acf_fields['last_name'] ?? '';
                $job_title = $acf_fields['job_title'] ?? '';
                $company = $acf_fields['company'] ?? '';
                $headshot = $acf_fields['speaker_image'] ?? '';
                $primary_role_name = !empty($acf_fields['primary_speaker_role']) ? get_term($acf_fields['primary_speaker_role'])->name : null;
                $background_texture = ($primary_role_name === 'Keynote') ? $highlight_speaker_background_texture : $speaker_background_texture;
                $speaker_image = !empty($headshot) ? esc_url($headshot) : esc_url($background_texture);
                $company_logo = !empty($acf_fields['company_logo']) ? esc_url($acf_fields['company_logo']) : null;
                $rank = isset($speaker_ranks[$speaker_id]) ? $speaker_ranks[$speaker_id] : null;

                $click_action = get_field('click_action', $speaker_id);
                $link_url = $click_action === 'page' ? get_permalink($speaker_id) : '#';
                
              ?>
                <div class="speaker-card" 
                    data-speaker-id="<?php echo esc_attr($speaker_id); ?>"
                    data-name="<?php echo esc_attr($full_name); ?>"
                    data-first-name="<?php echo esc_attr($first_name); ?>"
                    data-last-name="<?php echo esc_attr($last_name); ?>"
                    data-job="<?php echo esc_attr($job_title); ?>"
                    data-company="<?php echo esc_attr($company); ?>"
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
                >
                    <div class="speaker-image-wrapper"  style="background-image: url('<?php echo $background_texture; ?>');">
                    <?php if ($speaker_image): ?>
                        <img src="<?php echo esc_url($speaker_image); ?>" alt="<?php echo esc_attr($name); ?>">
                    <?php endif; ?>
                    <?php if ($rank): ?>
                        <div class="rank-box"><span><?php echo esc_html($rank); ?></span></div>
                    <?php endif;?>
                    </div>
                    <div class="speaker-info">
                        <?php if ( !empty($first_name) && !empty($last_name) ) : ?>
                            <div class="name"><?php echo esc_html($first_name . ' ' . $last_name); ?></div>
                        <?php else : ?>
                            <div class="name"><?php echo esc_html($full_name); ?></div>
                        <?php endif; ?>
                      <?php if ($job_title || $company): ?>
                        <?php if ($job_title): ?><div class="job-title"><?php echo esc_html($job_title); ?></div><?php endif; ?>
                        <?php if ($company): ?><div class="company"><?php echo esc_html($company); ?></div><?php endif; ?>
                      <?php endif; ?>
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
</section>
