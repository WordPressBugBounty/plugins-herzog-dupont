<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2018-2026 Thomas Weidlich GNU GPL v3 */

namespace YOOtheme;

// No direct access to this file
defined('ABSPATH') or die();

return [
    '2.4.15' => function ($node) {
        if (Arr::get($node->props, 'btn_size') === 'uk-button-small') {
            $node->props['btn_size'] = 'small';
        }

        if (Arr::get($node->props, 'btn_size') === 'uk-button-large') {
            $node->props['btn_size'] = 'large';
        }

        if (Arr::get($node->props, 'btn_style') === 'uk-button-default') {
            $node->props['btn_style'] = 'default';
        }

        if (Arr::get($node->props, 'btn_style') === 'uk-button-primary') {
            $node->props['btn_style'] = 'primary';
        }

        if (Arr::get($node->props, 'btn_style') === 'uk-button-secondary') {
            $node->props['btn_style'] = 'secondary';
        }

        if (Arr::get($node->props, 'btn_style') === 'uk-button-danger') {
            $node->props['btn_style'] = 'danger';
        }

        if (Arr::get($node->props, 'btn_style') === 'uk-button-text') {
            $node->props['btn_style'] = 'text';
        }

        if (Arr::get($node->props, 'btn_style') === 'uk-button-link') {
            $node->props['btn_style'] = 'link';
        }
    },
];
