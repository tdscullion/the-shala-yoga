<?php
/*
Template Name: 200 Hour Page
*/

get_header();

$training_page_id = get_queried_object_id();
$training_seeded = (bool) get_post_meta($training_page_id, '_shala_200_acf_seeded', true);
$training_defaults = require __DIR__ . '/template-parts/200-hour-content-defaults.php';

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
    if ($field['type'] === 'wysiwyg' && strpos($field['key'], 'field_shala200_') === 0) {
        return (string) $value;
    }
    return $formatted;
};
add_filter('acf/pre_format_value', $keep_editor_markup, 10, 4);
$training = [];
foreach ($training_defaults as $name => $default) {
    $use_fallback = !$training_seeded && !metadata_exists('post', $training_page_id, '_' . $name);
    $training[$name] = $load_training_value(get_field($name), $default, $use_fallback);
}
remove_filter('acf/pre_format_value', $keep_editor_markup, 10);

$inline_rich = static function ($html) {
    $html = trim((string) $html);
    if (preg_match('~^<p>(?:(?!</p>).)*</p>$~is', $html)) {
        $html = substr($html, 3, -4);
    }
    return wp_kses_post($html);
};
$faculty_bio = static function ($html, $class) {
    $html = trim((string) $html);
    if ($html && strpos($html, '<p') === false) {
        $html = wpautop($html);
    }
    return preg_replace('~<p>~', '<p class="' . esc_attr($class) . '">', $html);
};
$pink_heading = static function ($heading) {
    return str_replace('<em>', '<em style="color: var(--pink); font-style: italic">', theshala_highlight_text($heading));
};
$render_training_link = static function ($link, $class = '', $style = '') {
    if (empty($link['url']) || empty($link['title'])) {
        return;
    }
    ?>
    <a href="<?php echo esc_url($link['url']); ?>"
        <?php if (!empty($link['target'])) : ?> target="<?php echo esc_attr($link['target']); ?>"<?php endif; ?>
        <?php if ($class !== '') : ?> class="<?php echo esc_attr($class); ?>"<?php endif; ?>
        <?php if ($style !== '') : ?> style="<?php echo esc_attr($style); ?>"<?php endif; ?>
    ><?php echo esc_html($link['title']); ?></a>
    <?php
};
$render_application_link = static function ($label, $class, $style = '') use ($training, $render_training_link) {
    $link = $training['training_application']['destination'];
    $link['title'] = $training['training_application'][$label];
    $render_training_link($link, $class, $style);
};

$overview_copy = $faculty_bio($training['course_overview_content'], 'intro-body');
$overview_parts = preg_split('~(?<=</p>)~i', $overview_copy, -1, PREG_SPLIT_NO_EMPTY);
$overview_first = implode('', array_slice($overview_parts, 0, 2));
$overview_remaining = implode('', array_slice($overview_parts, 2));

$schedule_rows = [];
foreach ($training['schedule_items'] as $row) {
    $date = !empty($row['schedule_date'])
        ? DateTimeImmutable::createFromFormat('!Ymd', $row['schedule_date'], wp_timezone())
        : false;
    $row['day_number'] = $date ? $date->format('j') : '';
    $row['date_context'] = $date ? $date->format('l · M Y') : '';
    $schedule_rows[] = $row;
}
$flexible = $training['flexible_schedule'];
if (!empty($flexible['label'])) {
    array_splice($schedule_rows, max(0, (int) $flexible['after_rows']), 0, [[
        'day_number' => $flexible['day'],
        'date_context' => $flexible['date_context'],
        'schedule_label' => $flexible['label'],
        'schedule_time' => $flexible['time'],
        'delivery_type' => $flexible['delivery'],
        'schedule_description' => $flexible['description'],
    ]]);
}
$open_day_dates = array_values(array_filter(array_column($training['open_day']['open_day_dates'], 'display_date')));
$faculty_copy = array_column($training['faculty_editorial_overrides'], null, 'faculty');

$hero_title = get_field('hero_title');
$hero_subtitle = get_field('hero_subtitle');
$hero_button_1_text = get_field('hero_button_1_text');
$hero_button_1_link = get_field('hero_button_1_link');
$hero_button_2_text = get_field('hero_button_2_text');
$hero_button_2_link = get_field('hero_button_2_link');

$main_teachers = get_field('main_teachers');
$supporting_teachers = get_field('supporting_teachers');

$gallery_images = get_field('200_hour_gallery');

$suggested_courses = get_field('suggested_courses');

$testimonial_videos = get_field('testimonial_videos');
$written_testimonials = get_field('written_testimonials');

