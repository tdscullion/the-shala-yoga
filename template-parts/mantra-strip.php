<?php

$phrases = array_values(array_filter(
    $args['phrases'] ?? [],
    static function ($phrase) {
        return is_string($phrase) && preg_match('/\S/u', str_replace(['{{', '}}'], '', $phrase));
    }
));

if (!$phrases) {
    return;
}

?>
<div class="mantra-strip">
    <div class="mantra-strip-inner">
        <?php foreach ($phrases as $index => $phrase) : ?>
            <?php if ($index > 0) : ?>
                <span class="word-strip-sep" aria-hidden="true">·</span>
            <?php endif; ?>
            <div class="word-strip-item">
                <span class="ws-verb"><?php echo wp_kses_post(theshala_highlight_text($phrase)); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
