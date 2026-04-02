<?php if (!defined('ABSPATH')) exit; ?>
<div class="opentaler-box">
    <h2><?php esc_html_e('Pay with GNU Taler', 'opentaler-woocommerce'); ?></h2>

    <p><?php esc_html_e('Status:', 'opentaler-woocommerce'); ?> <strong><?php echo esc_html($state ?: 'unpaid'); ?></strong></p>

    <?php if (!empty($pay_uri)) : ?>
        <p>
            <a class="button alt" href="<?php echo esc_url($pay_uri); ?>">
                <?php esc_html_e('Pay now with GNU Taler', 'opentaler-woocommerce'); ?>
            </a>
        </p>

        <p><code><?php echo esc_html($pay_uri); ?></code></p>

        <p>
            <img
                src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?php echo rawurlencode($pay_uri); ?>"
                alt="GNU Taler payment QR"
                style="max-width:220px;height:auto;"
            >
        </p>
    <?php else : ?>
        <p><?php esc_html_e('Payment URI is not ready yet. Please refresh shortly.', 'opentaler-woocommerce'); ?></p>
    <?php endif; ?>

    <p id="opentaler-status-message"><?php esc_html_e('Waiting for payment confirmation…', 'opentaler-woocommerce'); ?></p>
</div>
