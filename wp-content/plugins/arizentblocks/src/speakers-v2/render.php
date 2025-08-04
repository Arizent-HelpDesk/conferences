<?php
/**
 * Speaker Group Display Block
 */

// === Helper: Centralized Speaker Object Builder ===
function build_speaker_object($speaker_id, $default_texture, $highlight_texture) {
    $name       = get_the_title($speaker_id);
    $slug       = get_post_field('post_name', $speaker_id);
    $permalink  = get_permalink($speaker_id);
    $first_name = get_field('first_name', $speaker_id);
    $last_name  = get_field('last_name', $speaker_id);
    $job_title  = get_field('job_title', $speaker_id);
    $company    = get_field('company', $speaker_id);
    $company_logo = get_field('company_logo', $speaker_id) ?: null;

    // Determine background and image
    $background_texture = $highlight_texture ?? $default_texture;
    $speaker_image_raw  = get_field('speaker_image', $speaker_id) ?? '';
    $speaker_image      = $speaker_image_raw ? esc_url($speaker_image_raw) : esc_url($background_texture);

    // Contact & socials
    $show_email = get_field('display_email_on_website', $speaker_id);
    $email      = $show_email ? get_field('email', $speaker_id) : '';
    $show_socials = get_field('show_speaker_socials', $speaker_id);
    $socials = $show_socials ? [
        'linkedin' => get_field('linkedin', $speaker_id),
        'twitter'  => get_field('twitter', $speaker_id),
    ] : [];

    return [
        'id'         => $speaker_id,
        'name'       => $name,
        'slug'       => $slug,
        'permalink'  => $permalink,
        'first_name' => $first_name,
        'last_name'  => $last_name,
        'job_title'  => $job_title,
        'company'    => $company,
        'company_logo' => $company_logo,
        'speaker_image' => $speaker_image,
        'email'      => $email,
        'socials'    => $socials,
        'featured'   => get_field('featured_speaker', $speaker_id),
        'background_texture' => $background_texture,

        // 🔹 Always include these fields
        'event_years' => get_field('event_years', $speaker_id) ?: [],
        'roles'       => get_field('speaker_roles', $speaker_id) ?: [],
        'awards'      => get_field('awards_received', $speaker_id) ?: [],
        'sessions'    => get_field('sessions', $speaker_id) ?: [],
    ];
}

// === Define block field variables ===
$block_title = get_field('title') ?? null;
$block_subtitle = get_field('subtitle') ?? null;

// === Button Variables ===
$cta_copy = get_field('cta_copy') ?: '';
$cta_link = get_acf_link(get_field('cta_link'));
$btn_style = get_field('button_style') ?: 'default';
$btn_class = '';
$btn_inline_styles = '';
if ($btn_style === 'custom') {
    $btn_class = 'btn--custom';
    $btn_inline_styles = sprintf(
        'background-color:%s;border:1px solid %s;color:%s;',
        esc_attr(get_field('button_color') ?: '#121212'),
        esc_attr(get_field('button_border_color') ?: '#121212'),
        esc_attr(get_field('button_text_color') ?: '#FFFFFF')
    );
} elseif ($btn_style) {
    $btn_class = 'btn--' . $btn_style;
}

// === Anchor ===
$anchor = !empty($block['anchor']) ? esc_attr($block['anchor']) : 'block-' . $block['id'];

// === Config Variables ===
$population_method = get_field('population_method') ?? 'all';
$taxonomy_source   = get_field('taxonomy_source') ?? 'none';
$show_year_dropdown = get_field('show_year_dropdown') ?? false;
$target_year       = get_field('target_year');
$max_count         = get_field('max_count') ?? null;

$click_behavior    = get_field('click_behavior') ?? 'modal';
$tabbed_display    = get_field('show_tabs') ?? false;
$show_search       = $tabbed_display ? false : (get_field('show_search') ?? false);

$group_all         = ($tabbed_display || $population_method !== 'all' || $taxonomy_source === 'award') ? false : (get_field('group_all') ?? false);
$display_group_header = get_field('display_group_header') ?? true;
$allow_duplicates  = get_field('allow_duplicate_roles') ?? false;

$manual_speakers   = get_field('manual_speaker_selection') ?? [];
$role_display_groups = ($taxonomy_source === 'role') ? get_field('role_display_groups') : [];
$award_display_groups = ($taxonomy_source === 'award') ? get_field('award_display_groups') : [];

// === Styling Variables ===
$speaker_background_texture = get_field('speaker_background_texture', 'option');
$highlight_texture = get_field('highlight_speaker_background_texture', 'option');

// === Build display groups ===
$display_groups = [];
$allowed_term_ids = [];

