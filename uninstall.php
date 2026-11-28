<?php
/**
 * Clean uninstall for ReAtrium Theme Kit.
 *
 * @package ReAtrium_Theme_Kit
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'reatrium_tk_settings' );
