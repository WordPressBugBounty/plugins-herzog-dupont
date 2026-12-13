<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2021-2026 Thomas Weidlich GNU GPL v3 */

declare(strict_types=1);

namespace HerzogDupont;

// No direct access to this file
defined('ABSPATH') or die();

class Elements
{
    /**
     * Keys of the elements in this package, without the item elements that belong to them.
     *
     * @return list<string>
     */
    public static function keys(): array
    {
        $keys = array_map('basename', glob(dirname(__DIR__) . '/elements/*', GLOB_ONLYDIR) ?: []);

        return array_values(array_filter(
            $keys,
            fn(string $key): bool => !str_ends_with($key, '_item') && self::file($key) !== null
        ));
    }

    /**
     * Legacy elements ship element.json plus a companion element.php (transforms and updates
     * only) that YOOtheme merges automatically. Migrated elements ship a full element.php and
     * no element.json, so the JSON file decides which form is registered.
     */
    public static function file(string $key): ?string
    {
        foreach (['element.json', 'element.php'] as $name) {
            $file = dirname(__DIR__) . "/elements/{$key}/{$name}";

            if (is_file($file)) {
                return $file;
            }
        }

        return null;
    }

    /**
     * Title from the element definition, without the prefix of the element library.
     */
    public static function title(string $key): string
    {
        $file = self::file($key);

        if ($file === null) {
            return $key;
        }

        $type = str_ends_with($file, '.json')
            ? json_decode((string) file_get_contents($file), true)
            : include $file;
        $title = is_array($type) && is_string($type['title'] ?? null) ? $type['title'] : $key;

        return str_starts_with($title, 'HD ') ? substr($title, 3) : $title;
    }
}
