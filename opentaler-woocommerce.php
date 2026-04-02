<?php
/**
 * Plugin Name: OpenTaler WooCommerce
 * Description: GNU Taler payment gateway for WooCommerce.
 * Version: 0.2.0
 * Author: OpenICT
 * Author URI: https://openict.gr
 * Text Domain: opentaler-woocommerce
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * License: GPLv2 or later
 */

if (!defined('ABSPATH')) {
    exit;
}

define('OPENTALER_WC_VERSION', '0.2.0');
define('OPENTALER_WC_PLUGIN_FILE', __FILE__);
define('OPENTALER_WC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('OPENTALER_WC_PLUGIN_URL', plugin_dir_url(__FILE__));

add_action('before_woocommerce_init', function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

add_action('plugins_loaded', function () {
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', function () {
            echo '<div class="notice notice-error"><p>OpenTaler WooCommerce requires WooCommerce.</p></div>';
        });
        return;
    }

    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/helpers.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-bootstrap.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-logger.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-config-validator.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-api-client.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-order-service.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-refund-service.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-gateway.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-rest-controller.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-admin.php';
    require_once OPENTALER_WC_PLUGIN_DIR . 'includes/class-opentaler-blocks-support.php';

    OpenTaler_Bootstrap::init();
});
