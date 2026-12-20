<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$image_back = $this->el('image', [

    'src' => $src,
    'alt' => $props['image_back_alt'],
    'loading' => $props['image_back_loading'] ? false : null,
    'width' => $props['image_back_width'],
    'height' => $props['image_back_height'],
    'focal_point' => $focal,
    // YOOtheme Pro animates the strokes of `image` only, on scroll. The back animates with each flip instead, see hd-flipcard.css
    'uk-svg' => $props['image_back_svg_inline'] && $props['image_back_svg_animate'] ? 'stroke-animation: true' : $props['image_back_svg_inline'],
    // Let the image cover the card height, with an invisible copy for the height
    'uk-cover' => $props['panel_back_style'] && $props['panel_back_image_no_padding'] && in_array($props['image_back_align'], ['left', 'right']),
    'thumbnail' => true,

    'class' => [
        'uk-text-{image_back_svg_color} {@image_back_svg_inline}' => $this->isImage($src) == 'svg',
        'uk-animation-stroke {@image_back_svg_inline} {@image_back_svg_animate}' => $this->isImage($src) == 'svg',
    ],

]);

return $image_back;
