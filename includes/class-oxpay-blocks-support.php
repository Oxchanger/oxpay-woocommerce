<?php
/**
 * WooCommerce Checkout Blocks integration for OxPay Crypto Payment Gateway.
 *
 * @package OxPay_WooCommerce
 */

if (!defined('ABSPATH')) {
    exit;
}

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

final class WC_Gateway_OxPay_Blocks_Support extends AbstractPaymentMethodType {
    /**
     * Payment method name matching WC_Gateway_OxPay::$id.
     *
     * @var string
     */
    protected $name = 'oxpay_crypto';

    /**
     * Initialize settings from WooCommerce gateway options.
     */
    public function initialize() {
        $this->settings = get_option('woocommerce_oxpay_crypto_settings', array());
    }

    /**
     * Check whether the payment method is active.
     *
     * @return bool
     */
    public function is_active() {
        return isset($this->settings['enabled']) && 'yes' === $this->settings['enabled'];
    }

    /**
     * Register and return script handles for the Checkout Block.
     *
     * @return array
     */
    public function get_payment_method_script_handles() {
        $script_url = OXPAY_WC_PLUGIN_URL . 'assets/js/oxpay-blocks.js';

        wp_register_script(
            'oxpay-wc-blocks',
            $script_url,
            array(
                'wc-blocks-registry',
                'wc-settings',
                'wp-element',
                'wp-html-entities',
                'wp-i18n',
            ),
            OXPAY_WC_VERSION,
            true
        );

        return array('oxpay-wc-blocks');
    }

    /**
     * Expose gateway settings data to the Checkout Block JavaScript.
     *
     * @return array
     */
    public function get_payment_method_data() {
        return array(
            'title'       => isset($this->settings['title']) && '' !== $this->settings['title']
                ? sanitize_text_field($this->settings['title'])
                : __('Pay with Crypto (USDT, TON, BTC, SOL)', 'oxpay-crypto-payment-gateway-for-woocommerce'),
            'description' => isset($this->settings['description']) && '' !== $this->settings['description']
                ? wp_kses_post($this->settings['description'])
                : __('Pay securely with USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL, or Bitcoin.', 'oxpay-crypto-payment-gateway-for-woocommerce'),
            'supports'    => array('products'),
        );
    }
}
