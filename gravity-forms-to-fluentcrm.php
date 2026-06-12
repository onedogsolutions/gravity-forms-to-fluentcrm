<?php
/**
 * Plugin Name:       Gravity Forms to FluentCRM Connector
 * Plugin URI:        https://github.com/onedogsolutions/gravity-forms-to-fluentcrm
 * Description:       Sends Gravity Forms submissions to FluentCRM. Map standard and custom contact fields, apply tags and lists, and automatically create or update contacts.
 * Version:           1.0.0
 * Author:            One Dog Solutions
 * Author URI:        https://onedog.solutions/
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       gravity-forms-to-fluentcrm
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Tested up to:      7.0
 * Requires PHP:      7.4
 */

defined( 'ABSPATH' ) || exit;

define( 'GF_FLUENTCRM_CONNECTOR_VERSION', '1.0.0' );
define( 'GF_FLUENTCRM_CONNECTOR_MIN_GF_VERSION', '2.5' );
define( 'GF_FLUENTCRM_CONNECTOR_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Register the add-on with the Gravity Forms Add-On Framework once
 * Gravity Forms has finished loading.
 */
add_action( 'gform_loaded', array( 'GF_FluentCRM_Connector_Bootstrap', 'load' ), 5 );

class GF_FluentCRM_Connector_Bootstrap {

	public static function load() {
		if ( ! method_exists( 'GFForms', 'include_feed_addon_framework' ) ) {
			return;
		}

		require_once GF_FLUENTCRM_CONNECTOR_PATH . 'includes/class-gf-fluentcrm-connector.php';

		GFAddOn::register( 'GF_FluentCRM_Connector' );
	}
}

/**
 * Returns the main add-on instance.
 *
 * @return GF_FluentCRM_Connector|null
 */
function gf_fluentcrm_connector() {
	return class_exists( 'GF_FluentCRM_Connector' ) ? GF_FluentCRM_Connector::get_instance() : null;
}

/**
 * Show an admin notice when a required plugin is missing.
 */
add_action( 'admin_notices', 'gf_fluentcrm_connector_dependency_notice' );

function gf_fluentcrm_connector_dependency_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$missing = array();

	if ( ! class_exists( 'GFForms' ) ) {
		$missing[] = 'Gravity Forms';
	}

	if ( ! defined( 'FLUENTCRM' ) && ! function_exists( 'FluentCrmApi' ) ) {
		$missing[] = 'FluentCRM';
	}

	if ( empty( $missing ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		sprintf(
			/* translators: %s: comma separated list of missing plugin names. */
			esc_html__( 'Gravity Forms to FluentCRM Connector requires the following plugin(s) to be installed and active: %s.', 'gravity-forms-to-fluentcrm' ),
			esc_html( implode( ', ', $missing ) )
		)
	);
}
