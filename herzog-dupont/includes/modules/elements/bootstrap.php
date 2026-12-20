<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2021-2026 Thomas Weidlich GNU GPL v3 */

namespace HerzogDupont;

// No direct access to this file
defined('ABSPATH') or die();

use YOOtheme\Builder;
use YOOtheme\Config;
use YOOtheme\Path;
use YOOtheme\Theme\Styler\StylerConfig;

include_once __DIR__ . '/src/Elements.php';
include_once __DIR__ . '/src/SettingsListener.php';
include_once __DIR__ . '/src/StyleListener.php';

return [

    'theme' => [
        'styles' => [
            'components' => [
                'hd-timeline' => Path::get('./assets/less/hd-timeline.less'),
            ],
        ],
    ],

    'config' => [

        // Name and groups in the style customizer
        StylerConfig::class => __DIR__ . '/src/styler.json',

    ],

    'events' => [

        // Add settings Panels
        'customizer.init' => [
            SettingsListener::class => 'initCustomizer',
        ],

        // Recompile LESS style on installation
        StylerConfig::class => [StyleListener::class => 'config'],

    ],

    'extend' => [

        Builder::class => function (Builder $builder, $app) {
            // Config may arrive as an object. Anything else means that nothing was saved.
            $savedElements = $app->config->get('~theme.hd.elements');
            $savedElements = is_array($savedElements) || is_object($savedElements) ? (array) $savedElements : [];

            foreach (Elements::keys() as $key) {
                // Missing keys (new elements after an upgrade) keep the customizer default: enabled.
                if (array_key_exists($key, $savedElements) && $savedElements[$key] !== true) {
                    continue;
                }

                // An element brings its item element along.
                foreach ([$key, "{$key}_item"] as $name) {
                    $file = Elements::file($name);

                    if ($file !== null) {
                        $builder->addTypePath($file);
                    }
                }
            }
        }

    ]

];
