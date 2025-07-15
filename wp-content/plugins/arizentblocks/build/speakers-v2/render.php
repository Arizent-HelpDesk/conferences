<?php 
/* 
Updated speaker module: 
GOAL - Should be able to emulate all current block use cases related to speakers: Featured Speaker Block, Speaker Block

Requirements:

Functional Reqs:

1. Title (Text field)
2. Subtitle (Text field)
3. Tabs (e.g. 'Show Tabs' - Option that can be toggled on)
    3a. Tabs can list award categories (e.g Baning, Finance, Women to Watch, etc. - Powered by the 'Awards' taxonomy) - Maybe this selection is powered by the population method?
    3b. Should tabs be able to also sort Speakers by their role? Year? (Year may recieve an independent dropdown that works on a higher level)
    3c. IF TABS ARE TOGGLED ON...
        3ci. A conditional field appears asking the user to select the taxonomy group ('Awards', 'Speaker Role', etc.) that should be referenced
        3cii. Once a taxonomy group is selected, a repeater field appears giving the admin the ability to select and order the taxonomy values they want in the tabs
            3cii-1. Each repeater item will include: Taxonomy value (e.g. 'Most Powerful Women in Banking') and Custom tab title (e.g. 'Banking')
        3ciii. The taxonomies selected to be featured in the tab will dictate the Speakers/People that are qualified to appear in the module, and they will be organized under their respective tabs
3. Year Select Dropdown (Option that can be toggled on) (NEEDS THINKING)
    3a. If enabled, should all years be available in the dropdown? Or should the user be able to specify the years they want in the dropdown?
    3b. If enabled, 'Event Year' block field could possibly not be necessary as the frontend dropdown options will dictate the qualified speakers (this gets tricky because the awarded year is different from the general event year. e.g. Someone could win Women to Watch in 2024, and Banking in 2025, and their event years would be 2024 & 2025) - May need to specify the relative years to populate the dropdown, are they 'Awarded Years' or simply just 'Event Years'?
4. Search Bar (Option that can be toggled on)
5. Population Method (Single select dropdown field)
    5a. All Speakers
        5ai. All speakers by default
        5aii. Single select Option for how the groups are organized ('Awards' or 'Speaker Role'), if none are selected it is full list of speakers. - this is how we can construct the tabs. Depending on which option is selected, and if tabs are enabled, that will populate the tabs with the appropriate taxonomy options (think long form role based organization but instead they are organized into tabs)
        5aiii. If an Option is selected, then a secondary multi-select field appears with the associated taxonomy items ('Women in Banking/Women in finance/Women to watch', etc. or 'Demo Presenter/moderator/speaker' etc.)
    5b. Featured Speakers
        5bi. Qualifies only speakers who have the 'Featured' checkbox toggled on
        5bii. Do we need filtering here?
    5c. Random
        5ci. Populates randomly
6. Click Action: Modal || Dedicated Page (Option can be selected and will dictate where a speaker card click directs the user, either modal popup fires with speaker information or new tab opens on speaker dedicated page)
7. Ordering
    7a. Need a conditional option to order by rank (1) if 'Awards' taxonomy (not needed for 'Honorees' because we don't need rank if we are filtering by Role) is selected, any other method of filtering should be organized by last name.
8. Max count (if tabs are enabled limit is required and max is automatically set to 8)
9. CTA


Style Reqs:

1. Background Color
2. Title and Subtitle Text Color
3. CTA Styling  (bg and text - leverage the dropdown options - need to improve these but custom select works well in Dynamic Promo block)
4. General Style Selector (Professional || Default) - Theme settings Option field
    4a. This will dictate the overall look and feel of the modal. I think this should be done from the sites and settings, but there should be code in place to append class names within the block depending on which style is selected. We can do this across all blocks. 
*/

// Block Settings
$title = get_field('title');
$subtitle = get_field('subtitle');
$show_tabs = get_field('show_tabs');
$tab_source = get_field('taxonomy_source'); // 'award' or 'speaker_role'
$tab_config = get_field('taxonomy_source') === 'award'
  ? get_field('awards_tab_config')
  : get_field('roles_tab_config'); // Repeater: [taxonomy_value, custom_tab_title]

$show_year_dropdown = get_field('show_year_dropdown');
$year_type = get_field('year_source'); // 'event-year' or 'award-year'
$custom_years = get_field('custom_years');

$show_search = get_field('show_search');
$population_method = get_field('population_method'); // 'all', 'featured', 'random'
$population_taxonomy_filter = get_field('population_taxonomy_filter'); // Used to further narrow population
$population_terms = get_field('population_terms');

$click_action = get_field('click_behavior'); // 'modal' or 'page'
$order_mode = get_field('ordering'); // 'rank' or 'alpha'
$max_count = get_field('max_count');
$cta_text = get_field('cta_text');
$cta_link = get_field('cta_link');

$style_theme = get_field('style_theme');
$background_color = get_field('background_color');

// Set wrapper class
$classes = ['speaker-block'];
if ($style_theme) $classes[] = 'speaker-block--' . sanitize_title($style_theme);
if ($background_color) $classes[] = 'has-background';
?>

