<?php
/**
 * Speaker Group Display Block
 *
 * Unified PHP Render: Handles speaker display by award or role taxonomy, with optional year dropdown,
 * tabbed or list view, modal triggers, and CTA support.
 */

// === Define block field variables ===
$population_method = get_field('population_method') ?? 'all'; // all, random, manual, featured
$taxonomy_source = get_field('taxonomy_source') ?? 'none'; // award, role, none

$show_year_dropdown = get_field('show_year_dropdown') ?? false;
$target_year = get_field('target_year'); // term object only accessible if $show_year_dropdown is false
$max_count = get_field('max_count') ?? null;

$click_behavior = get_field('click_behavior') ?? 'modal'; // modal or page
$show_search = get_field('show_search') ?? false;
$tabbed_display = get_field('show_tabs') ?? false;
$group_by_filter = get_field('group_by_filter') ?? true;
$display_group_header = get_field('display_group_header') ?? true;
$allow_duplicates = get_field('allow_duplicate_roles') ?? false;

$manual_speakers = get_field('manual_speaker_selection') ?? []; // only used for manual method

// Get award/role display groups if applicable
$role_display_groups = ($taxonomy_source === 'role') ? get_field('role_display_groups') : [];
$award_display_groups = ($taxonomy_source === 'award') ? get_field('award_display_groups') : [];

// === Determine year mode and prepare available years ===
$available_years = [];
$year_mode = 'single';
$active_year_ids = [];

if ($show_year_dropdown && !in_array($population_method, ['manual', 'random', 'featured'])) {
  $year_mode = 'dropdown';

  $year_terms = get_terms([
    'taxonomy' => 'event-year',
    'hide_empty' => true,
    'orderby' => 'name',
    'order' => 'DESC',
  ]);

  $available_years = array_filter($year_terms, function($term) {
    return is_numeric($term->name);
  });

  usort($available_years, function($a, $b) {
    return intval($b->name) - intval($a->name);
  });
} else {
  if ($target_year) {
    $available_years = [$target_year];
    $active_year_ids = [$target_year->term_id];
  }
}

$qualified_speakers_by_year = [];

// === Population Method: All Speakers ===
if ($population_method === 'all') {
  $speaker_query = new WP_Query([
    'post_type' => 'speaker',
    'post_status' => 'publish',
    'posts_per_page' => -1,
  ]);

  if ($speaker_query->have_posts()) :
    while ($speaker_query->have_posts()) : $speaker_query->the_post();
      $speaker_id = get_the_ID();

      $speaker_data = [
        'id' => $speaker_id,
        'name' => get_the_title(),
        'permalink' => get_permalink(),
        'job_title' => get_field('job_title', $speaker_id),
        'company' => get_field('company', $speaker_id),
        'photo' => get_field('photo', $speaker_id),
        'featured' => get_field('featured_speaker', $speaker_id),
      ];

      $speaker_years = get_field('event_years', $speaker_id);
      if (!$speaker_years) continue;

      foreach ($speaker_years as $year_term) {
        $year_obj = is_object($year_term) ? $year_term : get_term($year_term, 'event-year');
        $year_id = $year_obj->term_id;
        if ($year_mode === 'single' && !in_array($year_id, $active_year_ids)) continue;

        if ($taxonomy_source === 'none') {
          $qualified_speakers_by_year[$year_id]['all'][] = $speaker_data;
        }

        if ($taxonomy_source === 'role') {
          $role_entries = get_field('speaker_roles', $speaker_id);
          if ($role_entries) {
            foreach ($role_entries as $entry) {
              $entry_year = $entry['active_role_year'] ?? null;
              if (!$entry_year || $entry_year->term_id !== $year_id) continue;

              $primary = $entry['primary_role'];
              $additional = $entry['additional_roles'] ?? [];
              $assigned_roles = [$primary];
              if ($allow_duplicates && is_array($additional)) {
                $assigned_roles = array_merge([$primary], $additional);
              }

              foreach ($assigned_roles as $role_term) {
                if (!$role_term) continue;
                $role_id = $role_term->term_id;
                $qualified_speakers_by_year[$year_id][$role_id][] = $speaker_data;
                if (!$allow_duplicates) break;
              }
            }
          }
        }

        if ($taxonomy_source === 'award') {
          $award_entries = get_field('awards_received', $speaker_id);
          if ($award_entries) {
            foreach ($award_entries as $entry) {
              $entry_year = $entry['year_awarded'] ?? null;
              if (!$entry_year || $entry_year->term_id !== $year_id) continue;

              $award_term = $entry['award_name'] ?? null;
              $award_rank = $entry['award_rank'] ?? 9999;
              if (!$award_term) continue;

              $award_id = $award_term->term_id;
              $speaker_data['award_rank'] = intval($award_rank);
              $qualified_speakers_by_year[$year_id][$award_id][] = $speaker_data;
            }
          }
        }
      }
    endwhile;
    wp_reset_postdata();
  endif;
}