// Safe defaults keep the approved content visible while ACF fields are synced.
if (!$training_seeded && !$testimonial_videos) {
    $testimonial_videos = [
        ['vimeo_url' => 'https://vimeo.com/837951971', 'video_heading' => "A graduate's *story*", 'video_meta' => 'Course Graduate · 2024'],
        ['vimeo_url' => 'https://vimeo.com/970546281', 'video_heading' => 'Finding my *voice*', 'video_meta' => 'Course Graduate · 2023'],
    ];
}

if (!$training_seeded && !$written_testimonials) {
    $written_testimonials = [
        ['testimonial_quote' => 'Gingi and Charli recognise your individual strengths and style and help foster this so that you end up teaching what YOU love and with integrity and confidence.', 'testimonial_attribution' => 'Evelyn D'],
        ['testimonial_quote' => 'From asana and anatomy to philosophy and practice teaching, every aspect of the course was thoughtfully delivered.', 'testimonial_attribution' => 'Chathumini W'],
        ['testimonial_quote' => 'I came away from each weekend feeling like I could do anything because I felt such a genuine sense of inner peace and purpose. The guidance and teachings from Gingi Charli and Ella inspired me beyond words, their kindness and grace created a safe space for us all to be our most authentic self with no judgement', 'testimonial_attribution' => 'Ellie F'],
        ['testimonial_quote' => 'Completing my 200hr Yoga Teacher Training with The Shala School of Yoga has been a truly transformative and life-enriching experience. The training was delivered with immense knowledge, authenticity, compassion, and heart.', 'testimonial_attribution' => 'Graduate'],
        ['testimonial_quote' => 'The focus on finding my own voice as a teacher is a gift that I will forever be grateful for as it has opened up a world of possibilities and aspirations for me.', 'testimonial_attribution' => 'LC'],
        ['testimonial_quote' => 'The direction of teaching us to teach our own practice rather than learning a set sequence.', 'testimonial_attribution' => 'Graduate'],
        ['testimonial_quote' => 'The sense of community that was created throughout the course was incredible and has given me a feeling of huge support and confidence to go out into the world and spread the wonders of yoga to others.', 'testimonial_attribution' => 'Bianca B'],
        ['testimonial_quote' => "You'll emerge as a 'teacher' confident with the material behind you to lead a class, share your knowledge and keep the flame of yoga alive.", 'testimonial_attribution' => 'Jane W'],
        ['testimonial_quote' => 'I had the privilege to learn from the most knowledgeable, kind, and compassionate experts in the yoga universe.', 'testimonial_attribution' => 'Vaho V'],
        ['testimonial_quote' => 'With a base of ashtanga yoga, the course expands to offer students the clearest view of where the evolution of yoga has taken us – from its very origins to the philosophy, anatomy, spirituality and evidence-based benefits of yoga practice.', 'testimonial_attribution' => 'José G'],
        ['testimonial_quote' => 'It allows you to find out who you are on your own terms and gives space for you to become the best teacher YOU can be without imposing any restrictions or external values on you.', 'testimonial_attribution' => 'Shelley G'],
    ];
}

$get_vimeo_embed_url = static function ($url) {
    if (preg_match('/(?:video\/|videos\/|vimeo\.com\/)(\d+)/', (string) $url, $matches)) {
        return 'https://player.vimeo.com/video/' . $matches[1] . '?byline=0&title=0&portrait=0';
    }
    return '';
};

$format_video_heading = static function ($heading) {
    return theshala_highlight_text(preg_replace('/\*([^*]+)\*/', '{{$1}}', (string) $heading));
};

?>

    <main id="main-content">

    <!-- STICKY BOOKING BAR -->
    <div class="booking-bar" id="bookingBar">
        <div class="bar-left">
          <span class="bar-title"><?php echo esc_html($training['short_title']); ?></span>
          <span class="bar-meta"
            ><?php echo esc_html($training['sticky_teacher_label']); ?> &nbsp;·&nbsp; <?php echo esc_html($training['course_card_dates']); ?> &nbsp;·&nbsp; <?php echo esc_html($training['course_price']); ?></span
          >
        </div>
        <div class="bar-btns">
          <?php $render_application_link('sticky_label', 'bar-btn bar-btn-primary'); ?>
          <a href="#open-days" class="bar-btn bar-btn-ghost"><?php echo esc_html($training['sidebar_action_labels']['sticky_open_day_label']); ?></a>
          <a href="#express-interest" class="bar-btn bar-btn-ghost"
            ><?php echo esc_html($training['sidebar_action_labels']['sticky_interest_label']); ?></a
          >
        </div>
      </div> 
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
              <span class="stat-num"><?php echo esc_html($stat['stat_value']); ?></span
              ><span class="stat-desc"><?php echo esc_html($stat['stat_label']); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- BODY WRAP — main content + sticky sidebar -->
      <div class="body-wrap" id="section-overview">
        <h2 class="jump-anchor">Overview</h2>

        <!-- MAIN COLUMN -->
        <div class="main-col">
          <?php $render_training_link($training['all_courses_link'], 'bio-backlink'); ?>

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
            <?php if ($training['instructor_quote']) : ?>
