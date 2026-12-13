<?php

/* Herzog Dupont Copyright (C) 2021-2026 Thomas Weidlich GNU GPL v3 */

// If this file is not called by WordPress, die.
if ( !defined( 'WPINC' ) )
	die;

use YOOtheme\Application;

// The admin-specific functionality of the plugin.
class Herzogdupont_Modules {

    // The ID of this plugin.
    private $plugin_name;

    // The version of this plugin.
    private $version;

    // Initialize the class and set its properties.
    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    // Loaded the custom modules.
    public function load_modules() {

        // Check if YOOtheme Pro is loaded
        if (!class_exists(Application::class, false)) {
            return;
        }

        // The activation hook does not run on plugin updates, so check the YOOtheme Pro version
        // here as well. The parent theme is the one running YOOtheme Pro, also with a child theme.
        $yoothemeVersion = (string) wp_get_theme( get_template() )->get( 'Version' );

        if ( !version_compare( $yoothemeVersion, HERZOGDUPONT_MINIMUM_YOOTHEME_VERSION, '>=' ) ) {
            add_action( 'admin_notices', [ $this, 'yootheme_version_notice' ] );
            return;
        }

        // Load all modules
        $app = Application::getInstance();
        $app->load(__DIR__ . '/modules/*/bootstrap.php');

    }

    // Tell administrators that the elements are not loaded because YOOtheme Pro is too old.
    public function yootheme_version_notice(): void {

        if ( !current_user_can( 'activate_plugins' ) ) {
            return;
        }

        printf(
            '<div class="notice notice-error"><p>%s</p></div>',
            esc_html( sprintf(
                /* translators: %s: minimum YOOtheme Pro version */
                __( 'Herzog Dupont for YOOtheme Pro needs YOOtheme Pro %s or later. Its elements are not loaded until YOOtheme Pro is updated.', 'herzog-dupont' ),
                HERZOGDUPONT_MINIMUM_YOOTHEME_VERSION
            ) )
        );

    }

}
