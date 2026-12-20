<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

// Former default of the setting, saved in existing timelines. Leave the colors to the style.
if ($element['timeline_icon_background'] === 'rgba(255, 255, 255, 1)') {
    $element['timeline_icon_background'] = '';
}

// Scroll position. A ring over the border of the marker, which UIkit's parallax fades in while the middle of the screen
// passes from the top to the middle of the marker. Every marker of every kind has a border, so all can show it.
$progress = '';

if ($element['line_progress']) {

    $progress_ring = $this->el('span', [

        'class' => [
            'hd-timeline-icon-progress',
        ],

        'style' => [
            'border-color: {line_progress_color};',
        ],

        'uk-parallax' => 'opacity: 0,1; easing: 0; start: 50vh; end: 50vh + 50%',

    ]);

    $progress = $progress_ring($element, '');
}

// Meta text on the line, like a date. It takes the place of icon and image, items without meta keep theirs.
if ($element['meta_align'] === 'timeline' && $props['meta'] != '') {

    $timeline_text = $this->el($element['meta_element'], [

        'class' => [
            'el-timeline-icon hd-timeline-icon-text',
            'el-meta',
            'uk-{meta_style}',
            'uk-text-{meta_color}',
            'uk-margin-remove',
        ],

        'style' => [
            // hd-timeline.less recognizes a circle with its own color by this declaration
            'background-color: {timeline_icon_background};',
            'color: inherit; {@timeline_icon_background}',
            'border-color: {timeline_icon_border};',
        ],

    ]);

    echo $timeline_text($element, $progress . $props['meta']);
    return;
}

// Timeline image
$timeline_image = null;
$timeline_image_cover = false;

if ($props['timeline_image']) {

    // Images fill the circle. Only vector images keep the space around them, as they are mostly icons and logos.
    $timeline_image_cover = $this->isImage($props['timeline_image']) != 'svg';

    // Same circle as an icon: 20px is UIkit's icon size, 12px is the padding of the circle on both sides
    $size = ($element['timeline_icon_width'] ?: 20) + ($timeline_image_cover ? 12 : 0);

    $timeline_image = $this->el('image', [

        'src' => $props['timeline_image'],
        'alt' => $props['timeline_image_alt'],
        'width' => $size,
        'height' => $size,
        'focal_point' => $props['timeline_image_focal_point'],
        'thumbnail' => true,

        'class' => [
            $timeline_image_cover ? 'uk-border-circle' : 'uk-object-contain',
        ],

    ]);

}

// Timeline icon
$timeline_icon = $this->el('span', [

    'class' => [
        'el-timeline-icon',
        'uk-text-{timeline_icon_color}',
        'hd-timeline-icon-default' => !$timeline_image && !$props['timeline_icon'],
        'hd-timeline-icon-cover' => $timeline_image_cover,
    ],

    'uk-icon' => !$timeline_image && $props['timeline_icon'] ? [
        'icon: {0};' => $props['timeline_icon'],
        'width: {timeline_icon_width};',
        'height: {timeline_icon_width};',
    ] : false,

    'style' => [
        // hd-timeline.less recognizes a circle with its own color by this declaration
        'background-color: {timeline_icon_background};',
        // The icon color of the style is made for the background of the style
        'color: inherit; {@timeline_icon_background}',
        'border-color: {timeline_icon_border};',
    ],

]);

// UIkit appends the icon, so the ring stays
echo $timeline_icon($element, $progress . ($timeline_image ? $timeline_image($element) : ''));
