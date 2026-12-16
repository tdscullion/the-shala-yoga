<?php

get_header();

$blog_page_id = get_option('page_for_posts');

$hero_title = get_field('hero_title', $blog_page_id);
$hero_subtitle = get_field('hero_subtitle', $blog_page_id);
?>
<main id="main-content">
      <!-- PAGE HEADER -->
      <section class="hero-standard bg-pinked-linen text-on-light">
        <div class="hero-standard-inner">
          <img
            class="hero-standard-spiral spiral-rotate"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/spirals/spiral-3-cropped.png'); ?>"
            alt=""
            aria-hidden="true"
          />
          <div class="hero-standard-content">
            <h1 class="hero-standard-title">
               <?php echo theshala_highlight_text($hero_title); ?>
            </h1>

            <p class="hero-standard-sub">
               <?php echo esc_html($hero_subtitle); ?>
            </p>
          </div>
        </div>
      </section>

      <!-- FILTER BAR Needs Taggs for blogs-->
      <!-- <nav class="filter-bar" aria-label="Filter posts by topic">
        <div class="filter-bar-inner">
          <span class="filter-label">Topics</span>

          <div class="filter-chips" id="filterChips">
            <a href="#" class="active" data-topic="all">All</a>
            <a href="#" data-topic="practice">Practice</a>
            <a href="#" data-topic="philosophy">Philosophy</a>
            <a href="#" data-topic="pranayama">Pranayama &amp; Breath</a>
            <a href="#" data-topic="nidra">Yoga Nidra</a>
            <a href="#" data-topic="womens-health">Women's Health</a>
            <a href="#" data-topic="teaching">Teaching Life</a>
            <a href="#" data-topic="interviews">Interviews</a>
          </div>

          <div class="filter-active" id="filterActive">
            <span class="filter-active-label">Filtering by</span>
            <span class="filter-active-pill" id="filterActivePill"
              >Topic name</span
            >
            <button class="filter-active-clear" id="filterClear">
              Clear filter
            </button>
          </div>

          <button
            class="filter-more"
            id="filterMore"
            aria-expanded="false"
            aria-controls="topicsPanel"
          >
            <span>All topics</span><span class="filter-more-icon">+</span>
          </button>

          <div class="filter-search">
            <input
              type="text"
              placeholder="Search articles…"
              aria-label="Search articles"
            />
          </div>
        </div>
      </nav> -->

      <!-- ALL TOPICS EXPANDED PANEL -->
      <!-- <div class="topics-panel" id="topicsPanel" aria-hidden="true">
        <div class="topics-panel-inner">
          <div class="topics-panel-grid">
            <div class="topics-panel-group">
              <h4>Practice</h4>
              <a href="#" data-topic="practice">Practice — general</a>
              <a href="#" data-topic="asana">Asana &amp; alignment</a>
              <a href="#" data-topic="pranayama">Pranayama &amp; breath</a>
              <a href="#" data-topic="nidra">Yoga Nidra</a>
              <a href="#" data-topic="meditation">Meditation</a>
              <a href="#" data-topic="restorative">Restorative &amp; Yin</a>
              <a href="#" data-topic="vinyasa">Vinyasa</a>
            </div>

            <div class="topics-panel-group">
              <h4>Body &amp; Wellbeing</h4>
              <a href="#" data-topic="anatomy">Anatomy</a>
              <a href="#" data-topic="womens-health">Women's health</a>
              <a href="#" data-topic="menstrual">Menstrual cycle</a>
              <a href="#" data-topic="menopause">Menopause</a>
              <a href="#" data-topic="pregnancy">Pregnancy &amp; post-natal</a>
              <a href="#" data-topic="trauma">Trauma-informed</a>
              <a href="#" data-topic="ayurveda">Ayurveda</a>
              <a href="#" data-topic="sleep">Sleep</a>
            </div>

            <div class="topics-panel-group">
              <h4>Philosophy &amp; Tradition</h4>
              <a href="#" data-topic="philosophy">Philosophy</a>
              <a href="#" data-topic="yoga-sutras">Yoga Sutras</a>
              <a href="#" data-topic="bhagavad-gita">Bhagavad Gita</a>
              <a href="#" data-topic="tantra">Tantra</a>
              <a href="#" data-topic="ethics">Yamas &amp; Niyamas</a>
              <a href="#" data-topic="mythology">Mythology</a>
            </div>

            <div class="topics-panel-group">
              <h4>Teaching &amp; Community</h4>
              <a href="#" data-topic="teaching">Teaching life</a>
              <a href="#" data-topic="theming">Theming &amp; sequencing</a>
              <a href="#" data-topic="adjustments">Adjustments &amp; assists</a>
              <a href="#" data-topic="kids-yoga">Kids yoga</a>
              <a href="#" data-topic="chair-yoga">Chair yoga</a>
              <a href="#" data-topic="neurodivergence">Neurodivergence</a>
              <a href="#" data-topic="interviews">Interviews</a>
              <a href="#" data-topic="retreats">Retreats &amp; travel</a>
            </div>
          </div>
        </div>
      </div> -->

      <!-- FEATURED POST DYNAMIC-->
     <?php
      $blog_page_id = get_option('page_for_posts');
      $featured_post = get_field('featured_blog_post', $blog_page_id);

      if ($featured_post) :
          $featured_post_id = is_object($featured_post) ? $featured_post->ID : $featured_post;

          $featured_title = get_the_title($featured_post_id);
          $featured_link = get_permalink($featured_post_id);
          $featured_excerpt = get_the_excerpt($featured_post_id);
          $featured_date = get_the_date('M Y', $featured_post_id);
          $featured_image = get_the_post_thumbnail_url($featured_post_id, 'large');
          $featured_categories = get_the_category($featured_post_id);
          $featured_category = !empty($featured_categories) ? $featured_categories[0]->name : 'Blog';
      ?>

      <section class="featured-section">
        <div class="featured-inner">
          <span class="featured-eyebrow">Featured</span>

          <a href="<?php echo esc_url($featured_link); ?>" class="featured-card">
            <div class="featured-img">
              <span class="featured-img-tag">Featured</span>

              <?php if ($featured_image) : ?>
                <img
                  src="<?php echo esc_url($featured_image); ?>"
                  alt="<?php echo esc_attr($featured_title); ?>"
                />
              <?php endif; ?>
            </div>

            <div class="featured-text">
              <div class="featured-meta">
                <span class="featured-cat"><?php echo esc_html($featured_category); ?></span>
                <span class="dot"></span>
                <span><?php echo esc_html($featured_date); ?></span>
              </div>

              <h2 class="featured-title">
                <?php echo esc_html($featured_title); ?>
              </h2>

              <?php if ($featured_excerpt) : ?>
                <p class="featured-excerpt">
                  <?php echo esc_html($featured_excerpt); ?>
                </p>
              <?php endif; ?>

              <span class="featured-link">Read the full piece →</span>
            </div>
          </a>
        </div>
      </section>

      <?php endif; ?>

      <?php get_template_part('template-parts/blog-post-grid'); ?>

      <!-- NEWSLETTER BAND -->
      <section class="newsletter-band">
        <div class="newsletter-inner">
          <h2 class="newsletter-h2">
            Seasonal updates, course openings &amp;
            <em>reflections from the mat</em>
          </h2>
          <p class="newsletter-sub">
            Sign up to The Shala newsletter for monthly writing and special
            offers — featured pieces, new courses and a selection of news,
            delivered with care.
          </p>
           <div class="newsletter-form newsletter-form-momence">

              <div id="momence-plugin-lead-form"></div>

              <script
                  async
                  type="module"
                  id="momence-plugin-lead-form-src"
                  host_id="9055"
                  fields="fullName,email"
                  token="Ra7GErbXD5"
                  country_code="gb"
                  source_id="654"
                  data-field-def='{"fullName":{"type":"text","label":"Full name","required":true,"hidden":false,"placeholder":"Full Name"},"email":{"type":"email","label":"Email","required":true}}'
                  src="https://momence.com/plugin/lead-form/lead-form.js">
              </script>

          </div>
        </div>
      </section>

      <!-- CTA BAND -->
      <section class="cta-band">
        <div class="cta-band-inner">
          <h2 class="cta-h2">Ready to <em>train</em> with us?</h2>
          <p class="cta-sub">
            Our 200-hour and 300-hour teacher trainings, CPDs and retreats are
            built on the same wisdom and care you'll find in these pages.
          </p>
          <div class="cta-buttons">
            <a href="/200-hour" class="btn-white">Explore 200 Hour</a>
            <a href="/cpds" class="btn-ghost-w">Browse CPDs</a>
          </div>
        </div>
      </section>
    </main>

<?php get_footer(); ?>
