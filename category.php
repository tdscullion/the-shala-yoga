<?php get_header(); ?>

<main id="main-content">
    <section class="hero-standard bg-pinked-linen text-on-light">
        <div class="hero-standard-inner">
            <img
                class="hero-standard-spiral spiral-rotate"
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/spirals/spiral-3-cropped.png'); ?>"
                alt=""
                aria-hidden="true"
            />
            <div class="hero-standard-content">
                <h1 class="hero-standard-title"><?php echo esc_html(single_cat_title('', false)); ?></h1>
            </div>
        </div>
    </section>

    <?php get_template_part('template-parts/blog-post-grid'); ?>
</main>

<?php get_footer(); ?>