<section class="<?= esc_attr(implode(' ', $classes)); ?>" <?php if ($background_color): ?>style="background-color: <?= esc_attr($background_color); ?>"<?php endif; ?>>
	<div class="speaker-block__container">
		<?php if ($title): ?>
			<h2 class="speaker-block__title"><?= esc_html($title); ?></h2>
		<?php endif; ?>

		<?php if ($subtitle): ?>
			<p class="speaker-block__subtitle"><?= esc_html($subtitle); ?></p>
		<?php endif; ?>

		<?php if ($show_year_dropdown && !empty($custom_years)): ?>
			<div class="speaker-block__filter">
				<label for="speaker-year-select">Viewing Honorees from</label>
				<select id="speaker-year-select" class="speaker-block__year-dropdown">
					<option value="">All</option>
					<?php foreach ($custom_years as $item): ?>
						<?php $year_term = get_term($item['year']); ?>
						<option value="<?= esc_attr($year_term->term_id); ?>">
							<?= esc_html($year_term->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		<?php endif; ?>

		<?php if ($show_search): ?>
			<div class="speaker-block__search">
				<input type="text" placeholder="Search speakers..." class="speaker-block__search-input" />
			</div>
		<?php endif; ?>

		<?php if ($show_tabs && $tab_config): ?>
			<ul class="speaker-block__tabs">
				<?php foreach ($tab_config as $index => $tab): ?>
					<li class="<?= $index === 0 ? 'active' : ''; ?>" data-tab="<?= esc_attr($tab['taxonomy_value']); ?>">
						<?= esc_html($tab['custom_tab_title']); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php
		// Define tabs or default to single tab (none)
		$tabs = $show_tabs && $tab_config ? $tab_config : [['taxonomy_value' => null]];

		foreach ($tabs as $tab):
			$term_id = $tab['taxonomy_value'];
			$tab_slug = $term_id ? get_term($term_id)->slug : 'all';

			$args = [
				'post_type' => 'speaker',
				'post_status' => 'publish',
				'posts_per_page' => $max_count ?: -1,
			];

			// Apply meta filter for "Featured"
			if ($population_method === 'featured') {
				$args['meta_query'][] = [
					'key' => 'featured_speaker',
					'value' => 'Featured',
					'compare' => 'LIKE',
				];
			}

			// Random ordering
			if ($population_method === 'random') {
				$args['orderby'] = 'rand';
			} else {
				$args['orderby'] = 'title';
				$args['order'] = 'ASC';
			}

			// Taxonomy filter
			if ($term_id) {
				$args['tax_query'][] = [
					'taxonomy' => $tab_source,
					'terms' => $term_id,
				];
			}

			// Optional additional population filters
			if ($population_taxonomy_filter && $population_terms) {
				$args['tax_query'][] = [
					'taxonomy' => $population_taxonomy_filter,
					'terms' => $population_terms,
					'field' => 'term_id',
				];
			}

			$query = new WP_Query($args);
			?>

			<div class="speaker-block__tab-content" data-tab-content="<?= esc_attr($tab_slug); ?>">
				<?php
				if ($query->have_posts()):
					$count = 0;
					while ($query->have_posts()): $query->the_post();
						$count++;
						$speaker_id = get_the_ID();
						$first = get_field('first_name', $speaker_id);
						$last = get_field('last_name', $speaker_id);
						$name = trim("$first $last");
						$job_title = get_field('job_title', $speaker_id);
						$company = get_field('company', $speaker_id);
						$company_logo = get_field('company_logo', $speaker_id);
						$image = get_field('speaker_image', $speaker_id);
						$profile_link = get_permalink($speaker_id);

						// Get Award Rank if in Awards mode
						$award_rank = null;
						if ($tab_source === 'award' && have_rows('awards_received', $speaker_id)) {
							while (have_rows('awards_received', $speaker_id)) {
								the_row();
								if (get_sub_field('award_name') === $term_id) {
									$award_rank = get_sub_field('award_rank');
									break;
								}
							}
						}
						?>

						<div class="speaker-block__card" data-name="<?= esc_attr($name); ?>">
							<div class="speaker-block__image">
								<?php if ($image): ?>
									<img src="<?= esc_url($image); ?>" alt="<?= esc_attr($name); ?>" />
								<?php endif; ?>
								<?php if ($award_rank): ?>
									<span class="speaker-block__rank"><?= esc_html($award_rank); ?></span>
								<?php elseif ($company_logo): ?>
									<img class="speaker-block__company-logo" src="<?= esc_url($company_logo); ?>" alt="<?= esc_attr($company); ?>" />
								<?php endif; ?>
							</div>
							<div class="speaker-block__meta">
								<strong><?= esc_html($name); ?></strong><br />
								<span><?= esc_html($job_title); ?></span><br />
								<em><?= esc_html($company); ?></em>
							</div>

							<?php if ($click_action === 'modal'): ?>
								<button class="speaker-block__open-modal" data-speaker-id="<?= $speaker_id; ?>">More Info</button>
							<?php else: ?>
								<a href="<?= esc_url($profile_link); ?>" class="speaker-block__view-profile" target="_blank">View Profile</a>
							<?php endif; ?>
						</div>

					<?php endwhile;
					wp_reset_postdata(); ?>
				<?php else: ?>
					<p>No speakers found in this category.</p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<?php if ($cta_text && $cta_link): ?>
			<div class="speaker-block__cta">
				<a href="<?= esc_url($cta_link); ?>" class="btn"><?= esc_html($cta_text); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>