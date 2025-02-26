<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$population_method = get_field('population_method') ?: '';
$manual_sponsors = get_field('manual_sponsors') ?: [];
$number_sponsors = get_field('number_of_sponsors') ?: 8;
$selected_tiers = get_field('sponsor_tier') ?: [];
$group_by_tier = get_field('group_by_tier') ?: false;
$show_search_bar = get_field('show_search_bar') ?: false;
$targeted_event_years = get_field('event_year') ?: [];

// Convert selected tier IDs to names & order
$tier_priorities = [];
$selected_tier_names = [];
if (!empty($selected_tiers)) {
    foreach ($selected_tiers as $index => $tier_id) {
        $tier = get_term($tier_id);
        if ($tier && !is_wp_error($tier)) {
            $selected_tier_names[] = $tier->name;
            $tier_priorities[$tier->name] = $index + 1; // Maintain tier order from field
        }
    }
}

// Default tier order if none selected
if (empty($tier_priorities)) {
    $tier_priorities = [
        'Platinum' => 1,
        'Gold' => 2,
        'Silver' => 3,
    ];
}

// Ensure it's an array
if (!is_array($targeted_event_years)) {
    $targeted_event_years = [$targeted_event_years];
}

// Retrieve sponsors based on the population method
$sponsors_query_args = [
    'post_type' => 'sponsor',
    'post_status' => 'publish',
    'numberposts' => -1,
];

if (!empty($targeted_event_years)) {
    $sponsors_query_args['tax_query'][] = [
        'taxonomy' => 'event-year',
        'field'    => 'term_id',  // We're using term IDs here
        'terms'    => $targeted_event_years,
        'operator' => 'IN',
    ];
}

if ($population_method === 'featured') {
    $sponsors_query_args['meta_query'] = [
        [
            'key' => 'featured_sponsor',
            'value' => 'true',
            'compare' => 'LIKE',
        ],
    ];
    $sponsors_query_args['posts_per_page'] = $number_sponsors;
} elseif ($population_method === 'random') {
    $sponsors_query_args['orderby'] = 'rand';
    $sponsors_query_args['posts_per_page'] = $number_sponsors;
}

$sponsors = ($population_method === 'manual') ? $manual_sponsors : get_posts($sponsors_query_args);

$sponsor_groups = [];

foreach ($sponsors as $sponsor) {
    $acf_fields = get_fields($sponsor->ID);
    $tier_id = $acf_fields['sponsor_tier'] ?? null;
    $tier_name = $tier_id ? get_term($tier_id)->name ?? 'Sponsor' : 'Sponsor';

    $sponsor_groups[$tier_name][] = $sponsor;
}

uksort($sponsor_groups, function ($a, $b) use ($tier_priorities) {
    $priority_a = $tier_priorities[$a] ?? PHP_INT_MAX;
    $priority_b = $tier_priorities[$b] ?? PHP_INT_MAX;
    return $priority_a <=> $priority_b;
});
?>

<div class="sponsor-module-wrapper">
    <?php foreach ($sponsor_groups as $group_name => $sponsors): ?>
        <div class="sponsor-group">
            <div class="sponsor-group-title"><?php echo esc_html($group_name); ?></div>
            <div class="sponsor-list">
                <?php foreach ($sponsors as $sponsor): ?>
                    <?php 
                        $acf_fields = get_fields($sponsor->ID);
                        $sessions_data = [];
                        $resources_data = $acf_fields['sponsor_resources'] ?? [];
                        $post_content = get_post_field('post_content', $sponsor->ID);
                        $formatted_content = wp_kses_post(apply_filters('the_content', $post_content));
                        $tier_id = $acf_fields['sponsor_tier'] ?? null;
                        $tier_name = $tier_id ? get_term($tier_id)->name ?? 'Sponsor' : 'Sponsor';
                        $type_id = $acf_fields['sponsor_type'] ?? null;
                        $type_name = $type_id ? get_term($type_id)->name ?? 'General' : 'General';
                    ?>
                    <div class="sponsor-item" 
                         data-sponsor-id="<?php echo esc_attr($sponsor->ID); ?>" 
                         data-sponsor-name="<?php echo esc_attr($sponsor->post_title); ?>" 
                         data-sponsor-description="<?php echo esc_attr(apply_filters('the_content', get_post_field('post_content', $sponsor->ID))); ?>"
                         data-sponsor-logo="<?php echo esc_url($acf_fields['logo']); ?>"
                         data-sponsor-url="<?php echo esc_url($acf_fields['company_url']); ?>"
                         data-sponsor-tier="<?php echo esc_attr($tier_name)?>"
                         data-sponsor-type="<?php echo esc_attr($type_name)?>"
                         data-sponsor-product="<?php echo esc_attr($acf_fields['sponsor_product']); ?>"
                         data-sponsor-video="<?php echo esc_url($acf_fields['sponsor_video']); ?>"
                         data-sponsor-resources='<?php echo json_encode($resources_data); ?>'
                         data-sessions='<?php echo json_encode($sessions_data); ?>'>
                        <div class="sponsor-item-inner">
                            <div class="sponsor-item-front">
                                <img src="<?php echo esc_url($acf_fields['logo']); ?>" alt="<?php echo esc_attr($sponsor->post_title); ?>">
                                <?php if ($type_name === 'Demo'): ?><div class="demo-callout">DEMO PRESENTER</div><?php endif; ?>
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
                    <div class="modal-sponsor-demo-callout">Demo Presenter</div>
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
            <div class="modal-sponsor-resource-wrapper"></div>
        </div>
    </div>
</div>
