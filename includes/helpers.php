<?php

if (!defined('ABSPATH')) {
    exit;
}

function opentaler_wc_get_gateway_instance(): ?OpenTaler_Gateway
{
    if (!function_exists('WC') || !WC()) {
        return null;
    }

    $payment_gateways = WC()->payment_gateways();
    if (!$payment_gateways || !method_exists($payment_gateways, 'payment_gateways')) {
        return null;
    }

    $gateways = $payment_gateways->payment_gateways();
    $gateway = $gateways['opentaler'] ?? null;

    return $gateway instanceof OpenTaler_Gateway ? $gateway : null;
}

function opentaler_wc_mask_secret(string $value): string
{
    $length = strlen($value);
    if ($length <= 8) {
        return str_repeat('*', $length);
    }

    return substr($value, 0, 4) . str_repeat('*', $length - 8) . substr($value, -4);
}