<p
              style="
                font-family: &quot;Cormorant Garamond&quot;, serif;
                font-style: italic;
                font-size: 22px;
                color: var(--pink);
                line-height: 1.45;
                margin: 0 0 28px;
                font-weight: 500;
              "
            ><?php echo $inline_rich($training['instructor_quote']); ?><?php if (!empty($training['instructor_quote_attribution'])) : ?><span
                style="
                  display: block;
                  font-family: &quot;Jost&quot;, sans-serif;
                  font-size: 11px;
                  font-style: normal;
                  font-weight: 500;
                  letter-spacing: 0.22em;
                  text-transform: uppercase;
                  color: var(--orange);
                  margin-top: 10px;
                "
                ><?php echo esc_html($training['instructor_quote_attribution']); ?></span><?php endif; ?></p>
<?php endif; ?>
            <?php echo wp_kses_post($overview_first); ?>

            <?php if ($training['overview_testimonial_quote']) : ?>
                <p class="inline-quote"><?php echo $inline_rich($training['overview_testimonial_quote']); ?><?php if ($training['overview_testimonial_attribution']) : ?><span class="inline-quote-attr"><?php echo esc_html($training['overview_testimonial_attribution']); ?></span><?php endif; ?></p>
            <?php endif; ?>
            <?php echo wp_kses_post($overview_remaining); ?>

          </div>

          <div class="suitability-grid">
            <div class="suitability">
              <h3 class="suitability-heading"><?php echo theshala_highlight_text($training['suitability_heading']); ?></h3>
              <div class="suitability-pills"><?php foreach ($training['who_is_this_course_for'] as $pill) : ?>
<span class="s-pill"><?php echo $inline_rich($pill['list_item']); ?></span>
<?php endforeach; ?></div>
            </div>
            <div class="suitability">
              <h3 class="suitability-heading"><?php echo theshala_highlight_text($training['included_heading']); ?></h3>
              <div class="suitability-pills"><?php foreach ($training['whats_included'] as $pill) : ?>
<span class="s-pill"><?php echo $inline_rich($pill['list_item']); ?></span>
<?php endforeach; ?></div>
            </div>
          </div>

          <?php if ($training['overview_practical_note']) : ?>
            <p class="intro-note" style="font-style: normal; margin-bottom: 12px"><?php echo $inline_rich($training['overview_practical_note']); ?></p>
          <?php endif; ?>
          <?php if ($training['inclusivity_note']) : ?>
            <p class="intro-note" style="font-style: normal; margin-bottom: 48px"><?php echo $inline_rich($training['inclusivity_note']); ?></p>
          <?php endif; ?>

        </div>
        <!-- END MAIN COL -->

        <!-- SIDEBAR -->
        <div class="side-col">
          <div class="booking-card">
            <div class="booking-card-header">
              <div class="bc-price"><?php echo esc_html($training['course_price']); ?></div>
              <div class="bc-badges">
                <?php if (!$training_seeded && !metadata_exists('post', $training_page_id, '_accreditation_logos') && !$training['accreditation_logos']) : ?><img
                  src="<?php echo esc_url(get_template_directory_uri() . '/assets/logos/ya-rys200.png'); ?>"
                  alt="Yoga Alliance RYS 200 Accredited"
                  class="prog-logo"
              ><?php endif; ?><?php foreach ($training['accreditation_logos'] as $logo) : ?>
<img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="prog-logo">
<?php endforeach; ?>
              </div>
            </div>
            <div class="booking-card-body">
              <div class="bc-meta-strip">
                <div class="bc-meta-item">
                  <span class="bc-meta-label"><?php echo esc_html($training['course_information_labels']['hours_label']); ?></span><span class="bc-meta-value"><?php echo esc_html($training['course_hours']); ?></span>
                </div>
                <div class="bc-meta-item">
                  <span class="bc-meta-label"><?php echo esc_html($training['course_information_labels']['format_label']); ?></span><span class="bc-meta-value"><?php echo esc_html($training['course_format']); ?></span>
                </div>
              </div>
              <hr class="bc-sep" style="margin-bottom: 16px" />
              <span class="bc-dates-label"><?php echo esc_html($training['schedule_summary']['heading']); ?></span>
              <div class="bc-module-list">
                <?php foreach ($training['course_dates'] as $row) : ?>
                  <div class="bc-module-row<?php echo strcasecmp($row['label'], 'Graduation') === 0 ? ' bc-module-row--grad' : ''; ?>"><span class="bc-mod-label"><?php echo esc_html($row['label']); ?></span><span class="bc-mod-date"><?php echo esc_html($row['date']); ?><?php if ($row['time']) : ?> · <?php echo esc_html($row['time']); ?><?php endif; ?><?php if ($row['delivery_type']) : ?> · <?php echo esc_html($row['delivery_type']); ?><?php endif; ?></span></div>
                <?php endforeach; ?>
