<?php
/**
 * Plugin Name:       ReAtrium Theme Kit
 * Plugin URI:        https://dialogisticindustries.com/solutions/software/reatrium/
 * Description:       Theming, dark/light modes, auto-generated palettes, custom Gutenberg blocks, intranet page templates, and Block Bindings support for ReAtrium.
 * Version:           1.0.0
 * Requires at least: 7.0
 * Requires PHP:      8.1
 * Author:            Dialogistic Industries
 * Author URI:        https://dialogisticindustries.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       reatrium-theme-kit
 *
 * @package ReAtrium_Theme_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RTK_VERSION',    '1.0.0' );
define( 'RTK_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'RTK_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once RTK_PLUGIN_DIR . 'includes/class-rtk-palette-engine.php';
require_once RTK_PLUGIN_DIR . 'includes/class-rtk-blocks.php';
require_once RTK_PLUGIN_DIR . 'includes/class-rtk-page-templates.php';

/**
 * Register the Theme Kit module with ReAtrium Core.
 */
add_action(
	'reatrium_register_modules',
	static function ( ReAtrium_Module_Registry $registry ): void {
		require_once RTK_PLUGIN_DIR . 'includes/class-rtk-module-theming.php';
		$registry->register( new RTK_Module_Theming() );
	}
);

/**
 * Warn admins if ReAtrium Core is not active.
 */
add_action(
	'admin_notices',
	static function (): void {
		if ( class_exists( 'ReAtrium_Module_Registry' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>';
		esc_html_e( 'ReAtrium Theme Kit requires the ReAtrium core plugin to be active.', 'reatrium-theme-kit' );
		echo '</p></div>';
	}
);
