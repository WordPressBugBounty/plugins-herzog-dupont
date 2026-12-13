<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2020-2026 Thomas Weidlich GNU GPL v3 */

namespace YOOtheme;

// No direct access to this file
defined('ABSPATH') or die();

return [
    '3.0.0' => function ($node) {
        if (!isset($node->props['show_image_labels'])) {
            $node->props['show_image_labels'] = false;
        }
    },
];
