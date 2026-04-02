<?php

if (!defined('ABSPATH')) {
    exit;
}

class OpenTaler_REST_Controller
{
    public static function init(): void
    {
        add_action('rest_api_init', function () {
            register_rest_route('opentaler/v1', '/check-payment/(?P<order_id>\d+)', [
                'methods' => 'GET',
                'callback' => [self::class, 'check_payment'],
                'permission_callback' => '__return_true',
            ]);

            register_rest_route('opentaler/v1', '/health', [
                'methods' => 'GET',
                'callback' => [self::class, 'health'],
                'permission_callback' => function () {
                    return current_user_can('manage_woocommerce');
                },
            ]);
        });
    }

    public static function check_payment(WP_REST_Request $request)
    {
        $order_id = absint($request['order_id']);
        $order = wc_get_order($order_id);

        if (!$order) {
            return new WP_REST_Response(['success' => false, 'message' => 'Order not found'], 404);
        }

        $gateway = opentaler_wc_get_gateway_instance();
        if (!$gateway) {
            return new WP_REST_Response(['success' => false, 'message' => 'Gateway unavailable'], 500);
        }

        try {
            $service = new OpenTaler_Order_Service($gateway);
            $status = $service->sync_payment_status($order);

            return new WP_REST_Response([
                'success' => true,
                'wc_status' => $order->get_status(),
                'is_paid' => $order->is_paid(),
                'order_status' => $status['order_status'] ?? null,
            ]);
        } catch (Exception $e) {
            return new WP_REST_Response([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public static function health()
    {
        $gateway = opentaler_wc_get_gateway_instance();
        if (!$gateway) {
            return new WP_REST_Response(['success' => false, 'message' => 'Gateway unavailable'], 500);
        }

        try {
            $client = new OpenTaler_API_Client($gateway->merchant_url, $gateway->instance_id, $gateway->api_token);
            $config = $client->health_check();

            return new WP_REST_Response([
                'success' => true,
                'config' => $config,
            ]);
        } catch (Exception $e) {
            return new WP_REST_Response([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
