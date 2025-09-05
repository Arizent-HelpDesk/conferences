<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$population_method = get_field('population_method') ?: 'tier';
$targeted_year = get_field('targeted_year'); // ID or WP_Term supported
$targeted_sponsor_tiers = get_field('targeted_sponsor_tiers') ?: [];
$targeted_sponsor_types = get_field('targeted_sponsor_types') ?: [];
$multisite_selector = get_field('multisite_selector') ?: [];
$manual_sponsors = get_field('manual_sponsors') ?: [];
$number_of_sponsors = get_field('number_of_sponsors');

// Helper to normalize term-like values to an integer term_id
$get_term_id = function($value) {
    if ($value instanceof WP_Term) return intval($value->term_id);
    if (is_object($value) && isset($value->term_id)) return intval($value->term_id);
    if (is_numeric($value)) return intval($value);
    return 0;
};

// Helper to resolve image value (URL|ID|array) to a URL
$resolve_image_url = function($value) {
    if (empty($value)) return '';
    if (is_array($value)) {
        if (!empty($value['url']) && is_string($value['url'])) return esc_url($value['url']);
        if (!empty($value['ID']) && is_numeric($value['ID'])) {
            $url = wp_get_attachment_image_url(intval($value['ID']), 'full');
            return $url ? esc_url($url) : '';
        }
        return '';
    }
    if (is_numeric($value)) {
        $url = wp_get_attachment_image_url(intval($value), 'full');
        return $url ? esc_url($url) : '';
    }
    if (is_string($value)) return esc_url($value);
    return '';
};

// Resolve active year ID (accept ID or term object)
$active_year_id = $targeted_year ? $get_term_id($targeted_year) : 0;

// Determine targeted multisites from block setting (preferred),
// falling back to page context only if none selected
$current_multisite_ids = [];
if (!empty($multisite_selector)) {
    $values = is_array($multisite_selector) ? $multisite_selector : [$multisite_selector];
    foreach ($values as $v) {
        if ($v instanceof WP_Term) {
            $current_multisite_ids[] = intval($v->term_id);
        } elseif (is_object($v) && isset($v->term_id)) {
            $current_multisite_ids[] = intval($v->term_id);
        } elseif (is_numeric($v)) {
            $current_multisite_ids[] = intval($v);
        }
    }
    $current_multisite_ids = array_values(array_unique(array_filter($current_multisite_ids)));
}

// If none selected, do not filter by multisite (qualify all sites)

// Build display groups and allowed ids based on population method
$display_groups = [];
$allowed_term_ids = [];

if ($population_method === 'tier') {
    foreach ($targeted_sponsor_tiers as $row) {
        $term_id = $get_term_id($row['sponsor_tier'] ?? null);
        if ($term_id) {
            $term = get_term($term_id, 'sponsor-tier');
            if ($term && !is_wp_error($term)) {
                $display_groups[$term_id] = [
                    'label' => $row['sponsor_tier_title'] ?: $term->name,
                    'term_name' => $term->name,
                    'render_treatment' => $row['render_treatment'] ?: 'default',
                ];
                $allowed_term_ids[] = $term_id;
            }
        }
    }
} elseif ($population_method === 'type') {
    foreach ($targeted_sponsor_types as $row) {
        $term_id = $get_term_id($row['sponsor_type'] ?? null);
        if ($term_id) {
            $term = get_term($term_id, 'sponsor-type');
            if ($term && !is_wp_error($term)) {
                $display_groups[$term_id] = [
                    'label' => $row['sponsor_type_title'] ?: $term->name,
                    'term_name' => $term->name,
                    'render_treatment' => $row['render_treatment'] ?: 'default',
                ];
                $allowed_term_ids[] = $term_id;
            }
        }
    }
}

// Prepare container for grouped sponsors: [group_term_id|0 => [sponsor objects]]
$grouped_sponsors = [];

