<?php
/**
 * Plugin Name:       Business AI Desk - AI Agentic Commerce
 * Plugin URI:        https://business-ai-desk.de/ai-agentic-commerce
 * Description:       Make your WooCommerce shop discoverable to AI assistants: dynamic llms.txt / llms-full.txt / agents.md / agent-card.json, Organization market signals and B2B essentials (login-to-see-price, minimum order, B2B notice).
 * Version:           1.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Requires Plugins:  woocommerce
 * Author:            Business AI Desk
 * Author URI:        https://business-ai-desk.de
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ai-agentic-commerce
 * Domain Path:       /languages
 * WC requires at least: 7.0
 * WC tested up to:   11.3
 *
 * @package AIAgenticCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AACF_VERSION', '1.1.0' );
define( 'AACF_FILE', __FILE__ );
define( 'AACF_DIR', plugin_dir_path( __FILE__ ) );

require_once AACF_DIR . 'includes/functions-free.php';
require_once AACF_DIR . 'includes/class-aacf-admin.php';

/**
 * Load the allowlisted Free modules unless the Pro plugin is installed.
 *
 * The WordPress.org package and the Pro package share the same plugin slug, so
 * a normal install replaces one with the other. This guard only protects the
 * uncommon case of the Free edition being unzipped into a separate folder
 * while Pro is active, which would otherwise register duplicate hooks.
 *
 * @return void
 */
function aacf_boot() {
	if ( defined( 'AAC_FILE' ) || class_exists( 'AAC_Plugin', false ) ) {
		add_action( 'admin_notices', 'aacf_pro_conflict_notice' );
		return;
	}

	load_plugin_textdomain( 'ai-agentic-commerce', false, dirname( plugin_basename( AACF_FILE ) ) . '/languages' );

	foreach (
		array(
			'module-b2b-core.php',
			'module-ai-discovery.php',
			'module-ai-schema.php',
			'module-robots.php',
		) as $module
	) {
		require_once AACF_DIR . 'includes/free/' . $module;
	}

	AACF_Admin::boot();
}
add_action( 'plugins_loaded', 'aacf_boot', 19 );

/**
 * Explain why the Free edition stays inactive when the Pro plugin is present.
 *
 * @return void
 */
function aacf_pro_conflict_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	echo esc_html__( 'AI Agentic Commerce (Free) is inactive because the Pro plugin is active. Deactivate the Free plugin to avoid duplicate functionality.', 'ai-agentic-commerce' );
	echo '</p></div>';
}

register_activation_hook(
	__FILE__,
	static function () {
		if ( false === get_option( 'aacf_settings', false ) ) {
			add_option( 'aacf_settings', aacf_default_settings() );
		}
	}
);

add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', AACF_FILE, true );
		}
	}
);