</div>
<a href="#section-dates" class="bc-full-schedule"><?php echo esc_html($training['schedule_summary']['full_schedule_label']); ?></a>
              <?php $render_application_link('sidebar_label', 'bc-btn bc-btn-primary', 'margin-top: 14px'); ?>
              <a href="#express-interest" class="bc-btn bc-btn-ghost"
                ><?php echo esc_html($training['sidebar_action_labels']['interest_label']); ?></a
              >
              <hr class="bc-sep" />
              <span class="bc-dates-label"><?php echo esc_html($training['fees_heading']); ?></span>
              <div class="bc-pricing-rows">
<?php foreach ($training['training_fees'] as $fee) : ?>
<div class="bc-pricing-row<?php echo !empty($fee['is_total']) ? ' bc-pricing-row--total' : ''; ?>"><span class="bc-pr-label"><?php echo esc_html($fee['fee_label']); ?></span><span class="bc-pr-val"><?php echo esc_html(!empty($fee['is_total']) ? $training['course_price'] : $fee['fee_value']); ?></span></div>
<?php endforeach; ?>
</div>

              <hr class="bc-sep" />
              <span class="bc-dates-label"><?php echo esc_html($training['good_to_know_heading']); ?></span>
              <ul class="bc-notes"><?php foreach ($training['good_to_know'] as $notice) : ?>
<li><?php echo $inline_rich($notice['list_item']); ?></li>
<?php endforeach; ?></ul>
<?php if ($training['future_cohort_date'] || $training['future_cohort_sidebar_heading'] || $training['future_cohort_sidebar_year']) : ?>
              <div class="bc-future-cohorts">
                <span class="bc-future-cohorts-label"><?php echo esc_html($training['future_cohort_sidebar_heading']); ?></span>
                <div class="bc-future-row">
                  <span class="bc-fr-label"><?php echo esc_html($training['future_cohort_sidebar_year']); ?></span><span class="bc-fr-date"><?php echo esc_html($training['future_cohort_date']); ?></span>
                </div>
              </div>
<?php endif; ?>
<?php if ($open_day_dates || $training['open_day']['sidebar_heading'] || $training['open_day']['sidebar_eyebrow'] || $training['open_day']['sidebar_intro'] || $training['open_day']['sidebar_cta_label']) : ?>
              <div class="bc-openday-prominent">
                <span class="bc-od-eyebrow"><?php echo esc_html($training['open_day']['sidebar_eyebrow']); ?></span>
                <h3 class="bc-od-heading"><?php echo theshala_highlight_text($training['open_day']['sidebar_heading']); ?></h3>
                <?php if ($open_day_dates) : ?>
                    <span class="bc-od-date"><?php echo esc_html($open_day_dates[0]); ?></span>
                <?php endif; ?>
                <p class="bc-od-copy"><?php echo $inline_rich($training['open_day']['sidebar_intro']); ?></p>
                <a href="#open-days" class="bc-od-cta"><?php echo esc_html($training['open_day']['sidebar_cta_label']); ?></a>
              </div>
<?php endif; ?>
            </div>
          </div>
        </div>
        <!-- END SIDEBAR -->
      </div>
      <!-- END BODY WRAP -->

<?php if ($training['course_outcomes'] || $training['outcomes_heading']) : ?>
      <!-- WHAT YOU WILL GAIN -->
      <div class="lower-wrap">
        <div class="s-div">
          <h2><?php echo $pink_heading($training['outcomes_heading']); ?></h2>
        </div>
        <div class="aims-grid">
          <?php foreach ($training['course_outcomes'] as $outcome) : ?>
<div class="aim-item"><p class="aim-text"><?php echo esc_html($outcome['outcome_text']); ?></p></div>
<?php endforeach; ?>
        </div>
      </div>

