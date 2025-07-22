<?php
/**
 * Speaker Group Display Block
 *
 * Unified PHP Render: Handles speaker display by award or role taxonomy, with optional year dropdown,
 * tabbed or list view, modal triggers, and CTA support.
 */

// === Define block field variables ===
$taxonomy_source = get_field('taxonomy_source') ?? 'role';
$year_dropdown_enabled = get_field('year_dropdown_enabled') ?? false;
$display_group_config = get_field('display_group_config') ?? [];
$show_tabs = get_field('show_tabs') ?? false;
$allow_duplicates = get_field('allow_duplicate_roles') ?? false;
$display_group_header = true;
$cta_link = get_field('cta_link');
$cta_text = get_field('cta_text') ?? 'Learn More';
$btn_class = get_field('cta_button_class') ?? 'cta-button';
$btn_inline_styles = get_field('cta_button_styles') ?? '';
$highlight_speaker_background_texture = get_field('highlight_background_texture') ?? '';
$speaker_background_texture = get_field('default_background_texture') ?? '';
$block_title = get_field('block_title') ?? '';
$block_subtitle = get_field('block_subtitle') ?? '';

$speakers = get_posts([
  'post_type' => 'speaker',
  'posts_per_page' => -1,
  'post_status' => 'publish',
]);

$qualified_speakers_by_year = [];

