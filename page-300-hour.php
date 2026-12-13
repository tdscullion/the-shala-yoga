<?php
/*
Template Name: 300 Hour Page
*/

get_header();

$training_id = get_queried_object_id();
$training_seeded = (bool) get_post_meta($training_id, '_shala_300_acf_seeded', true);
$training_defaults = require __DIR__ . '/template-parts/300-hour-content-defaults.php';
unset($training_defaults['optional_modules']);

$load_training_value = static function ($current, $default, $use_fallback) use (&$load_training_value) {
    if (is_array($default) && $default && !array_is_list($default)) {
        $current = is_array($current) ? $current : [];
        foreach ($default as $name => $fallback) {
            $current[$name] = $load_training_value($current[$name] ?? null, $fallback, $use_fallback);
        }
        return $current;
    }
    if (is_array($current) || ($current !== null && $current !== false && $current !== '')) {
        return $current;
    }
    if ($use_fallback) {
        return $default;
    }
    return is_array($default) ? [] : '';
};

$keep_editor_markup = static function ($formatted, $value, $post_id, $field) {
    if ($field['type'] === 'wysiwyg' && strpos($field['key'], 'field_shala300_') === 0) {
        return (string) $value;
    }
    return $formatted;
};
add_filter('acf/pre_format_value', $keep_editor_markup, 10, 4);
$training = [];
foreach ($training_defaults as $name => $default) {
    $use_fallback = !$training_seeded && !theshala_300_hour_has_saved_field($training_id, $name);
    $training[$name] = $load_training_value(get_field($name), $default, $use_fallback);
}
remove_filter('acf/pre_format_value', $keep_editor_markup, 10);