<?php endif; ?>
      <!-- TESTIMONIALS -->
      <?php get_template_part('template-parts/testimonials', null, [
          'variant' => 'training',
          'id' => 'section-testimonials',
          'heading' => theshala_highlight_text($training['reviews_heading']),
          'intro' => $inline_rich($training['testimonial_video_intro']),
          'intro_rich' => true,
          'featured' => ['quote' => $training['featured_review_quote'], 'author' => $training['featured_review_author']],
          'cards' => array_map(static function ($row) {
              return ['quote' => $row['testimonial_quote'] ?? '', 'author' => $row['testimonial_attribution'] ?? ''];
          }, (array) $written_testimonials),
          'has_media' => (bool) array_filter((array) $testimonial_videos, static function ($video) use ($get_vimeo_embed_url) {
              return $get_vimeo_embed_url($video['vimeo_url'] ?? '') !== '';
          }),
          'render_media' => static function () use ($testimonial_videos, $get_vimeo_embed_url, $format_video_heading) { ?>
              <div class="grad-videos">
                <div class="grad-videos-grid">
                  <?php foreach ($testimonial_videos as $index => $video) : ?>
                    <?php $embed_url = $get_vimeo_embed_url($video['vimeo_url'] ?? ''); ?>
                    <?php if ($embed_url) : ?>
                      <div class="grad-video-card">
                        <div class="grad-video-frame">
                          <iframe
                            src="<?php echo esc_url($embed_url); ?>"
                            allow="autoplay; fullscreen; picture-in-picture"
                            allowfullscreen
                            title="<?php echo esc_attr(wp_strip_all_tags($video['video_heading'] ?? 'Graduate testimonial ' . ($index + 1))); ?>"
                          ></iframe>
                        </div>
                        <?php if (!empty($video['video_heading'])) : ?>
                          <h4 class="grad-video-name"><?php echo wp_kses_post($format_video_heading($video['video_heading'])); ?></h4>
                        <?php endif; ?>
                        <?php if (!empty($video['video_meta'])) : ?>
                          <span class="grad-video-meta"><?php echo esc_html($video['video_meta']); ?></span>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              </div>
          <?php },
      ]); ?>

      <?php get_template_part('template-parts/mantra-strip', null, ['phrases' => array_column($training['mantra_items'], 'mantra_text')]); ?>

      <!-- TEACHERS BAND -->
      <div class="teachers-band" id="section-teacher">
        <div class="teachers-band-inner">
          <div class="s-div">
            <span class="s-div-eyebrow"><?php echo esc_html($training['faculty_eyebrow']); ?></span>
            <h2><?php echo theshala_highlight_text($training['faculty_heading']); ?></h2>
            <span class="s-div-rule"></span>
          </div>
          <div class="teachers-row">
            <div class="teacher-compact">
              <div class="tc-img">
                <?php
                if (!empty($main_teachers[0])) :
                    $teacher = $main_teachers[0];
                    $card_image = get_field('main_image', $teacher->ID);

                    if ($card_image) :
                ?>
                    <img
                        src="<?php echo esc_url($card_image['url']); ?>"
                        alt="<?php echo esc_attr($card_image['alt']); ?>"
                    />
                <?php
                    endif;
                endif;
                ?>
              </div>
              <?php $teacher_copy = $faculty_copy[(int) ($main_teachers[0]->ID ?? 0)] ?? []; ?><span class="tc-eyebrow"><?php echo esc_html($teacher_copy['role_label'] ?? ''); ?></span>
              <h3 class="tc-name">
                <?php
                if (!empty($main_teachers[0])) {
                    echo theshala_highlight_text(
                        get_field('display_name', $main_teachers[0]->ID)
                    );
                }
                ?>
            </h3>
              <span class="tc-creds"><?php echo esc_html($teacher_copy['credentials'] ?? ''); ?></span>
<?php echo wp_kses_post($faculty_bio($teacher_copy['biography'] ?? '', 'tc-bio')); ?>
<?php $render_training_link($teacher_copy['profile_link'] ?? [], 'tc-more'); ?>
            </div>
            <div class="teacher-compact">
              <div class="tc-img">
                  <?php
                if (!empty($main_teachers[1])) :
                    $teacher = $main_teachers[1];
                    $card_image = get_field('main_image', $teacher->ID);

                    if ($card_image) :
                ?>
                    <img
                        src="<?php echo esc_url($card_image['url']); ?>"
                        alt="<?php echo esc_attr($card_image['alt']); ?>"
                    />
                <?php
                    endif;
                endif;
                ?>
              </div>
              <?php $teacher_copy = $faculty_copy[(int) ($main_teachers[1]->ID ?? 0)] ?? []; ?><span class="tc-eyebrow"><?php echo esc_html($teacher_copy['role_label'] ?? ''); ?></span>
                <h3 class="tc-name">
                <?php
                if (!empty($main_teachers[1])) {
                    echo theshala_highlight_text(
                        get_field('display_name', $main_teachers[1]->ID)
                    );
                }
                ?>
            </h3>  
              <span class="tc-creds"
                ><?php echo esc_html($teacher_copy['credentials'] ?? ''); ?></span
              >
