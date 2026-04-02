<?php

if (!defined('ABSPATH')) {
    exit;
}

class OpenTaler_Bootstrap
{
    public static function init(): void
    {
        add_filter('woocommerce_payment_gateways', [self::class, 'register_gateway']);
        OpenTaler_REST_Controller::init();
        OpenTaler_Admin::init();
        OpenTaler_Blocks_Support::init();
    }

    public static function register_gateway(array $gateways): array
    {
        $gateways[] = 'OpenTaler_Gateway';
        return $gateways;
    }
}
