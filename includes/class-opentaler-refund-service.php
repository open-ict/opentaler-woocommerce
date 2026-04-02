<?php

if (!defined('ABSPATH')) {
    exit;
}

class OpenTaler_Refund_Service
{
    private OpenTaler_Gateway $gateway;
    private OpenTaler_API_Client $client;

    public function __construct(OpenTaler_Gateway $gateway)
    {
        $this->gateway = $gateway;
        $this->client = new OpenTaler_API_Client(
            $gateway->merchant_url,
            $gateway->instance_id,
            $gateway->api_token
        );
    }

    public function refund(WC_Order $order, float $amount, string $reason = ''): bool
    {
        $taler_order_id = $order->get_meta('_opentaler_order_id');
        if (!$taler_order_id) {
            throw new Exception('No Taler order id found for refund.');
        }

        $payload = [
            'refund' => $order->get_currency() . ':' . number_format($amount, 2, '.', ''),
            'reason' => $reason ?: 'WooCommerce admin refund',
        ];

        $response = $this->client->create_refund($taler_order_id, $payload);

        $order->add_order_note(__('GNU Taler refund requested.', 'opentaler-woocommerce'));
        $order->update_meta_data('_opentaler_last_refund_response', wp_json_encode($response));
        $order->save();

        return true;
    }
}
