<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$icon_back = $this->el('span', [

    'class' => [
        'uk-text-{image_back_svg_color}',
    ],

    'uk-icon' => [
        'icon: {icon_back};',
        'width: {image_back_width};',
        'height: {image_back_width};',
    ],

]);

return $icon_back;
