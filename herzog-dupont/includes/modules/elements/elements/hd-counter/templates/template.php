<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

// A number field can hold a number, a numeric string or, once it is cleared, an empty
// value, and PHP 8 throws a TypeError for arithmetic on an empty string. The circle
// falls back to the defaults of the element instead.
$props['circle_radius'] = is_numeric($props['circle_radius']) && $props['circle_radius'] > 0 ? (float) $props['circle_radius'] : 90.0;
$props['circle_stroke_width'] = is_numeric($props['circle_stroke_width']) && $props['circle_stroke_width'] >= 0 ? (float) $props['circle_stroke_width'] : 9.0;

// The percentage keeps its decimals, so that the CSS animation and the script end at the
// same point. An empty percentage leaves the circle empty.
$props['percentage'] = is_numeric($props['percentage']) ? (float) $props['percentage'] : 0.0;

$cx = $cy = $props['circle_radius'] * 1.1;
$circleWidth = $circleHeight = $cx * 2;
$viewBox = '0 0 ' . $circleWidth . ' ' . $circleWidth;
$uniqid = "hd-counter-{$layout_prefix}{$this->uid()}";
$dashOffsetStart = 2 * M_PI * $props['circle_radius'];
$dashOffsetEnd = 2 * M_PI * $props['circle_radius'] * (1 - $props['percentage'] / 100);

// The duration accepts dynamic content and is printed into a style block, so only a
// number may get there.
$duration = (float) $props['duration'];

$el = $this->el('div', [

    'class' => [
        'hd-counter',
    ],

    'data-number' => [
        '{number}',
    ],

    'data-separator-locale' => [
        '{separator_locale}',
    ],

    // Passed as it is. An expression such as '{percentage}' is dropped when its value is 0.
    'data-percentage' => $props['percentage'],

    'data-radius' => [
        '{circle_radius}',
    ],

    'data-duration' => [
        '{duration}',
    ],

    'data-uniqid' => [
        $uniqid,
    ],

]);

$svg = $this->el('svg', [

    'class' => [
        'el-circle',
        'hd-counter-circle',
    ],

    'width' => [
        $circleWidth,
    ],

    'height' => [
        $circleHeight,
    ],

    'viewBox' => [
        $viewBox,
    ],

]);

$textEl = $this->el('span', [

    'class' => [
        'el-text',
        'uk-{text_style}',
        'uk-text-{text_color}',
    ],

]);

$prefixEl = $this->el('span', [

    'class' => [
        'el-prefix',
        'uk-{number_size} {@prefix_size: number-size}',
        'uk-{prefix_size} {@!prefix_size: number-size}',
        'uk-text-{number_color}',
    ],

]);

$numberEl = $this->el('span', [

    'class' => [
        'el-number',
        'uk-{number_size}',
        'uk-text-{number_color}',
    ],

]);

$unitEl = $this->el('span', [

    'class' => [
        'el-unit',
        'uk-{number_size} {@unit_size: number-size}',
        'uk-{unit_size} {@!unit_size: number-size}',
        'uk-text-{number_color}',
    ],

]);

// The prefix, the number and the unit are joined without whitespace between their tags.
// A line break between inline elements in the markup renders as a space, which would
// add to the spaces set here and could not be removed.
$counter = '';

// The counter can count to 0, so only an empty number field means that there is no number.
$hasNumber = (string) $props['number'] !== '';

if ((string) $props['prefix'] !== '') {
    $counter .= $prefixEl($props) . $props['prefix'] . $prefixEl->end();

    if ($hasNumber && !$props['prefix_space_remove']) {
        $counter .= ' ';
    }
}

if ($hasNumber) {
    $counter .= $numberEl($props) . $props['number'] . $numberEl->end();
}

if ($props['unit']) {
    if ($hasNumber && !$props['unit_space_remove']) {
        $counter .= ' ';
    }

    $counter .= $unitEl($props) . $props['unit'] . $unitEl->end();
}

?>
<?php echo $el($props, $attrs) ?>

    <style>
    #<?php echo $uniqid ?> .hd-counter-value {
        animation: <?php echo $uniqid ?> <?php echo $duration ?>ms;
    }

    @keyframes <?php echo $uniqid ?> {
        from {
            stroke-dashoffset: <?php echo $dashOffsetStart ?>;
        }

        to {
            stroke-dashoffset: <?php echo $dashOffsetEnd ?>;
        }
    }
    </style>

    <?php if($props['show_circle']) : ?>

        <div class="uk-inline">

            <?php echo $svg($props) ?>
                <circle class="hd-counter-meter" cx="<?php echo $cx ?>" cy="<?php echo $cy ?>" r="<?php echo (float) $props['circle_radius'] ?>" stroke-width="<?php echo (float) $props['circle_stroke_width'] ?>" fill="none" />
                <circle class="hd-counter-value" cx="<?php echo $cx ?>" cy="<?php echo $cy ?>" r="<?php echo (float) $props['circle_radius'] ?>" stroke="<?php echo $this->e($props['circle_color']) ?>" stroke-width="<?php echo (float) $props['circle_stroke_width'] ?>" fill="none" />
            </svg>

            <div class="uk-position-center uk-overlay">
                <?php echo $counter ?>
                <?php if ($props['text']) : ?><?php echo $textEl($props) ?><?php echo '<br>' ?><?php echo $props['text'] ?></span><?php endif ?>
            </div>

        </div>

    <?php else : ?>

        <div>
            <?php echo $counter ?>
            <?php if ($props['text']) : ?><?php echo $textEl($props) ?><?php echo '<br>' ?><?php echo $props['text'] ?></span><?php endif ?>
        </div>

    <?php endif; ?>

</div>
