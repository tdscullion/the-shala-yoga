<?php
$value = (string) ($args['date'] ?? '');
$date = false;
foreach (['Ymd', 'j M Y', 'j F Y'] as $format) {
    $parsed = DateTimeImmutable::createFromFormat('!' . $format, trim($value), wp_timezone());
    if ($parsed && $parsed->format($format) === trim($value)) {
        $date = $parsed;
        break;
    }
}
?>
<?php if ($date) : ?>
    <time class="programme-date" datetime="<?php echo esc_attr($date->format('Y-m-d')); ?>">
        <span class="programme-date-month"><?php echo esc_html($date->format('M')); ?></span>
        <span><?php echo esc_html($date->format('l j')); ?></span>
        <span><?php echo esc_html($date->format('Y')); ?></span>
    </time>
<?php else : ?>
    <?php echo esc_html($value); ?>
<?php endif; ?>
