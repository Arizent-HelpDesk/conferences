<?php get_header(); ?>

<div class="single-speaker-page-wrapper">
    <div class="single-speaker-content">
        <!-- Speaker Header -->
        <div class="single-speaker-header">
            <div class="single-speaker-header-content">
                <?php if (get_field('speaker_image')): ?>
                    <img class="single-speaker-image" src="<?php the_field('speaker_image'); ?>" alt="<?php the_title(); ?>">
                <?php endif; ?>
                <div class="single-speaker-info">
                    <h1 class="single-speaker-name"><?php the_title(); ?></h1>
                    <?php if (get_field('job_title')): ?>
                        <p class="single-speaker-job"><?php the_field('job_title'); ?></p>
                    <?php endif; ?>
                    <?php if (get_field('company')): ?>
                        <p class="single-speaker-company"><?php the_field('company'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Speaker Description -->
        <div class="single-speaker-description">
            <?php the_content(); ?>
        </div>

        <!-- Featured Sessions -->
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
        ?>
        <div class="single-speaker-sessions">
            <h2>Featured Sessions</h2>
            <div class="single-sessions-list">
                <?php while ($sessions->have_posts()) : $sessions->the_post(); ?>
                    <div class="single-session-item">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php the_excerpt(); ?></p>
                    </div>
                <?php endwhile;
                wp_reset_postdata(); 
                ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
