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
 $tab_config        = $taxonomy_source === 'award'
     ? get_field('award_display_groups')
     : get_field('role_display_groups');
 $allow_dupes       = get_field('allow_duplicate_roles'); // true or false
 
 $target_year_terms = get_field('target_years');
 $target_year_ids   = $target_year_terms ? wp_list_pluck($target_year_terms, 'term_id') : [];
 
 $qualified_speakers_by_term = [];
 
 $speaker_query = new WP_Query([
   'post_type' => 'speaker',
   'posts_per_page' => -1,
   'post_status' => 'publish',
 ]);
 
 if ($speaker_query->have_posts()) {
   while ($speaker_query->have_posts()) {
     $speaker_query->the_post();
     $speaker_id = get_the_ID();
 
     foreach ($tab_config as $tab) {
       $term    = $tab['taxonomy_value'];
       $term_id = (is_object($term) && property_exists($term, 'term_id')) ? $term->term_id : (int) $term;
 
       // AWARD MODE
       if ($taxonomy_source === 'award' && have_rows('awards_received', $speaker_id)) {
         while (have_rows('awards_received', $speaker_id)) {
           the_row();
           $award_term = get_sub_field('award_name');
           $year_term  = get_sub_field('year_awarded');
           $rank       = (int) get_sub_field('award_rank');
 
           $award_id = (is_object($award_term) && isset($award_term->term_id)) ? $award_term->term_id : (int) $award_term;
           $year_id  = (is_object($year_term) && isset($year_term->term_id)) ? $year_term->term_id : (int) $year_term;
 
           if ($award_term && $year_term && $award_id === $term_id && in_array($year_id, $target_year_ids)) {
             $qualified_speakers_by_term[$term_id][$year_id][] = [
               'id'        => $speaker_id,
               'rank'      => $rank,
               'last_name' => get_field('last_name', $speaker_id)
             ];
           }
         }
       }
 
       // ROLE MODE
       if ($taxonomy_source === 'role') {
         $primary_role      = get_field('primary_speaker_role', $speaker_id);
         $additional_roles  = get_field('additional_speaker_roles', $speaker_id); // array of term IDs
         $event_year_terms  = get_the_terms($speaker_id, 'event-year');
         $event_year_ids    = is_array($event_year_terms) ? wp_list_pluck($event_year_terms, 'term_id') : [];
         $valid_year_ids    = array_intersect($event_year_ids, $target_year_ids);
 
         if (empty($valid_year_ids)) {
           continue;
         }
 
         $resolved = false;
         $primary_id = (int) $primary_role;
 
         // First: use primary if it matches this tab
         if ($primary_id === $term_id) {
           foreach ($valid_year_ids as $year_id) {
             $qualified_speakers_by_term[$term_id][$year_id][] = [
               'id'        => $speaker_id,
               'last_name' => get_field('last_name', $speaker_id)
             ];
           }
           if (!$allow_dupes) {
             $resolved = true;
             break; // Stop assigning speaker to other groups
           }
         }
 
         // Second: fall back to additional roles in listed order
         if (!$resolved && is_array($additional_roles)) {
           foreach ($additional_roles as $role_id) {
             if ((int) $role_id === $term_id) {
               foreach ($valid_year_ids as $year_id) {
                 $qualified_speakers_by_term[$term_id][$year_id][] = [
                   'id'        => $speaker_id,
                   'last_name' => get_field('last_name', $speaker_id)
                 ];
               }
               if (!$allow_dupes) {
                 $resolved = true;
                 break 2; // Break both foreach loops
               } else {
                 break; // Continue checking other tab groups
               }
             }
           }
         }
       }
     } // end foreach tab_config
   } // end while have_posts
   wp_reset_postdata();
 }
 ?>
 
<section class="speaker-block">
  <div class="block-header">
    <?php if ($block_title): ?><h2><?php echo esc_html($block_title); ?></h2><?php endif; ?>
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
                <h3 class="taxonomy-label"><?php echo esc_html($title); ?></h3>
            </div>
          <?php endif; ?>
          <div class="speaker-grid">
            <?php if (!empty($qualified_speakers)): ?>
              <?php foreach ($qualified_speakers as $speaker_id):
                $name = get_the_title($speaker_id);
                $headshot = get_field('speaker_image', $speaker_id);
                $job_title = get_field('job_title', $speaker_id);
                $company = get_field('company', $speaker_id);
                $click_action = get_field('click_action', $speaker_id);
                $link_url = $click_action === 'page' ? get_permalink($speaker_id) : '#';
                $rank = isset($speaker_ranks[$speaker_id]) ? $speaker_ranks[$speaker_id] : null;
              ?>
                <div class="speaker-card" data-speaker-id="<?php echo esc_attr($speaker_id); ?>">
                  <a href="<?php echo esc_url($link_url); ?>" <?php if ($click_action === 'modal') echo 'class="open-speaker-modal"'; ?>>
                    <?php if ($headshot): ?><img src="<?php echo esc_url($headshot); ?>" alt="<?php echo esc_attr($name); ?>"><?php endif; ?>
                    <div class="speaker-info">
                      <div><?php echo esc_html($rank); ?></div>
                      <h3><?php echo esc_html($name); ?></h3>
                      <?php if ($job_title || $company): ?>
                        <p class="speaker-meta"><?php echo esc_html($job_title); ?><?php if ($job_title && $company) echo ', '; ?><?php echo esc_html($company); ?></p>
                      <?php endif; ?>
                    </div>
                  </a>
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
