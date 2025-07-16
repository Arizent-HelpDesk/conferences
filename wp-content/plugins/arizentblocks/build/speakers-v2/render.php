<?php 
/* 
Updated speaker module: 
GOAL - Should be able to emulate all current block use cases related to speakers: Featured Speaker Block, Speaker Block

Requirements:

Functional Reqs:

1. Title (Text field)
2. Subtitle (Text field)
3. Tabs (e.g. 'Show Tabs' - Option that can be toggled on)
    3a. Tabs can list award categories (e.g Baning, Finance, Women to Watch, etc. - Powered by the 'Awards' taxonomy) - Maybe this selection is powered by the population method?
    3b. Should tabs be able to also sort Speakers by their role? Year? (Year may recieve an independent dropdown that works on a higher level)
    3c. IF TABS ARE TOGGLED ON...
        3ci. A conditional field appears asking the user to select the taxonomy group ('Awards', 'Speaker Role', etc.) that should be referenced
        3cii. Once a taxonomy group is selected, a repeater field appears giving the admin the ability to select and order the taxonomy values they want in the tabs
            3cii-1. Each repeater item will include: Taxonomy value (e.g. 'Most Powerful Women in Banking') and Custom tab title (e.g. 'Banking')
        3ciii. The taxonomies selected to be featured in the tab will dictate the Speakers/People that are qualified to appear in the module, and they will be organized under their respective tabs
3. Year Select Dropdown (Option that can be toggled on) (NEEDS THINKING)
    3a. If enabled, should all years be available in the dropdown? Or should the user be able to specify the years they want in the dropdown?
    3b. If enabled, 'Event Year' block field could possibly not be necessary as the frontend dropdown options will dictate the qualified speakers (this gets tricky because the awarded year is different from the general event year. e.g. Someone could win Women to Watch in 2024, and Banking in 2025, and their event years would be 2024 & 2025) - May need to specify the relative years to populate the dropdown, are they 'Awarded Years' or simply just 'Event Years'?
4. Search Bar (Option that can be toggled on)
5. Population Method (Single select dropdown field)
    5a. All Speakers
        5ai. All speakers by default
        5aii. Single select Option for how the groups are organized ('Awards' or 'Speaker Role'), if none are selected it is full list of speakers. - this is how we can construct the tabs. Depending on which option is selected, and if tabs are enabled, that will populate the tabs with the appropriate taxonomy options (think long form role based organization but instead they are organized into tabs)
        5aiii. If an Option is selected, then a secondary multi-select field appears with the associated taxonomy items ('Women in Banking/Women in finance/Women to watch', etc. or 'Demo Presenter/moderator/speaker' etc.)
    5b. Featured Speakers
        5bi. Qualifies only speakers who have the 'Featured' checkbox toggled on
        5bii. Do we need filtering here?
    5c. Random
        5ci. Populates randomly
6. Click Action: Modal || Dedicated Page (Option can be selected and will dictate where a speaker card click directs the user, either modal popup fires with speaker information or new tab opens on speaker dedicated page)
7. Ordering
    7a. Need a conditional option to order by rank (1) if 'Awards' taxonomy (not needed for 'Honorees' because we don't need rank if we are filtering by Role) is selected, any other method of filtering should be organized by last name.
8. Max count (if tabs are enabled limit is required and max is automatically set to 8)
9. CTA


Style Reqs:

1. Background Color
2. Title and Subtitle Text Color
3. CTA Styling  (bg and text - leverage the dropdown options - need to improve these but custom select works well in Dynamic Promo block)
4. General Style Selector (Professional || Default) - Theme settings Option field
    4a. This will dictate the overall look and feel of the modal. I think this should be done from the sites and settings, but there should be code in place to append class names within the block depending on which style is selected. We can do this across all blocks. 
*/

// Block Settings
$block_title       = get_field('title');
$block_subtitle    = get_field('subtitle');
$show_tabs         = get_field('show_tabs');
$taxonomy_source   = get_field('taxonomy_source'); // 'award' or 'role'
$tab_config        = $taxonomy_source === 'award'
    ? get_field('awards_tab_config')
    : get_field('roles_tab_config');

$target_year_terms = get_field('target_years'); // multi-select taxonomy terms
$target_year_ids   = $target_year_terms ? wp_list_pluck($target_year_terms, 'term_id') : [];

// Speaker Filter Logic
$qualified_speakers_by_term = [];

$speaker_query = new WP_Query([
  'post_type' => 'speaker',
  'posts_per_page' => -1,
  'post_status' => 'publish',
]);

error_log('Target Year IDs: ' . print_r($target_year_ids, true));

