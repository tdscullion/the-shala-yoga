<?php

function theshala_student_field_saved($meta, $name) {
    if (array_key_exists($name, $meta) || array_key_exists('_' . $name, $meta)) {
        return true;
    }

    foreach ($meta as $key => $value) {
        if (preg_match('/^_?' . preg_quote($name, '/') . '_\d+_/', $key)) {
            return true;
        }
    }
    return false;
}

function theshala_student_editor_value($field, $default, $saved, $meta, $name) {
    if ($field['type'] === 'group') {
        $saved = (array) $saved;
        foreach ($field['sub_fields'] as $child) {
            if (array_key_exists($child['name'], $default)) {
                $key = $child['key'];
                $saved[$key] = theshala_student_editor_value(
                    $child, $default[$child['name']], $saved[$key] ?? null, $meta, $name . '_' . $child['name']
                );
            }
        }
        return $saved;
    }

    if (theshala_student_field_saved($meta, $name)) {
        return $saved;
    }

    if ($field['type'] === 'repeater') {
        return array_map(static function ($row) use ($field) {
            $values = [];
            foreach ($field['sub_fields'] as $child) {
                if (array_key_exists($child['name'], $row)) {
                    $values[$child['key']] = theshala_student_editor_value(
                        $child, $row[$child['name']], null, [], $child['name']
                    );
                }
            }
            return $values;
        }, $default);
    }

    return $default;
}

add_action('load-post.php', static function () {
    $id = absint($_GET['post'] ?? 0);
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || ($_GET['action'] ?? 'edit') !== 'edit'
        || !$id || get_page_template_slug($id) !== 'page-new-student-advice.php'
        || !current_user_can('edit_post', $id) || !function_exists('acf_get_field_groups')) {
        return;
    }
    $groups = array_column(acf_get_field_groups(['post_id' => $id]), null, 'key');
    if (!isset($groups['group_6a2fcdcdbfdd5'])) {
        return;
    }

    $meta = get_post_meta($id);
    $defaults = require __DIR__ . '/new-student-content-defaults.php';
    foreach (acf_get_fields($groups['group_6a2fcdcdbfdd5']) as $field) {
        $name = $field['name'];
        if (!str_starts_with($field['key'], 'field_shala_student_') || !array_key_exists($name, $defaults)) {
            continue;
        }
        $default = $defaults[$name];
        add_filter('acf/prepare_field/key=' . $field['key'], static function ($prepared) use ($field, $default, $meta, $name) {
            if (str_starts_with($prepared['name'], 'acf[')) {
                $prepared['value'] = theshala_student_editor_value($field, $default, $prepared['value'] ?? null, $meta, $name);
            }
            return $prepared;
        });
    }
});
