<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2021-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

// Slides
$slides = [];
foreach ([1, 2, 3] as $i) {
    if ($props["image_$i"] || $props["video_$i"]) {
        $slides[] = [
            'image' => $props["image_$i"],
            'image_alt' => $props["image_{$i}_alt"],
            'image_focal_point' => $props["image_{$i}_focal_point"],
            'video' => $props["video_$i"],
            'thumbnail' => $props["thumbnail_$i"],
            'thumbnail_focal_point' => $props["thumbnail_{$i}_focal_point"],
        ];
    }
}

if (!$slides) {
    return;
}

$el = $this->el('div', [

    'class' => [
        'uk-margin[-{image_margin}]-top {@!image_margin: remove}' => $element['image_align'] == 'between' || ($element['image_align'] == 'bottom' && !($element['panel_style'] && $element['panel_image_no_padding'])),
    ],

    'uk-slideshow' => $this->expr([
        'ratio: {slideshow_ratio};',
        'minHeight: {slideshow_min_height};',
        'maxHeight: {slideshow_max_height};',
        'animation: {slideshow_animation};',
        'velocity: {slideshow_velocity};',
        'autoplay: {slideshow_autoplay}; [pauseOnHover: false; {!slideshow_autoplay_pause}; ] [autoplayInterval: {slideshow_autoplay_interval}000;]',
    ], $element) ?: true,

]);

// Container
$container = $this->el('div', [

    'class' => [
        'uk-position-relative',
        'uk-visible-toggle {@slidenav} {@slidenav_hover}',
    ],

    'tabindex' => ['-1 {@slidenav} {@slidenav_hover}'],

]);

// Items
$items = $this->el('div', [

    'class' => [
        'uk-slideshow-items',
        'uk-box-shadow-{image_box_shadow} {@!panel_style}',
    ],

]);

?>

<?php echo $el($element) ?>

    <?php echo $container($element) ?>

        <?php echo $items($element) ?>
            <?php foreach ($slides as $i => $slide) : ?>
            <div><?php echo $this->render("{$__dir}/template-slide", ['props' => $slide, 'i' => $i]) ?></div>
            <?php endforeach ?>
        <?php echo $items->end() ?>

        <?php if ($element['slidenav']) : ?>
        <?php echo $this->render("{$__dir}/template-slidenav") ?>
        <?php endif ?>

        <?php if ($element['nav'] && !$element['nav_below']) : ?>
        <?php echo $this->render("{$__dir}/template-nav", compact('slides')) ?>
        <?php endif ?>

    <?php echo $container->end() ?>

    <?php if ($element['nav'] && $element['nav_below']) : ?>
    <?php echo $this->render("{$__dir}/template-nav", compact('slides')) ?>
    <?php endif ?>

<?php echo $el->end() ?>
