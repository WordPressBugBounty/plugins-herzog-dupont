<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2019-2026 Thomas Weidlich GNU GPL v3 */

namespace YOOtheme;

// No direct access to this file
defined('ABSPATH') or die();

return [
    '3.0.0-beta.1' => function ($node) {
        Arr::updateKeys($node->props, ['text_size' => 'text_style']);
    },

    '2.0.9' => function ($node) {
        if (!isset($node->props['separator_locale'])) {
            $node->props['separator_locale'] = "";
        }
    }
];
