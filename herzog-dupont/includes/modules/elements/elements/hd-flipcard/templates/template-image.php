<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$image = $this->el('image', [

    'src' => $src,
    'alt' => $props['image_alt'],
    'loading' => $props['image_loading'] ? false : null,
    'width' => $props['image_width'],
    'height' => $props['image_height'],
    'focal_point' => $focal,
    'uk-svg' => $props['image_svg_inline'],
    // Let the image cover the card height, with an invisible copy for the height
    'uk-cover' => $props['panel_style'] && $props['panel_image_no_padding'] && in_array($props['image_align'], ['left', 'right']),
    'thumbnail' => true,

    'class' => [
        'uk-text-{image_svg_color} {@image_svg_inline}' => $this->isImage($src) == 'svg',
    ],

]);

return $image;