if ($speaker_query->have_posts()) {
  while ($speaker_query->have_posts()) {
    $speaker_query->the_post();
    $speaker_id = get_the_ID();

    // ✅ ROLES (Flat Taxonomy)
    $role_terms = get_the_terms($speaker_id, 'speaker-role');
    $event_year_terms = get_the_terms($speaker_id, 'event_years');

    if (!empty($role_terms) && !empty($event_year_terms)) {
      $event_year_ids = wp_list_pluck($event_year_terms, 'term_id');
      $valid_year_ids = array_intersect($event_year_ids, $target_year_ids);
      foreach ($role_terms as $role_term) {
        foreach ($valid_year_ids as $year_id) {
            $qualified_speakers_by_term[$role_term->term_id][$year_id][] = $speaker_id;
        }
      }
    }

    // ✅ AWARDS (Repeater with year)
    if (have_rows('awards_received', $speaker_id)) {
      while (have_rows('awards_received', $speaker_id)) {
        the_row();
        $award_id = (int) get_sub_field('award_name');
        $year_id = (int) get_sub_field('year_awarded');

        if ($award_id && $year_id && in_array($year_id, $target_year_ids)) {
            $qualified_speakers_by_term[$award_id][$year_id][] = $speaker_id;
          error_log("Speaker {$speaker_id} qualified for term {$award_id} and year {$year_id}");
        }
      }
    }
  }

  error_log('Qualified Speakers Array: ' . print_r($qualified_speakers_by_term, true));

  wp_reset_postdata();
}

?>
<section class="speaker-block">
  <div class="block-header">
    <?php if ($block_title): ?>
      <h2><?php echo esc_html($block_title); ?></h2>
    <?php endif; ?>
    <?php if ($block_subtitle): ?>
      <p><?php echo esc_html($block_subtitle); ?></p>
    <?php endif; ?>
  </div>

  <?php if ($show_tabs && !empty($tab_config)): ?>
    <div class="tab-buttons">
      <?php foreach ($tab_config as $tab_index => $tab): 
        $custom_tab_title = $tab['custom_tab_title'];
      ?>
        <button class="tab-button" data-tab="<?php echo esc_attr($tab_index); ?>">
          <?php echo esc_html($custom_tab_title); ?>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="tab-panels">
      <?php foreach ($tab_config as $tab_index => $tab):
        $term = $tab['taxonomy_value'];
        if (is_object($term) && property_exists($term, 'term_id')) {
            $term_id = (int) $term->term_id;
          } elseif (is_array($term) && isset($term['term_id'])) {
            $term_id = (int) $term['term_id'];
          } else {
            $term_id = (int) $term; // fallback
          }
        $custom_tab_title = $tab['custom_tab_title'];

        $qualified_speakers = [];

        if (isset($qualified_speakers_by_term[$term_id])) {
          $term_bucket = $qualified_speakers_by_term[$term_id];

          if (!empty($target_year_ids)) {
            foreach ($target_year_ids as $year_id) {
              if (!empty($term_bucket[$year_id])) {
                $qualified_speakers = array_merge($qualified_speakers, $term_bucket[$year_id]);
              }
            }
          } else {
            foreach ($term_bucket as $year_group) {
              $qualified_speakers = array_merge($qualified_speakers, $year_group);
            }
          }

          $qualified_speakers = array_unique($qualified_speakers);
        }
      ?>
        <div class="speaker-tab-panel" data-tab-index="<?php echo esc_attr($tab_index); ?>">
          <div class="speaker-grid">
            <?php if (!empty($qualified_speakers)) : ?>
              <?php foreach ($qualified_speakers as $speaker_id): 
                $name      = get_the_title($speaker_id);
                $headshot  = get_field('speaker_image', $speaker_id);
                $job_title = get_field('job_title', $speaker_id);
                $company   = get_field('company', $speaker_id);
                $click_action = get_field('click_action'); // 'modal' or 'page'
                $link_url = $click_action === 'page' ? get_permalink($speaker_id) : '#';
              ?>
                <div class="speaker-card" data-speaker-id="<?php echo esc_attr($speaker_id); ?>">
                  <a href="<?php echo esc_url($link_url); ?>"
                    <?php if ($click_action === 'modal') echo 'class="open-speaker-modal"'; ?>>
                    <?php if ($headshot): ?>
                      <img src="<?php echo esc_url($headshot['sizes']['medium']); ?>" alt="<?php echo esc_attr($name); ?>">
                    <?php endif; ?>
                    <div class="speaker-info">
                      <h3><?php echo esc_html($name); ?></h3>
                      <?php if ($job_title || $company): ?>
                        <p class="speaker-meta">
                          <?php echo esc_html($job_title); ?>
                          <?php if ($job_title && $company) echo ', '; ?>
                          <?php echo esc_html($company); ?>
                        </p>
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