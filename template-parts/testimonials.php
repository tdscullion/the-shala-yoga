<?php
/**
 * Testimonials supplied by the calling template as quote, author and optional detail.
 */
$variant = $args['variant'] ?? 'course';
$clean = static function ($entry) {
    $entry = (array) $entry;
    foreach (['quote', 'author', 'detail'] as $key) {
        $entry[$key] = preg_replace('/^\s+|\s+$/u', '', (string) ($entry[$key] ?? '')) ?? '';
    }
    return $entry;
};
$format_quote = static function ($quote) {
    // Inspect only double quotes, including encoded marks, so apostrophes and inner quotes are preserved.
    preg_match_all('/["“”]|&(?:quot|ldquo|rdquo|#0*(?:34|8220|8221)|#x0*(?:22|201c|201d));/iu', $quote, $matches, PREG_OFFSET_CAPTURE);
    $marks = $matches[0];
    if ($marks && $marks[0][1] === 0) {
        [$closing, $offset] = end($marks);
        if (count($marks) > 1 && $offset + strlen($closing) === strlen($quote)) {
            $quote = substr($quote, strlen($marks[0][0]), $offset - strlen($marks[0][0]));
        } elseif (count($marks) === 1) {
            // Some saved testimonials have a leading quote with no closing mark.
            $quote = substr($quote, strlen($marks[0][0]));
        }
    }
    return '“' . $quote . '”';
};

$featured = $clean($args['featured'] ?? []);
$cards = array_filter(array_map($clean, $args['cards'] ?? []), static function ($entry) use ($args) {
    return $entry['quote'] !== '' && (empty($args['require_author']) || $entry['author'] !== '');
});
if (!empty($args['feature_first']) && $cards) {
    $featured = array_shift($cards);
}
if ($featured['quote'] === '' && !$cards && empty($args['has_media'])) {
    return;
}

$home = $variant === 'home';
$retreat = $variant === 'retreat';
$faculty = $variant === 'faculty';
$course = in_array($variant, ['course', 'philosophy'], true);
$standalone = in_array($variant, ['about-band', 'about-faculty', 'seo'], true);
$carousel = $cards && empty($args['grid_only']) && count($cards) >= ($args['carousel_min'] ?? 1);
$viewport_id = $carousel ? wp_unique_id('testimonial-viewport-') : '';
$section_id = $args['id'] ?? '';
$heading = $args['heading'] ?? '';
$heading_class = $home || $faculty || $retreat ? 'testi-section' : 'testimonials-section';
?>
<section class="shared-testimonials shared-testimonials--<?php echo esc_attr($variant); ?><?php echo $standalone ? ' shared-testimonials--standalone' : ' ' . esc_attr($heading_class); ?>"<?php if ($section_id !== '') : ?> id="<?php echo esc_attr($section_id); ?>"<?php endif; ?><?php if ($carousel) : ?> data-testimonial-carousel<?php endif; ?>>
    <?php if ($home) : ?>
        <h2 class="sr-only">Testimonials</h2>
    <?php endif; ?>
    <div class="shared-testimonials__inner">
        <?php if ($course) : ?>
            <h2 class="jump-anchor">What Our Students Say</h2>
        <?php endif; ?>
        <?php if ($heading !== '' || (!empty($args['intro_rich']) && !empty($args['intro']))) : ?>
            <?php if ($home || $faculty) : ?>
                <div class="section-header-row<?php echo $faculty ? ' reveal' : ''; ?>">
                    <div>
                        <?php if ($home) : ?>
                            <h3 class="section-heading"><?php echo wp_kses_post($heading); ?></h3>
                        <?php else : ?>
                            <h2 class="section-heading"><?php echo wp_kses_post($heading); ?></h2>
                        <?php endif; ?>
                    </div>
                </div>
            <?php elseif ($retreat) : ?>
                <h2 class="testi-feat-h2"><?php echo wp_kses_post($heading); ?></h2>
            <?php else : ?>
                <div class="s-div">
                    <?php if ($heading !== '') : ?>
                        <h2><?php echo wp_kses_post($heading); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($args['intro']) && !empty($args['intro_rich'])) : ?>
                        <?php if (preg_match('~<(?:p|ul|ol|blockquote|div|h[1-6])\b~i', $args['intro'])) : ?>
                            <div class="shared-testimonials__video-intro"><?php echo wp_kses_post($args['intro']); ?></div>
                        <?php else : ?>
                            <p class="shared-testimonials__video-intro"><?php echo wp_kses_post($args['intro']); ?></p>
                        <?php endif; ?>
                    <?php elseif (!empty($args['intro'])) : ?>
                        <p class="shared-testimonials__video-intro"><?php echo esc_html($args['intro']); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <?php if (isset($args['render_media'])) { $args['render_media'](); } ?>

        <?php if ($featured['quote'] !== '') : ?>
            <div class="testi-featured<?php echo $cards ? ' testi-featured--with-cards' : ''; ?>">
                <blockquote>
                    <p class="testi-featured-quote"><?php echo esc_html($format_quote($featured['quote'])); ?></p>
                </blockquote>
                <?php if ($featured['author'] !== '' || $featured['detail'] !== '') : ?>
                    <p class="testi-featured-name">
                        <?php echo esc_html($featured['author']); ?>
                        <?php if ($featured['detail'] !== '') : ?>
                            <span><?php echo esc_html($featured['detail']); ?></span>
                        <?php endif; ?>
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($cards) : ?>
            <?php if ($carousel) : ?>
                <div class="testi-carousel-head" data-testimonial-controls hidden>
                    <button class="testi-arrow" type="button" data-testimonial-step="-1" aria-label="Previous testimonial" aria-controls="<?php echo esc_attr($viewport_id); ?>">←</button>
                    <button class="testi-arrow" type="button" data-testimonial-step="1" aria-label="Next testimonial" aria-controls="<?php echo esc_attr($viewport_id); ?>">→</button>
                </div>
            <?php endif; ?>
            <div class="<?php echo $faculty ? 'reveal' : ''; ?>"<?php if ($carousel) : ?> data-testimonial-viewport id="<?php echo esc_attr($viewport_id); ?>"<?php endif; ?>>
                <div<?php if ($carousel) : ?> data-testimonial-track<?php else : ?> class="testi-grid"<?php endif; ?>>
                    <?php foreach ($cards as $entry) : ?>
                        <div class="testi-card">
                            <p class="testi-quote"><?php echo esc_html($format_quote($entry['quote'])); ?></p>
                            <?php if ($entry['author'] !== '' || $entry['detail'] !== '') : ?>
                                <span class="testi-name"><?php echo esc_html($entry['author']); ?><?php if ($entry['detail'] !== '') : ?><span class="testi-course"><?php echo esc_html($entry['detail']); ?></span><?php endif; ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="testi-footer-link">
            <a href="<?php echo esc_url(home_url('/testimonials/')); ?>" class="testi-see-all">Read more testimonials →</a>
        </div>
    </div>
</section>
