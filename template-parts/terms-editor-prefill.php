<?php

add_action('load-post.php', static function () {
    $id = absint($_GET['post'] ?? 0);
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || ($_GET['action'] ?? 'edit') !== 'edit'
        || !$id || get_page_template_slug($id) !== 'page-terms-and-conditions.php'
        || !current_user_can('edit_post', $id) || !function_exists('acf_get_field_groups')) {
        return;
    }

    $groups = array_column(acf_get_field_groups(['post_id' => $id]), null, 'key');
    if (!isset($groups['group_6a2fce5d0a5c8'])) {
        return;
    }

    $meta = get_post_meta($id);
    $defaults = require __DIR__ . '/terms-content-defaults.php';
    foreach (acf_get_fields($groups['group_6a2fce5d0a5c8']) as $field) {
        $name = $field['name'];
        if (!str_starts_with($field['key'], 'field_shala_terms_') || !array_key_exists($name, $defaults)) {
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

// Assign missing or duplicate anchors only when an editor saves the repeater.
add_filter('acf/update_value', static function ($rows, $post_id, $field) {
    if ($field['key'] !== 'field_shala_terms_terms_sections'
        || !is_array($rows) || get_page_template_slug($post_id) !== 'page-terms-and-conditions.php') {
        return $rows;
    }

    $anchor_key = 'field_shala_terms_terms_sections_anchor';
    $used = array_fill_keys(['intro', 'main-content', 'announcementbar'], true);
    foreach ($rows as $index => &$row) {
        if ($index === 'acfcloneindex' || !is_array($row)) {
            continue;
        }
        $key = isset($row['anchor']) ? 'anchor' : $anchor_key;
        $anchor = sanitize_title($row[$key] ?? '');
        if ($anchor === '' || isset($used[$anchor])) {
            $anchor = 'terms-' . wp_generate_uuid4();
        }
        $row[$key] = $anchor;
        $used[$anchor] = true;
    }
    unset($row);

    return $rows;
}, 5, 3);
