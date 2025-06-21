<?php

if (!function_exists('acf_add_local_field_group')) {
    error_log('acf_add_local_field_group not available');
    return;
}

function register_arizent_acf_field_groups() {
    acf_add_local_field_group([
        'key' => 'group_debug_test',
        'title' => 'Debug Test Group',
        'fields' => [
            [
                'key' => 'field_debug_title',
                'label' => 'Test Field',
                'name' => 'test_field',
                'type' => 'text',
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'page',
                ],
            ],
        ],
    ]);

    error_log('Debug Test Group registered.');
}

if (did_action('acf/init')) {
    register_arizent_acf_field_groups();
} else {
    add_action('acf/init', 'register_arizent_acf_field_groups');
}
