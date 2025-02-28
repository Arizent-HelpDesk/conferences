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
            'supports'        => array('anchor' => true),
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
    }
}
add_action( 'acf/init', 'arizentblocks_register_acf_blocks' );

function arizentblocks_enqueue_block_assets() {
    // HERO
    if (has_block('acf/hero')) {
        wp_enqueue_script(
            'arizentblocks-hero-view',
            plugin_dir_url( __FILE__ ) . 'build/hero/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-hero-style',
            plugin_dir_url( __FILE__ ) . 'build/hero/style-index.css',
            array(),
            null
        );
    }

    // EVENT OVERVIEW
    if (has_block('acf/eventoverview')) {
        wp_enqueue_script(
            'arizentblocks-eventoverview-view',
            plugin_dir_url( __FILE__ ) . 'build/event-overview/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-eventoverview-style',
            plugin_dir_url( __FILE__ ) . 'build/event-overview/style-index.css',
            array(),
            null
        );
    }

    // STATS AT-A-GLANCE
    if (has_block('acf/statsataglance')) {
        wp_enqueue_script(
            'arizentblocks-statsataglance-view',
            plugin_dir_url( __FILE__ ) . 'build/stats-at-a-glance/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-statsataglance-style',
            plugin_dir_url( __FILE__ ) . 'build/stats-at-a-glance/style-index.css',
            array(),
            null
        );
    }

    // ANNOUNCEMENTS
    if (has_block('acf/announcements')) {
        wp_enqueue_script(
            'arizentblocks-announcements-view',
            plugin_dir_url( __FILE__ ) . 'build/announcements/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-announcements-style',
            plugin_dir_url( __FILE__ ) . 'build/announcements/style-index.css',
            array(),
            null
        );
    }

    // FLIP CARDS
    if (has_block('acf/flipcards')) {
        wp_enqueue_script(
            'arizentblocks-flipcards-view',
            plugin_dir_url( __FILE__ ) . 'build/flip-cards/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-flipcards-style',
            plugin_dir_url( __FILE__ ) . 'build/flip-cards/style-index.css',
            array(),
            null
        );
    }

    // STATIC CARDS
    if (has_block('acf/staticcards')) {
        wp_enqueue_script(
            'arizentblocks-staticcards-view',
            plugin_dir_url( __FILE__ ) . 'build/static-cards/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-staticcards-style',
            plugin_dir_url( __FILE__ ) . 'build/static-cards/style-index.css',
            array(),
            null
        );
    }

    // TESTIMONIALS
    if (has_block('acf/testimonials')) {
        wp_enqueue_script(
            'arizentblocks-testimonials-view',
            plugin_dir_url( __FILE__ ) . 'build/testimonials/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-testimonials-style',
            plugin_dir_url( __FILE__ ) . 'build/testimonials/style-index.css',
            array(),
            null
        );
    }

    // FEATURED CURATED PROGRAMS
    if (has_block('acf/curatedprograms')) {
        wp_enqueue_script(
            'arizentblocks-curatedprograms-view',
            plugin_dir_url( __FILE__ ) . 'build/featured-curated-programs/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-curatedprograms-style',
            plugin_dir_url( __FILE__ ) . 'build/featured-curated-programs/style-index.css',
            array(),
            null
        );
    }

    // LOGO CAROUSEL
    if (has_block('acf/logocarousel')) {
        wp_enqueue_script(
            'arizentblocks-logocarousel-view',
            plugin_dir_url( __FILE__ ) . 'build/logo-carousel/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-logocarousel-style',
            plugin_dir_url( __FILE__ ) . 'build/logo-carousel/style-index.css',
            array(),
            null
        );
    }

    // SPEAKER HIGHLIGHT
    if (has_block('acf/speakerhighlight')) {
        wp_enqueue_script(
            'arizentblocks-speakerhighlight-view',
            plugin_dir_url( __FILE__ ) . 'build/speaker-highlight/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            filemtime(plugin_dir_path(__FILE__) . 'build/speaker-highlight/view.js'),
            true
        );

        wp_enqueue_style(
            'arizentblocks-speakerhighlight-style',
            plugin_dir_url( __FILE__ ) . 'build/speaker-highlight/style-index.css',
            array(),
            filemtime(plugin_dir_path(__FILE__) . 'build/speaker-highlight/style-index.css')
        );
    }

    // SPONSOSHIP TOUT
    if (has_block('acf/sponsorshiptout')) {
        wp_enqueue_script(
            'arizentblocks-sponsorshiptout-view',
            plugin_dir_url( __FILE__ ) . 'build/sponsorship-tout/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-sponsorshiptout-style',
            plugin_dir_url( __FILE__ ) . 'build/sponsorship-tout/style-index.css',
            array(),
            null
        );
    }

    // GALLERY
    if (has_block('acf/eventgallery')) {
        wp_enqueue_script(
            'arizentblocks-eventgallery-view',
            plugin_dir_url( __FILE__ ) . 'build/gallery/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-eventgallery-style',
            plugin_dir_url( __FILE__ ) . 'build/gallery/style-index.css',
            array(),
            null
        );
    }

    // SIDE-BY-SIDE
    if (has_block('acf/sidebyside')) {
        wp_enqueue_script(
            'arizentblocks-sidebyside-view',
            plugin_dir_url( __FILE__ ) . 'build/side-by-side/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-sidebyside-style',
            plugin_dir_url( __FILE__ ) . 'build/side-by-side/style-index.css',
            array(),
            null
        );
    }

    // REGISTER
    if (has_block('acf/register')) {
        wp_enqueue_script(
            'arizentblocks-register-view',
            plugin_dir_url( __FILE__ ) . 'build/register/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-register-style',
            plugin_dir_url( __FILE__ ) . 'build/register/style-index.css',
            array(),
            null
        );
    }

    // Q & A
    if (has_block('acf/faq')) {
        wp_enqueue_script(
            'arizentblocks-faq-view',
            plugin_dir_url( __FILE__ ) . 'build/faq/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-faq-style',
            plugin_dir_url( __FILE__ ) . 'build/faq/style-index.css',
            array(),
            null
        );
    }

    
    // MINI HERO
    if (has_block('acf/minihero')) {
        wp_enqueue_script(
            'arizentblocks-minihero-view',
            plugin_dir_url( __FILE__ ) . 'build/mini-hero/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-minihero-style',
            plugin_dir_url( __FILE__ ) . 'build/mini-hero/style-index.css',
            array(),
            null
        );
    }

    // SPLASH TESTIMONIAL
    if (has_block('acf/splashtestimonial')) {
        wp_enqueue_script(
            'arizentblocks-splashtestimonial-view',
            plugin_dir_url( __FILE__ ) . 'build/splash-testimonials/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-splashtestimonial-style',
            plugin_dir_url( __FILE__ ) . 'build/splash-testimonials/style-index.css',
            array(),
            null
        );
    }

    // VENUE
    if (has_block('acf/venue')) {
        wp_enqueue_script(
            'arizentblocks-venue-view',
            plugin_dir_url( __FILE__ ) . 'build/venue/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-venue-style',
            plugin_dir_url( __FILE__ ) . 'build/venue/style-index.css',
            array(),
            null
        );
    }

    // DYNAMIC PROMO
    if (has_block('acf/dynamicpromo')) {
        wp_enqueue_script(
            'arizentblocks-dynamicpromo-view',
            plugin_dir_url( __FILE__ ) . 'build/dynamic-promo/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-dynamicpromo-style',
            plugin_dir_url( __FILE__ ) . 'build/dynamic-promo/style-index.css',
            array(),
            null
        );
    }

    // DYNAMIC SPONSORSHIP TOUT
    if (has_block('acf/dynamicsponsorshiptout')) {
        wp_enqueue_script(
            'arizentblocks-dynamicsponsorshiptout-view',
            plugin_dir_url( __FILE__ ) . 'build/dynamic-sponsorship-tout/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-dynamicsponsorshiptout-style',
            plugin_dir_url( __FILE__ ) . 'build/dynamic-sponsorship-tout/style-index.css',
            array(),
            null
        );
    }

    // AGENDA 
    if (has_block('acf/agenda')) {
        wp_enqueue_script(
            'arizentblocks-agenda-view',
            plugin_dir_url( __FILE__ ) . 'build/agenda/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-agenda-style',
            plugin_dir_url( __FILE__ ) . 'build/agenda/style-index.css',
            array(),
            null
        );
    }

    // AGENDA AT-A-GLANCE
    if (has_block('acf/agendaataglance')) {
        wp_enqueue_script(
            'arizentblocks-agenda-at-a-glance-view',
            plugin_dir_url( __FILE__ ) . 'build/agenda-at-a-glance/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-agenda-at-a-glance-style',
            plugin_dir_url( __FILE__ ) . 'build/agenda-at-a-glance/style-index.css',
            array(),
            null
        );
    }

    // SPEAKERS 
    if (has_block('acf/speakers')) {
        wp_enqueue_script(
            'arizentblocks-speakers-view',
            plugin_dir_url( __FILE__ ) . 'build/speakers/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-speakers-style',
            plugin_dir_url( __FILE__ ) . 'build/speakers/style-index.css',
            array(),
            null
        );
    }

    // SPONSORS 
    if (has_block('acf/sponsors')) {
        wp_enqueue_script(
            'arizentblocks-sponsors-view',
            plugin_dir_url( __FILE__ ) . 'build/sponsors/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-sponsors-style',
            plugin_dir_url( __FILE__ ) . 'build/sponsors/style-index.css',
            array(),
            null
        );
    }

     // FEATURED SPEAKERS 
     if (has_block('acf/featuredspeakers')) {
        wp_enqueue_script(
            'arizentblocks-featuredspeakers-view',
            plugin_dir_url( __FILE__ ) . 'build/featured_speakers/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-speakers-style',
            plugin_dir_url( __FILE__ ) . 'build/featured_speakers/style-index.css',
            array(),
            null
        );
    }

    // TEST FILTERABLE SPEAKERS 
    if (has_block('acf/testfilterablespeakers')) {
        wp_enqueue_script(
            'arizentblocks-testfilterablespeakers-view',
            plugin_dir_url( __FILE__ ) . 'build/test-filterable-speakers/view.js',
            array( 'wp-element', 'wp-blocks', 'wp-block-editor' ), // Use wp-element for React-like functionality
            null,
            true
        );

        wp_enqueue_style(
            'arizentblocks-testfilterablespeakers-style',
            plugin_dir_url( __FILE__ ) . 'build/test-filterable-speakers/style-index.css',
            array(),
            null
        );
    }
}
add_action( 'enqueue_block_assets', 'arizentblocks_enqueue_block_assets' );