<?php

error_log('acf_register_block_type exists: ' . (function_exists('acf_register_block_type') ? 'YES' : 'NO'));
error_log('acf_add_local_field_group exists: ' . (function_exists('acf_add_local_field_group') ? 'YES' : 'NO'));


error_log('acf-fields.php loaded.');

add_action('acf/init', function () {
    error_log('Inside acf/init');

    if (!function_exists('acf_add_local_field_group')) {
        error_log('acf_add_local_field_group not available.');
        return;
    }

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
});
