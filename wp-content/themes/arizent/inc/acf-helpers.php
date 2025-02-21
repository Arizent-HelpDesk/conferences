<?php 
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Helper function to safely get an ACF link field
 * Works for normal and repeater fields
 */

function get_acf_link($link_field) {
    if (!empty($link_field) && is_array($link_field)) {
        return [
            'url'    => esc_url($link_field['url'] ?? ''),
            'target' => !empty($link_field['target']) ? esc_attr($link_field['target']) : '_top',
            'title'  => esc_html($link_field['title'] ?? ''),
        ];
    }
    return null;
}

?>