<?php

function theshala_300_hour_core_course($module_number) {
    $slugs = [
        1 => ['beyond-the-postures', 'beyond-the-postures-the-inner-path-of-teaching-yoga-300-hour-core-module-1'],
        2 => ['embodied-asana', 'embodied-asana-the-art-science-of-physical-practice-core-module-2'],
        3 => ['yoga-philosophy-club'],
    ];

    foreach ($slugs[$module_number] ?? [] as $slug) {
        $course = get_page_by_path($slug, OBJECT, 'course');
        if ($course && $course->post_type === 'course' && $course->post_status === 'publish' && $course->post_password === '') {
            return $course;
        }
    }

    return null;
}

function theshala_300_hour_has_saved_field($post_id, $name) {
    return metadata_exists('post', $post_id, $name) || metadata_exists('post', $post_id, '_' . $name);
}

function theshala_300_hour_editor_value($field, $default, $post_id, $meta_name, $saved) {
    if ($field['type'] === 'group') {
        $value = is_array($saved) ? $saved : [];
        foreach ($field['sub_fields'] as $child) {
            $name = $child['name'];
            if (array_key_exists($name, $default)) {
                $value[$child['key']] = theshala_300_hour_editor_value(
                    $child, $default[$name], $post_id, $meta_name . '_' . $name, $value[$child['key']] ?? null
                );
            }
        }
        return $value;
    }

    if (theshala_300_hour_has_saved_field($post_id, $meta_name)) {
        return $saved;
    }

    if ($field['type'] === 'repeater') {
        // Protect rows even if only their subfield metadata remains.
        foreach (array_keys(get_post_meta($post_id)) as $key) {
            if (preg_match('/^_?' . preg_quote($meta_name, '/') . '_\d+_/', $key)) {
                return $saved;
            }
        }

        return array_map(static function ($row) use ($field) {
            $value = [];
            foreach ($field['sub_fields'] as $child) {
                if (array_key_exists($child['name'], $row)) {
                    $value[$child['key']] = $row[$child['name']];
                }
            }
            return $value;
        }, $default);
    }

    return $default;
}

add_action('load-post.php', static function () {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || !isset($_GET['post']) || !is_string($_GET['post'])
        || ($_GET['action'] ?? 'edit') !== 'edit' || !ctype_digit($_GET['post'])
        || !function_exists('acf_get_field_groups')) {
        return;
    }

    $post_id = (int) $_GET['post'];
    if (!current_user_can('edit_post', $post_id) || get_post_type($post_id) !== 'page') {
        return;
    }

    $groups = array_column(acf_get_field_groups(['post_id' => $post_id]), null, 'key');
    $group = $groups['group_6a2fcabcce832'] ?? null;
    $fields = $group ? acf_get_fields($group) : [];
    if (!$fields) {
        return;
    }
    $defaults = require __DIR__ . '/300-hour-content-defaults.php';
    foreach ([1, 2, 3] as $number) {
        $course = theshala_300_hour_core_course($number);
        if ($course) {
            $defaults['core_module_' . $number . '_details']['destination_course'] = $course->ID;
        }
    }

    foreach ($fields as $field) {
        $name = $field['name'];
        // Keys in this namespace were introduced by the programme conversion.
        if (!str_starts_with($field['key'], 'field_shala300_') || !array_key_exists($name, $defaults)) {
            continue;
        }
        $default = $defaults[$name];
        add_filter('acf/prepare_field/key=' . $field['key'], static function ($prepared) use ($field, $name, $default, $post_id) {
            if (str_starts_with($prepared['name'], 'acf[')) {
                $prepared['value'] = theshala_300_hour_editor_value($field, $default, $post_id, $name, $prepared['value'] ?? null);
            }
            return $prepared;
        });
    }
});
