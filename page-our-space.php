<?php
/*
Template Name: Our Space Page
*/

get_header();

$hero_title = get_field('hero_title');
$hero_subtitle = get_field('hero_subtitle');

$full_width_image_band = get_field('full_width_image_band');
$lounge_area_image = get_field('lounge_area_image');
$mysore_studio_image = get_field('mysore_studio_image');
$hampi_studio_image = get_field('hampi_studio_image');
$pushkar_studio_image = get_field('pushkar_studio_image');
$our_building_image = get_field('our_building_image');
$facilities_image = get_field('facilities_image');
$artwork_image = get_field('artwork_image');
$derek_ireland_image = get_field('derek_ireland_image');
?>

<main id="main-content">
      <!-- PAGE HERO -->
      <section class="hero-standard bg-pinked-linen text-on-light">
        <div class="hero-standard-inner">
          <img
            class="hero-standard-spiral"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/spirals/spiral-1-cropped.png'); ?>"
            alt=""
            aria-hidden="true"
          />
          <div class="hero-standard-content">
            <h1 class="hero-standard-title"><?php echo theshala_highlight_text($hero_title); ?></h1>

            <p class="hero-standard-sub">
              <?php echo esc_html($hero_subtitle); ?>
            </p>
          </div>
        </div>
      </section>

      <!-- ORANGE RULE (replaces jump nav) -->
      <div class="page-orange-rule"></div>

      <!-- INTRO / THE VISION -->
      <section id="intro" class="space-intro">
        <div class="space-intro-inner">
          <div class="intro-left">
            <h2 class="sr-only">Our Vision</h2>
            <h3 class="section-heading">
              A sanctuary built with <em>intention</em>
            </h3>
            <p class="intro-body">
              When we took over our space in West Norwood, it was a vast 250
              square metre cavity with virtually no natural light, no heating,
              minimal plumbing and a severely leaking roof. It took some
              imagination to picture just what an amazing space it could be. Our
              vision was to create a bespoke yoga centre dedicated to mind body
              practices. It was to be a beautifully simple, serene and warm
              space, which retained the warehouse character of the building. We
              wanted loads of natural light with views of the sky. We wanted it
              to be intimate, yet spacious, personal but uncluttered, airy, but
              cosy. It was to be a place for self-nurture, healing, and
              community. The beautiful purpose-built centre we have created has
              some of the luxuries of a big yoga centre (showers, underfloor
              heating, wooden floors), whilst retaining the charm and character
              of a small independent studio. The space is a sanctuary, peaceful,
              but vibrant and always warm and welcoming.
            </p>
            <p class="intro-pull">
              "A place for <span>self-nurture, healing,</span> and community."
            </p>
          </div>
          <div class="intro-right">
            <h3 class="businesses-heading">
              Three businesses, <em>one roof,</em> one shared purpose
            </h3>
            <p class="intro-body" style="margin-bottom: 20px">
              Three independent well-being businesses occupy the beautiful Shala
              space.
            </p>
            <ul class="businesses-list">
              <li>
                <div>
                  <strong>The Shala School of Yoga</strong>
                  <span
                    >Yoga trainings, CPDs and retreats for professional
                    development.</span
                  >
                </div>
              </li>
              <li>
                <div>
                  <strong
                    ><a
                      href="https://www.vahnilondon.com/"
                      target="_blank"
                      rel="noopener"
                      >Vahni</a
                    ></strong
                  >
                  <span>Yoga classes, events, rituals and retreats.</span>
                </div>
              </li>
              <li>
                <div>
                  <strong
                    ><a
                      href="https://www.larkpilates.co.uk/"
                      target="_blank"
                      rel="noopener"
                      >Lark Pilates</a
                    ></strong
                  >
                  <span>Pilates mat and Reformer classes.</span>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </section>

      <div class="section-divider"></div>

     <!-- FULL-WIDTH IMAGE BAND -->
      <div class="hero-image-band">
          <?php if ($full_width_image_band) : ?>
              <img
                  class="hero-image-band-img"
                  src="<?php echo esc_url($full_width_image_band['url']); ?>"
                  alt="<?php echo esc_attr($full_width_image_band['alt']); ?>"
              >
          <?php endif; ?>

          <div class="hero-image-overlay"></div>
      </div>

      <!-- LOUNGE AREA -->
      <section id="studios" class="studio-section studio-bg-linen">
        <div class="studio-inner reverse">
          <div class="studio-copy">
            <h2 class="sr-only">The Studios</h2>
            <h3>The <em>Lounge</em> Area</h3>
            <p>
              Since hanging out and drinking tea and coffee has long been a part
              of the Shala yogi culture, one of our priorities when we designed
              the space was to create a place that felt like a home-from-home
              where we could do just that. A formal reception area may have been
              more practical but we love the fact that walking in to the Shala
              feels like walking in to someone's living room.
            </p>
          </div>
          <div class="studio-image">
            <?php if ($lounge_area_image) : ?>
                <img
                    src="<?php echo esc_url($lounge_area_image['url']); ?>"
                    alt="<?php echo esc_attr($lounge_area_image['alt']); ?>"
                >
            <?php endif; ?>
        </div>
      </section>

      <!-- MYSORE STUDIO -->
      <section class="studio-section studio-bg-chalk">
        <div class="studio-inner">
          <div class="studio-copy">
            <h3>The <em>Mysore</em> Studio</h3>
            <p>
              The Mysore studio is our main studio, named after the city where
              the ashtanga system of yoga was established. The light-filled
              studio has a brickwork feature wall, exposed beams and
              Crittall-style windows. The ash wood floor is underfloor heated to
              a lovely ambient 25 degrees. Hidden away from any roads, the
              studio looks out on to a cobble-stone mews and is unusually
              peaceful. By day, we love to see the sky and the elements as we
              practice, by night we soak up the quietude, enhanced by mood
              lighting and the scent of aromatherapy oils.
            </p>
          </div>
          <div class="studio-image">
              <?php if ($mysore_studio_image) : ?>
                  <img
                      src="<?php echo esc_url($mysore_studio_image['url']); ?>"
                      alt="<?php echo esc_attr($mysore_studio_image['alt']); ?>"
                  >
              <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- HAMPI STUDIO -->
      <section class="studio-section studio-bg-linen">
        <div class="studio-inner reverse">
          <div class="studio-copy">
            <h3>The <em>Hampi</em> Studio</h3>
            <p>
              The Hampi Studio takes its name from a village in Karnataka,
              India, where director Gingi Lee first discovered ashtanga yoga.
              This is our largest studio, an airy, bright space with lofty
              ceilings. Features include the beautiful high wavy ceiling, ash
              wooden flooring, central heating and three large windows
              overlooking Norwood Road.
            </p>
          </div>
          <div class="studio-image">
              <?php if ($hampi_studio_image) : ?>
                  <img
                      src="<?php echo esc_url($hampi_studio_image['url']); ?>"
                      alt="<?php echo esc_attr($hampi_studio_image['alt']); ?>"
                  >
              <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- PUSHKAR STUDIO -->
      <section class="studio-section studio-bg-chalk">
        <div class="studio-inner">
          <div class="studio-copy">
            <h3>The <em>Pushkar</em> Studio</h3>
            <p>
              The Pushkar Studio is named after the Rajasthani town where the
              owner Gingi first came across yoga with Swami Shyam. It was here
              that he came to see that yoga was to be his true calling in life.
              Overlooking the peaceful Ebury Mews, this is our smallest and most
              intimate studio, which is often used for small group reformer
              classes.
            </p>
          </div>
          <div class="studio-image">
              <?php if ($pushkar_studio_image) : ?>
                  <img
                      src="<?php echo esc_url($pushkar_studio_image['url']); ?>"
                      alt="<?php echo esc_attr($pushkar_studio_image['alt']); ?>"
                  >
              <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- OUR BUILDING -->
      <section id="our-building" class="building-section">
        <div class="building-inner">
          <div class="building-image">
            <?php if ($our_building_image) : ?>
                <img
                    src="<?php echo esc_url($our_building_image['url']); ?>"
                    alt="<?php echo esc_attr($our_building_image['alt']); ?>"
                >
            <?php endif; ?>
        </div>
          <div class="building-copy">
            <h2 class="sr-only">Our Building</h2>
            <h3>A Victorian <em>warehouse</em> reimagined</h3>
            <p>
              Once a Victorian furniture warehouse and showroom, our building on
              Norwood Road was in desperate need of repair when we took over the
              third floor premises. We undertook a massive internal
              refurbishment and thanks to a grant from Lambeth council we were
              also able to restore the beautiful façade. It causes some
              confusion that our address is on Norwood Road but the entrance to
              our building is at 1 Chestnut Road through a 1920s building, which
              was once part of Harry Day's furniture empire. Look out for our
              pavement sign on Chestnut Road.
            </p>
          </div>
        </div>
      </section>

      <!-- FACILITIES -->
      <section id="facilities" class="facilities-section">
        <div class="facilities-inner">
          <div class="facilities-copy">
            <h2 class="sr-only">Facilities</h2>
            <h3><em>Facilities</em></h3>
            <p>
              We have a small tea-making kitchenette, a cloakroom, three toilets
              and two showers. Half the building is underfloor heated, the other
              half is central heating. It is always warm and cosy, no matter
              what the weather outside.
            </p>
          </div>
          <div class="facilities-image">
              <?php if ($facilities_image) : ?>
                  <img
                      src="<?php echo esc_url($facilities_image['url']); ?>"
                      alt="<?php echo esc_attr($facilities_image['alt']); ?>"
                  >
              <?php endif; ?>
          </div>  
        </div>
      </section>

      <!-- ARTWORK -->
      <section id="artwork" class="artwork-section">
        <div class="artwork-inner">
          <div class="artwork-images">
              <?php if ($artwork_image) : ?>
                  <img
                      src="<?php echo esc_url($artwork_image['url']); ?>"
                      alt="<?php echo esc_attr($artwork_image['alt']); ?>"
                  >
              <?php endif; ?>
          </div>
          <div class="artwork-copy">
            <h2 class="sr-only">Artwork</h2>
            <h3>Artwork at <em>the Shala</em></h3>
            <p>
              The main focal point of the reception/lounge area is
              <em>Territory</em>, a stunning three-dimensional piece by
              <a
                href="https://www.jackmilroy.com/"
                target="_blank"
                rel="noopener"
                >Jack Milroy</a
              >. Milroy, father of the co-director Ella, is an established
              contemporary artist who regularly exhibits in London.
            </p>
            <p>
              Also on display is <em>The Heavens</em>, a print by long-time
              Shala student and talented artist
              <a
                href="https://miriamescofet.com/"
                target="_blank"
                rel="noopener"
                >Miriam Escofet</a
              >. The graphics throughout the centre were designed by friend,
              student and graphic designer Lisa Kosky.
            </p>
          </div>
        </div>
      </section>

      <!-- DEREK IRELAND -->
      <section id="derek" class="derek-section">
        <div class="derek-inner">
          <div class="derek-copy">
            <h2 class="sr-only">Dedication</h2>
            <h3>Dedication to <em>Derek Ireland</em></h3>
            <p>
              The Shala is dedicated to Derek Ireland (1949–1998), Gingi's
              principal yoga teacher. Derek started out as a semi-professional
              football player, moved on to become a punk-rock promoter and then
              found his true calling as a yoga teacher. He was instrumental in
              bringing ashtanga yoga to Europe in the 80s and 90s. Derek was
              infinitely inspiring and charismatic – he would have you laughing
              until tears rolled down your face. His picture hangs in the lounge
              area and in the entrance.
            </p>
            <span class="derek-dates">Derek Ireland · 1949–1998</span>
          </div>
           <div class="derek-image">
              <?php if ($derek_ireland_image) : ?>
                  <img
                      src="<?php echo esc_url($derek_ireland_image['url']); ?>"
                      alt="<?php echo esc_attr($derek_ireland_image['alt']); ?>"
                  >
              <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- NEWSLETTER -->
      <section class="newsletter-band">
        <div class="newsletter-inner">
          <h3>Stay <em>connected</em></h3>
          <div class="nl-form">
            <input
              class="nl-input"
              type="text"
              placeholder="Your full name"
              id="nlName"
            />
            <input
              class="nl-input"
              type="email"
              placeholder="your@email.com"
              id="nlEmail"
            />
            <button class="nl-btn" onclick="handleNL(this)">Subscribe</button>
          </div>
          <p class="nl-note">No spam. Unsubscribe at any time.</p>
        </div>
      </section>
    </main>

<?php get_footer(); ?>