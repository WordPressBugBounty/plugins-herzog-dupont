<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$image = $this->el('image', [

    'src' => $src,
    'alt' => $props['image_alt'],
    'loading' => $element['image_loading'] ? false : null,
    'width' => $element['image_width'],
    'height' => $element['image_height'],
    'focal_point' => $focal,
    'uk-svg' => $element['image_svg_inline'],
    // Let the image cover the card height, with an invisible copy for the height
    'uk-cover' => $element['panel_style'] && $element['panel_image_no_padding'] && in_array($element['image_align'], ['left', 'right']),
    'thumbnail' => true,

    'class' => [
        'uk-text-{image_svg_color} {@image_svg_inline}' => $this->isImage($src) == 'svg',
    ],

]);

return $image;
