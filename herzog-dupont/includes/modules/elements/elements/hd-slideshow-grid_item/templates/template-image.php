<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2021-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$image = $this->el('image', [

    'src' => $src,
    'alt' => $props['image_alt'],
    'loading' => $element['image_loading'] && $i === 0 ? false : null,
    'width' => $element['image_width'],
    'height' => $element['image_height'],
    'focal_point' => $focal,
    'thumbnail' => true,

]);

return $image;
