<?php if (!defined('ABSPATH')) exit; ?>
<div class="order_data_column">
    <h4><?php esc_html_e('OpenTaler Status', 'opentaler-woocommerce'); ?></h4>
    <p><strong><?php esc_html_e('Taler Order ID:', 'opentaler-woocommerce'); ?></strong> <?php echo esc_html($taler_order_id ?: '—'); ?></p>
    <p><strong><?php esc_html_e('Payment State:', 'opentaler-woocommerce'); ?></strong> <?php echo esc_html($payment_state ?: '—'); ?></p>
    <p><strong><?php esc_html_e('Pay URI:', 'opentaler-woocommerce'); ?></strong><br><?php echo $taler_pay_uri ? '<code style="word-break:break-all;">' . esc_html($taler_pay_uri) . '</code>' : '—'; ?></p>
</div>
