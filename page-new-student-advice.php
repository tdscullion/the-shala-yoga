<?php
/*
Template Name: New Student Advice
*/

get_header();

$hero_title = get_field('hero_title');
$hero_subtitle = get_field('hero_subtitle');
$meta = get_post_meta(get_queried_object_id());
$content = require __DIR__ . '/template-parts/new-student-content-defaults.php';
$icons = require __DIR__ . '/template-parts/new-student-icons.php';

// Format this page's saved prose the same way as its defaults.
$format_prose = static function ($formatted, $value, $post_id, $field) {
    if ($field['type'] === 'wysiwyg' && str_starts_with($field['key'], 'field_shala_student_')) {
        return wpautop((string) $value, false);
    }
    return $formatted;
};
add_filter('acf/pre_format_value', $format_prose, 10, 4);
foreach ($content as $section => &$values) {
    $saved = get_field($section);
    if ($section === 'additional_sections') {
        if (theshala_student_field_saved($meta, $section)) {
            $values = is_array($saved) ? $saved : [];
        }
        continue;
    }
    foreach ($values as $name => &$value) {
        if (theshala_student_field_saved($meta, $section . '_' . $name)) {
            $value = $saved[$name] ?? null;
        }
    }
    unset($value);
}
unset($values);
remove_filter('acf/pre_format_value', $format_prose, 10);

$bands = [
    'before' => 'section-band bg-chalk',
    'bring' => 'bring-band',
    'weekends' => 'section-band bg-linen',
    'instudio' => 'section-band bg-pinked',
    'online' => 'section-band bg-dusty-blush',
    'support' => 'section-band bg-white',
    'finding' => 'section-band bg-greige',
    'social' => 'section-band bg-chalk',
];
$additional = [];
$anchor_ids = array_fill_keys(array_merge(array_keys($content), ['main-content']), true);
foreach ($content['additional_sections'] as $section) {
    if (empty($section['heading'])) {
        continue;
    }
    $base = sanitize_title(($section['anchor'] ?? '') ?: $section['heading']) ?: 'additional-information';
    $anchor = $base;
    for ($suffix = 2; isset($anchor_ids[$anchor]); $suffix++) {
        $anchor = $base . '-' . $suffix;
    }
    $anchor_ids[$anchor] = true;
    $bands[$anchor] = 'section-band bg-chalk';
    $additional[$anchor] = $section;
}
$sections = $content + $additional;

$rich = static function ($value, $class = '', $inline_tag = 'p') {
    $html = trim(wp_kses_post((string) $value));
    if (!preg_match('/\S/u', html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'))) {
        return;
    }
    if (preg_match('~^<p>((?:(?!</p>).)*)</p>$~is', $html, $match)) {
        $html = $match[1];
    }
    $tag = preg_match('~<(?:p|ul|ol|blockquote|div|h[2-6])\b~i', $html) ? 'div' : $inline_tag;
    if ($tag === 'div') {
        $class .= ' student-rich';
    }
    printf('<%1$s class="%2$s">%3$s</%1$s>', $tag, esc_attr($class), $html);
};

$link_attrs = static function ($link) {
    $url = (string) ($link['url'] ?? '');
    if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
        $url = home_url($url);
    }
    $target = ($link['target'] ?? '') === '_blank' ? ' target="_blank" rel="noopener"' : '';
    return 'href="' . esc_url($url) . '"' . $target;
};

$accordions = static function ($rows, $anchor) {
    if (!$rows) {
        return;
    }
    ?>
    <div class="accordion">
      <?php foreach ($rows as $index => $row) :
          $id = $anchor . '-answer-' . ($index + 1);
          if (empty($row['title'])) {
              continue;
          }
          ?>
        <div class="acc-item">
          <button type="button" class="acc-trigger" aria-expanded="false" aria-controls="<?php echo esc_attr($id); ?>">
            <span class="acc-trigger-title"><?php echo esc_html($row['title']); ?></span>
            <span class="acc-icon" aria-hidden="true"><svg viewBox="0 0 10 10"><line x1="5" y1="1" x2="5" y2="9" /><line x1="1" y1="5" x2="9" y2="5" /></svg></span>
          </button>
          <div class="acc-body" id="<?php echo esc_attr($id); ?>" hidden><?php echo wp_kses_post($row['body']); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
};

$ruled_rows = static function ($rows) use ($rich) {
    if (!$rows) {
        return;
    }
    ?>
    <div class="ruled-list">
      <?php foreach ($rows as $row) : ?>
        <div class="ruled-list-item">
          <span class="ruled-item-label"><?php echo esc_html($row['label']); ?></span>
          <?php $rich($row['body'], 'ruled-item-text', 'span'); ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
};
?>

