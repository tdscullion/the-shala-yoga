<?php

$defaults = require __DIR__ . '/faq-content-defaults.php';
$meta = get_post_meta(get_queried_object_id());
$format_prose = static function ($formatted, $value, $post_id, $field) {
    if ($field['type'] === 'wysiwyg' && str_starts_with($field['key'], 'field_shala_faq_')) {
        return wpautop((string) $value, false);
    }
    return $formatted;
};
add_filter('acf/pre_format_value', $format_prose, 10, 4);
$categories = theshala_student_field_saved($meta, 'faq_categories') ? get_field('faq_categories') : $defaults['faq_categories'];
$groups = [];
foreach (['faq_cpd', 'faq_cta'] as $group) {
    $saved = get_field($group);
    $groups[$group] = $defaults[$group];
    foreach ($groups[$group] as $name => &$value) {
        if (theshala_student_field_saved($meta, $group . '_' . $name)) {
            $value = $saved[$name] ?? null;
        }
    }
    unset($value);
}
remove_filter('acf/pre_format_value', $format_prose, 10);

$heading_text = static fn($heading) => str_replace(['{{', '}}'], '', (string) $heading);
$used_anchors = array_fill_keys(['cpd', 'main-content', 'announcementbar'], true);
$faq_sections = [];
foreach ($categories ?: [] as $category) {
    $heading = trim((string) ($category['heading'] ?? ''));
    $label = trim((string) ($category['nav_label'] ?? ''));
    $questions = array_filter($category['questions'] ?: [], static function ($row) {
        return trim((string) ($row['question'] ?? '')) !== '' && trim(wp_strip_all_tags($row['answer'] ?? '')) !== '';
    });
    if ($heading === '' && $label === '' && !$questions && empty($category['guidance']) && empty($category['eyebrow']) && empty($category['badge'])) {
        continue;
    }
    $base = sanitize_title(($category['anchor'] ?? '') ?: ($label ?: $heading)) ?: 'faq-category';
    $anchor = $base;
    for ($suffix = 2; isset($used_anchors[$anchor]); $suffix++) {
        $anchor = $base . '-' . $suffix;
    }
    $used_anchors[$anchor] = true;
    $category['nav_label'] = $label ?: ($heading_text($heading) ?: ($category['eyebrow'] ?: 'FAQ category'));
    $category['questions'] = $questions;
    $faq_sections[$anchor] = $category;
}

$rich = static function ($html, $class = '') {
    $html = trim(wp_kses_post((string) $html));
    if ($html === '') {
        return;
    }
    if ($class === '') {
        echo $html;
        return;
    }
    if (preg_match('~^<p>((?:(?!</p>).)*)</p>$~is', $html, $match)) {
        printf('<p class="%s">%s</p>', esc_attr($class), $match[1]);
        return;
    }
    printf('<div class="%s faq-rich">%s</div>', esc_attr($class), $html);
};
$render_link = static function ($link, $class) {
    if (empty($link['url']) || empty($link['title']) || !esc_url($link['url'])) {
        return;
    }
    $target = ($link['target'] ?? '') === '_blank' ? ' target="_blank" rel="noopener"' : '';
    printf('<a href="%s" class="%s"%s>%s</a>', esc_url($link['url']), esc_attr($class), $target, esc_html($link['title']));
};
$cpd = $groups['faq_cpd'];
$cta = $groups['faq_cta'];
