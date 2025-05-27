<?php
// Fetch ACF fields
$population_method = get_field('population_method') ?: 'all'; // Default method
$manual_sponsors = get_field('manual_sponsors') ?: [];
$selected_tiers = get_field('sponsor_tier') ?: [];
$selected_types = get_field('sponsor_type') ?: [];
$excluded_types = get_field('exclude_sponsor_types') ?: [];
$targeted_event_years = get_field('event_year') ?: [];

// Fetch custom titles from the block’s ACF settings
$tier_titles = get_field('sponsor_tier_titles') ?: []; // Stored per block

// Map tier IDs to their custom titles (for this block only)
$tier_title_map = [];
foreach ($tier_titles as $tier_title_entry) {
    $tier_id = $tier_title_entry['tier_id'] ?? null;
    $custom_title = $tier_title_entry['custom_tier_title'] ?? null;
    
    if ($tier_id && $custom_title) {
        $tier_title_map[$tier_id] = $custom_title;
    }
}

// Ensure arrays
$selected_tiers = is_array($selected_tiers) ? $selected_tiers : [$selected_tiers];
$selected_types = is_array($selected_types) ? $selected_types : [$selected_types];
$excluded_types = is_array($excluded_types) ? $excluded_types : [$excluded_types];
$targeted_event_years = is_array($targeted_event_years) ? $targeted_event_years : [$targeted_event_years];

// Initialize sponsor grouping array
$sponsor_groups = [];

// **Preserve ACF Order for Tiers & Types**
$tier_priorities = [];
if (!empty($selected_tiers)) {
    foreach ($selected_tiers as $index => $tier_id) {
        $tier = get_term($tier_id);
        if ($tier && !is_wp_error($tier)) {
            $tier_priorities[$tier->name] = $index + 1; // Maintain ACF order
        }
    }
}

$type_priorities = [];
if (!empty($selected_types)) {
    foreach ($selected_types as $index => $type_id) {
        $type = get_term($type_id);
        if ($type && !is_wp_error($type)) {
            $type_priorities[$type->name] = $index + 1;
        }
    }
}

// **Manual Population Method - Keep Post Field Order**
if ($population_method === 'manual' && !empty($manual_sponsors)) {
    $sponsors = $manual_sponsors;
} else {
    // **Standard Query-based Population**
    $sponsors_query_args = [
        'post_type'      => 'sponsor',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'title', // Alphabetical sorting within groups
        'order'          => 'ASC',
        'tax_query'      => [],
    ];

    // **Event-Year Filtering (applies to all methods)**
    if (!empty($targeted_event_years)) {
        $sponsors_query_args['tax_query'][] = [
            'taxonomy' => 'event-year',
            'field'    => 'term_id',
            'terms'    => $targeted_event_years,
            'operator' => 'IN',
        ];
    }

    // **Tier-Based Filtering (with Type Exclusions)**
    if ($population_method === 'tier' && !empty($selected_tiers)) {
        $sponsors_query_args['tax_query'][] = [
            'taxonomy' => 'sponsor-tier',
            'field'    => 'term_id',
            'terms'    => $selected_tiers,
            'operator' => 'IN',
        ];

        if (!empty($excluded_types)) {
            $sponsors_query_args['tax_query'][] = [
                'taxonomy' => 'sponsor-type',
                'field'    => 'term_id',
                'terms'    => $excluded_types,
                'operator' => 'NOT IN',
            ];
        }
    }
    // **Type-Based Filtering**
    elseif ($population_method === 'type' && !empty($selected_types)) {
        $sponsors_query_args['tax_query'][] = [
            'taxonomy' => 'sponsor-type',
            'field'    => 'term_id',
            'terms'    => $selected_types,
            'operator' => 'IN',
        ];
    }

    // Fetch Sponsors
    $sponsors = get_posts($sponsors_query_args);
}

// **Grouping & Sorting Sponsors**
foreach ($sponsors as $sponsor) {
    $acf_fields = get_fields($sponsor->ID);
    $tier_id = $acf_fields['sponsor_tier'] ?? null;
    $type_id = $acf_fields['sponsor_type'] ?? null;
    $sponsor_title = get_the_title($sponsor->ID);

    $tier_name = $tier_id ? get_term($tier_id)->name ?? null : null;
    $type_name = $type_id ? get_term($type_id)->name ?? null : null;

    if ($population_method === 'tier' && $tier_name) {
        $sponsor_groups[$tier_name][$sponsor_title] = $sponsor;
    } elseif ($population_method === 'type' && $type_name) {
        $sponsor_groups[$type_name][$sponsor_title] = $sponsor;
    } elseif ($population_method === 'all') {
        // Flat list, maintain alphabetical order
        $sponsor_groups['All Sponsors'][$sponsor_title] = $sponsor;
    } elseif ($population_method === 'manual') {
        // Manual keeps the custom order from ACF
        $sponsor_groups['All Sponsors'][] = $sponsor;
    }
}

// **Sort Sponsors Alphabetically Within Each Group**
if ($population_method !== 'manual') {
    foreach ($sponsor_groups as &$group) {
        ksort($group); // Sort sponsors alphabetically within each group
    }
}

// **Sort Groups Based on ACF Selection Order**
if ($population_method === 'tier') {
    uksort($sponsor_groups, function ($a, $b) use ($tier_priorities) {
        return ($tier_priorities[$a] ?? PHP_INT_MAX) <=> ($tier_priorities[$b] ?? PHP_INT_MAX);
    });
} elseif ($population_method === 'type') {
    uksort($sponsor_groups, function ($a, $b) use ($type_priorities) {
        return ($type_priorities[$a] ?? PHP_INT_MAX) <=> ($type_priorities[$b] ?? PHP_INT_MAX);
    });
}