$groups_config = $taxonomy_source === 'award' ? $award_display_groups : ($taxonomy_source === 'role' ? $role_display_groups : []);
foreach ($groups_config as $item) {
    $term_id = is_object($item['taxonomy_value']) ? $item['taxonomy_value']->term_id : $item['taxonomy_value'];
    $taxonomy = $taxonomy_source === 'award' ? 'award' : 'speaker_role';
    $term_obj = get_term($term_id, $taxonomy);
    if ($term_obj && !is_wp_error($term_obj)) {
        $display_groups[$term_id] = [
            'label'     => $item['custom_display_title'] ?: $term_obj->name,
            'term_name' => $term_obj->name,
        ];
        $allowed_term_ids[] = $term_id;
    }
}

// === Setup Years ===
$available_years = [];
$active_year_ids = [];
$year_mode = 'single';

if ($population_method === 'all' && $show_year_dropdown) {
    $year_mode = 'dropdown';
    $selected_years = get_field('target_dropdown_years') ?: [];
    $available_years = array_map(fn($year) => is_object($year) ? $year : get_term($year, 'event-year'), $selected_years);
    usort($available_years, fn($a, $b) => intval($b->name) - intval($a->name));
    $active_year_ids = array_map(fn($term) => $term->term_id, $available_years);
} elseif ($target_year) {
    $available_years = [$target_year];
    $active_year_ids = [$target_year->term_id];
}

// === Fetch All Speakers ===
$all_speakers = get_posts([
    'post_type'      => 'speaker',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
]);

$qualified_speakers_by_year = [];

// === Populate Speakers by Method ===
foreach ($all_speakers as $speaker_post) {
    $speaker_id = $speaker_post->ID;
    if ($population_method === 'manual' && !in_array($speaker_id, $manual_speakers)) continue;
    if ($population_method === 'featured' && !get_field('featured_speaker', $speaker_id)) continue;

    $speaker_obj = build_speaker_object($speaker_id, $speaker_background_texture, $highlight_texture);
    $entry_year_ids = ($population_method === 'manual' || $population_method === 'random')
        ? [$target_year->term_id]
        : array_map(fn($y) => is_object($y) ? $y->term_id : (get_term($y, 'event-year')->term_id ?? null), (array)$speaker_obj['event_years']);

    foreach ($entry_year_ids as $year_id) {
        if (!in_array($year_id, $active_year_ids)) continue;

        if ($taxonomy_source === 'award') {
            foreach ($speaker_obj['awards'] as $award) {
                if (!$award['award_name'] || !$award['year_awarded']) continue;
                if (!in_array($award['award_name']->term_id, $allowed_term_ids)) continue;
                if ($award['year_awarded']->term_id !== $year_id) continue;

                $qualified_speakers_by_year[$year_id][$award['award_name']->term_id][] = $speaker_obj;
            }
        } elseif ($taxonomy_source === 'role') {
            $assigned = false;
            foreach ($speaker_obj['roles'] as $role_entry) {
                $role_year = $role_entry['active_role_year'] ?? null;
                if (!is_object($role_year) || $role_year->term_id !== $year_id) continue;

                // Primary role
                if ($role_entry['primary_role'] instanceof WP_Term && in_array($role_entry['primary_role']->term_id, $allowed_term_ids)) {
                    $qualified_speakers_by_year[$year_id][$role_entry['primary_role']->term_id][] = $speaker_obj;
                    $assigned = true;
                    if (!$allow_duplicates) break;
                }

                // Additional roles
                if ($allow_duplicates || !$assigned) {
                    foreach ($role_entry['additional_roles'] as $add_term) {
                        if ($add_term instanceof WP_Term && in_array($add_term->term_id, $allowed_term_ids)) {
                            $qualified_speakers_by_year[$year_id][$add_term->term_id][] = $speaker_obj;
                            if (!$allow_duplicates) break 2;
                        }
                    }
                }
            }
        } else {
            $qualified_speakers_by_year[$year_id][0][] = $speaker_obj;
        }
    }
}

// === Random Population ===
if ($population_method === 'random') {
    $random_year_id = $target_year ? $target_year->term_id : 0;
    $eligible = array_filter($all_speakers, function($sp) use ($random_year_id) {
        $years = get_field('event_years', $sp->ID) ?: [];
        $entry_year_ids = array_map(fn($y) => is_object($y) ? $y->term_id : (get_term($y, 'event-year')->term_id ?? null), (array)$years);
        return in_array($random_year_id, $entry_year_ids, true);
    });

    $all_objs = array_map(fn($sp) => build_speaker_object($sp->ID, $speaker_background_texture, $highlight_texture), $eligible);
    shuffle($all_objs);
    $max_count = !empty($max_count) && is_numeric($max_count) ? intval($max_count) : 8;

    $qualified_speakers_by_year = [
        $random_year_id => [ 0 => array_slice($all_objs, 0, $max_count) ]
    ];
    $display_groups = [ 0 => ['label' => '', 'term_name' => ''] ];
    $display_group_header = false;
    $show_year_dropdown = false;
}

// === Manual Population ===
if ($population_method === 'manual') {
    $manual_objs = array_map(fn($sp) => build_speaker_object(is_object($sp) ? $sp->ID : $sp, $speaker_background_texture, $highlight_texture), $manual_speakers);
    $qualified_speakers_by_year = [ 0 => [ 0 => $manual_objs ] ];
    $display_groups = [ 0 => ['label' => '', 'term_name' => ''] ];
    $display_group_header = false;
    $show_year_dropdown = false;
}

