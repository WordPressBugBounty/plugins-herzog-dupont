<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2021-2026 Thomas Weidlich GNU GPL v3 */

declare(strict_types=1);

namespace HerzogDupont;

// No direct access to this file
defined('ABSPATH') or die();

use YOOtheme\Config;
use YOOtheme\Path;

class SettingsListener
{
    public static function initCustomizer(Config $config): void
    {
        // Add settings panel and style customizer components
        $config->addFile('customizer', Path::get('./customizer.json'));

        // Add a checkbox for every element in this package
        $fields = [];

        foreach (Elements::keys() as $key) {
            $fields["hd.elements.{$key}"] = [
                'type' => 'checkbox',
                'default' => true,
                'text' => Elements::title($key) . ' element',
            ];
        }

        if ($fields !== []) {
            $fields[array_key_first($fields)]['label'] = 'Element Library';
            $fields[array_key_last($fields)]['description'] = 'Select the element which should be available in the element library.';
        }

        // Keep fields that customizer.json defines itself
        $index = 'customizer.panels.herzogdupont.fields';
        $config->set($index, (array) $config->get($index, []) + $fields);
    }
}
