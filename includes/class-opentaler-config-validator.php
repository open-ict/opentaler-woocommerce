<?php

if (!defined('ABSPATH')) {
    exit;
}

class OpenTaler_Config_Validator
{
    public static function validate(OpenTaler_Gateway $gateway): array
    {
        $errors = [];

        if (empty($gateway->merchant_url) || !filter_var($gateway->merchant_url, FILTER_VALIDATE_URL)) {
            $errors[] = __('Invalid Merchant Base URL', 'opentaler-woocommerce');
        }

        if (empty($gateway->instance_id)) {
            $errors[] = __('Missing Instance ID', 'opentaler-woocommerce');
        }

        if (empty($gateway->api_token)) {
            $errors[] = __('Missing API token', 'opentaler-woocommerce');
        }

        if (empty($gateway->currency)) {
            $errors[] = __('Missing currency', 'opentaler-woocommerce');
        }

        return $errors;
    }
}