<?php echo wp_kses_post($faculty_bio($teacher_copy['biography'] ?? '', 'tc-bio')); ?>
<?php $render_training_link($teacher_copy['profile_link'] ?? [], 'tc-more'); ?>
            </div>
          </div>
          <div class="faculty-divider">
            <span class="faculty-divider-eyebrow" style="text-align: left"
              ><?php echo esc_html($training['supporting_faculty_eyebrow']); ?></span
            >
            <h3 class="faculty-divider-heading" style="text-align: left"><?php echo theshala_highlight_text($training['supporting_faculty_heading']); ?></h3>
            <p
              class="faculty-divider-sub"
              style="text-align: left; margin-left: 0"
            ><?php echo $inline_rich($training['faculty_intro']); ?></p>
            <div class="visiting-row">
              <div class="vt-card">
                <div class="vt-img">
                  <?php
                  if (!empty($supporting_teachers[0])) :
                      $teacher = $supporting_teachers[0];
                      $card_image = get_field('card_image', $teacher->ID);

                      if ($card_image) :
                  ?>
                      <img
                          src="<?php echo esc_url($card_image['url']); ?>"
                          alt="<?php echo esc_attr($card_image['alt']); ?>"
                      />
                  <?php
                      endif;
                  endif;
                  ?>
                </div>
                <?php $teacher_copy = $faculty_copy[(int) ($supporting_teachers[0]->ID ?? 0)] ?? []; ?><span class="vt-eyebrow"><?php echo esc_html($teacher_copy['role_label'] ?? ''); ?></span>
                <h4 class="vt-name">
                    <?php
                    if (!empty($supporting_teachers[0])) {
                        echo theshala_highlight_text(
                            get_field('display_name', $supporting_teachers[0]->ID)
                        );
                    }
                    ?>
                </h4>
                <span class="vt-creds"><?php echo esc_html($teacher_copy['credentials'] ?? ''); ?></span>
<?php echo wp_kses_post($faculty_bio($teacher_copy['biography'] ?? '', 'vt-bio')); ?>
<?php $render_training_link($teacher_copy['profile_link'] ?? [], 'vt-more'); ?>
              </div>
              <div class="vt-card">
                <div class="vt-img">
                  <?php
                  if (!empty($supporting_teachers[1])) :
                      $teacher = $supporting_teachers[1];
                      $card_image = get_field('card_image', $teacher->ID);

                      if ($card_image) :
                  ?>
                      <img
                          src="<?php echo esc_url($card_image['url']); ?>"
                          alt="<?php echo esc_attr($card_image['alt']); ?>"
                      />
                  <?php
                      endif;
                  endif;
                  ?>
                </div>
                <?php $teacher_copy = $faculty_copy[(int) ($supporting_teachers[1]->ID ?? 0)] ?? []; ?><span class="vt-eyebrow"><?php echo esc_html($teacher_copy['role_label'] ?? ''); ?></span>
                <h4 class="vt-name">
                    <?php
                    if (!empty($supporting_teachers[1])) {
                        echo theshala_highlight_text(
                            get_field('display_name', $supporting_teachers[1]->ID)
                        );
                    }
                    ?>
                </h4>
                <span class="vt-creds"
                  ><?php echo esc_html($teacher_copy['credentials'] ?? ''); ?></span
                >
<?php echo wp_kses_post($faculty_bio($teacher_copy['biography'] ?? '', 'vt-bio')); ?>
<?php $render_training_link($teacher_copy['profile_link'] ?? [], 'vt-more'); ?>
              </div>
              <?php if (array_filter($training['visiting_faculty'])) : ?><div class="vt-card">
                <div
                  class="vt-img"
                  style="
                    background: var(--aubergine);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                  "
                >
                  <?php if (!empty($training['visiting_faculty']['image']['url'])) : ?><img src="<?php echo esc_url($training['visiting_faculty']['image']['url']); ?>" alt="<?php echo esc_attr($training['visiting_faculty']['image']['alt']); ?>"><?php else : ?><span
                    style="
                      font-family: &quot;Playfair Display&quot;, serif;
                      font-style: italic;
                      font-size: 48px;
                      color: var(--orange);
                      opacity: 0.7;
                    "
                    >✦</span
                  ><?php endif; ?>
                </div>
                <span class="vt-eyebrow"><?php echo esc_html($training['visiting_faculty']['eyebrow']); ?></span>
                <h4 class="vt-name"><?php echo esc_html($training['visiting_faculty']['heading']); ?></h4>
                <span class="vt-creds"><?php echo esc_html($training['visiting_faculty']['credentials']); ?></span>
                <p class="vt-bio"><?php echo $inline_rich($training['visiting_faculty']['body']); ?></p>
