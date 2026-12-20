<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2018-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

// The colours are printed into a style attribute. Only characters that a CSS colour needs
// are kept, so a value cannot end the declaration.
foreach (['progress_value_color', 'progress_background_color'] as $key) {
    $props[$key] = preg_replace('/[^#\w\s(),.%\/+-]/', '', (string) $props[$key]);
}

$el = $this->el('div', [

    'class' => [
        'hd-progress',
    ],

]);

$progress = $this->el('progress', [

    'class' => [
        'uk-progress',
        'hd-progress-value-color {@progress_value_color}',
    ],

    'style' => [
        'background-color: {progress_background_color};',
        // The value is a pseudo-element, so it gets its colour from the stylesheet
        '--hd-progress-value-color: {progress_value_color};',
    ],

    // Start and stop value are passed as they are. An expression such as '{start}' is
    // dropped when its value is 0, which is a valid value for both.
    'value' => $props['start'],

    'max' => [
        '{max}',
    ],

    'data-stop' => $props['stop'],

    'data-step' => [
        '{animation_step}',
    ],

    'data-speed' => [
        '{animation_speed}',
    ]

]);

?>

<?php echo $el($props, $attrs) ?>

    <?php if ($props['content']) : ?>
    <div><?php echo $props['content'] ?></div>
    <?php endif ?>

    <?php echo $progress($props) ?>
        <?php echo (float) $props['stop'] ?>/<?php echo (float) $props['max'] ?>
    <?php echo $progress->end() ?>

</div>
