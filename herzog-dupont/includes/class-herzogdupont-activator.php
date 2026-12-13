<?php

/* Herzog Dupont Copyright (C) 2021-2026 Thomas Weidlich GNU GPL v3 */

// If this file is not called by WordPress, die.
if ( !defined( 'WPINC' ) )
    die;

class Herzogdupont_Activator {

    // Check whether YOOtheme Pro is installed.
    public static function activate() {

        $minimumYOOthemeVersion = HERZOGDUPONT_MINIMUM_YOOTHEME_VERSION;
        $themeData = wp_get_theme('yootheme');

        // wp_get_theme() always returns a theme object, so ask it whether the theme exists. Its
        // version is false if the theme has none.
        if( !$themeData->exists() || !version_compare( (string) $themeData->get( 'Version' ), $minimumYOOthemeVersion, '>=' ) ) {
            // Dying here is enough: WordPress marks a plugin as active only after its
            // activation hook has returned.
            wp_die( esc_html( sprintf(
                /* translators: %s: minimum YOOtheme Pro version */
                __( 'You need YOOtheme Pro %s or later to activate this plugin.', 'herzog-dupont' ),
                $minimumYOOthemeVersion
            ) ) );
        }

    }

}
