<?php
/**
 * Plugin Name: Customer Recent Orders History for WooCommerce
 * Plugin URI: https://wordpress.org/plugins/recent-orders-widget-for-woocommerce/
 * Description: Display the customer's recent order list on the frontend in WooCommerce.
 * Version: 2.1.0
 * Author: Algoritmika Ltd
 * Author URI: https://profiles.wordpress.org/algoritmika/
 * Requires PHP: 7.4
 * Requires at least: 5.0
 * Text Domain: recent-orders-widget-for-woocommerce
 * Domain Path: /langs
 * WC tested up to: 11.4
 * Requires Plugins: woocommerce
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package Algoritmika\WC_Recent_Orders
 */

defined( 'ABSPATH' ) || exit;

if ( 'recent-orders-for-woocommerce.php' === basename( __FILE__ ) ) {
	if ( ! function_exists( 'alg_wc_recent_orders_is_pro_activated' ) ) {
		/**
		 * Check if Pro plugin version is activated.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 */
		function alg_wc_recent_orders_is_pro_activated() {
			$plugin = 'recent-orders-for-woocommerce-pro/recent-orders-for-woocommerce-pro.php';
			return (
				in_array( $plugin, (array) get_option( 'active_plugins', array() ), true ) ||
				(
					is_multisite() &&
					array_key_exists( $plugin, (array) get_site_option( 'active_sitewide_plugins', array() ) )
				)
			);
		}
	}

	if ( alg_wc_recent_orders_is_pro_activated() ) {
		defined( 'ALG_WC_RECENT_ORDERS_FILE_FREE' ) || define( 'ALG_WC_RECENT_ORDERS_FILE_FREE', __FILE__ );
		return;
	}
}

/**
 * Plugin version.
 */
defined( 'ALG_WC_RECENT_ORDERS_VERSION' ) || define( 'ALG_WC_RECENT_ORDERS_VERSION', '2.1.0' );

/**
 * Plugin file.
 */
defined( 'ALG_WC_RECENT_ORDERS_FILE' ) || define( 'ALG_WC_RECENT_ORDERS_FILE', __FILE__ );

/**
 * Include main class file.
 */
require_once plugin_dir_path( __FILE__ ) . 'includes/class-alg-wc-recent-orders.php';

if ( ! function_exists( 'alg_wc_recent_orders' ) ) {
	/**
	 * Returns the main instance of Alg_WC_Recent_Orders to prevent the need to use globals.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 */
	function alg_wc_recent_orders() {
		return Alg_WC_Recent_Orders::instance();
	}
}

/**
 * Initialize plugin.
 */
add_action( 'plugins_loaded', 'alg_wc_recent_orders' );
