<?php
/*
Template Name: Terms and Conditions
*/

get_header();

$hero_title = get_field('hero_title');
$hero_subtitle = get_field('hero_subtitle');
$defaults = require __DIR__ . '/template-parts/terms-content-defaults.php';
$meta = get_post_meta(get_queried_object_id());

// Use the same punctuation and paragraph handling for saved prose and defaults.
$format_prose = static function ($formatted, $value, $post_id, $field) {
    if ($field['type'] === 'wysiwyg' && str_starts_with($field['key'], 'field_shala_terms_')) {
        return wpautop((string) $value, false);
    }
    return $formatted;
};
add_filter('acf/pre_format_value', $format_prose, 10, 4);
$sections = theshala_student_field_saved($meta, 'terms_sections')
    ? get_field('terms_sections') : $defaults['terms_sections'];
$groups = [];
foreach (['terms_intro', 'terms_cta'] as $name) {
    $saved = get_field($name);
    $groups[$name] = $defaults[$name];
    foreach ($groups[$name] as $field => &$value) {
        if (theshala_student_field_saved($meta, $name . '_' . $field)) {
            $value = $saved[$field] ?? null;
        }
    }
    unset($value);
}
remove_filter('acf/pre_format_value', $format_prose, 10);

$intro = $groups['terms_intro'];
$cta = $groups['terms_cta'];
$policy_sections = [];
$used_anchors = array_fill_keys(['intro', 'main-content', 'announcementbar'], true);
foreach ($sections ?: [] as $row) {
    $clauses = array_filter($row['clauses'] ?: [], static function ($clause) {
        return trim((string) ($clause['heading'] ?? '')) !== '' && trim(wp_strip_all_tags($clause['body'] ?? '')) !== '';
    });
    if (!$clauses && empty($row['heading']) && empty($row['eyebrow']) && empty($row['intro'])) {
        continue;
    }
    $heading = str_replace(['{{', '}}'], '', (string) $row['heading']);
    $label = $row['nav_label'] ?: ($heading ?: ($row['eyebrow'] ?: 'Policy section'));
    $base = sanitize_title($row['anchor'] ?: $label) ?: 'policy-section';
    $anchor = $base;
    for ($suffix = 2; isset($used_anchors[$anchor]); $suffix++) {
        $anchor = $base . '-' . $suffix;
    }
    $used_anchors[$anchor] = true;
    $row['nav_label'] = $label;
    $row['clauses'] = $clauses;
    $policy_sections[$anchor] = $row;
}

?>

<main id="main-content" class="terms-page">
      <!-- HEADER -->
      <section class="hero-utility bg-light-plum text-on-dark">
        <img
          class="hero-utility-spiral"
          src="<?php echo esc_url(get_template_directory_uri() . '/assets/spirals/spiral-1-cropped.png'); ?>"
          alt=""
          aria-hidden="true"
        />

        <div class="hero-utility-inner">
          <h1 class="hero-utility-title"><?php echo theshala_highlight_text($hero_title); ?></h1>

          <p class="hero-utility-sub">
            <?php echo esc_html($hero_subtitle); ?>
          </p>
        </div>
      </section>

  <?php if ($policy_sections) : ?>
    <div class="orange-rule"></div>
    <nav class="page-jumpnav" aria-label="Page sections">
      <?php foreach ($policy_sections as $anchor => $row) : ?>
        <a href="#<?php echo esc_attr($anchor); ?>"><?php echo esc_html($row['nav_label']); ?></a>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>

  <?php if (array_filter($intro)) : ?>
    <div class="section-band bg-chalk" id="intro">
      <div class="page-wrap">
        <div class="section-pink-rule"></div>
        <?php if ($intro['heading']) : ?><h2 class="section-h2"><?php echo theshala_highlight_text($intro['heading']); ?></h2><?php endif; ?>
        <?php if ($intro['body']) : ?><div class="section-intro terms-intro-copy"><?php echo wp_kses_post($intro['body']); ?></div><?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <?php $index = 0; ?>
  <?php foreach ($policy_sections as $anchor => $row) :
      $background = $index % 2 ? 'bg-chalk' : 'bg-linen';
      if ($index++ || array_filter($intro)) :
      ?>
      <div class="section-divider"></div>
    <?php endif; ?>
    <div class="section-band <?php echo esc_attr($background); ?>" id="<?php echo esc_attr($anchor); ?>">
      <div class="page-wrap">
        <div class="section-pink-rule"></div>
        <?php if ($row['eyebrow']) : ?><span class="section-eyebrow"><?php echo esc_html($row['eyebrow']); ?></span><?php endif; ?>
        <?php if ($row['heading']) : ?><h2 class="section-h2"><?php echo theshala_highlight_text($row['heading']); ?></h2><?php endif; ?>
        <?php if ($row['intro']) : ?><div class="section-intro terms-intro-copy"><?php echo wp_kses_post($row['intro']); ?></div><?php endif; ?>
        <?php if ($row['clauses']) : ?>
          <div class="accordion">
            <?php foreach ($row['clauses'] as $clause) :
                $panel_id = wp_unique_id('shala-terms-clause-');
                ?>
              <div class="acc-item">
                <button class="acc-trigger" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($panel_id); ?>">
                  <span class="acc-trigger-title"><?php echo esc_html($clause['heading']); ?></span>
                  <span class="acc-icon" aria-hidden="true"><svg viewBox="0 0 10 10"><line x1="5" y1="1" x2="5" y2="9" /><line x1="1" y1="5" x2="9" y2="5" /></svg></span>
                </button>
                <div class="acc-body" id="<?php echo esc_attr($panel_id); ?>" aria-hidden="true" inert>
                  <div class="acc-body-inner"><?php echo wp_kses_post($clause['body']); ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>

  <?php if (array_filter($cta)) : ?>
    <section class="cta-band">
      <div class="page-wrap terms-cta-inner">
        <?php if ($cta['heading']) : ?><h2 class="cta-h2"><?php echo theshala_highlight_text($cta['heading']); ?></h2><?php endif; ?>
        <?php if ($cta['intro']) : ?><div class="cta-sub terms-cta-copy"><?php echo wp_kses_post($cta['intro']); ?></div><?php endif; ?>
        <?php if ($cta['buttons']) : ?>
          <div class="cta-buttons">
            <?php foreach ($cta['buttons'] as $button) :
                $link = $button['link'];
                if (empty($link['title']) || empty($link['url']) || !esc_url($link['url'])) {
                    continue;
                }
                $class = $button['style'] === 'outline' ? 'btn-ghost-w' : 'btn-white';
                $target = ($link['target'] ?? '') === '_blank' ? ' target="_blank" rel="noopener"' : '';
                ?>
              <a href="<?php echo esc_url($link['url']); ?>" class="<?php echo esc_attr($class); ?>"<?php echo $target; ?>><?php echo esc_html($link['title']); ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
