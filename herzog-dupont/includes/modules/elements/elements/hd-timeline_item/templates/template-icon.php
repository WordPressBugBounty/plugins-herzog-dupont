<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$icon = $this->el('span', [

    'class' => [
        'uk-text-{image_svg_color}',
    ],

    'uk-icon' => [
        'icon: {0};' => $props['icon'],
        'width: {image_width};',
        'height: {image_width};',
    ],

]);

return $icon;
