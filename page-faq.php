<?php
/*
Template Name: FAQ
*/
get_header();
require __DIR__ . '/template-parts/faq-page-content.php';

$hero_title = get_field('hero_title');
$hero_subtitle = get_field('hero_subtitle');
?>

<main id="main-content">
      <!-- HERO -->

      <section class="hero-utility bg-light-plum text-on-dark">
        <img
          class="hero-utility-spiral"
          src="<?php echo esc_url(get_template_directory_uri() . '/assets/spirals/spiral-3-cropped.png'); ?>"
          alt=""
          aria-hidden="true"
        />

        <div class="hero-utility-inner">
          <h1 class="hero-utility-title">
            <?php echo theshala_highlight_text($hero_title); ?>
          </h1>

          <p class="hero-utility-sub">
            <?php echo esc_html($hero_subtitle); ?>
          </p>
        </div>
      </section>

  <?php $show_cpd = (bool) array_filter(array_diff_key($cpd, ['nav_label' => true])); ?>
  <?php if ($faq_sections || $show_cpd) : ?>
    <div class="orange-rule"></div>
    <nav class="page-jumpnav" aria-label="Page sections">
      <?php foreach ($faq_sections as $anchor => $category) : ?>
        <a href="#<?php echo esc_attr($anchor); ?>"><?php echo esc_html($category['nav_label']); ?></a>
      <?php endforeach; ?>
      <?php if ($show_cpd) : ?>
        <a href="#cpd"><?php echo esc_html($cpd['nav_label'] ?: ($heading_text($cpd['heading']) ?: 'CPD requirements')); ?></a>
      <?php endif; ?>
    </nav>
  <?php endif; ?>

  <?php
  $badges = [
      'rys200' => ['Yoga Alliance RYS 200 Accredited', 'prog-logo section-h2-logo'],
      'rys300' => ['Yoga Alliance RYS 300 Accredited', 'section-h2-logo'],
      'yacep' => ['Yoga Alliance YACEP Accredited', 'prog-logo section-h2-logo'],
  ];
  $index = 0;
  foreach ($faq_sections as $anchor => $category) :
      $background = $index % 2 ? 'bg-linen' : 'bg-chalk';
      $badge = $category['badge'] ?? '';
      $has_badge = isset($badges[$badge]);
      if ($index++) :
      ?>
        <div class="section-divider"></div>
      <?php endif; ?>
    <div class="section-band <?php echo esc_attr($background); ?>" id="<?php echo esc_attr($anchor); ?>">
      <div class="page-wrap">
        <h2 class="section-h2-hidden"><?php echo esc_html($category['accessible_heading'] ?: ($heading_text($category['heading']) ?: $category['nav_label'])); ?></h2>
        <?php if ($category['eyebrow']) : ?>
          <span class="section-eyebrow"><?php echo esc_html($category['eyebrow']); ?></span>
        <?php endif; ?>
        <?php if ($has_badge) : ?><div class="section-h2-row"><?php endif; ?>
          <?php if ($category['heading']) : ?>
            <p class="section-h2"><?php echo theshala_highlight_text($category['heading']); ?></p>
          <?php endif; ?>
          <?php if ($has_badge) : ?>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logos/ya-' . $badge . '.png'); ?>"
                alt="<?php echo esc_attr($badges[$badge][0]); ?>" class="<?php echo esc_attr($badges[$badge][1]); ?>">
          </div>
        <?php endif; ?>
        <?php if (!empty($category['guidance'])) : ?>
          <div class="note-banner"><?php $rich($category['guidance']); ?></div>
        <?php endif; ?>
        <?php if ($category['questions']) : ?>
          <div class="accordion">
            <?php foreach ($category['questions'] as $row) :
                $id = wp_unique_id('shala-faq-answer-');
                ?>
              <div class="acc-item">
                <button class="acc-trigger" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($id); ?>">
                  <span class="acc-trigger-title"><?php echo esc_html($row['question']); ?></span>
                  <span class="acc-icon" aria-hidden="true"><svg viewBox="0 0 10 10"><line x1="5" y1="1" x2="5" y2="9" /><line x1="1" y1="5" x2="9" y2="5" /></svg></span>
                </button>
                <div class="acc-body" id="<?php echo esc_attr($id); ?>" hidden><?php $rich($row['answer']); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>

  <?php if ($show_cpd) : ?>
    <?php if ($faq_sections) : ?><div class="section-divider"></div><?php endif; ?>
    <div class="section-band bg-linen" id="cpd">
      <div class="page-wrap">
        <h2 class="section-h2-hidden"><?php echo esc_html($cpd['accessible_heading'] ?: ($heading_text($cpd['heading']) ?: 'CPD requirements')); ?></h2>
        <?php if ($cpd['eyebrow']) : ?><span class="section-eyebrow"><?php echo esc_html($cpd['eyebrow']); ?></span><?php endif; ?>
        <?php if ($cpd['heading']) : ?><p class="section-h2"><?php echo theshala_highlight_text($cpd['heading']); ?></p><?php endif; ?>
        <?php if ($cpd['intro'] || $cpd['requirements'] || $cpd['guidance'] || $cpd['supporting_copy'] || $cpd['quote'] || $cpd['cpd_link']) : ?>
          <div class="cpd-intro-grid">
            <div>
              <?php $rich($cpd['intro'], 'section-intro'); ?>
              <?php if ($cpd['requirements']) : ?>
                <div class="cpd-req-list">
                  <?php foreach ($cpd['requirements'] as $requirement) : ?>
                    <div class="cpd-req-item">
                      <span class="cpd-req-num"><?php echo esc_html($requirement['hours']); ?></span>
                      <div class="cpd-req-body">
                        <div class="cpd-req-title"><?php echo esc_html($requirement['title']); ?></div>
                        <?php if ($requirement['description']) : ?>
                          <div class="cpd-req-desc faq-rich"><?php $rich($requirement['description']); ?></div>
                        <?php endif; ?>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <?php if ($cpd['guidance']) : ?><div class="info-box"><?php $rich($cpd['guidance']); ?></div><?php endif; ?>
            </div>
            <div>
              <?php if ($cpd['supporting_copy']) : ?>
                <div class="faq-cpd-supporting faq-rich"><?php $rich($cpd['supporting_copy']); ?></div>
              <?php endif; ?>
              <?php if ($cpd['quote']) : ?>
                <div class="pull-quote faq-cpd-quote"><?php $rich($cpd['quote'], 'pull-quote-text'); ?></div>
              <?php endif; ?>
              <?php $render_link($cpd['cpd_link'], 'faq-cpd-link'); ?>
            </div>
          </div>
        <?php endif; ?>
        <?php if ($cpd['cards']) : ?>
          <div class="cpd-cats">
            <?php foreach ($cpd['cards'] as $card) :
                $color = in_array($card['color'], ['orange', 'pink', 'aubergine', 'charcoal'], true) ? $card['color'] : 'orange';
                ?>
              <div class="cpd-cat cpd-cat-<?php echo esc_attr($color); ?>">
                <h4><?php echo esc_html($card['title']); ?></h4>
                <?php $rich($card['description']); ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <?php if (array_filter($cta)) : ?>
    <section class="cta-band">
      <div class="page-wrap">
        <?php if ($cta['heading']) : ?><h2 class="cta-h2"><?php echo theshala_highlight_text($cta['heading']); ?></h2><?php endif; ?>
        <?php $rich($cta['intro'], 'cta-sub'); ?>
        <?php if ($cta['buttons']) : ?>
          <div class="cta-buttons">
            <?php foreach ($cta['buttons'] as $button) :
                $render_link($button['link'], $button['style'] === 'outline' ? 'btn-ghost-w' : 'btn-white');
            endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
