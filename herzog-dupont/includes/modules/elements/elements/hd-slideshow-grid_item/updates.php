<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2021-2026 Thomas Weidlich GNU GPL v3 */

namespace YOOtheme;

// No direct access to this file
defined('ABSPATH') or die();

return [
    '4.5.0-beta.0.1' => function ($node) {
        foreach ([1, 2, 3] as $i) {
            if (($node->props["image_$i"] ?? '') && ($node->props["video_$i"] ?? '')) {
                unset($node->props["video_$i"]);
            }
        }
    },
];
