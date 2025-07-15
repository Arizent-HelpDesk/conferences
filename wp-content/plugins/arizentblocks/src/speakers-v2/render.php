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
$block_title = get_field('title');
$block_subtitle = get_field('subtitle');

$show_tabs = get_field('show_tabs');
$taxonomy_source = get_field('taxonomy_source');
$tab_config = $taxonomy_source === 'award' ? get_field('awards_tab_config') : get_field('roles_tab_congig');
?>
<section>
    <div>
        <div><?php echo esc_html($block_title); ?></div>
        <div><?php echo esc_html($block_subtitle); ?></div>
    </div>
    <div>
        <?php if ($show_tabs && $tab_config): ?>
        <div>
            <ul>
                <?php foreach ($tab_config as $index => $tab): 
                    $term = $tab['taxonomy_value'];
                    $slug = is_array($term) ? $term['slug'] : get_term($term)->slug;
                    $custom_tab_title = $tab['custom_tab_title'];

                ?>
                    <li 
                        role="tab" 
                        tabindex="<?php echo $index === 0 ? '0' : '-1'; ?>"
                        aria-selected="<?php echo $index === 0 ? 'true' : 'false';?>"
                        class="speaker-block__tab <?= $index === 0 ? 'is-active' : ''; ?>"
                        data-tab-id="<?= esc_attr($slug); ?>"
                    ><?php echo esc_html($custom_tab_title); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        <div>
            <div>SPEAKER RESULTS</div>
        </div>
    </div>
</section>