<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2018-2026 Thomas Weidlich GNU GPL v3 */

namespace YOOtheme;

// No direct access to this file
defined('ABSPATH') or die();

return [
    '2.4.12' => function ($node) {
        Arr::updateKeys($node->props, [
            'value' => 'start',
        ]);
    },
];