$has_rich_blocks = static function ($html) {
    return (bool) preg_match('~<(?:p|ul|ol|li|blockquote|h[2-6])\b~i', $html);
};
$clean_rich_copy = static function ($html) use ($has_rich_blocks) {
    $html = trim((string) $html);
    $html = wp_kses($html, [
        'p' => [], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [],
        'a' => ['href' => true, 'title' => true, 'target' => true, 'rel' => true],
        'ul' => [], 'ol' => ['start' => true], 'li' => [], 'blockquote' => ['cite' => true],
        'h2' => [], 'h3' => [], 'h4' => [], 'h5' => [], 'h6' => [],
    ]);
    if (!preg_match('/\S/u', html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'))) {
        return '';
    }

    // TinyMCE may save paragraphs as blank lines even when the same field contains a list.
    $paragraphs = preg_split('/\R[\t ]*\R+/u', $html);
    $paragraphs = array_map(static fn ($part) => trim(preg_replace('/[\t ]*\R[\t ]*/u', ' ', $part)), $paragraphs);
    $html = implode("\n\n", $paragraphs);
    return count($paragraphs) > 1 || $has_rich_blocks($html) ? trim(wpautop($html, false)) : $html;
};
$render_copy = static function ($html, $class, $style = '') use ($clean_rich_copy, $has_rich_blocks) {
    $html = $clean_rich_copy($html);
    if ($html === '') {
        return;
    }
    if (preg_match('~^<p>((?:(?!</p>).)*)</p>$~is', $html, $single)) {
        $html = $single[1];
    }
    $tag = $has_rich_blocks($html) ? 'div' : 'p';
    printf('<%1$s class="%2$s programme-rich-copy"%3$s>%4$s</%1$s>', $tag, esc_attr($class), $style ? ' style="' . esc_attr($style) . '"' : '', $html);
};
$pink_heading = static function ($heading) {
    return str_replace('<em>', '<em style="color: var(--pink); font-style: italic">', theshala_highlight_text($heading));
};
$render_link = static function ($link, $class = '', $style = '', $arrow = false) {
    if (empty($link['url']) || empty($link['title'])) {
        return;
    }
    ?>
    <a href="<?php echo esc_url($link['url']); ?>"
      <?php if (!empty($link['target'])) : ?> target="<?php echo esc_attr($link['target']); ?>"<?php endif; ?>
      <?php if ($class !== '') : ?> class="<?php echo esc_attr($class); ?>"<?php endif; ?>
      <?php if ($style !== '') : ?> style="<?php echo esc_attr($style); ?>"<?php endif; ?>
    ><?php echo esc_html($link['title']); ?><?php if ($arrow) : ?> <span class="j-cta-arrow">→</span><?php endif; ?></a>
    <?php
};
$overview_first = $clean_rich_copy($training['course_overview_content']);
$overview_remaining = '';
if ($overview_first !== '' && !$has_rich_blocks($overview_first)) {
    $overview_first = '<p>' . $overview_first . '</p>';
}
if (preg_match('~^((?:<p>(?:(?!</p>).)*</p>\s*){2})(.*)$~is', $overview_first, $overview_parts)) {
    [, $overview_first, $overview_remaining] = $overview_parts;
}

$video_parts = wp_parse_url($training['programme_video_url']) ?: [];
$programme_video_url = ($video_parts['scheme'] ?? '') === 'https'
    && ($video_parts['host'] ?? '') === 'player.vimeo.com'
    && preg_match('~^/video/\d+/?$~D', $video_parts['path'] ?? '')
    ? $training['programme_video_url'] : '';

$hero_title = get_field('hero_title');
$hero_subtitle = get_field('hero_subtitle');
$hero_button_1_text = get_field('hero_button_1_text');
$hero_button_1_link = get_field('hero_button_1_link');
$hero_button_2_text = get_field('hero_button_2_text');
$hero_button_2_link = get_field('hero_button_2_link');

$core_module_image_1 = get_field('core_module_image_1');
$core_module_image_2 = get_field('core_module_image_2');
$core_module_image_3 = get_field('core_module_image_3');

$teacher_slider_faculty = get_field('teacher_slider_faculty');

$gallery_images = get_field('300_hour_gallery');

$suggested_courses = get_field('suggested_courses');
?>

 <main id="main-content">
      <!-- STICKY BOOKING BAR -->
      <div class="booking-bar" id="bookingBar">
        <div class="bar-left">
          <span class="bar-title"><?php echo esc_html($training['short_title']); ?></span>
          <span class="bar-meta"
            ><?php echo esc_html($training['sticky_flexibility']); ?> &nbsp;·&nbsp; <?php echo esc_html($training['sticky_window']); ?> &nbsp;·&nbsp; <?php echo esc_html($training['course_price']); ?></span
          >
        </div>
        <div class="bar-btns">
          <?php $render_link(array_merge((array) $training['training_application']['destination'], ['title' => $training['training_application']['sticky_label']]), 'bar-btn bar-btn-primary', '', false); ?>
          <?php $render_link(array_merge((array) $training['book_a_call']['destination'], ['title' => $training['book_a_call']['sticky_label']]), 'bar-btn bar-btn-ghost', '', false); ?>
        </div>
      </div>

      <!-- HERO -->
      <section class="hero-standard bg-linen text-on-light" id="top">
        <div class="hero-standard-inner">
          <img
            class="hero-standard-spiral spiral-rotate"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/spirals/spiral-1-cropped.png'); ?>"
            alt="decorative spiral image"
            aria-hidden="true"
          />
          <div class="hero-standard-content">
            <h1 class="hero-standard-title">
              <?php echo theshala_highlight_text($hero_title); ?>
            </h1>

            <p class="hero-standard-sub">
               <?php echo esc_html($hero_subtitle); ?>
            </p>

            <div class="hero-standard-btns">
              <?php if ($hero_button_1_text && $hero_button_1_link) : ?>
                  <a
                      href="<?php echo esc_url($hero_button_1_link['url']); ?>"
                      class="btn btn-pink"
                      target="<?php echo esc_attr($hero_button_1_link['target']); ?>"
                  >
                      <?php echo esc_html($hero_button_1_text); ?>
                  </a>
              <?php endif; ?>

              <?php if ($hero_button_2_text && $hero_button_2_link) : ?>
                  <a
                      href="<?php echo esc_url($hero_button_2_link['url']); ?>"
                      class="btn-ghost btn-pink"
                      target="<?php echo esc_attr($hero_button_2_link['target']); ?>"
                  >
                      <?php echo esc_html($hero_button_2_text); ?>
                  </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- STATS BAR -->
      <div class="stats-bar">
        <div class="stats-bar-inner">
          <?php foreach ($training['programme_stats'] as $stat) : ?>
<div class="stat-box">
  <span class="stat-num"><?php echo esc_html($stat['value_source'] === 'core' ? $training['core_total_hours'] : ($stat['value_source'] === 'duration' ? $training['course_duration'] : $stat['stat_value'])); ?></span
  ><span class="stat-desc"><?php echo esc_html($stat['stat_label']); ?></span>
</div>
<?php endforeach; ?>
        </div>
      </div>

      <!-- BODY WRAP -->
      <div class="body-wrap" id="section-overview">
        <h2 class="jump-anchor">Overview</h2>

        <!-- MAIN COLUMN -->
        <div class="main-col">
          <?php $render_link($training['all_courses_link'], 'bio-backlink', '', false); ?>

          <div class="intro-quote-block">
            <h2
              style="
                font-family: &quot;Playfair Display&quot;, serif;
                font-size: clamp(26px, 3vw, 38px);
                font-weight: 400;
                color: var(--aubergine);
                line-height: 1.2;
                margin-bottom: 24px;
              "
            ><?php echo $pink_heading($training['overview_heading']); ?></h2>
            <?php if ($training['instructor_quote']) : ?><p style="font-family: &quot;Cormorant Garamond&quot;, serif; font-style: italic; font-size: 22px; color: var(--pink); line-height: 1.45; margin: 0 0 28px; font-weight: 500; " ><?php echo esc_html($training['instructor_quote']); ?><span style=" display: block; font-family: &quot;Jost&quot;, sans-serif; font-size: 11px; font-style: normal; font-weight: 500; letter-spacing: 0.22em; text-transform: uppercase; color: var(--orange); margin-top: 10px; " ><?php echo esc_html($training['instructor_quote_attribution']); ?></span >
            </p><?php endif; ?>
            <?php if ($overview_first !== '') : ?><div class="intro-body programme-rich-copy programme-rich-prose"><?php echo $overview_first; ?></div><?php endif; ?>
            <?php if ($training['overview_testimonial_quote']) : ?><p class="inline-quote"><?php echo esc_html($training['overview_testimonial_quote']); ?>
            <span class="inline-quote-attr"><?php echo esc_html($training['overview_testimonial_attribution']); ?></span></p><?php endif; ?>
            <?php if ($overview_remaining !== '') : ?><div class="intro-body programme-rich-copy programme-rich-prose"><?php echo $overview_remaining; ?></div><?php endif; ?>
            </div>
            <div class="suitability-grid">
            <div class="suitability">
            <h3 class="suitability-heading"><?php echo theshala_highlight_text($training['suitability_heading']); ?></h3>
            <div class="suitability-pills"><?php foreach ($training['who_is_this_course_for'] as $row) : ?>
            <span class="s-pill"><?php echo esc_html($row['list_item']); ?></span>
            <?php endforeach; ?></div>
            </div>
            <div class="suitability">
            <h3 class="suitability-heading"><?php echo theshala_highlight_text($training['included_heading']); ?></h3>
            <div class="suitability-pills"><?php foreach ($training['whats_included'] as $row) : ?>
            <span class="s-pill"><?php echo esc_html($row['list_item']); ?></span>
            <?php endforeach; ?></div>
            </div>
            </div>
            </div>
            <!-- END MAIN COL -->
            <!-- SIDEBAR -->
            <div class="side-col">
            <div class="booking-card">
            <div class="booking-card-header">
            <div class="bc-price" style="font-size: 22px; line-height: 1.2"><?php echo esc_html($training['course_price']); ?></div>
            <!-- TODO: add RYS300 logo once available -->
            <div class="bc-badges">
            <?php if (!$training['accreditation_logos']) : ?><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logos/ya-rys300.png'); ?>" alt="Yoga Alliance RYS 300 Accredited" class="prog-logo" ><?php endif; ?><?php foreach ($training['accreditation_logos'] as $logo) : ?>
            <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="prog-logo">
            <?php endforeach; ?>
            </div>
            </div>
            <div class="booking-card-body">
            <div class="bc-meta-strip">
            <div class="bc-meta-item">
            <span class="bc-meta-label"><?php echo esc_html($training['hours_label']); ?></span ><span class="bc-meta-value"><?php echo esc_html($training['course_hours']); ?></span>
            </div>
            <div class="bc-meta-item">
            <span class="bc-meta-label"><?php echo esc_html($training['format_label']); ?></span ><span class="bc-meta-value" style="font-size: 13px; line-height: 1.25" ><?php echo esc_html($training['course_format']); ?><span style=" font-family: &quot;Jost&quot;, sans-serif; font-size: 9px; font-weight: 400; letter-spacing: 0.08em; color: var(--text-light); display: block; margin-top: 2px; text-transform: none; " ><?php echo esc_html($training['course_format_note']); ?></span ></span >
            </div>
            <div class="bc-meta-item">
            <span class="bc-meta-label"><?php echo esc_html($training['window_label']); ?></span ><span class="bc-meta-value"><?php echo esc_html($training['course_duration']); ?></span>
            </div>
            </div>
            <hr class="bc-sep" style="margin-bottom: 16px" />
            <span class="bc-dates-label"><?php echo esc_html($training['core_heading']); ?></span>
            <div class="bc-module-list">
            <div class="bc-module-row">
            <span class="bc-mod-label"><?php echo esc_html($training['core_module_1_details']['sidebar_label']); ?></span ><span class="bc-mod-date"><?php echo esc_html($training['core_module_1_details']['hours']); ?> hrs</span>
            </div>
            <div class="bc-module-row">
            <span class="bc-mod-label"><?php echo esc_html($training['core_module_2_details']['sidebar_label']); ?></span ><span class="bc-mod-date"><?php echo esc_html($training['core_module_2_details']['hours']); ?> hrs</span>
            </div>
            <div class="bc-module-row">
            <span class="bc-mod-label"><?php echo esc_html($training['core_module_3_details']['sidebar_label']); ?></span ><span class="bc-mod-date"><?php echo esc_html($training['core_module_3_details']['hours']); ?> hrs</span>
            </div>
            <div class="bc-module-row bc-module-row--grad">
            <span class="bc-mod-label"><?php echo esc_html($training['core_total_label']); ?></span ><span class="bc-mod-date"><?php echo esc_html($training['core_total_hours']); ?> hrs</span>
            </div>
            </div>
            <hr class="bc-sep" />
            <span class="bc-dates-label"><?php echo esc_html($training['optional_sidebar_heading']); ?></span>
            <?php $render_copy($training['optional_hours_intro'], 'bc-info', 'margin-top: 6px'); ?>
            <?php $render_link($training['sidebar_calendar_link'], 'bc-full-schedule', 'margin-top: 8px', false); ?>
            <?php $render_link(array_merge((array) $training['training_application']['destination'], ['title' => $training['training_application']['sidebar_label']]), 'bc-btn bc-btn-primary', 'margin-top: 14px', false); ?>
            <?php $render_link(array_merge((array) $training['book_a_call']['destination'], ['title' => $training['book_a_call']['sidebar_label']]), 'bc-btn bc-btn-ghost', '', false); ?>
            <hr class="bc-sep" />
            <span class="bc-dates-label"><?php echo esc_html($training['fees_heading']); ?></span>
            <div class="bc-pricing-rows">
            <?php foreach ($training['training_fees'] as $fee) : ?>
            <div class="bc-pricing-row">
            <span class="bc-pr-label"><?php echo esc_html($fee['fee_label']); ?></span ><span class="bc-pr-val"><?php echo esc_html($fee['fee_value']); ?></span>
            </div>
            <?php endforeach; ?>
            </div>
            <hr class="bc-sep" />
            <span class="bc-dates-label"><?php echo esc_html($training['good_to_know_heading']); ?></span>
            <ul class="bc-notes"><?php foreach ($training['good_to_know'] as $row) : ?>
            <li><?php echo strtr(esc_html($row['list_item']), [ 'bank transfer (BACS)' => '<strong>bank transfer (BACS)</strong>', 'Learn more →' => '<a href="/bursaries">Learn more →</a>', ]); ?></li>
            <?php endforeach; ?></ul>
            </div>
            </div>
            </div>
            <!-- END SIDEBAR -->
            </div>
            <!-- END BODY WRAP -->
            <!-- BENEFITS OF 500-RYT -->
            <div class="lower-wrap">
            <div class="s-div">
            <h2><?php echo $pink_heading($training['outcomes_heading']); ?></h2>
            </div>
            <?php $render_copy($training['outcomes_intro'], 'benefits-intro'); ?>
            <div class="aims-grid">
            <?php foreach ($training['course_outcomes'] as $row) : ?>
            <div class="aim-item"><p class="aim-text"><?php echo esc_html($row['outcome_text']); ?></p></div>
            <?php endforeach; ?>
            </div>
            </div>
            <!-- YOUR 300-HOUR JOURNEY -->
            <div class="journey-band" id="section-journey">
            <div class="journey-inner">
            <div class="journey-head">
            <h2 class="journey-h2"><?php echo theshala_highlight_text($training['journey_heading']); ?></h2>
            <?php $render_copy($training['journey_intro'], 'journey-sub'); ?>
            </div>
            <div class="journey-grid">
            <?php foreach ($training['journey_stages'] as $index => $row) : ?>
            <div class="j-step">
            <div class="j-step-num"><?php echo esc_html($index + 1); ?></div><span class="j-step-eyebrow"><?php echo esc_html($row['eyebrow']); ?></span><h3 class="j-step-title"><?php echo theshala_highlight_text($row['title']); ?></h3><?php $render_copy($row['description'], 'j-step-text'); ?>
            </div>
            <?php endforeach; ?>
            </div>
            <div class="journey-cta-row">
            <?php $render_link($training['journey_calendar_link'], 'j-cta j-cta--pink', '', true); ?>
            <?php $render_link($training['journey_cpds_link'], 'j-cta', '', true); ?>
            </div>
            </div>
            </div>
            <!-- CORE MODULES -->
            <div class="core-modules-band" id="section-core-modules">
            <div class="core-modules-inner">
            <div class="s-div">
            <span class="s-div-eyebrow"><?php echo esc_html($training['core_total_hours']); ?>
            <?php echo esc_html($training['core_hours_caption']); ?></span>
            <h2><?php echo theshala_highlight_text($training['core_modules_heading']); ?></h2> <?php $render_copy($training['core_modules_intro'], 'core-modules-intro'); ?>
          </div>
          <div class="core-modules-grid">
            <?php
            $module_cards = [
                $core_module_image_1,
                $core_module_image_2,
                $core_module_image_3,
            ];
            foreach ($module_cards as $index => $image) :
                $number = $index + 1;
                $module_name = 'core_module_' . $number . '_details';
                $module = $training[$module_name];
                $selection = $module['destination_course'] ?? null;
                $destination = $selection ? get_post((int) $selection) : null;
                if (!$selection && !theshala_300_hour_has_saved_field($training_id, $module_name . '_destination_course')) {
                    $destination = theshala_300_hour_core_course($number);
                }
                $module_url = $destination && $destination->post_type === 'course'
                    && $destination->post_status === 'publish' && $destination->post_password === ''
                    ? get_permalink($destination)
                    : '';
                $card_title = theshala_highlight_text($module['title']);
            ?>
            <div class="cm-card">
              <div class="cm-card-img">
                <?php if (!empty($image['url'])) : ?>
                  <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                <?php endif; ?>
              </div>
              <div class="cm-card-body">
                <span class="cm-card-eyebrow"><?php echo esc_html($module['eyebrow']); ?></span>
                <h3 class="cm-card-title"><?php echo $card_title; ?></h3>
                <p class="cm-card-subtitle"><?php echo esc_html($module['subtitle']); ?></p>
                <span class="cm-card-meta"><?php echo esc_html($module['card_hours_label'] ?: ($module['hours'] . ' hrs')); ?> · <?php echo esc_html($module['duration_format']); ?></span>
                <?php $render_copy($module['description'], 'cm-card-text'); ?>
                <div class="cm-card-next"><?php echo esc_html($training['core_next_dates_label']); ?> <strong><?php get_template_part('template-parts/programme-date', null, ['date' => $module['next_dates']]); ?></strong></div>
                <?php if ($module_url) : ?>
                  <a href="<?php echo esc_url($module_url); ?>" class="cm-card-link" aria-label="<?php echo esc_attr(trim($module['details_label'] . ' ' . wp_strip_all_tags(html_entity_decode($card_title, ENT_QUOTES, 'UTF-8')))); ?>">
                    <?php echo esc_html($module['details_label']); ?>
                  </a>
                <?php endif; ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- OPTIONAL MODULES -->
      <div class="optional-band">
        <div class="optional-inner">
          <div class="optional-head">
            <div class="s-div">
              <span class="s-div-eyebrow"><?php echo esc_html($training['optional_eyebrow']); ?></span>
              <h2><?php echo theshala_highlight_text($training['optional_heading']); ?></h2>
            </div>
            <?php $render_copy($training['optional_intro'], 'optional-intro'); ?>
          </div>
          <?php
          $core_course_ids = [];
          foreach ([1, 2, 3] as $number) {
              $core_course = theshala_300_hour_core_course($number);
              if ($core_course) {
                  $core_course_ids[] = $core_course->ID;
              }
          }
          $optional_courses = get_posts([
              'post_type' => 'course',
              'post_status' => 'publish',
              'posts_per_page' => -1,
              'post__not_in' => $core_course_ids,
              'orderby' => ['title' => 'ASC', 'ID' => 'ASC'],
          ]);
          ?>
          <?php if ($optional_courses) : ?>
          <div class="optional-pills">
            <?php foreach ($optional_courses as $optional_course) : ?>
              <?php $render_link(['url' => get_permalink($optional_course), 'title' => wp_strip_all_tags(get_the_title($optional_course))], 'opt-pill'); ?>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
          <?php $render_copy($training['optional_note'], 'optional-note'); ?>
          <div class="optional-cta-row">
            <?php $render_link($training['optional_cpds_link'], 'j-cta j-cta--pink', '', true); ?>
            <?php $render_link($training['optional_calendar_link'], 'j-cta', '', true); ?>
          </div>
        </div>
      </div>

      <!-- MISSION BAND -->
      <div class="mission-band" id="section-mission">
        <div class="mission-inner">
          <div class="s-div" style="text-align: center; margin-bottom: 32px">
            <span class="s-div-eyebrow" style="color: var(--orange)"
              ><?php echo esc_html($training['mission_eyebrow']); ?></span
            >
            <h2><?php echo theshala_highlight_text($training['mission_heading']); ?></h2>
          </div>
          <?php $render_copy($training['mission_body'], 'mission-body-lg programme-rich-prose'); ?>

          <?php $render_link($training['mission_read_more_link'], 'mission-link', 'margin-top: 14px', false); ?>
        </div>
      </div>

      <!-- TESTIMONIALS -->
      <?php get_template_part('template-parts/testimonials', null, [
          'variant' => 'training',
          'id' => 'section-testimonials',
          'heading' => theshala_highlight_text($training['reviews_heading']),
          'featured' => ['quote' => $training['featured_review_quote'], 'author' => $training['featured_review_author']],
          'cards' => array_map(static function ($row) {
              return ['quote' => $row['review_quote'], 'author' => $row['review_author']];
          }, $training['review_cards']),
      ]); ?>

      <?php get_template_part('template-parts/mantra-strip', null, [
          'phrases' => array_column($training['mantra_items'], 'mantra_text'),
      ]); ?>

      <!-- TEACHERS BAND -->
      <div class="teachers-band" id="section-teacher">
        <div class="teachers-band-inner">
          <div class="s-div">
            <h2><?php echo theshala_highlight_text($training['faculty_heading']); ?></h2>
          </div>
          <div class="teachers-intro programme-rich-copy"><?php echo $clean_rich_copy($training['faculty_intro']); ?> <?php $render_link($training['faculty_link'], 'teachers-intro-link', 'color: var(--orange)', false); ?></div>
          <div class="t-carousel-head">
            <div class="t-carousel-arrows">
              <button
                class="t-carousel-arrow"
                onclick="shiftTeacherCarousel(-1)"
                aria-label="Previous"
              >
                ←
              </button>
              <button
                class="t-carousel-arrow"
                onclick="shiftTeacherCarousel(1)"
                aria-label="Next"
              >
                →
              </button>
            </div>
          </div>
         <div class="t-carousel" id="teacherCarousel">
          <?php if ($teacher_slider_faculty) : ?>
              <?php foreach ($teacher_slider_faculty as $index => $teacher) : ?>
                  <?php
                  $teacher_id = $teacher->ID;
                  $teacher_link = get_permalink($teacher_id);

                  $card_image = get_field('card_image', $teacher_id);
                  $display_name = get_field('display_name', $teacher_id);
                  $role_title = get_field('role_title', $teacher_id);

                  if (!$display_name) {
                      $display_name = get_the_title($teacher_id);
                  }
                  ?>

                  <a href="<?php echo esc_url($teacher_link); ?>" class="t-card" aria-labelledby="programme-teacher-<?php echo (int) $index; ?>">
                      <div class="t-card-img">
                          <?php if ($card_image) : ?>
                              <img
                                  src="<?php echo esc_url($card_image['url']); ?>"
                                  alt="<?php echo esc_attr($card_image['alt']); ?>"
                              />
                          <?php endif; ?>
                      </div>

                      <span class="t-card-name" id="programme-teacher-<?php echo (int) $index; ?>">
                          <?php echo theshala_highlight_text($display_name); ?>
                      </span>

                      <?php if ($role_title) : ?>
                          <span class="t-card-role">
                              <?php echo esc_html($role_title); ?>
                          </span>
                      <?php endif; ?>
                  </a>

              <?php endforeach; ?>
          <?php endif; ?>
      </div>
        </div>
      </div>

      <!-- GALLERY -->
      <div class="gallery-band" id="section-gallery">
        <div class="gallery-band-inner">
          <div class="s-div">
            <h2><?php echo $pink_heading($training['gallery_heading']); ?></h2>
          </div>
          <div class="gallery-grid">
            <div class="g-cell g-a" onclick="openLightbox(0)">
              <?php if (!empty($gallery_images[0])) : ?>
                <img
                    src="<?php echo esc_url($gallery_images[0]['url']); ?>"
                    alt="<?php echo esc_attr($gallery_images[0]['alt']); ?>"
                />
              <?php endif; ?>
            </div>
            <div class="g-cell g-b" onclick="openLightbox(1)">
              <?php if (!empty($gallery_images[1])) : ?>
                <img
                    src="<?php echo esc_url($gallery_images[1]['url']); ?>"
                    alt="<?php echo esc_attr($gallery_images[1]['alt']); ?>"
                />
              <?php endif; ?>
            </div>
            <div class="g-cell g-c" onclick="openLightbox(2)">
              <?php if (!empty($gallery_images[2])) : ?>
                <img
                    src="<?php echo esc_url($gallery_images[2]['url']); ?>"
                    alt="<?php echo esc_attr($gallery_images[2]['alt']); ?>"
                />
              <?php endif; ?>
            </div>
            <div class="g-cell g-d" onclick="openLightbox(3)">
              <?php if (!empty($gallery_images[3])) : ?>
                <img
                    src="<?php echo esc_url($gallery_images[3]['url']); ?>"
                    alt="<?php echo esc_attr($gallery_images[3]['alt']); ?>"
                />
              <?php endif; ?>
            </div>
            <div class="g-cell g-e" onclick="openLightbox(4)">
              <?php if (!empty($gallery_images[4])) : ?>
                <img
                    src="<?php echo esc_url($gallery_images[4]['url']); ?>"
                    alt="<?php echo esc_attr($gallery_images[4]['alt']); ?>"
                />
              <?php endif; ?>
            </div>
          </div>
          <div style="text-align: center; margin-top: 32px">

              <?php $render_link($training['gallery_link'], '', '
                font-family: "Jost", sans-serif;
                font-size: 11px;
                font-weight: 400;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                color: var(--orange);
                text-decoration: none;
                border-bottom: 1px solid var(--orange);
                padding-bottom: 3px;
              ', false); ?>
          </div>
        </div>
      </div>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="closeLightboxOnBg(event)">
  <button class="lightbox-close" onclick="closeLightbox()">✕</button>
  <button class="lightbox-nav lightbox-prev" onclick="shiftLightbox(-1)">
    ←
  </button>
  <div class="lightbox-inner"><img id="lightboxImg" src="" alt="" /></div>
  <button class="lightbox-nav lightbox-next" onclick="shiftLightbox(1)">
    →
  </button>
  <span class="lightbox-counter" id="lightboxCounter"></span>
</div>

      <!-- CURRICULUM + VIDEO/DATES -->
      <div class="curriculum-dates-band">
        <div class="curriculum-dates-inner">
          <div class="curriculum-dates-grid">
            <div class="cd-col cd-curriculum" id="section-curriculum">
              <div class="s-div">
                <h2><?php echo $pink_heading($training['course_details_heading']); ?></h2>
              </div>
              <div class="curriculum">
                <?php foreach ($training['course_detail_accordions'] as $index => $panel) : ?>
    <?php $items = array_filter(array_map('trim', preg_split('/\R/u', (string) $panel['accordion_content']))); ?>
    <div class="acc-item">
        <button class="acc-trigger<?php echo $index === 0 ? ' open' : ''; ?>" onclick="toggleAcc(this)">
            <?php echo esc_html($panel['accordion_title']); ?><span class="acc-icon"></span>
        </button>
        <div class="acc-body<?php echo $index === 0 ? ' open' : ''; ?>">
            <div class="acc-inner">
                <?php if ($items) : ?>
                    <ul>
                        <?php foreach ($items as $item) : ?>
                            <li><?php echo str_replace(
                                'Yoga Treat',
                                '<a href="https://yogatreat.co.uk" target="_blank" rel="noopener" style="color: var(--pink); text-decoration: underline; text-underline-offset: 2px;">Yoga Treat</a>',
                                esc_html($item)
                            ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
              </div>

              <div class="useful-info">
                <ul class="useful-info-list"><?php foreach ($training['course_detail_links'] as $row) : ?>
<li><?php $render_link($row['detail_link'], '', '', false); ?></li>
<?php endforeach; ?></ul>
              </div>
            </div>

            <div class="cd-col cd-dates" id="section-video">
              <div class="s-div">
                <h2>
                  <?php echo theshala_highlight_text($training['programme_video_heading']); ?></h2>
              </div>
              <?php $render_copy($training['programme_video_intro'], 'cd-video-intro'); ?>
              <div class="cd-video-frame">
                <!-- TODO: confirm Vimeo ID is correct -->
                <?php if ($programme_video_url) : ?><iframe
                  src="<?php echo esc_url($programme_video_url); ?>"
                  allow="autoplay; fullscreen; picture-in-picture"
                  allowfullscreen
                  title="<?php echo esc_attr($training['programme_video_title']); ?>"
                ></iframe><?php endif; ?>
              </div>
              <span class="cd-video-caption"
                ><?php echo esc_html($training['programme_video_caption']); ?></span
              >
              <div class="future-dates" style="margin-top: 48px">
                <h3 class="future-dates-heading"><?php echo theshala_highlight_text($training['upcoming_dates_heading']); ?></h3>
                <?php $render_copy($training['upcoming_dates_intro'], 'future-dates-note'); ?>
                <div
                  style="
                    display: flex;
                    gap: 14px;
                    flex-wrap: wrap;
                    margin-top: 8px;
                  "
                >
                  <?php $render_link($training['upcoming_calendar_link'], 'j-cta j-cta--pink', '', true); ?>
                  <?php $render_link($training['upcoming_cpds_link'], 'j-cta', '', true); ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- BOOK A CALL -->
      <div class="lower-wrap">
        <div class="openday-block">
          <div class="openday-text">
            <h2 class="openday-heading"><?php echo theshala_highlight_text($training['pathway_heading']); ?></h2>
            <?php $render_copy($training['pathway_body'], 'openday-copy programme-rich-prose'); ?>

            <a href="#express-interest" class="openday-cta"
              ><?php echo esc_html($training['pathway_interest_label']); ?></a
            >
          </div>
        </div>
      </div>

      <!-- HOW TO APPLY -->
      <div class="lower-wrap">
        <div class="s-div">
          <h2><?php echo theshala_highlight_text($training['application_heading']); ?></h2>
        </div>
        <div class="apply-steps">
<?php foreach ($training['application_steps'] as $index => $step) : ?>
<div class="apply-step">
<div class="apply-step-num"><?php echo esc_html($index + 1); ?></div>
<div><span class="apply-step-title"><?php echo esc_html($step['step_title']); ?></span>
<div class="apply-step-text programme-rich-copy"><?php echo $clean_rich_copy($step['step_content']); ?></div></div></div>
<?php endforeach; ?>
</div>
<?php $render_link(array_merge((array) $training['training_application']['destination'], ['title' => $training['training_application']['final_label']]), 'apply-btn', '', false); ?>
      </div>

      <!-- RELATED COURSES -->
      <div class="related">
        <div class="related-inner">
          <div class="related-head-row">
            <div class="related-head">
              <h2
                style="
                  font-family: &quot;Playfair Display&quot;, serif;
                  font-size: clamp(20px, 2vw, 28px);
                  font-weight: 400;
                  color: var(--aubergine);
                  letter-spacing: 0;
                  text-transform: none;
                "
              ><?php echo $pink_heading($training['suggested_courses_heading']); ?></h2>
            </div>
            <div class="related-arrows">
              <button class="related-arrow" onclick="shiftRelated(-1)">
                ←
              </button>
              <button class="related-arrow" onclick="shiftRelated(1)">→</button>
            </div>
          </div>
          <div class="related-grid" id="relatedGrid">

    <?php if ($suggested_courses) : ?>

        <?php foreach ($suggested_courses as $index => $course) : ?>

            <?php
            $course_id = $course->ID;

            $course_title = get_field('short_title', $course_id);

            if (!$course_title) {
                $course_title = get_the_title($course_id);
            }

            $course_link = get_permalink($course_id);

            $course_image = get_field('course_landscape_image', $course_id);
            if (empty($course_image['url'])) {
                $course_image = get_field('course_card_image', $course_id);
            }
            $course_format = get_field('course_format', $course_id);
            $course_card_dates = get_field('course_card_dates', $course_id);

            $tints = [
                'rgba(59, 19, 46, 1)',
                'rgba(140, 0, 63, 1)',
                'rgba(139, 82, 0, 1)',
            ];

            $tint = $tints[$index % count($tints)];

            $format_label = '';

            if (is_array($course_format)) {
                $format_label = $course_format['label'] ?? implode(' + ', $course_format);
            } else {
                $format_label = $course_format;
            }
            ?>

            <a
                href="<?php echo esc_url($course_link); ?>"
                class="rc"
                style="--rt: <?php echo esc_attr($tint); ?>"
            >
                <div class="bg">

                    <?php if ($course_image) : ?>

                        <img
                            src="<?php echo esc_url($course_image['url']); ?>"
                            alt="<?php echo esc_attr($course_image['alt']); ?>"
                        >

                    <?php endif; ?>

                </div>

                <div class="tint"></div>
                <div class="fade"></div>

                <div class="rcontent">

                    <?php if ($format_label) : ?>

                        <span class="rc-tag">
                            <?php echo esc_html($format_label); ?>
                        </span>

                    <?php endif; ?>

                    <div class="rc-title">
                        <?php echo esc_html($course_title); ?>
                    </div>

                    <?php if ($course_card_dates) : ?>

                        <div class="rc-foot">
                            <div class="rc-date">
                                <strong><?php echo esc_html($course_card_dates); ?></strong>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>
            </a>

        <?php endforeach; ?>

    <?php endif; ?>

</div>
        </div>
      </div>

      <!-- EXPRESS INTEREST -->
      <div class="interest-section" id="express-interest">
        <div class="interest-inner">
          <div class="interest-copy">
            <h2 class="interest-heading"><?php echo theshala_highlight_text($training['interest_heading']); ?></h2>
            <?php $render_copy($training['interest_intro'], 'interest-body'); ?>
            <p class="interest-reassure"><?php echo esc_html($training['interest_note']); ?></p>
          </div>
          <div class="interest-form">
            <div class="interest-form-card">
              <div id="momence-plugin-lead-form"></div>
              <script
                async
                type="module"
                id="momence-plugin-lead-form-src"
                host_id="9055"
                fields="firstName,lastName,email,phoneNumber"
                token="Ra7GErbXD5"
                country_code="gb"
                source_id="657"
                data-field-def='{"firstName":{"type":"text","label":"First name","required":true},"lastName":{"type":"text","label":"Last name","required":true},"email":{"type":"email","label":"Email","required":true},"phoneNumber":{"type":"phone-number","label":"Phone number","required":false,"hidden":false}}'
                src="https://momence.com/plugin/lead-form/lead-form.js"
              ></script>
            </div>
          </div>
        </div>
      </div>
    </main>

<?php get_footer(); ?>