foreach ($speakers as $speaker) {
  $speaker_id = $speaker->ID;
  $acf_fields = get_fields($speaker_id);
  $speaker_data = [
    'id' => $speaker_id,
    'permalink' => get_permalink($speaker_id),
    'slug' => $speaker->post_name,
    'first_name' => $acf_fields['first_name'] ?? '',
    'last_name' => $acf_fields['last_name'] ?? '',
    'job_title' => $acf_fields['job_title'] ?? '',
    'company' => $acf_fields['company'] ?? '',
    'email' => $acf_fields['email'] ?? '',
    'linkedin' => $acf_fields['linkedin'] ?? '',
    'twitter' => $acf_fields['twitter'] ?? '',
    'description' => apply_filters('the_content', get_post_field('post_content', $speaker_id)),
    'company_logo' => esc_url($acf_fields['company_logo'] ?? ''),
    'image' => esc_url($acf_fields['speaker_image'] ?? ''),
    'speaker_type' => ($acf_fields['primary_speaker_role'] ?? null) ? get_term($acf_fields['primary_speaker_role'])->name : '',
    'awards' => [],
    'sessions' => []
  ];

  if ($taxonomy_source === 'award' && have_rows('awards_received', $speaker_id)) {
    while (have_rows('awards_received', $speaker_id)) {
      the_row();
      $award_term = get_sub_field('award_name');
      $year_term = get_sub_field('year_awarded');
      $rank = get_sub_field('award_rank');

      if ($award_term && $year_term) {
        $term_id = $award_term->term_id;
        $year_id = $year_term->term_id;

        $speaker_data['awards'][] = [
          'name' => $award_term->name,
          'year' => $year_term->name,
          'year_id' => $year_id,
          'rank' => $rank ?? null
        ];

        $qualified_speakers_by_year[$year_id][$term_id][] = array_merge($speaker_data, ['rank' => $rank]);
      }
    }
  }

  if ($taxonomy_source === 'role') {
    $primary_role = $acf_fields['primary_speaker_role'] ?? null;
    $additional_roles = $acf_fields['additional_speaker_roles'] ?? [];
    $all_roles = $primary_role ? [$primary_role] : [];

    if ($allow_duplicates && is_array($additional_roles)) {
      $all_roles = array_merge($all_roles, $additional_roles);
    }

    $role_years = $acf_fields['speaker_roles'] ?? [];
    foreach ($role_years as $role_row) {
      $role_term = $role_row['role'] ?? null;
      $active_year = $role_row['active_role_year'] ?? null;

      if ($role_term && $active_year) {
        $term_id = $role_term->term_id;
        $year_id = $active_year->term_id;

        if (!in_array($term_id, array_map(fn($r) => $r instanceof WP_Term ? $r->term_id : 0, $all_roles))) {
          continue;
        }

        $qualified_speakers_by_year[$year_id][$term_id][] = $speaker_data;
      }
    }
  }

  $linked_sessions = new WP_Query([
    'post_type' => 'session',
    'post_status' => 'publish',
    'meta_query' => [
      'relation' => 'AND',
      ['key' => 'speakers', 'value' => '"' . $speaker_id . '"', 'compare' => 'LIKE'],
      ['key' => 'session_date', 'compare' => 'EXISTS', 'type' => 'DATE'],
      ['key' => 'start_time', 'compare' => 'EXISTS', 'type' => 'TIME'],
      ['relation' => 'OR',
        ['key' => 'hide_from_dynamic_results', 'compare' => 'NOT EXISTS'],
        ['key' => 'hide_from_dynamic_results', 'value' => 0, 'compare' => '=', 'type' => 'NUMERIC']
      ]
    ],
    'orderby' => ['session_date' => 'ASC', 'start_time' => 'ASC']
  ]);

  if ($linked_sessions->have_posts()) {
    while ($linked_sessions->have_posts()) {
      $linked_sessions->the_post();
      $speaker_data['sessions'][] = [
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
}

// === Dynamically derive dropdown years from qualified speakers data ===
$dropdown_years_terms = [];
if ($year_dropdown_enabled && !empty($qualified_speakers_by_year)) {
  $year_ids = array_keys($qualified_speakers_by_year);
  $dropdown_years_terms = array_map(function ($year_id) {
    return get_term($year_id);
  }, $year_ids);
  usort($dropdown_years_terms, fn($a, $b) => strcmp($b->name, $a->name)); // Sort descending by year name
}
?>

<section class="speaker-block">
  <?php if ($year_dropdown_enabled): ?>
    <div class="year-dropdown-wrapper">
      <label for="speaker-year-selector">Select Year:</label>
      <select class="year-dropdown" id="speaker-year-selector">
        <?php foreach ($dropdown_years_terms as $dropdown_year): ?>
          <option value="<?php echo esc_attr($dropdown_year->term_id); ?>">
            <?php echo esc_html($dropdown_year->name); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  <?php endif; ?>

  <?php if ($show_tabs): ?>
    <div class="tab-buttons">
      <?php foreach ($display_group_config as $index => $tab): ?>
        <button class="tab-button" data-tab="<?php echo esc_attr($index); ?>">
          <?php echo esc_html($tab['custom_display_title']); ?>
        </button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="taxonomy-groups tab-panels">
  <?php foreach ($qualified_speakers_by_year as $year_id => $terms): ?>
    <?php foreach ($terms as $term_id => $speakers): ?>
      <div class="group-wrapper"
           data-year-id="<?php echo esc_attr($year_id); ?>"
           data-term-id="<?php echo esc_attr($term_id); ?>">
        <?php
          $term = get_term($term_id);
          if ($display_group_header && $term):
        ?>
          <h3 class="group-title"><?php echo esc_html($term->name); ?></h3>
        <?php endif; ?>

        <div class="speaker-cards">
          <?php foreach ($speakers as $speaker): ?>
            <div class="speaker-card"
                 data-speaker-id="<?php echo esc_attr($speaker['id']); ?>"
                 data-speaker-info='<?php echo json_encode($speaker); ?>'>
              <div class="image">
                <?php if (!empty($speaker['image'])): ?>
                  <img src="<?php echo esc_url($speaker['image']); ?>" alt="<?php echo esc_attr($speaker['first_name'] . ' ' . $speaker['last_name']); ?>" />
                <?php endif; ?>
              </div>
              <div class="info">
                <h4><?php echo esc_html($speaker['first_name'] . ' ' . $speaker['last_name']); ?></h4>
                <p><?php echo esc_html($speaker['job_title']); ?> | <?php echo esc_html($speaker['company']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endforeach; ?>
</div>


  <div class="speaker-modal"></div>

  <?php if ($cta_link): ?>
    <div class="cta-wrapper">
      <a class="<?php echo esc_attr($btn_class); ?>" href="<?php echo esc_url($cta_link['url']); ?>" target="<?php echo esc_attr($cta_link['target']); ?>">
        <?php echo esc_html($cta_text); ?>
      </a>
    </div>
  <?php endif; ?>
</section>