<?php $render_training_link($training['visiting_faculty']['link'], 'vt-more'); ?>
              </div><?php endif; ?>
            </div>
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
          <?php if (!empty($training['gallery_link']['url']) && !empty($training['gallery_link']['title'])) : ?>
            <div style="text-align: center; margin-top: 32px">
              <?php $render_training_link($training['gallery_link'], '', '
                font-family: &quot;Jost&quot;, sans-serif;
                font-size: 11px;
                font-weight: 400;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                color: var(--orange);
                text-decoration: none;
                border-bottom: 1px solid var(--orange);
                padding-bottom: 3px;
              '); ?>
            </div>
          <?php endif; ?>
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

      <!-- CURRICULUM + COURSE DATES -->
      <div class="curriculum-dates-band">
        <div class="curriculum-dates-inner">
          <div class="curriculum-dates-grid">
            <div class="cd-col cd-curriculum" id="section-curriculum">
              <div class="s-div">
                <h2><?php echo $pink_heading($training['course_details_heading']); ?></h2>
              </div>
              <div class="curriculum">
<?php foreach ($training['course_detail_accordions'] as $index => $panel) : ?>
<div class="acc-item"><button class="acc-trigger<?php echo $index === 0 ? ' open' : ''; ?>" onclick="toggleAcc(this)"><?php echo esc_html($panel['accordion_title']); ?><span class="acc-icon"></span></button><div class="acc-body<?php echo $index === 0 ? ' open' : ''; ?>"><div class="acc-inner"><?php
                    $items = array_filter(array_map('trim', preg_split('/\R/u', (string) $panel['accordion_content'])));
                    ?>
                    <?php if ($items) : ?>
                        <ul>
                            <?php foreach ($items as $item) : ?>
                                <li><?php echo esc_html($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="useful-info">
                <span class="useful-info-heading"><?php echo esc_html($training['useful_information_heading']); ?></span>
                <ul class="useful-info-list"><?php foreach ($training['course_detail_links'] as $resource) : ?>
<li><?php $render_training_link($resource['detail_link']); ?></li>
<?php endforeach; ?></ul>
              </div>
            </div>

            <div class="cd-col cd-dates" id="section-dates">
              <div class="s-div">
                <h2><?php echo theshala_highlight_text($training['course_schedule_heading']); ?></h2>
              </div>
              <div class="schedule">
<?php foreach ($schedule_rows as $index => $row) : ?>
<div class="sched-day"<?php if ($index === count($schedule_rows) - 1) : ?> style="border-bottom: none"<?php endif; ?>><div class="sched-left"><span class="sched-date"><?php echo esc_html($row['day_number']); ?></span><span class="sched-dow"><?php echo esc_html($row['date_context']); ?></span></div>
<div class="sched-right"><span class="sched-label"><?php echo esc_html($row['schedule_label']); ?><?php if (!empty($row['schedule_time'])) : ?> <span class="sched-time-inline"><?php echo esc_html($row['schedule_time']); ?></span><?php endif; ?><?php if (!empty($row['delivery_type'])) : ?> <span class="sched-type-pill<?php echo stripos($row['delivery_type'], 'studio') !== false ? ' pill-studio' : (stripos($row['delivery_type'], 'livestream') !== false ? ' pill-live' : ''); ?>"><?php echo esc_html($row['delivery_type']); ?></span><?php endif; ?></span>
<div class="sched-detail"><?php echo esc_html($row['schedule_description']); ?></div></div></div>
<?php endforeach; ?>
</div>

              <div class="future-dates">
                <span class="future-dates-eyebrow"><?php echo esc_html($training['future_cohort_eyebrow']); ?></span>
                <h3 class="future-dates-heading"><?php echo theshala_highlight_text($training['future_cohort_heading']); ?></h3>
                <p class="future-dates-note"><?php echo $inline_rich($training['future_cohort_intro']); ?></p>
                <div class="future-run">
                  <span class="future-run-dates"><?php echo esc_html($training['future_cohort_date']); ?></span>
                  <span class="future-run-label"><?php echo esc_html($training['future_cohort_detail_label']); ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

<?php if ($open_day_dates || $training['open_day']['heading'] || $training['open_day']['body'] || !empty($training['open_day']['booking_link']['url'])) : ?>
      <!-- OPEN DAYS -->
      <div class="lower-wrap" id="open-days">
        <div class="openday-block">
          <div class="openday-text">
            <h2 class="openday-heading"><?php echo theshala_highlight_text($training['open_day']['heading']); ?></h2>
            <?php echo wp_kses_post($faculty_bio($training['open_day']['body'], 'openday-copy')); ?>

            <?php $render_training_link($training['open_day']['booking_link'], 'openday-cta'); ?>
            <?php if ($open_day_dates) : ?>
                <span class="openday-dates"><?php echo esc_html($training['open_day']['dates_label']); ?> <?php echo esc_html(implode(' · ', $open_day_dates)); ?></span>
            <?php endif; ?>
          </div>
        </div>
      </div>

<?php endif; ?>
      <!-- HOW TO APPLY -->
      <div class="lower-wrap">
        <div class="s-div">
          <h2><?php echo theshala_highlight_text($training['application_heading']); ?></h2>
        </div>
        <div class="apply-steps">
<?php foreach ($training['application_steps'] as $index => $step) : ?>
<div class="apply-step"><div class="apply-step-num"><?php echo (int) $index + 1; ?></div> <div><span class="apply-step-title"><?php echo esc_html($step['step_title']); ?></span> <div class="apply-step-text"><?php echo $inline_rich($step['step_content']); ?></div></div></div>
<?php endforeach; ?>
</div>
        <?php $render_application_link('final_label', 'apply-btn'); ?>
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
                      $course_image = get_field('course_card_image', $course_id);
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
                                  />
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
      <!-- <div class="interest-section" id="express-interest">
        <div class="interest-inner">
          <div class="interest-copy">
            <h2 class="interest-heading">
              Interested in the <em>200-hour?</em>
            </h2>
            <p class="interest-body">
              Not ready to apply yet — or want to hear about future cohorts?
              Register your interest and we'll be in touch with everything you
              need to know, including Open Day dates and when the next intake
              opens.
            </p>
            <p class="interest-reassure">
              No commitment required · No spam, ever · Priority notification of
              new intakes
            </p>
          </div>
          <div class="interest-form">
            <div class="interest-form-card">
              <div class="int-field">
                <label class="int-label" for="int-name">Your Name</label>
                <input
                  class="int-input"
                  id="int-name"
                  type="text"
                  placeholder="First and last name"
                />
              </div>
              <div class="int-field">
                <label class="int-label" for="int-email">Email Address</label>
                <input
                  class="int-input"
                  id="int-email"
                  type="email"
                  placeholder="your@email.com"
                />
              </div>
              <div class="int-field">
                <label class="int-label" for="int-background"
                  >Additional Information
                  <span style="opacity: 0.5; font-size: 9px"
                    >(optional)</span
                  ></label
                >
                <textarea
                  class="int-input int-textarea"
                  id="int-background"
                  placeholder="E.g. yoga teacher, school teacher — helps us tailor our reply"
                ></textarea>
              </div>
              <button class="int-submit" onclick="handleInterestSubmit(this)">
                Register My Interest →
              </button>
              <p class="int-note">
                We'll only use your details to contact you about this course and
                related Shala School news. Unsubscribe at any time.
              </p>
            </div>
          </div>
        </div>
      </div> -->

      <!-- TEST 200 ENQUIRE FORM -->
       <!-- EXPRESS INTEREST -->
      <div class="interest-section" id="express-interest">
          <div class="interest-inner">

              <div class="interest-copy">
                  <h2 class="interest-heading"><?php echo theshala_highlight_text($training['interest_form_copy']['heading']); ?></h2>

                  <p class="interest-body"><?php echo $inline_rich($training['interest_form_copy']['intro']); ?></p>

                  <p class="interest-reassure"><?php echo esc_html($training['interest_form_copy']['note']); ?></p>
              </div>

              <div class="interest-form">
                  <div class="interest-form-card">


                      <div id="momence-plugin-lead-form"></div> 
                      <script async type="module" id="momence-plugin-lead-form-src" host_id="9055" fields="firstName,lastName,email,phoneNumber" token="Ra7GErbXD5" country_code="gb" source_id="659" data-field-def='{"firstName":{"type":"text","label":"First name","required":true},"lastName":{"type":"text","label":"Last name","required":true},"email":{"type":"email","label":"Email","required":true},"phoneNumber":{"type":"phone-number","label":"Phone number","required":false,"hidden":false}}' src="https://momence.com/plugin/lead-form/lead-form.js" ></script>

                      <style>
                          :root {
                              --momenceColorBackground: #FBFBFB;
                              --momenceColorPrimary: 212, 0, 98;
                              --momenceColorBlack: 81, 18, 62;
                          }
                      </style>
                      <!-- <p class="int-note">
                          We'll only use your details to contact you about this course and related
                          Shala School news. Unsubscribe at any time.
                      </p> -->
                  </div>

              </div>

          </div>
      </div>

    </main>

<?php get_footer(); ?>