// === Population Method: Featured Speakers ===
if ($population_method === 'featured') {
  $speaker_query = new WP_Query([
    'post_type' => 'speaker',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'meta_query' => [[
      'key' => 'featured_speaker',
      'value' => true,
      'compare' => '='
    ]]
  ]);

  if ($speaker_query->have_posts()) :
    while ($speaker_query->have_posts()) : $speaker_query->the_post();
      $speaker_id = get_the_ID();

      $speaker_data = [
        'id' => $speaker_id,
        'name' => get_the_title(),
        'permalink' => get_permalink(),
        'job_title' => get_field('job_title', $speaker_id),
        'company' => get_field('company', $speaker_id),
        'photo' => get_field('photo', $speaker_id),
        'featured' => true,
      ];

      $speaker_years = get_field('event_years', $speaker_id);
      if (!$speaker_years) continue;

      foreach ($speaker_years as $year_term) {
        $year_obj = is_object($year_term) ? $year_term : get_term($year_term, 'event-year');
        $year_id = $year_obj->term_id;
        if (!in_array($year_id, $active_year_ids)) continue;
        $qualified_speakers_by_year[$year_id]['featured'][] = $speaker_data;
      }
    endwhile;
    wp_reset_postdata();
  endif;
}

// === Population Method: Random Selection ===
if ($population_method === 'random') {
  $speaker_query = new WP_Query([
    'post_type' => 'speaker',
    'post_status' => 'publish',
    'posts_per_page' => -1,
  ]);

  $filtered = [];

  if ($speaker_query->have_posts()) :
    while ($speaker_query->have_posts()) : $speaker_query->the_post();
      $speaker_id = get_the_ID();

      $speaker_data = [
        'id' => $speaker_id,
        'name' => get_the_title(),
        'permalink' => get_permalink(),
        'job_title' => get_field('job_title', $speaker_id),
        'company' => get_field('company', $speaker_id),
        'photo' => get_field('photo', $speaker_id),
        'featured' => get_field('featured_speaker', $speaker_id),
      ];

      $has_match = false;
      $speaker_years = get_field('event_years', $speaker_id);
      if (!$speaker_years) continue;

      foreach ($speaker_years as $year_term) {
        $year_obj = is_object($year_term) ? $year_term : get_term($year_term, 'event-year');
        $year_id = $year_obj->term_id;
        if (!in_array($year_id, $active_year_ids)) continue;
        $has_match = true;
      }
      if (!$has_match) continue;

      if ($taxonomy_source === 'role') {
        $role_entries = get_field('speaker_roles', $speaker_id);
        if (!$role_entries) continue;

        $role_match = false;
        foreach ($role_entries as $entry) {
          $entry_year = $entry['active_role_year'] ?? null;
          if (!$entry_year || !in_array($entry_year->term_id, $active_year_ids)) continue;

          $primary = $entry['primary_role'] ?? null;
          $additional = $entry['additional_roles'] ?? [];
          $role_terms = array_merge([$primary], $additional);

          foreach ($role_terms as $role_term) {
            if ($role_term && term_exists($role_term->term_id, 'speaker_role')) {
              $role_match = true;
              break 2;
            }
          }
        }
        if (!$role_match) continue;
      }

      if ($taxonomy_source === 'award') {
        $award_entries = get_field('awards_received', $speaker_id);
        if (!$award_entries) continue;

        $award_match = false;
        foreach ($award_entries as $entry) {
          $entry_year = $entry['year_awarded'] ?? null;
          if (!$entry_year || !in_array($entry_year->term_id, $active_year_ids)) continue;

          $award_term = $entry['award_name'] ?? null;
          if ($award_term && term_exists($award_term->term_id, 'award')) {
            $award_match = true;
            break;
          }
        }
        if (!$award_match) continue;
      }

      $filtered[] = $speaker_data;
    endwhile;
    wp_reset_postdata();
  endif;

  shuffle($filtered);
  $slice = ($max_count && is_numeric($max_count)) ? array_slice($filtered, 0, $max_count) : $filtered;
  $qualified_speakers_by_year[$active_year_ids[0]]['random'] = $slice;
}