<main id="main-content">
  <section class="hero-utility bg-light-plum text-on-dark">
    <img class="hero-utility-spiral" src="<?php echo esc_url(get_template_directory_uri() . '/assets/spirals/spiral-1-cropped.png'); ?>" alt="" aria-hidden="true">
    <div class="hero-utility-inner">
      <h1 class="hero-utility-title"><?php echo theshala_highlight_text($hero_title); ?></h1>
      <p class="hero-utility-sub"><?php echo esc_html($hero_subtitle); ?></p>
    </div>
  </section>

  <div class="student-orange-rule"></div>
  <nav class="page-jumpnav" aria-label="Page sections">
    <?php foreach ($bands as $anchor => $class) :
        $section = $sections[$anchor];
        $label = $section['nav_label'] ?? '';
        if ($label === '' && isset($additional[$anchor])) {
            $label = preg_replace('/[{}]/', '', $section['heading']);
        }
        if ($label !== '' && $label !== null) :
        ?>
      <a href="#<?php echo esc_attr($anchor); ?>"><?php echo esc_html($label); ?></a>
    <?php endif; endforeach; ?>
  </nav>

  <?php foreach ($bands as $anchor => $class) :
      $section = $sections[$anchor];
      if ($anchor !== 'before') :
      ?>
      <div class="section-divider"></div>
    <?php endif; ?>
    <section class="<?php echo esc_attr($class); ?>" id="<?php echo esc_attr($anchor); ?>">
      <div class="page-wrap">
        <?php if (!empty($section['eyebrow'])) : ?><span class="section-eyebrow"><?php echo esc_html($section['eyebrow']); ?></span><?php endif; ?>
        <?php if (!empty($section['heading'])) : ?><h2 class="section-h2"><?php echo theshala_highlight_text($section['heading']); ?></h2><?php endif; ?>
        <?php if ($anchor !== 'finding') {
            $rich($section['intro'] ?? '', $anchor === 'bring' ? 'bring-intro' : 'section-intro');
        }
        $accordions($section['accordion'] ?? [], $anchor);
        ?>

        <?php if ($anchor === 'bring') : ?>
          <?php if (!empty($section['cards'])) : ?>
            <div class="bring-card-grid">
              <?php foreach ($section['cards'] as $card) : ?>
                <div class="bring-card">
                  <?php if (isset($icons[$card['icon']])) : ?><div class="bring-card-icon"><?php echo $icons[$card['icon']]; ?></div><?php endif; ?>
                  <h4><?php echo esc_html($card['title']); ?></h4>
                  <?php $rich($card['body'], 'bring-card-body'); ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($section['note'])) : ?><div class="bring-note"><?php $rich($section['note'], 'bring-note-copy'); ?></div><?php endif; ?>
        <?php elseif ($anchor === 'weekends') : ?>
          <?php $ruled_rows($section['rows'] ?? []); ?>
          <?php if (!empty($section['quote'])) : ?><div class="pull-quote student-weekend-quote"><?php $rich($section['quote'], 'pull-quote-text'); ?></div><?php endif; ?>
        <?php elseif ($anchor === 'finding') : ?>
          <div class="contact-grid">
            <div>
              <?php $rich($section['intro'] ?? '', 'section-intro student-travel-intro'); ?>
              <?php $ruled_rows($section['rows'] ?? []); ?>
            </div>
            <div>
              <?php $map = wp_parse_url((string) ($section['map_url'] ?? '')); ?>
              <?php if (($map['scheme'] ?? '') === 'https' && ($map['host'] ?? '') === 'www.google.com' && ($map['path'] ?? '') === '/maps/embed') : ?>
                <div class="map-embed"><iframe src="<?php echo esc_url($section['map_url']); ?>" title="<?php echo esc_attr($section['heading'] ?: 'The Shala location'); ?>" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
              <?php endif; ?>
              <?php if (!empty($section['journey_link']['url']) && !empty($section['journey_link']['title'])) : ?>
                <p class="student-journey-link"><a <?php echo $link_attrs($section['journey_link']); ?>><?php echo esc_html($section['journey_link']['title']); ?></a></p>
              <?php endif; ?>
              <?php $rich($section['arrival_note'] ?? '', 'student-arrival-note'); ?>
            </div>
          </div>
        <?php elseif ($anchor === 'social' && !empty($section['cards'])) : ?>
          <div class="social-strip">
            <?php foreach ($section['cards'] as $card) : if (empty($card['link']['url'])) continue; ?>
              <a class="social-card student-social-<?php echo esc_attr($card['icon']); ?>" <?php echo $link_attrs($card['link']); ?>>
                <?php if (isset($icons[$card['icon']])) : ?><div class="social-card-icon"><?php echo $icons[$card['icon']]; ?></div><?php endif; ?>
                <span class="social-card-name"><?php echo esc_html($card['name']); ?></span>
                <span class="social-card-handle"><?php echo esc_html($card['handle']); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <?php $cta = $content['cta']; ?>
  <?php if (array_filter($cta)) : ?>
    <section class="cta-band">
      <div class="page-wrap">
        <?php if (!empty($cta['heading'])) : ?><h2 class="cta-h2"><?php echo theshala_highlight_text($cta['heading']); ?></h2><?php endif; ?>
        <?php $rich($cta['intro'] ?? '', 'cta-sub'); ?>
        <?php if (!empty($cta['buttons'])) : ?>
          <div class="cta-buttons">
            <?php foreach ($cta['buttons'] as $button) : if (empty($button['link']['url']) || empty($button['link']['title'])) continue; ?>
              <a class="<?php echo $button['style'] === 'outline' ? 'btn-ghost-w' : 'btn-white'; ?>" <?php echo $link_attrs($button['link']); ?>><?php echo esc_html($button['link']['title']); ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
