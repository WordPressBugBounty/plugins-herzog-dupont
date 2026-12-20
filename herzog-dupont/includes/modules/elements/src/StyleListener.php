<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2021-2026 Thomas Weidlich GNU GPL v3 */

declare(strict_types=1);

namespace HerzogDupont;

// No direct access to this file
defined('ABSPATH') or die();

use YOOtheme\Config;
use YOOtheme\File;
use YOOtheme\Path;
use YOOtheme\Theme\Styler\StylerConfig;

class StyleListener
{
    /**
     * Recompiles the style if it is older than our LESS files, as it is after every installation and update.
     */
    public static function config(Config $config, StylerConfig $stylerConfig): StylerConfig
    {
        $style = File::get("~theme/css/theme.{$config->get('theme.id')}.css");

        // YOOtheme Pro recompiles a missing style itself
        if ($style === null) {
            return $stylerConfig;
        }

        foreach (File::glob(Path::get('../assets/less/*.less')) as $file) {
            if (File::getMTime($file) >= File::getMTime($style)) {
                $stylerConfig['update'] = true;
            }
        }

        return $stylerConfig;
    }
}
