<?php

if (!defined('ABSPATH')) {
    exit;
}

class OpenTaler_Gateway extends WC_Payment_Gateway
{
    public string $merchant_url = '';
    public string $instance_id = '';
    public string $api_token = '';
    public string $currency = '';

    public function __construct()
    {
        $this->id = 'opentaler';
        $this->method_title = __('GNU Taler', 'opentaler-woocommerce');
        $this->method_description = __('Accept privacy-preserving payments with GNU Taler.', 'opentaler-woocommerce');
        $this->has_fields = false;

        $this->supports = [
            'products',
            'refunds',
        ];

        $this->init_form_fields();
        $this->init_settings();

        $this->title = $this->get_option('title', 'GNU Taler');
        $this->description = $this->get_option('description', 'Pay privately with GNU Taler.');
        $this->enabled = $this->get_option('enabled', 'no');
        $this->merchant_url = untrailingslashit((string) $this->get_option('merchant_url', ''));
        $this->instance_id = (string) $this->get_option('instance_id', 'default');
        $this->api_token = (string) $this->get_option('api_token', '');
        $this->currency = (string) $this->get_option('currency', get_woocommerce_currency());

        add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
        add_action('woocommerce_thankyou_' . $this->id, [$this, 'thankyou_page']);
        add_action('woocommerce_api_opentaler_gateway', [$this, 'handle_callback']);
    }

    public function init_form_fields()
    {
        $this->form_fields = [
            'enabled' => [
                'title' => __('Enable/Disable', 'opentaler-woocommerce'),
                'type' => 'checkbox',
                'label' => __('Enable GNU Taler', 'opentaler-woocommerce'),
                'default' => 'no',
            ],
            'title' => [
                'title' => __('Title', 'opentaler-woocommerce'),
                'type' => 'text',
                'default' => 'GNU Taler',
            ],
            'description' => [
                'title' => __('Description', 'opentaler-woocommerce'),
                'type' => 'textarea',
                'default' => 'Pay privately with GNU Taler.',
            ],
            'merchant_url' => [
                'title' => __('Merchant Base URL', 'opentaler-woocommerce'),
                'type' => 'text',
                'description' => __('Example: https://merchant.example.com', 'opentaler-woocommerce'),
            ],
            'instance_id' => [
                'title' => __('Instance ID', 'opentaler-woocommerce'),
                'type' => 'text',
                'default' => 'default',
            ],
            'api_token' => [
                'title' => __('API Token', 'opentaler-woocommerce'),
                'type' => 'password',
            ],
            'currency' => [
                'title' => __('Currency', 'opentaler-woocommerce'),
                'type' => 'text',
                'default' => get_woocommerce_currency(),
            ],
        ];
    }

    public function is_available()
    {
        if ('yes' !== $this->enabled) {
            return false;
        }

        if (get_woocommerce_currency() !== $this->currency) {
            return false;
        }

        return empty(OpenTaler_Config_Validator::validate($this));
    }

    public function process_payment($order_id)
    {
        $order = wc_get_order($order_id);
        if (!$order) {
            wc_add_notice(__('Invalid order.', 'opentaler-woocommerce'), 'error');
            return ['result' => 'failure'];
        }

        try {
            $service = new OpenTaler_Order_Service($this);
            $service->create_taler_order($order);

            $order->update_status('on-hold', __('Awaiting GNU Taler payment.', 'opentaler-woocommerce'));
            if (function_exists('WC') && WC()->cart) {
                WC()->cart->empty_cart();
            }

            return [
                'result' => 'success',
                'redirect' => $this->get_return_url($order),
            ];
        } catch (Exception $e) {
            OpenTaler_Logger::error('Payment init failed', [
                'wc_order_id' => $order_id,
                'message' => $e->getMessage(),
            ]);
            wc_add_notice(__('Taler payment initialization failed: ', 'opentaler-woocommerce') . $e->getMessage(), 'error');
            return ['result' => 'failure'];
        }
    }

    public function process_refund($order_id, $amount = null, $reason = '')
    {
        $order = wc_get_order($order_id);
        if (!$order || $amount === null) {
            return new WP_Error('opentaler_refund_error', __('Invalid refund request.', 'opentaler-woocommerce'));
        }

        try {
            $refund_service = new OpenTaler_Refund_Service($this);
            $refund_service->refund($order, (float) $amount, (string) $reason);
            return true;
        } catch (Exception $e) {
            OpenTaler_Logger::error('Refund failed', [
                'wc_order_id' => $order_id,
                'message' => $e->getMessage(),
            ]);
            return new WP_Error('opentaler_refund_error', $e->getMessage());
        }
    }

    public function thankyou_page($order_id)
    {
        $order = wc_get_order($order_id);
        if (!$order) {
            return;
        }

        wp_enqueue_style('opentaler-css', OPENTALER_WC_PLUGIN_URL . 'assets/css/opentaler.css', [], OPENTALER_WC_VERSION);
        wp_enqueue_script('opentaler-poller', OPENTALER_WC_PLUGIN_URL . 'assets/js/thankyou-poller.js', [], OPENTALER_WC_VERSION, true);

        wp_localize_script('opentaler-poller', 'OpenTalerData', [
            'pollUrl' => rest_url('opentaler/v1/check-payment/' . $order->get_id()),
        ]);

        wc_get_template('payment-instructions.php', [
            'order' => $order,
            'pay_uri' => $order->get_meta('_opentaler_pay_uri'),
            'state' => $order->get_meta('_opentaler_payment_state'),
        ], '', OPENTALER_WC_PLUGIN_DIR . 'templates/');
    }

    public function handle_callback(): void
    {
        status_header(200);
        exit;
    }
}
