<?php
// Fetch ACF fields
$block_title = get_field('block_title') ?: '';
$block_subtitle = get_field('block_subtitle') ?: '';
$population_method = get_field('population_method') ?: 'manual';
$carousel_items = [];
$sponsor_query_args = [];

$background_color = get_field('background_color') ?: '#FFFFFF';
$text_color = get_field('text_color') ?: '#121212';

// Manual Population (Admin Adds Logos and Links)
if ($population_method === 'manual') {
    if (have_rows('carousel_item')) {
        while (have_rows('carousel_item')) {
            the_row();
            $image = get_sub_field('carousel_image');
            $link = get_sub_field('carousel_item_link');

            if ($image && $link) {
                $carousel_items[] = [
                    'image' => $image,
                    'link' => $link,
                ];
            }
        }
    }
}

// Automatic Population (Admin Selects Specific Sponsors)
elseif ($population_method === 'automatic') {
    $selected_sponsors = get_field('select_sponsors');

    if ($selected_sponsors) {
        foreach ($selected_sponsors as $sponsor_id) {
            $image = get_field('sponsor_logo', $sponsor_id);
            $link = get_field('sponsor_website', $sponsor_id);

            if ($image && $link) {
                $carousel_items[] = [
                    'image' => $image,
                    'link' => $link,
                ];
            }
        }
    }
}

// Class-Based Population (Admin Selects Sponsor Type and Tier)
elseif ($population_method === 'class') {
    $selected_types = get_field('selected_sponsor_types');
    $selected_tiers = get_field('selected_sponsor_tiers');

    if ($selected_types || $selected_tiers) {
        $tax_query = [];

        if ($selected_types) {
            $tax_query[] = [
                'taxonomy' => 'sponsor-type',
                'field'    => 'id',
                'terms'    => $selected_types,
            ];
        }

        if ($selected_tiers) {
            $tax_query[] = [
                'taxonomy' => 'sponsor-tier',
                'field'    => 'id',
                'terms'    => $selected_tiers,
            ];
        }

        $sponsor_query_args = [
            'post_type'      => 'sponsor',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'tax_query'      => $tax_query,
        ];
    }
}

// All Sponsors (Fetch All Sponsor Posts)
elseif ($population_method === 'all') {
    $sponsor_query_args = [
        'post_type'      => 'sponsor',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ];
}

// Run WP_Query for "class" or "all" Methods
if (!empty($sponsor_query_args)) {
    $sponsors = new WP_Query($sponsor_query_args);

    if ($sponsors->have_posts()) {
        while ($sponsors->have_posts()) {
            $sponsors->the_post();
            $image = get_field('sponsor_logo');
            $link = get_field('sponsor_website');

            if ($image && $link) {
                $carousel_items[] = [
                    'image' => $image,
                    'link' => $link,
                ];
            }
        }
        wp_reset_postdata();
    }
}

?>

<section class="logo-carousel-module-wrapper" style="--bg-color: <?= esc_attr($background_color); ?>; --text-color: <?= esc_attr($text_color); ?>;">
    <?php if ($block_title): ?>
        <h1 class="carousel-title"><?php echo esc_html($block_title); ?></h1>
    <?php endif; ?>

    <?php if ($block_subtitle): ?>
        <div class="carousel-subtitle"><?php echo esc_html($block_subtitle); ?></div>
    <?php endif; ?>

    <div class="logos">
        <div class="logos-slide">
            <?php foreach ($carousel_items as $item): ?>
                <a href="<?php echo esc_url($item['link']); ?>" target="_blank">
                    <img src="<?php echo esc_url($item['image']); ?>" alt="Sponsor Logo">
                </a>
            <?php endforeach; ?>
            <?php foreach ($carousel_items as $item): ?>
                <a href="<?php echo esc_url($item['link']); ?>" target="_blank">
                    <img src="<?php echo esc_url($item['image']); ?>" alt="Sponsor Logo">
                </a>
            <?php endforeach; ?>
        </div>
        <div class="logos-slide">
            <?php foreach ($carousel_items as $item): ?>
                <a href="<?php echo esc_url($item['link']); ?>" target="_blank">
                    <img src="<?php echo esc_url($item['image']); ?>" alt="Sponsor Logo">
                </a>
            <?php endforeach; ?>
            <?php foreach ($carousel_items as $item): ?>
                <a href="<?php echo esc_url($item['link']); ?>" target="_blank">
                    <img src="<?php echo esc_url($item['image']); ?>" alt="Sponsor Logo">
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