// Helper to qualify a sponsor row against year and multisite
$row_qualifies = function(array $row) use ($active_year_id, $current_multisite_ids, $get_term_id) {
    $year_ok = true;
    $site_ok = true;

    $row_year = $row['sponsor_event_year'] ?? null; // ID or WP_Term
    if ($active_year_id) {
        $row_year_id = $get_term_id($row_year);
        $year_ok = ($row_year_id === $active_year_id);
    }

    $row_sites = $row['multisite_association'] ?? [];
    $row_site_ids = array_values(array_filter(array_map(function($v){
        if ($v instanceof WP_Term) return intval($v->term_id);
        if (is_object($v) && isset($v->term_id)) return intval($v->term_id);
        if (is_numeric($v)) return intval($v);
        return 0;
    }, (array) $row_sites)));

    if (!empty($current_multisite_ids)) {
        $site_ok = !empty(array_intersect($current_multisite_ids, $row_site_ids));
    }

    return $year_ok && $site_ok;
};

// Manual population keeps explicit order; otherwise, query all sponsors
if ($population_method === 'manual' && !empty($manual_sponsors)) {
    $candidate_posts = array_map(fn($p) => is_object($p) ? $p : get_post(intval($p)), $manual_sponsors);
} else {
    $candidate_posts = get_posts([
        'post_type' => 'sponsor',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
}

foreach ($candidate_posts as $sp) {
    if (!$sp) continue;
    $sponsor_id = $sp->ID;
    $acf = get_fields($sponsor_id) ?: [];
    $info_rows = isset($acf['sponsor_information']) && is_array($acf['sponsor_information']) ? $acf['sponsor_information'] : [];

    // Find all qualified rows for this sponsor under the current filters
    $qualified_rows = array_values(array_filter($info_rows, $row_qualifies));

    // Fallback for legacy data ONLY when no multisite is selected.
    // If a multisite is selected, we must NOT fallback, otherwise sponsors
    // without matching multisite rows would incorrectly appear.
    if (empty($current_multisite_ids) && in_array($population_method, ['tier','type'], true) && empty($qualified_rows)) {
        $fallback_ok = true;
        if ($active_year_id) {
            // If a specific year is targeted, ensure sponsor has that term
            $fallback_ok = has_term($active_year_id, 'event-year', $sponsor_id);
        }

        if ($fallback_ok) {
            if ($population_method === 'tier') {
                $fallback_tier_id = intval($acf['sponsor_tier'] ?? 0);
                if (!$fallback_tier_id) {
                    $tier_terms = wp_get_post_terms($sponsor_id, 'sponsor-tier', ['fields' => 'ids']);
                    if (!is_wp_error($tier_terms) && !empty($tier_terms)) {
                        $fallback_tier_id = intval($tier_terms[0]);
                    }
                }
                if ($fallback_tier_id) {
                    $fallback_tier_term = get_term($fallback_tier_id, 'sponsor-tier');
                    if ($fallback_tier_term && !is_wp_error($fallback_tier_term)) {
                        $qualified_rows = [ [ 'sponsor_tier' => $fallback_tier_term ] ];
                    }
                }
            } else { // type
                $fallback_type_id = intval($acf['sponsor_type'] ?? 0);
                if (!$fallback_type_id) {
                    $type_terms = wp_get_post_terms($sponsor_id, 'sponsor-type', ['fields' => 'ids']);
                    if (!is_wp_error($type_terms) && !empty($type_terms)) {
                        $fallback_type_id = intval($type_terms[0]);
                    }
                }
                if ($fallback_type_id) {
                    $fallback_type_term = get_term($fallback_type_id, 'sponsor-type');
                    if ($fallback_type_term && !is_wp_error($fallback_type_term)) {
                        $qualified_rows = [ [ 'sponsor_type' => $fallback_type_term ] ];
                    }
                }
            }
        }
    }

    // In tier/type modes, if still no qualified rows, skip this sponsor; allow 'all'/'manual'.
    if (in_array($population_method, ['tier','type'], true) && empty($qualified_rows)) continue;

    // Manual mode: do not enforce multisite, but enforce targeted year if set.
    // A manually selected sponsor qualifies if there is a repeater row for the
    // targeted year; otherwise, the sponsor must have the top-level event-year term.
    if ($population_method === 'manual' && $active_year_id) {
        $has_row_for_year = false;
        foreach ((array) $info_rows as $row) {
            $row_year_id = $get_term_id($row['sponsor_event_year'] ?? null);
            if ($row_year_id === $active_year_id) { $has_row_for_year = true; break; }
        }
        if (!$has_row_for_year && !has_term($active_year_id, 'event-year', $sponsor_id)) {
            continue; // exclude manually selected sponsor that doesn't match targeted year
        }
    }

    // Prepare commonly used data
    $post_content = get_post_field('post_content', $sponsor_id);
    $formatted_content = wp_kses_post(apply_filters('the_content', $post_content));
    $tier_id_top = $acf['sponsor_tier'] ?? null; // may be unused when rows present
    $type_id_top = $acf['sponsor_type'] ?? null; // may be unused when rows present
    $resources_data_top = is_array($acf['sponsor_resources'] ?? null) ? $acf['sponsor_resources'] : [];
    $demo_data_top = is_array($acf['demo_details'] ?? null) ? $acf['demo_details'] : [];
    $landing_page_url = get_permalink($sponsor_id);

    // Determine grouping for each qualified row
    if ($population_method === 'tier' || $population_method === 'type') {
        foreach ($qualified_rows as $row) {
            $gid = ($population_method === 'tier')
                ? $get_term_id($row['sponsor_tier'] ?? null)
                : $get_term_id($row['sponsor_type'] ?? null);
            if (!$gid) continue;
            if (!empty($allowed_term_ids) && !in_array($gid, $allowed_term_ids, true)) continue;

            // Field sourcing rules:
            // - logo and company_url: top-level only
            // - flip_card_bug, sponsor_product, sponsor_video, resources, demos: row-only (no fallback)
            $top_logo_url = $resolve_image_url($acf['logo'] ?? '');
            $top_company_url = esc_url($acf['company_url'] ?? '');
            $row_flip_bug = isset($row['flip_card_bug']) && $row['flip_card_bug'] !== '' ? $row['flip_card_bug'] : '';
            $row_product = isset($row['sponsor_product']) && $row['sponsor_product'] !== '' ? $row['sponsor_product'] : '';
            $row_video = !empty($row['sponsor_video']) ? esc_url($row['sponsor_video']) : '';

            $row_resources = is_array($row['sponsor_resources'] ?? null) ? $row['sponsor_resources'] : [];
            $row_resources_norm = array_map(function($resource) use ($resolve_image_url) {
                return [
                    'sponsor_resource_title' => esc_html($resource['sponsor_resource_title'] ?? ''),
                    'sponsor_resource_description' => wp_kses_post($resource['sponsor_resource_description'] ?? ''),
                    'sponsor_resource_promo_image' => $resolve_image_url($resource['sponsor_resource_promo_image'] ?? ''),
                    'sponsor_resource_cta_text' => esc_html($resource['sponsor_resource_cta_text'] ?? ''),
                    'sponsor_resource_downloadable_link' => esc_url($resource['sponsor_resource_downloadable_link'] ?? ''),
                ];
            }, $row_resources);

            $row_demos = is_array($row['demo_details'] ?? null) ? $row['demo_details'] : [];
            $row_demos_norm = array_map(function($demo) {
                return [
                    'demo_product' => esc_html($demo['demo_product'] ?? ''),
                    'demo_description' => wp_kses_post($demo['demo_description'] ?? ''),
                ];
            }, $row_demos);

            $row_description_html = !empty($row['sponsor_dedicated_description'])
                ? wp_kses_post(apply_filters('the_content', $row['sponsor_dedicated_description']))
                : $formatted_content;

            $row_tier_id = $get_term_id($row['sponsor_tier'] ?? $tier_id_top);
            $row_type_id = $get_term_id($row['sponsor_type'] ?? $type_id_top);
            $row_tier_term = $row_tier_id ? get_term($row_tier_id, 'sponsor-tier') : null;
            $row_type_term = $row_type_id ? get_term($row_type_id, 'sponsor-type') : null;
            $row_tier_name = ($row_tier_term && !is_wp_error($row_tier_term)) ? $row_tier_term->name : '';
            $row_type_name = ($row_type_term && !is_wp_error($row_type_term)) ? $row_type_term->name : '';

            $row_year_id = $get_term_id($row['sponsor_event_year'] ?? null);
            $row_matches_year = ($active_year_id && $row_year_id === $active_year_id);

            $row_sponsor_obj = [
                'id' => $sponsor_id,
                'title' => get_the_title($sponsor_id),
                'logo' => $top_logo_url,
                'company_url' => $top_company_url,
                'content' => $row_description_html,
                'flip_card_bug' => $row_flip_bug,
                'sponsor_product' => $row_product,
                'sponsor_video' => $row_video,
                'resources' => $row_resources_norm,
                'demos' => $row_demos_norm,
                'demo_brief' => (isset($row['demo_brief']) && trim((string)$row['demo_brief']) !== '') ? esc_html($row['demo_brief']) : '',
                'first_demo_product' => !empty($row_demos_norm) ? ($row_demos_norm[0]['demo_product'] ?? '') : '',
                'landing_page_url' => esc_url($landing_page_url),
                'tier_name' => $row_tier_name,
                'type_name' => $row_type_name,
                '_priority_match_year' => $row_matches_year ? 1 : 0,
            ];

            // De-dupe per group by sponsor id; prefer row matching targeted year
            $existing_index = null;
            if (!empty($grouped_sponsors[$gid])) {
                foreach ($grouped_sponsors[$gid] as $idx => $existing) {
                    if (isset($existing['id']) && intval($existing['id']) === $sponsor_id) {
                        $existing_index = $idx;
                        break;
                    }
                }
            }
            if ($existing_index === null) {
                $grouped_sponsors[$gid][] = $row_sponsor_obj;
            } else {
                $existing = $grouped_sponsors[$gid][$existing_index];
                $existing_priority = intval($existing['_priority_match_year'] ?? 0);
                if ($row_sponsor_obj['_priority_match_year'] > $existing_priority) {
                    $grouped_sponsors[$gid][$existing_index] = $row_sponsor_obj;
                }
            }
        }
    } elseif ($population_method === 'all' || $population_method === 'manual') {
        // Choose preferred row: one matching targeted year first
        $preferred_row = null;
        if (!empty($qualified_rows)) {
            foreach ($qualified_rows as $row) {
                $row_year_id = $get_term_id($row['sponsor_event_year'] ?? null);
                if ($active_year_id && $row_year_id === $active_year_id) { $preferred_row = $row; break; }
            }
            if (!$preferred_row) { $preferred_row = $qualified_rows[0]; }
        } else {
            // No qualified rows (e.g., manual without row constraints) – use first available row or top-level only
            $preferred_row = !empty($info_rows) ? $info_rows[0] : [];
        }

        $row = is_array($preferred_row) ? $preferred_row : [];

        // Field sourcing rules for all/manual display object
        $top_logo_url = $resolve_image_url($acf['logo'] ?? '');
        $top_company_url = esc_url($acf['company_url'] ?? '');
        $row_flip_bug = isset($row['flip_card_bug']) && $row['flip_card_bug'] !== '' ? $row['flip_card_bug'] : '';
        $row_product = isset($row['sponsor_product']) && $row['sponsor_product'] !== '' ? $row['sponsor_product'] : '';
        $row_video = !empty($row['sponsor_video']) ? esc_url($row['sponsor_video']) : '';

        $row_resources = is_array($row['sponsor_resources'] ?? null) ? $row['sponsor_resources'] : [];
        $row_resources_norm = array_map(function($resource) use ($resolve_image_url) {
            return [
                'sponsor_resource_title' => esc_html($resource['sponsor_resource_title'] ?? ''),
                'sponsor_resource_description' => wp_kses_post($resource['sponsor_resource_description'] ?? ''),
                'sponsor_resource_promo_image' => $resolve_image_url($resource['sponsor_resource_promo_image'] ?? ''),
                'sponsor_resource_cta_text' => esc_html($resource['sponsor_resource_cta_text'] ?? ''),
                'sponsor_resource_downloadable_link' => esc_url($resource['sponsor_resource_downloadable_link'] ?? ''),
            ];
        }, $row_resources);

        $row_demos = is_array($row['demo_details'] ?? null) ? $row['demo_details'] : [];
        $row_demos_norm = array_map(function($demo) {
            return [
                'demo_product' => esc_html($demo['demo_product'] ?? ''),
                'demo_description' => wp_kses_post($demo['demo_description'] ?? ''),
            ];
        }, $row_demos);

        $row_description_html = !empty($row['sponsor_dedicated_description'])
            ? wp_kses_post(apply_filters('the_content', $row['sponsor_dedicated_description']))
            : $formatted_content;

        $row_tier_id = $get_term_id($row['sponsor_tier'] ?? $tier_id_top);
        $row_type_id = $get_term_id($row['sponsor_type'] ?? $type_id_top);
        $row_tier_term = $row_tier_id ? get_term($row_tier_id, 'sponsor-tier') : null;
        $row_type_term = $row_type_id ? get_term($row_type_id, 'sponsor-type') : null;
        $row_tier_name = ($row_tier_term && !is_wp_error($row_tier_term)) ? $row_tier_term->name : '';
        $row_type_name = ($row_type_term && !is_wp_error($row_type_term)) ? $row_type_term->name : '';

        $row_sponsor_obj = [
            'id' => $sponsor_id,
            'title' => get_the_title($sponsor_id),
            'logo' => $top_logo_url,
            'company_url' => $top_company_url,
            'content' => $row_description_html,
            'flip_card_bug' => $row_flip_bug,
            'sponsor_product' => $row_product,
            'sponsor_video' => $row_video,
            'resources' => $row_resources_norm,
            'demos' => $row_demos_norm,
            'demo_brief' => (isset($row['demo_brief']) && trim((string)$row['demo_brief']) !== '') ? esc_html($row['demo_brief']) : '',
            'first_demo_product' => !empty($row_demos_norm) ? ($row_demos_norm[0]['demo_product'] ?? '') : '',
            'landing_page_url' => esc_url($landing_page_url),
            'tier_name' => $row_tier_name,
            'type_name' => $row_type_name,
        ];

        $grouped_sponsors[0][] = $row_sponsor_obj;
    }
}

// Build a default display group for 'all' or 'manual'
if (in_array($population_method, ['all', 'manual'], true)) {
    $display_groups = [
        0 => [
            'label' => $block_title ?: 'Sponsors',
            'term_name' => $block_title ?: 'Sponsors',
            'render_treatment' => 'default',
        ],
    ];
}

// If no display groups targeted but we have grouped sponsors (tier/type),
// build groups dynamically so non-multisite sites still render.
if (empty($display_groups) && !empty($grouped_sponsors) && in_array($population_method, ['tier','type'], true)) {
    foreach (array_keys($grouped_sponsors) as $gid) {
        if ($gid === 0) {
            $label = $block_title ?: 'Sponsors';
            $term_name = $label;
        } else {
            $tax = ($population_method === 'tier') ? 'sponsor-tier' : 'sponsor-type';
            $term = get_term($gid, $tax);
            $term_name = ($term && !is_wp_error($term)) ? $term->name : 'Sponsors';
            $label = $term_name;
        }
        $display_groups[$gid] = [
            'label' => $label,
            'term_name' => $term_name,
            'render_treatment' => 'default',
        ];
    }
}

// Sort sponsors alphabetically within each group and apply cap
foreach ($grouped_sponsors as $gid => &$items) {
    usort($items, fn($a,$b) => strcasecmp($a['title'], $b['title']));
    if (!empty($number_of_sponsors) && is_numeric($number_of_sponsors)) {
        $items = array_slice($items, 0, intval($number_of_sponsors));
    }
}
unset($items);

?>

<section class="sponsor-module-wrapper">
    <?php if (!empty($block_title) && !in_array($population_method, ['all','manual'], true)) : ?>
        <h2 class="sponsor-module-title"><?php echo esc_html($block_title); ?></h2>
    <?php endif; ?>

    <div class="sponsor-module-content-wrapper">
        <?php foreach ($display_groups as $group_term_id => $group_info):
            $sponsors = $grouped_sponsors[$group_term_id] ?? [];
            if (empty($sponsors)) continue;
            $display_name = $group_info['label'] ?: $group_info['term_name'];
            $treatment = isset($group_info['render_treatment']) && $group_info['render_treatment'] ? $group_info['render_treatment'] : 'default';
            $group_class = 'sponsor-group sponsor-group--' . sanitize_html_class($treatment);
        ?>
            <div class="<?php echo esc_attr($group_class); ?>">
                <div class="sponsor-group-title"><?php echo esc_html($display_name); ?></div>
                <div class="sponsor-list">
                    <?php foreach ($sponsors as $sponsor): ?>
                        <?php if ($treatment === 'default') : ?>
                            <div class="sponsor-item"
                                 data-sponsor-id="<?php echo esc_attr($sponsor['id']); ?>"
                                 data-sponsor-name="<?php echo esc_attr($sponsor['title']); ?>"
                                 data-sponsor-description="<?php echo esc_attr($sponsor['content']); ?>"
                                 data-sponsor-logo="<?php echo esc_url($sponsor['logo']); ?>"
                                 data-sponsor-url="<?php echo esc_url($sponsor['company_url']); ?>"
                                 data-sponsor-label-bug="<?php echo esc_attr($sponsor['flip_card_bug']); ?>"
                                 data-sponsor-product="<?php echo esc_attr($sponsor['sponsor_product']); ?>"
                                 data-sponsor-video="<?php echo esc_url($sponsor['sponsor_video']); ?>"
                                 data-sponsor-resources='<?php echo json_encode($sponsor['resources'], JSON_HEX_QUOT | JSON_HEX_TAG); ?>'
                                 data-sponsor-demos='<?php echo json_encode($sponsor['demos'], JSON_HEX_QUOT | JSON_HEX_TAG); ?>'>
                                <div class="sponsor-item-inner">
                                    <div class="sponsor-item-front">
                                        <?php if (!empty($sponsor['logo'])): ?>
                                            <img src="<?php echo esc_url($sponsor['logo']); ?>" alt="<?php echo esc_attr($sponsor['title']); ?>">
                                        <?php endif; ?>
                                        <?php if (!empty($sponsor['flip_card_bug'])) : ?>
                                            <div class="flip-card-bug"><?php echo esc_html($sponsor['flip_card_bug']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="sponsor-item-back">
                                        <div class="sponsor-item-back-content-wrapper">
                                            <div class="sponsor-item-back-title"><?php echo esc_html($sponsor['title']); ?></div>
                                            <div class="sponsor-item-back-subtitle-wrapper"><?php echo $sponsor['content']; ?></div>
                                            <button class="sponsor-learn-more">Learn More</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php
                                $is_demo_type = isset($sponsor['type_name']) && strtolower($sponsor['type_name']) === 'demo';
                                $bug_text = '';
                                if (!empty($sponsor['flip_card_bug'])) {
                                    $bug_text = $sponsor['flip_card_bug'];
                                } elseif ($is_demo_type) {
                                    $bug_text = 'DEMO PRESENTER';
                                }
                                $first_resource = null;
                                if (!empty($sponsor['resources']) && is_array($sponsor['resources'])) {
                                    $first_resource = $sponsor['resources'][0];
                                }
                            ?>
                            <div class="sponsor-item sponsor-item--<?php echo esc_attr($treatment); ?>">
                                <div class="sponsor-item-body">
                                    <div class="sponsor-item-header">
                                        <?php if (!empty($sponsor['logo'])): ?>
                                            <img class="sponsor-item-logo" src="<?php echo esc_url($sponsor['logo']); ?>" alt="<?php echo esc_attr($sponsor['title']); ?>">
                                        <?php endif; ?>
                                        <?php if (!empty($bug_text)) : ?>
                                            <div class="sponsor-item-bug"><?php echo esc_html($bug_text); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="sponsor-item-content">
                                        <div class="sponsor-item-title"><?php echo esc_html($sponsor['title']); ?></div>
                                        <?php
                                            $is_demo = $is_demo_type;
                                            $has_demo_brief = !empty($sponsor['demo_brief']);
                                        ?>
                                        <div class="sponsor-item-description">
                                            <?php if ($is_demo): ?>
                                                <?php if ($has_demo_brief): ?>
                                                    <div class="sponsor-item-demo-brief"><?php echo $sponsor['demo_brief']; ?></div>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <?php echo $sponsor['content']; ?>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ($is_demo_type && !empty($sponsor['demos'])): ?>
                                            <div class="sponsor-item-demos">
                                                <?php foreach ($sponsor['demos'] as $demo): ?>
                                                    <div class="sponsor-item-demo">
                                                        <?php if (!empty($demo['demo_product'])): ?>
                                                            <div class="sponsor-item-demo-title"><?php echo esc_html($demo['demo_product']); ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($demo['demo_description'])): ?>
                                                            <div class="sponsor-item-demo-description"><?php echo wp_kses_post($demo['demo_description']); ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php elseif (!$is_demo_type && !empty($first_resource)) : ?>
                                            <div class="sponsor-item-resource">
                                                <?php if (!empty($first_resource['sponsor_resource_title'])): ?>
                                                    <div class="sponsor-item-resource-title"><?php echo esc_html($first_resource['sponsor_resource_title']); ?></div>
                                                <?php endif; ?>
                                                <?php if (!empty($first_resource['sponsor_resource_description'])): ?>
                                                    <div class="sponsor-item-resource-description"><?php echo wp_kses_post($first_resource['sponsor_resource_description']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($treatment === 'toptier' && !empty($sponsor['sponsor_video'])): ?>
                                            <div class="sponsor-item-video-wrapper">
                                                <video class="sponsor-item-video" controls src="<?php echo esc_url($sponsor['sponsor_video']); ?>"></video>
                                            </div>
                                        <?php endif; ?>

                                        <div class="sponsor-item-cta">
                                            <a href="<?php echo esc_url($sponsor['landing_page_url'] ?? ''); ?>" target="_blank" rel="noopener noreferrer">VIEW DETAILS</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Block-scoped modal to avoid ID collisions across multiple blocks on a page -->
    <?php $modal_id = 'sponsor-modal-' . esc_attr($block['id']); ?>
    <div class="sponsor-modal hidden" id="<?php echo $modal_id; ?>">
        <div class="sponsor-modal-content">
            <button class="sponsor-modal-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <path d="M8.53268 25.3332L6.66602 23.4665L14.1327 15.9998L6.66602 8.53317L8.53268 6.6665L15.9993 14.1332L23.466 6.6665L25.3327 8.53317L17.866 15.9998L25.3327 23.4665L23.466 25.3332L15.9993 17.8665L8.53268 25.3332Z" fill="#333333"/>
                </svg>
            </button>
            <div class="sponsor-modal-header">
                <div class="sponsor-modal-header-content-wrapper">
                    <div class="modal-sponsor-logo-wrapper">
                        <img class="modal-sponsor-logo" src="" alt="Sponsor Logo">
                    </div>
                    <div class="modal-sponsor-info-wrapper">
                        <div class="modal-sponsor-flip-card-bug"></div>
                        <div class="modal-sponsor-name"></div>
                        <div class="modal-sponsor-product" ></div>
                        <a class="modal-sponsor-link" href="" target="_blank"></a>
                    </div>
                </div>
            </div>
            <div class="sponsor-modal-body">
                <div class="modal-sponsor-description"></div>
                <div class="modal-sponsor-video-wrapper">
                    <video class="modal-sponsor-video" controls></video>
                </div>
                <div class="modal-sponsor-demo-wrapper"></div>
                <div class="modal-sponsor-resource-wrapper"></div>
            </div>
        </div>
    </div>
</section>
