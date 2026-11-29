<?php
/*
Template Name: Privacy Policy
*/

get_header();
?>

<main id="main-content">
    <?php while (have_posts()) : the_post(); ?>
        <section class="hero-utility bg-light-plum text-on-dark">
            <img
                class="hero-utility-spiral"
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/spirals/spiral-1-cropped.png'); ?>"
                alt=""
                aria-hidden="true"
            />
            <div class="hero-utility-inner">
                <h1 class="hero-utility-title"><?php the_title(); ?></h1>
            </div>
        </section>

        <div class="section-band bg-chalk">
            <div class="page-wrap privacy-policy-content">
                <?php the_content(); ?>
            </div>
        </div>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