// **Sort "All Sponsors" alphabetically as a flat list**
if ($population_method === 'all') {
    ksort($sponsor_groups['All Sponsors']);
}
?>

<div class="sponsor-module-wrapper">
    <div class="sponsor-module-content-wrapper">
    <?php foreach ($sponsor_groups as $group_name => $sponsors): 
        // Retrieve Tier ID using the taxonomy name
        $tier = get_term_by('name', $group_name, 'sponsor-tier');
        $tier_id = $tier ? $tier->term_id : null;

        // Check if we have a custom title for this tier ID
        if ($tier_id && isset($tier_title_map[$tier_id])) {
            $display_name = $tier_title_map[$tier_id];
        } else {
            $display_name = $group_name; // Default to taxonomy name if no custom title
        }
        ?>
        <div class="sponsor-group">
            <div class="sponsor-group-title"><?php echo esc_html($display_name); ?></div>
            <div class="sponsor-list">
                <?php foreach ($sponsors as $sponsor): ?>
                    <?php 
                        $acf_fields = get_fields($sponsor->ID);
                        $sessions_data = [];
                        $resources_data = is_array($acf_fields['sponsor_resources'] ?? null) ? $acf_fields['sponsor_resources'] : [];
                        $demo_data = is_array($acf_fields['demo_details'] ?? null) ? $acf_fields['demo_details'] : [];
                        $post_content = get_post_field('post_content', $sponsor->ID);
                        $formatted_content = wp_kses_post(apply_filters('the_content', $post_content));
                        $tier_id = $acf_fields['sponsor_tier'] ?? null;
                        $tier_name = $tier_id ? get_term($tier_id)->name ?? 'Sponsor' : 'Sponsor';
                        $type_id = $acf_fields['sponsor_type'] ?? null;
                        $type_name = $type_id ? get_term($type_id)->name ?? 'General' : 'General';

                        $only_demo_selected = (count($type_priorities) === 1 && isset($type_priorities['Demo']));
                        $filtering_by_type = ($population_method === 'type');
                        $sponsor_label_bug = '';
                        if (!empty($acf_fields['flip_card_bug'])) :
                            $sponsor_label_bug = $acf_fields['flip_card_bug'];
                        elseif (!($filtering_by_type && $only_demo_selected) && $type_name === 'Demo') :
                            $sponsor_label_bug = "Demo Presenter";
                        endif;
                    ?>
                    <div class="sponsor-item" 
                         data-sponsor-id="<?php echo esc_attr($sponsor->ID); ?>" 
                         data-sponsor-name="<?php echo esc_attr($sponsor->post_title); ?>" 
                         data-sponsor-description="<?php echo esc_attr(apply_filters('the_content', get_post_field('post_content', $sponsor->ID))); ?>"
                         data-sponsor-logo="<?php echo esc_url($acf_fields['logo']); ?>"
                         data-sponsor-url="<?php echo esc_url($acf_fields['company_url']); ?>"
                         data-sponsor-tier="<?php echo esc_attr($tier_name)?>"
                         data-sponsor-type="<?php echo esc_attr($type_name)?>"
                         data-sponsor-label-bug="<?php echo esc_attr($sponsor_label_bug) ?>"
                         data-sponsor-product="<?php echo esc_attr($acf_fields['sponsor_product']); ?>"
                         data-sponsor-video="<?php echo esc_url($acf_fields['sponsor_video']); ?>"
                         data-sponsor-resources='<?php echo json_encode(array_map(function($resource) {
                            return [
                                'sponsor_resource_title' => esc_html($resource['sponsor_resource_title']),
                                'sponsor_resource_description' => htmlspecialchars(apply_filters('the_content', $resource['sponsor_resource_description']), ENT_QUOTES, 'UTF-8'),
                                'sponsor_resource_promo_image' => esc_url($resource['sponsor_resource_promo_image']),
                                'sponsor_resource_cta_text' => esc_html($resource['sponsor_resource_cta_text']),
                                'sponsor_resource_downloadable_link' => esc_url($resource['sponsor_resource_downloadable_link']),       
                            ];
                        }, $resources_data), JSON_HEX_QUOT | JSON_HEX_TAG); ?>'
                        data-sponsor-demos='<?php echo json_encode(array_map(function($demo) {
                            return [
                                'demo_product' => esc_html($demo['demo_product']),
                                'demo_description' => htmlspecialchars(apply_filters('the_content', $demo['demo_description']), ENT_QUOTES, 'UTF-8'),
                            ];
                        }, $demo_data), JSON_HEX_QUOT | JSON_HEX_TAG); ?>'>
                        <div class="sponsor-item-inner">
                            <div class="sponsor-item-front">
                                <img src="<?php echo esc_url($acf_fields['logo']); ?>" alt="<?php echo esc_attr($sponsor->post_title); ?>">
                                <?php if (!empty($sponsor_label_bug)) : ?>
                                    <div class="flip-card-bug"><?php echo esc_html($sponsor_label_bug); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="sponsor-item-back">
                                <div class="sponsor-item-back-content-wrapper">
                                    <div class="sponsor-item-back-title"><?php echo esc_html($sponsor->post_title); ?></div>
                                    <div class="sponsor-item-back-subtitle-wrapper"><?php echo $formatted_content; ?></div>
                                    <button class="sponsor-learn-more">Learn More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
</div>

<div class="sponsor-modal hidden" id="sponsor-modal">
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
