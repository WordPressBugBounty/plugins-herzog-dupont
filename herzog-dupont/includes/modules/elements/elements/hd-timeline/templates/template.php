<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

// Resets
if ($props['panel_link']) {
    $props['title_link'] = '';
    $props['image_link'] = '';
}

$el = $this->el('div');

// Timeline
$timeline = $this->el('div', [

    'class' => [
        'hd-timeline-container',
        'hd-timeline-align-{align_default}',
        'hd-timeline-align-{align_small}@s',
        'hd-timeline-align-{align_medium}@m',
        'hd-timeline-align-{align_large}@l',
        'hd-timeline-align-{align_xlarge}@xl',
        'hd-timeline-masonry {@masonry}',
        'hd-timeline-text-align-line {@text_align_line}',
        // Margin of the first item. Only here it collapses with the margin of the element.
        'uk-margin[-{item_margin}]-top',
    ],

]);

// Line
$line = $this->el('div', [

    'class' => [
        'hd-timeline-line',
    ],

    'style' => [
        'background-color: {line_color};',
    ],

]);

// Scroll position. UIkit's parallax moves the bar down the line, so that it ends at the middle of the screen. It starts
// when the top of the line reaches the middle and ends when the bottom does, or at the end of the page.
$progress = $this->el('div', [

    'class' => [
        'hd-timeline-progress',
    ],

]);

$progress_bar = $this->el('div', [

    'class' => [
        'hd-timeline-progress-bar',
    ],

    'style' => [
        'background-color: {line_progress_color};',
    ],

    'uk-parallax' => 'y: -100%,0; easing: 0; start: 50vh; end: 50vh',

]);

// Item
$item = $this->el('div', [

    'class' => [
        'hd-timeline-item',
    ],

]);

// Masonry. Each item spans two rows and starts one row after the item before it, or two rows if both are on the
// same side of the line. An item with its own side can be on the same side as the one before it in one alternate
// alignment and not in the other, so the start row is set for both and the style picks the one of the alignment.
$rows = [];

if ($props['masonry']) {
    foreach (['left-alternate' => ['left', 'right'], 'right-alternate' => ['right', 'left']] as $align => $sides) {
        $row = 0;
        $previous = '';
        $position = 0;

        foreach ($children as $i => $child) {
            $side = $child->props['align'] ?? '';
            $side = in_array($side, ['left', 'right'], true) ? $side : $sides[$position % 2];
            $position++;
            $row += $side === $previous ? 2 : 1;
            $previous = $side;
            $rows[$i][] = "--hd-timeline-item-row-{$align}: {$row};";
        }
    }
}

?>

<?php echo $el($props, $attrs) ?>

    <?php echo $timeline($props) ?>

        <?php echo $line($props, $props['line_progress'] ? $progress($props, $progress_bar($props, '')) : '') ?>

        <?php foreach ($children as $i => $child) : ?>
        <?php echo $item($props, ['class' => ['uk-margin[-{item_margin}]-top' => $i > 0], 'style' => $rows[$i] ?? []], $builder->render($child, ['element' => $props])) ?>
        <?php endforeach ?>

    <?php echo $timeline->end() ?>

<?php echo $el->end() ?>
