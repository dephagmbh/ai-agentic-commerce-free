<?php
/**
 * Uninstall routine: remove everything this plugin stored.
 *
 * Runs only when the plugin is deleted through the WordPress admin, never on
 * deactivation. The free edition stores a single option and no other data.
 *
 * @package AIAgenticCommerce
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'aacf_settings' );