// === Population Method: Manual Selection ===
if ($population_method === 'manual' && !empty($manual_speakers)) {
  foreach ($manual_speakers as $speaker_post) {
    $speaker_id = $speaker_post->ID;

    $speaker_data = [
      'id' => $speaker_id,
      'name' => get_the_title($speaker_id),
      'first_name' => get_field('first_name', $speaker_id),
      'last_name' => get_field('last_name', $speaker_id),
      'permalink' => get_permalink($speaker_id),
      'job_title' => get_field('job_title', $speaker_id),
      'company' => get_field('company', $speaker_id),
      'photo' => get_field('photo', $speaker_id),
      'featured' => get_field('featured_speaker', $speaker_id),
      'speaker_image' => get_field('speaker_image', $speaker_id),
      'company_logo' => get_field('company_logo', $speaker_id) ?: null,
    ];

    $speaker_years = get_field('event_years', $speaker_id);
    if (!$speaker_years || empty($speaker_years)) continue;

    foreach ($speaker_years as $year_term) {
        $year_obj = is_object($year_term) ? $year_term : get_term($year_term, 'event-year');
        $year_id = $year_obj->term_id;
      if (!in_array($year_id, $active_year_ids)) continue;

      $qualified_speakers_by_year[$year_id]['manual'][] = $speaker_data;
      break;
    }
  }
}
?>

<section class="speaker-block<?= $tabbed_display ? ' tabbed' : ' list'; ?>" data-click-behavior="<?= esc_attr($click_behavior); ?>">
  <?php if ($show_search): ?>
    <input type="text" class="speaker-search" placeholder="Search speakers..." />
  <?php endif; ?>

  <?php if ($show_year_dropdown && count($available_years) > 1): ?>
    <select class="speaker-year-select">
      <?php foreach ($available_years as $year): ?>
        <option value="<?= esc_attr($year->term_id); ?>">
          <?= esc_html($year->name); ?>
        </option>
      <?php endforeach; ?>
    </select>
  <?php endif; ?>

  <?php
  // Build ordered display group structure
  $display_groups = [];
  if ($taxonomy_source === 'award') {
    foreach ($award_display_groups as $item) {
      $term_id = is_object($item['award_name']) ? $item['award_name']->term_id : $item['award_name'];
      $term_obj = get_term($term_id, 'award');
      if ($term_obj && !is_wp_error($term_obj)) {
        $display_groups[$term_obj->term_id] = $item['custom_display_title'] ?: $term_obj->name;
      }
    }
  } elseif ($taxonomy_source === 'role') {
    foreach ($role_display_groups as $item) {
      $term_id = is_object($item['taxonomy_value']) ? $item['taxonomy_value']->term_id : $item['taxonomy_value'];
      $term_obj = get_term($term_id, 'speaker_role');
      if ($term_obj && !is_wp_error($term_obj)) {
        $display_groups[$term_obj->term_id] = $item['custom_display_title'] ?: $term_obj->name;
      }
    }
  }
  ?>

  <?php if ($tabbed_display && !empty($display_groups)): ?>
    <div class="tab-navigation">
      <?php foreach ($display_groups as $group_id => $label): ?>
        <button class="tab" data-group-id="<?= esc_attr($group_id); ?>">
          <?= esc_html($label); ?>
        </button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="taxonomy-groups tab-panels">
    <?php foreach ($qualified_speakers_by_year as $year_id => $groups): ?>
      <div class="speaker-year-group" data-year-id="<?= esc_attr($year_id); ?>">
        <?php foreach ($display_groups as $group_id => $label): ?>
          <?php $speakers = $groups[$group_id] ?? []; ?>
          <?php if (empty($speakers)) continue; ?>
          <div class="group-wrapper" data-group-id="<?= esc_attr($group_id); ?>">
            <?php if ($display_group_header): ?>
              <h3 class="group-title">
                <?= esc_html($label); ?>
              </h3>
            <?php endif; ?>
            <div class="speaker-list">
              <?php foreach ($speakers as $speaker): ?>
                <div class="speaker-card" data-speaker-id="<?= esc_attr($speaker['id']); ?>">
                  <?php if (!empty($speaker['speaker_image'])): ?>
                    <img class="speaker-photo" src="<?= esc_url($speaker['speaker_image']); ?>" alt="<?= esc_attr($speaker['name']); ?>">
                  <?php endif; ?>

                  <?php if ($taxonomy_source === 'award' && isset($speaker['award_rank'])): ?>
                    <div class="rank-badge">
                      <?= esc_html($speaker['award_rank']); ?>
                    </div>
                  <?php endif; ?>

                  <div class="speaker-info">
                    <h4><?= esc_html($speaker['name']); ?></h4>
                    <p><?= esc_html($speaker['job_title']); ?>, <?= esc_html($speaker['company']); ?></p>
                  </div>

                  <?php if ($taxonomy_source === 'role'): ?>
                    <?php $logo = get_field('company_logo', $speaker['id']); ?>
                    <?php if (!empty($logo)): ?>
                      <div class="company-logo">
                        <img src="<?= esc_url($logo['url']); ?>" alt="<?= esc_attr($speaker['company']); ?>">
                      </div>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>