<?php
/**
 * Plugin Name:       WooCommerce Customer Journey Tracker
 * Plugin URI:        https://github.com/amirrezashf/WooCommerce-Customer-Journey-Tracker
 * Description:       Tracks the pages customers visit before checkout and displays each journey on the corresponding WooCommerce order screen.
 * Version:           2.1.2
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Amirreza Shayesteh Far
 * Author URI:        https://amirrezaa.ir/
 * Text Domain:       customer-journey
 * Domain Path:       /languages/
 * License:           GPL-3.0
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 *
 * This plugin is based on the GPL-licensed Customer Journey Map for WooCommerce
 * project originally developed by Mini Plugins and its contributors.
 *
 * @package WooCommerceCustomerJourneyTracker
 */

defined( 'ABSPATH' ) || exit; // Exit if accessed directly.

// Plugin Root File.
const CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_PLUGIN_FILE = __FILE__;

// Plugin Folder Path.
const CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_PLUGIN_PATH = __DIR__;

/**
 * Plugin version.
 *
 * @var string
 */
const CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_VERSION = '2.1.2';

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage.
 */
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
				'custom_order_tables',
				__FILE__,
				true
			);
		}
	}
);

/**
 * Require files.
 */
require_once __DIR__ . '/vendor/autoload.php';

/**
 * Return the main instance of Plugin Class.
 *
 * @since  1.0.0
 *
 * @return Plugin.
 */
function customer_journey_for_woocommerce() {

	$instance = \CustomerJourneyForWooCommerce\Plugin::get_instance();
	$instance->init();

	return $instance;
}
customer_journey_for_woocommerce();

register_activation_hook( CUSTOMER_JOURNEY_FOR_WOOCOMMERCE_PLUGIN_FILE, 'cjforwoo_create_tables' );

/**
 * Create tables on plugin installation.
 *
 * @return void.
 */
function cjforwoo_create_tables() {
	global $wpdb;

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset_collate = '';

	if ( ! empty( $wpdb->charset ) ) {
		$charset_collate .= "DEFAULT CHARACTER SET {$wpdb->charset}";
	}
	if ( ! empty( $wpdb->collate ) ) {
		$charset_collate .= " COLLATE {$wpdb->collate}";
	}

	$sql = "CREATE TABLE `{$wpdb->base_prefix}cjforwoo` (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        order_id bigint(20) NOT NULL,
        post_id bigint(20) NOT NULL,
        url varchar(2083) NOT NULL,
        parameters varchar(2000) NOT NULL,
        external tinyint(1) DEFAULT 0,
        title varchar(256) NOT NULL,
        duration int NOT NULL,
        step tinyint NOT NULL,
        date datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY order_id (order_id)
    ) {$charset_collate};";

	dbDelta( $sql );
}
