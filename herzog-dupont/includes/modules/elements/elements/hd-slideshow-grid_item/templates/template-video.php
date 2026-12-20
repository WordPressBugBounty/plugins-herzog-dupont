<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2021-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$video = $this->el('video', [

    'src' => $src,
    'playsinline' => true,
    'loop' => true,
    'muted' => true,
    'preload' => $element['image_loading'] && $i === 0 ? null : 'none',

    'class' => [
        'uk-object-{0}' => $focal,
    ],

    'width' => $element['image_width'],
    'height' => $element['image_height'],

    'uk-video' => true,

]);

return $video;
