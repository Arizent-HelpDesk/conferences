<?php
// Get block settings
$block_title = get_field('block_title') ?: 'Agenda';
$block_subtitle = get_field('block_subtitle') ?: '';
$population_method = get_field('population_method') ?: 'manual';
$agenda_year = get_field('agenda_year') ?: date('Y');

// Initialize query arguments
$args = [
    'post_type'      => 'session',
    'posts_per_page' => -1,
    'meta_query'     => [
        'relation'    => 'AND',
        'date_clause' => [
            'key'     => 'session_date',
            'value'   => [$agenda_year . '-01-01', $agenda_year . '-12-31'],
            'compare' => 'BETWEEN',
            'type'    => 'DATE',
        ],
        'time_clause' => [
            'key'     => 'start_time',
            'compare' => 'EXISTS',
            'type'    => 'TIME',
        ],
    ],
    'orderby'        => [
        'date_clause' => 'ASC',
        'time_clause' => 'ASC',
    ],
];

// Handle population methods
if ($population_method === 'manual') {
    $manual_sessions = get_field('manual_sessions') ?: [];
    if (!empty($manual_sessions)) {
        $session_ids = wp_list_pluck($manual_sessions, 'ID');
        $args['post__in'] = $session_ids;
        $args['orderby'] = ['post__in' => 'ASC'];
    } else {
        $args = null;
    }
} elseif ($population_method === 'experience') {
    $experiences = get_field('experiences') ?: [];
    if ($experiences) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'session-track',
                'field'    => 'term_id',
                'terms'    => $experiences,
            ],
        ];
    }
} elseif ($population_method === 'type') {
    $session_types = get_field('session_type') ?: [];
    if ($session_types) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'session-types',
                'field'    => 'term_id',
                'terms'    => $session_types,
            ],
        ];
    }
} elseif ($population_method === 'tags') {
    $tags = get_field('tags') ?: [];
    if ($tags) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'session-tag',
                'field'    => 'term_id',
                'terms'    => $tags,
            ],
        ];
    }
} elseif ($population_method === 'featured') {
    $args['meta_query'][] = [
        'key'     => 'featured_session',
        'value'   => 'Featured',
        'compare' => 'LIKE',
    ];
}

// Query sessions
$query = $args ? new WP_Query($args) : null;

// Group sessions by date
$sessions_by_date = [];
if ($query && $query->have_posts()) {
    while ($query->have_posts()) {
        $query->the_post();
        $post_id = get_the_ID();
        $session_date = get_field('session_date', $post_id);
        if ($session_date) {
            $sessions_by_date[$session_date][] = get_post();
        }
    }
    ksort($sessions_by_date);
}
?>

<section class="agenda-block">
    <div class="agenda-header">
        <h2><?php echo esc_html($block_title); ?></h2>
        <?php if ($block_subtitle) : ?>
            <p><?php echo esc_html($block_subtitle); ?></p>
        <?php endif; ?>
    </div>

    <?php if (!empty($sessions_by_date)) : ?>
        <div class="agenda-tabs">
            <?php $first = true; foreach ($sessions_by_date as $date => $sessions) : ?>
                <button class="agenda-tab<?php echo $first ? ' active' : ''; ?>" data-date="<?php echo esc_attr($date); ?>">
                    <?php echo date('F j, Y', strtotime($date)); ?>
                </button>
                <?php $first = false; ?>
            <?php endforeach; ?>
        </div>

        <div class="agenda-content">
            <?php $first = true; foreach ($sessions_by_date as $date => $sessions) : ?>
                <div class="agenda-day<?php echo $first ? ' active' : ''; ?>" data-date="<?php echo esc_attr($date); ?>">
                    <?php foreach ($sessions as $index => $session) : ?>
                        <?php
                        $session_id = $session->ID;
                        $start_time = get_field('start_time', $session_id);
                        $end_time = get_field('end_time', $session_id);
                        $location = get_field('location', $session_id);
                        $experiences = get_the_terms($session_id, 'session-track');
                        $types = get_the_terms($session_id, 'session-types');
                        $tags = get_the_terms($session_id, 'session-tag');
                        ?>
                        <div class="session-item" style="<?php echo ($index < count($sessions) - 1) ? 'border-bottom: 1px solid #ccc;' : ''; ?>">
                            <div class="session-header">
                                <span class="session-time"><?php echo esc_html($start_time); ?></span>
                                <h3 class="session-title"><?php echo esc_html(get_the_title($session_id)); ?></h3>
                            </div>

                            <div class="session-meta">
                                <?php if ($experiences && count($experiences) > 1) : ?>
                                    <?php foreach ($experiences as $experience) : ?>
                                        <span class="session-chip experience-chip"><?php echo esc_html($experience->name); ?></span>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if ($types && count($types) > 1) : ?>
                                    <?php foreach ($types as $type) : ?>
                                        <span class="session-chip type-chip"><?php echo esc_html($type->name); ?></span>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if ($tags && count($tags) > 1) : ?>
                                    <?php foreach ($tags as $tag) : ?>
                                        <span class="session-chip tag-chip"><?php echo esc_html($tag->name); ?></span>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <p class="session-time-range"><?php echo esc_html($start_time . ' - ' . $end_time); ?></p>
                            <?php if ($location) : ?>
                                <p class="session-location"><?php echo esc_html($location); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php $first = false; ?>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <p>No sessions found.</p>
    <?php endif; ?>
</section>

<?php wp_reset_postdata(); ?>
