<?php
/**
 * Plugin Name:       Arizent Blocks
 * Description:       Example block scaffolded with Create Block tool.
 * Requires at least: 6.6
 * Requires PHP:      7.2
 * Version:           0.1.0
 * Author:            The WordPress Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       arizentblocks
 *
 * @package Arizentblocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Registers the block using the metadata loaded from the `block.json` file.
 * Behind the scenes, it registers also all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://developer.wordpress.org/reference/functions/register_block_type/
 */
function arizentblocks_register_acf_blocks() {
    if ( function_exists( 'acf_register_block_type' ) ) {
        // HERO
        acf_register_block_type( array(
            'name'            => 'hero',
            'title'           => __( 'Hero Block', 'arizentblocks' ),
            'description'     => __( 'A block to display a hero section dynamically.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/hero/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'hero', 'dynamic', 'title' ),
            'supports'        => array(
                'align' => array('wide', 'full'), // Enable wide and full alignment options
            ),
        ) );

        acf_register_block_type( array(
            'name'            => 'dynamichero',
            'title'           => __( 'Dynamic Hero Block', 'arizentblocks' ),
            'description'     => __( 'A block to display a hero section dynamically.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/dynamic-hero/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'hero', 'dynamic', 'title' ),
            'supports'        => array(
                'align' => array('wide', 'full'), // Enable wide and full alignment options
            ),
        ) );

        // EVENT OVERVIEW
        acf_register_block_type( array(
            'name'            => 'eventoverview',
            'title'           => __( 'Event Overview Block', 'arizentblocks' ),
            'description'     => __( 'A block to display a blurb and asset (image or video).', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/event-overview/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'event', 'overview', 'description', 'arizent' ),
        ) );

        // STATS AT-A-GLANCE
        acf_register_block_type( array(
            'name'            => 'statsataglance',
            'title'           => __( 'Stats at-a-Glance Block', 'arizentblocks' ),
            'description'     => __( 'Display stats module.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/stats-at-a-glance/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'stats', 'data', 'display', 'glance', 'arizent' ),
        ) );

        // STATS AT-A-GLANCE V2
        acf_register_block_type( array(
            'name'            => 'statsataglancev2',
            'title'           => __( 'Stats at-a-Glance V2 Block', 'arizentblocks' ),
            'description'     => __( 'Display stats module.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/stats-at-a-glance-v2/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'stats', 'data', 'display', 'glance', 'arizent' ),
        ) );

        // ANNOUNCEMENTS
        acf_register_block_type( array(
            'name'            => 'announcements',
            'title'           => __( 'Announcements Carousel Block', 'arizentblocks' ),
            'description'     => __( 'A block to display announcements.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/announcements/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'announcements', 'dynamic', 'arizent' ),
        ) );

        // FLIP CARDS
        acf_register_block_type( array(
            'name'            => 'flipcards',
            'title'           => __( 'Flip Cards Block', 'arizentblocks' ),
            'description'     => __( 'A block to display announcements.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/flip-cards/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'flip', 'cards', 'benefits', 'topics', 'arizent' ),
        ) );

        // STATIC CARDS
        acf_register_block_type( array(
            'name'            => 'staticcards',
            'title'           => __( 'Static Cards Block', 'arizentblocks' ),
            'description'     => __( 'Static Cards Block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/static-cards/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'cards', 'experiences', 'arizent' ),
        ) );

        // TESTIMONIALS
        acf_register_block_type( array(
            'name'            => 'testimonials',
            'title'           => __( 'Testimonials Block', 'arizentblocks' ),
            'description'     => __( 'A block to display attendee testimonials.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/testimonials/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'testimonials', 'comments', 'review', 'arizent' ),
        ) );

        // FEATURED CURATED PROGRAMS
        acf_register_block_type( array(
            'name'            => 'curatedprograms',
            'title'           => __( 'Featured Curated Programs Block', 'arizentblocks' ),
            'description'     => __( 'A block to display programs or experiences.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/featured-curated-programs/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'programs', 'grid', 'experience', 'arizent' ),
        ) );

        // LOGO CAROUSEL
        acf_register_block_type( array(
            'name'            => 'logocarousel',
            'title'           => __( 'Logo Carousel Block', 'arizentblocks' ),
            'description'     => __( 'A block to display a rotating array of logos.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/logo-carousel/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'logo', 'sponsor', 'carousel', 'arizent' ),
        ) );

        // SPEAKER HIGHLIGHT
        acf_register_block_type( array(
            'name'            => 'speakerhighlight',
            'title'           => __( 'Speaker Highlight Block', 'arizentblocks' ),
            'description'     => __( 'A block to display a single speaker - keynote.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/speaker-highlight/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'keynote', 'speaker', 'arizent' ),
        ) );

        // SPONSORSHIP TOUT
        acf_register_block_type( array(
            'name'            => 'sponsorshiptout',
            'title'           => __( 'Sponsorship Tout Block', 'arizentblocks' ),
            'description'     => __( 'A block to promote sponsorships.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/sponsorship-tout/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'sponsor', 'promo', 'arizent' ),
        ) );

        // GALLERY
        acf_register_block_type( array(
            'name'            => 'eventgallery',
            'title'           => __( 'Event Gallery Block', 'arizentblocks' ),
            'description'     => __( 'A block to highlight images from the event.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/gallery/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'gallery', 'pictures', 'images', 'arizent' ),
        ) );

        // SIDE-BY-SIDE
        acf_register_block_type( array(
            'name'            => 'sidebyside',
            'title'           => __( 'Side-by-side Block', 'arizentblocks' ),
            'description'     => __( 'A general side-by-side block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/side-by-side/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'side-by-side', 'general', 'images', 'arizent' ),
        ) );

        // REGISTER
        acf_register_block_type( array(
            'name'            => 'register',
            'title'           => __( 'Registration Block', 'arizentblocks' ),
            'description'     => __( 'Ticket Registration block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/register/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'register', 'ticket', 'pricing', 'box', 'arizent' ),
        ) );

        // FAQ
        acf_register_block_type( array(
            'name'            => 'faq',
            'title'           => __( 'FAQ Block', 'arizentblocks' ),
            'description'     => __( 'FAQ block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/faq/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'FAQ', 'question', 'answer', 'terms', 'arizent' ),
        ) );

        // MINI HERO
        acf_register_block_type( array(
            'name'            => 'minihero',
            'title'           => __( 'Micro Hero Block', 'arizentblocks' ),
            'description'     => __( 'Micro Hero block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/mini-hero/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'hero', 'header', 'micro', 'mini', 'title', 'arizent' ),
        ) );

        // SPLASH TESTIMONIAL
        acf_register_block_type( array(
            'name'            => 'splashtestimonial',
            'title'           => __( 'Splash Testimonial Block', 'arizentblocks' ),
            'description'     => __( 'Splash Testimonial Block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/splash-testimonials/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'splash', 'testimonial', 'attendee', 'quote', 'arizent' ),
        ) );

        // VENUE
        acf_register_block_type( array(
            'name'            => 'venue',
            'title'           => __( 'Venue Block', 'arizentblocks' ),
            'description'     => __( 'Venue block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/venue/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'venue', 'arizent' ),
        ) );

        // DYNAMIC PROMO
        acf_register_block_type( array(
            'name'            => 'dynamicpromo',
            'title'           => __( 'Dynamic Promo Block', 'arizentblocks' ),
            'description'     => __( 'Dynamic Promo block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/dynamic-promo/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'promo', 'side-by-side', 'dynamic', 'arizent' ),
            'supports' => array(
                'anchor'  => true,
                'spacing' => array(
                    'padding' => array( 'top', 'bottom' ),
                ),
            ),
        ) );

        // DYNAMIC SPONSORSHIP TOUT
        acf_register_block_type( array(
            'name'            => 'dynamicsponsorshiptout',
            'title'           => __( 'Dynamic Sponsorship Tout Block', 'arizentblocks' ),
            'description'     => __( 'Dynamic Sponsorship Tout block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/dynamic-sponsorship-tout/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'tout', 'sponsorship', 'quote', 'dynamic', 'arizent' ),
        ) );

        // MULTI-COLUMN
        acf_register_block_type( array(
            'name'            => 'multicolumn',
            'title'           => __( 'Multi-Column Block', 'arizentblocks' ),
            'description'     => __( 'Multi-Column block.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/multi-column/render.php',
            'category'        => 'layout',
            'icon'            => 'format-image',
            'keywords'        => array( 'columns', 'content', 'multi', 'dynamic', 'arizent' ),
            'supports'        => array('anchor' => true),
        ) );

        // AGENDA
        acf_register_block_type( array(
            'name'            => 'agenda',
            'title'           => __( 'Agenda Block', 'arizentblocks' ),
            'description'     => __( 'Displays an agenda with sessions and filters.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/agenda/render.php',
            'category'        => 'layout',
            'icon'            => 'schedule',
            'keywords'        => array( 'agenda', 'sessions', 'conference' ),
            'supports'        => array(
                'align' => array('wide', 'full'), // Enable wide and full alignment options
            ),
        ) );

        // AGENDA V2
        acf_register_block_type( array(
            'name'            => 'agendav2',
            'title'           => __( 'Agenda V2 Block', 'arizentblocks' ),
            'description'     => __( 'Displays an agenda with sessions and filters side-by-side.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/agenda-v2/render.php',
            'category'        => 'layout',
            'icon'            => 'schedule',
            'keywords'        => array( 'agenda', 'v2', 'sessions', 'conference' ),
            'supports'        => array(
                'align' => array('wide', 'full'), // Enable wide and full alignment options
            ),
        ) );

        // AGENDA AT-A-GLANCE
        acf_register_block_type( array(
            'name'            => 'agendaataglance',
            'title'           => __( 'Agenda At-A-Glance Block', 'arizentblocks' ),
            'description'     => __( 'Displays an abridged agenda with sessions and date tabs.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/agenda-at-a-glance/render.php',
            'category'        => 'layout',
            'icon'            => 'schedule',
            'keywords'        => array( 'agenda', 'glance', 'sessions', 'conference' ),
            'supports'        => array(
                'align' => array('wide', 'full'), // Enable wide and full alignment options
            ),
        ) );

        // SPEAKER
        acf_register_block_type( array(
            'name'            => 'speakers',
            'title'           => __( 'Speakers Block', 'arizentblocks' ),
            'description'     => __( 'Display a grid of speakers.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/speakers/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'speakers', 'keynote', 'speaker' ),
        ) );

        // SPEAKERS V2
        acf_register_block_type( array(
            'name'            => 'speakersv2',
            'title'           => __( 'Speakers V2 Block', 'arizentblocks' ),
            'description'     => __( 'Display a grid of speakers.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/speakers-v2/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'speakers', 'keynote', 'speaker', 'v2' ),
            'supports'        => array(
                'anchor' => true,
                'spacing'   => array( 'padding' => ['top', 'bottom']),
            ),
        ) );

        // SPONSORS
        acf_register_block_type( array(
            'name'            => 'sponsors',
            'title'           => __( 'Sponsors Block', 'arizentblocks' ),
            'description'     => __( 'Display a grid of sponsors.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/sponsors/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'sponsor', 'sponsors', 'company', 'clients' ),
        ) );

        // SPONSORS
        acf_register_block_type( array(
            'name'            => 'sponsorsv2',
            'title'           => __( 'Sponsors V2 Block', 'arizentblocks' ),
            'description'     => __( 'Display a grid of sponsors.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/sponsors-v2/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'sponsor', 'sponsors', 'company', 'clients', 'v2' ),
        ) );

        // FEATURED SPEAKER
        acf_register_block_type( array(
            'name'            => 'featuredspeakers',
            'title'           => __( 'Featured Speakers Block', 'arizentblocks' ),
            'description'     => __( 'Display a grid of featured speakers.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/featured_speakers/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'speakers', 'keynote', 'speaker', 'featured' ),
        ) );

        // TEST FILTERABLE SPEAKERS BLOCK
        acf_register_block_type( array(
            'name'            => 'testfilterablespeakers',
            'title'           => __( 'Test Filterable Speakers Block', 'arizentblocks' ),
            'description'     => __( 'Displays a specified grid of speakers using speaker role.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/test-filterable-speakers/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'speakers', 'keynote', 'speaker' ),
        ) );

        // TEST FILTERABLE SPEAKERS BLOCK
        acf_register_block_type( array(
            'name'            => 'standoutbenefitcards',
            'title'           => __( 'Standout Benefit Cards Block', 'arizentblocks' ),
            'description'     => __( 'Displays a set of cards, the center being a standout by default.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/standout-benefit-cards/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'cards', 'benefits', 'content' ),
        ) );

        // CONTENT FEATURE BLOCK
        acf_register_block_type( array(
            'name'            => 'contentfeature',
            'title'           => __( 'Content Feature Block', 'arizentblocks' ),
            'description'     => __( 'Displays two columns split to display a highlight and a list.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/content-feature/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'content', 'feature', 'table', 'list' ),
        ) );

        // FEATURE QUOTE BLOCK
        acf_register_block_type( array(
            'name'            => 'featuredquote',
            'title'           => __( 'Featured Quote Block', 'arizentblocks' ),
            'description'     => __( 'Displays quote with headshot.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/featured-quote/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'quote', 'feature', 'speaker' ),
        ) );

        // CARD GRID BLOCK
        acf_register_block_type( array(
            'name'            => 'cardgrid',
            'title'           => __( 'Card Grid Block', 'arizentblocks' ),
            'description'     => __( 'Displays a grid of cards.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/card-grid/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'cards', 'grid', 'content' ),
        ) );

        // CARD GRID BLOCK
        acf_register_block_type( array(
            'name'            => 'contentcard',
            'title'           => __( 'Content Card Block', 'arizentblocks' ),
            'description'     => __( 'Displays a grid of cards.', 'arizentblocks' ),
            'render_template' => plugin_dir_path( __FILE__ ) . '/build/content-card/render.php',
            'category'        => 'layout',
            'icon'            => 'groups',
            'keywords'        => array( 'cards', 'grid', 'content', 'promo', 'award', 'insight' ),
        ) );
        
    }
}
add_action( 'acf/init', 'arizentblocks_register_acf_blocks' );

function arizentblocks_enqueue_block_assets($block_name, $dir) {
    // Generate paths for JS and CSS
    $script_path = $dir . 'view.js';
    $style_path = $dir . 'style-index.css';

    // Full paths for checking existence
    $script_full_path = plugin_dir_path(__FILE__) . $script_path;
    $style_full_path = plugin_dir_path(__FILE__) . $style_path;

    // Register script if file exists
    if (file_exists($script_full_path)) {
        wp_enqueue_script(
            "arizentblocks-{$block_name}-view",
            plugin_dir_url(__FILE__) . $script_path,
            array('wp-element', 'wp-blocks', 'wp-block-editor'),
            filemtime($script_full_path), // Cache busting using file modification time
            true
        );
    }

    // Register style if file exists
    if (file_exists($style_full_path)) {
        wp_enqueue_style(
            "arizentblocks-{$block_name}-style",
            plugin_dir_url(__FILE__) . $style_path,
            array(),
            filemtime($style_full_path) // Cache busting
        );
    }
}

/**
 * Registers and enqueues scripts/styles for specific ACF blocks.
 */
function arizentblocks_register_block_assets() {
    // List of blocks and their respective directories
    $blocks = [
        'hero' => 'build/hero/',
        'dynamichero' => 'build/dynamic-hero/',
        'eventoverview' => 'build/event-overview/',
        'statsataglance' => 'build/stats-at-a-glance/',
        'statsataglancev2' => 'build/stats-at-a-glance-v2/',
        'announcements' => 'build/announcements/',
        'flipcards' => 'build/flip-cards/',
        'staticcards' => 'build/static-cards/',
        'testimonials' => 'build/testimonials/',
        'curatedprograms' => 'build/featured-curated-programs/',
        'logocarousel' => 'build/logo-carousel/',
        'speakerhighlight' => 'build/speaker-highlight/',
        'sponsorshiptout' => 'build/sponsorship-tout/',
        'eventgallery' => 'build/gallery/',
        'sidebyside' => 'build/side-by-side/',
        'register' => 'build/register/',
        'faq' => 'build/faq/',
        'minihero' => 'build/mini-hero/',
        'splashtestimonial' => 'build/splash-testimonials/',
        'venue' => 'build/venue/',
        'dynamicpromo' => 'build/dynamic-promo/',
        'dynamicsponsorshiptout' => 'build/dynamic-sponsorship-tout/',
        'agenda' => 'build/agenda/',
        'agendav2' => 'build/agenda-v2/',
        'agendaataglance' => 'build/agenda-at-a-glance/',
        'speakers' => 'build/speakers/',
        'speakersv2' => 'build/speakers-v2/',
        'sponsors' => 'build/sponsors/',
        'sponsorsv2' => 'build/sponsors-v2/',
        'featuredspeakers' => 'build/featured_speakers/',
        'testfilterablespeakers' => 'build/test-filterable-speakers/',
        'multicolumn' => 'build/multi-column/',
        'standoutbenefitcards' => 'build/standout-benefit-cards/',
        'contentfeature' => 'build/content-feature/',
        'featuredquote' => 'build/featured-quote/',
        'cardgrid' => 'build/card-grid/',
        'contentcard' => 'build/content-card/',
    ];

    // Loop through blocks and enqueue assets only if they exist on the page
    foreach ($blocks as $block_name => $dir) {
        if (has_block("acf/{$block_name}")) {
            arizentblocks_enqueue_block_assets($block_name, $dir);
        }
    }
}

add_action('enqueue_block_assets', 'arizentblocks_register_block_assets');
