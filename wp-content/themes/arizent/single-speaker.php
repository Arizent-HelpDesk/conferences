<?php get_header(); ?>

<div class="speaker-page-wrapper">
    <div class="speaker-content">
        <!-- Speaker Header -->
        <div class="speaker-header">
            <div class="speaker-header-content">
                <?php if (has_post_thumbnail()): ?>
                    <img class="speaker-image" src="<?php the_post_thumbnail_url('large'); ?>" alt="<?php the_title(); ?>">
                <?php endif; ?>
                <div class="speaker-info">
                    <h1 class="speaker-name"><?php the_title(); ?></h1>
                    <?php if (get_field('job_title')): ?>
                        <p class="speaker-job"><?php the_field('job_title'); ?></p>
                    <?php endif; ?>
                    <?php if (get_field('company')): ?>
                        <p class="speaker-company"><?php the_field('company'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Speaker Description -->
        <div class="speaker-description">
            <?php the_content(); ?>
        </div>

        <!-- Featured Sessions -->
        <div class="speaker-sessions">
            <h2>Featured Sessions</h2>
            <div class="sessions-list">
                <?php
                $sessions = new WP_Query(array(
                    'post_type' => 'session',
                    'meta_query' => array(
                        array(
                            'key' => 'session_speakers',  // ACF relationship field name
                            'value' => '"' . get_the_ID() . '"',
                            'compare' => 'LIKE',
                        ),
                    ),
                ));

                if ($sessions->have_posts()) :
                    while ($sessions->have_posts()) : $sessions->the_post(); ?>
                        <div class="session-item">
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php the_excerpt(); ?></p>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata();
                else : ?>
                    <p>No sessions found for this speaker.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
