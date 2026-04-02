<?php

if (!defined('ABSPATH')) {
    exit;
}

class OpenTaler_Order_Service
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

    public function create_taler_order(WC_Order $order): array
    {
        $taler_order_id = 'wc-' . $order->get_id() . '-' . wp_generate_password(10, false, false);
        $amount = number_format((float) $order->get_total(), 2, '.', '');
        $currency = $order->get_currency();

        $products = [];
        foreach ($order->get_items() as $item) {
            $products[] = [
                'description' => $item->get_name(),
                'quantity' => (int) $item->get_quantity(),
                'price' => $currency . ':' . number_format((float) $order->get_line_total($item, false, false), 2, '.', ''),
            ];
        }

        $payload = [
            'order' => [
                'order_id' => $taler_order_id,
                'summary' => sprintf(__('WooCommerce order #%s', 'opentaler-woocommerce'), $order->get_order_number()),
                'amount' => $currency . ':' . $amount,
                'fulfillment_url' => $this->gateway->get_return_url($order),
                'merchant_base_url' => home_url('/'),
                'products' => $products,
            ],
            'create_token' => true,
        ];

        OpenTaler_Logger::info('Creating Taler order', [
            'wc_order_id' => $order->get_id(),
            'taler_order_id' => $taler_order_id,
        ]);

        $created = $this->client->create_order($payload);
        $status = $this->client->get_private_order($taler_order_id);

        $result = [
            'taler_order_id' => $taler_order_id,
            'order_status_url' => $created['order_status_url'] ?? '',
            'taler_pay_uri' => $status['taler_pay_uri'] ?? '',
            'order_status' => $status['order_status'] ?? 'unpaid',
        ];

        $order->update_meta_data('_opentaler_order_id', $result['taler_order_id']);
        $order->update_meta_data('_opentaler_order_status_url', $result['order_status_url']);
        $order->update_meta_data('_opentaler_pay_uri', $result['taler_pay_uri']);
        $order->update_meta_data('_opentaler_payment_state', $result['order_status']);
        $order->save();

        return $result;
    }

    public function sync_payment_status(WC_Order $order): array
    {
        $taler_order_id = $order->get_meta('_opentaler_order_id');
        if (!$taler_order_id) {
            throw new Exception('No Taler order id found');
        }

        $status = $this->client->get_private_order($taler_order_id);
        $payment_state = $status['order_status'] ?? 'unknown';

        $order->update_meta_data('_opentaler_payment_state', $payment_state);

        if (!empty($status['taler_pay_uri'])) {
            $order->update_meta_data('_opentaler_pay_uri', $status['taler_pay_uri']);
        }

        $order->save();

        if ($payment_state === 'paid' && !$order->is_paid()) {
            $order->payment_complete($taler_order_id);
            $order->add_order_note(__('GNU Taler payment confirmed.', 'opentaler-woocommerce'));
            OpenTaler_Logger::info('Taler payment completed', [
                'wc_order_id' => $order->get_id(),
                'taler_order_id' => $taler_order_id,
            ]);
        } elseif (in_array($payment_state, ['unpaid', 'claimed'], true) && !$order->has_status(['on-hold', 'pending'])) {
            $order->update_status('on-hold', __('Awaiting GNU Taler payment.', 'opentaler-woocommerce'));
        }

        return $status;
    }
}
