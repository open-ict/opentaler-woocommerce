<?php

if (!defined('ABSPATH')) {
    exit;
}

class OpenTaler_Admin
{
    public static function init(): void
    {
        add_action('admin_notices', [self::class, 'configuration_notice']);
        add_action('woocommerce_admin_order_data_after_order_details', [self::class, 'render_order_meta']);
    }

    public static function configuration_notice(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }

        $gateway = opentaler_wc_get_gateway_instance();
        if (!$gateway) {
            return;
        }

        $errors = OpenTaler_Config_Validator::validate($gateway);

        if (!empty($errors)) {
            echo '<div class="notice notice-warning"><p><strong>OpenTaler configuration issue:</strong> ';
            echo esc_html(implode(' | ', $errors));
            echo '</p></div>';
        }
    }

    public static function render_order_meta(WC_Order $order): void
    {
        if ($order->get_payment_method() !== 'opentaler') {
            return;
        }

        wc_get_template('admin-status-panel.php', [
            'taler_order_id' => $order->get_meta('_opentaler_order_id'),
            'taler_pay_uri' => $order->get_meta('_opentaler_pay_uri'),
            'payment_state' => $order->get_meta('_opentaler_payment_state'),
        ], '', OPENTALER_WC_PLUGIN_DIR . 'templates/');
    }
}
