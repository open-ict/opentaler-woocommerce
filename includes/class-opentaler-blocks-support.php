<?php

if (!defined('ABSPATH')) {
    exit;
}

class OpenTaler_Blocks_Support
{
    public static function init(): void
    {
        add_action('woocommerce_blocks_loaded', [self::class, 'register']);
    }

    public static function register(): void
    {
        add_action('init', function () {
            wp_register_script(
                'opentaler-blocks-integration',
                OPENTALER_WC_PLUGIN_URL . 'assets/js/blocks.js',
                ['wc-blocks-registry', 'wc-settings', 'wp-element', 'wp-html-entities'],
                OPENTALER_WC_VERSION,
                true
            );
        });

        add_filter('woocommerce_blocks_payment_method_type_registration', function ($payment_method_registry) {
            return $payment_method_registry;
        });
    }
}