// === Flatten Groups ===
if ($group_all) {
    $display_groups = [ 0 => ['label' => '', 'term_name' => ''] ];
    foreach ($qualified_speakers_by_year as $year_id => $grouped_terms) {
        $merged = [];
        foreach ($grouped_terms as $speakers) {
            $merged = array_merge($merged, $speakers);
        }
        $qualified_speakers_by_year[$year_id] = [ 0 => $merged ];
    }
}

// === Sort Groups ===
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
    unset($grouped_terms, $speakers);
}
?>

<section id="<?= esc_attr($anchor); ?>" class="speaker-block<?= $tabbed_display ? ' tabbed' : ' list'; ?>" data-click-behavior="<?= esc_attr($click_behavior); ?>">
    <?php if ($block_title || $block_subtitle): ?>
        <div class="header-wrapper">
            <?php if ($block_title): ?><h1 class="block-title"><?= esc_html($block_title); ?></h1><?php endif; ?>
            <?php if ($block_subtitle): ?><div class="block-subtitle"><?= esc_html($block_subtitle); ?></div><?php endif; ?>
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
            <div class="year-dropdown-copy">Viewing <?= esc_html($taxonomy_source === 'award' ? 'Honorees' : 'Speakers'); ?> from </div>
            <select class="speaker-year-select">
                <?php foreach ($available_years as $year): ?>
                    <option value="<?= esc_attr($year->term_id); ?>"><?= esc_html($year->name); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <?php if ($tabbed_display && !empty($display_groups)): ?>
        <div class="tab-navigation">
            <?php foreach ($display_groups as $group_id => $group_info): ?>
                <button class="taxonomy-tab" data-group-id="<?= esc_attr($group_id); ?>"><?= esc_html($group_info['label']); ?></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="taxonomy-groups tab-panels">
        <?php foreach ($qualified_speakers_by_year as $year_id => $groups): ?>
            <div class="speaker-year-group" data-year-id="<?= esc_attr($year_id); ?>">
                <?php foreach ($display_groups as $group_id => $group_info): ?>
                    <?php $speakers = $groups[$group_id] ?? []; ?>
                    <?php if (empty($speakers)) continue; ?>
                    <div class="group-wrapper<?= (($show_year_dropdown || $tabbed_display) ? ' js-hidden' : ''); ?>" data-group-id="<?= esc_attr($group_id); ?>">
                        <?php if ($display_group_header && !$group_all): ?>
                            <h3 class="group-title">
                                <?= esc_html($taxonomy_source === 'award' ? $group_info['term_name'] : $group_info['label']); ?>
                            </h3>
                        <?php endif; ?>
                        <div class="speaker-list">
                            <?php foreach ($speakers as $speaker): ?>
                                <div class="speaker-card" 
                                    data-speaker-id="<?= esc_attr($speaker['id']); ?>" 
                                    data-speaker-info='<?= esc_attr(json_encode($speaker)); ?>'>
                                    <div class="speaker-image-wrapper" style="background-image:url('<?= esc_url($speaker['background_texture']); ?>');">
                                        <?php if (!empty($speaker['speaker_image'])): ?>
                                            <img src="<?= esc_url($speaker['speaker_image']); ?>" alt="<?= esc_attr($speaker['name']); ?>">
                                        <?php endif; ?>
                                        <?php if ($taxonomy_source === 'award' && !empty($speaker['award']['award_rank'])): ?>
                                            <div class="speaker-image-overlay rank-box"><span><?= esc_html($speaker['award']['award_rank']); ?></span></div>
                                        <?php elseif (!empty($speaker['company_logo'])): ?>
                                            <div class="speaker-image-overlay company-logo"><img src="<?= esc_url($speaker['company_logo']); ?>" alt="<?= esc_html($speaker['company']); ?>"></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="speaker-info">
                                        <div class="speaker-info-name"><?= esc_html($speaker['first_name'] && $speaker['last_name'] ? $speaker['first_name'].' '.$speaker['last_name'] : $speaker['name']); ?></div>
                                        <div class="speaker-info-job"><?= esc_html($speaker['job_title']); ?></div>
                                        <div class="speaker-info-company"><?= esc_html($speaker['company']); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="speaker-no-results"></div>

    <?php if ($cta_link): ?>
        <div class="speaker-block-cta-wrapper">
            <a class="speaker-block-button <?= esc_attr($btn_class); ?>" 
               href="<?= esc_url($cta_link['url']); ?>" 
               target="<?= esc_attr($cta_link['target']); ?>" 
               <?= $btn_inline_styles ? 'style="'.esc_attr($btn_inline_styles).'"' : ''; ?>>
               <?= esc_html($cta_copy ?: 'Learn More'); ?>
            </a>
        </div>
    <?php endif; ?>
</section>
