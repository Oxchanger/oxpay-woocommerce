<?php
/**
 * Plugin Name:       OxPay Crypto Payment Gateway for WooCommerce
 * Plugin URI:        https://oxwallet.app/oxpay
 * Description:       Accept USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL, BTC & more in WooCommerce via OxPay (Non-Custodial Direct Wallet or Custodial Vault).
 * Version:           1.1.2
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            OxWallet / OxLabs
 * Author URI:        https://oxwallet.app
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       oxpay-crypto-payment-gateway-for-woocommerce
 * WC requires at least: 6.0
 * WC tested up to:   9.6
 */

if (!defined('ABSPATH')) {
    exit;
}

define('OXPAY_WC_VERSION', '1.1.2');
define('OXPAY_WC_PLUGIN_FILE', __FILE__);
define('OXPAY_WC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('OXPAY_WC_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage (HPOS)
 * and WooCommerce Cart/Checkout Blocks.
 */
add_action('before_woocommerce_init', function () {
    if (class_exists('\Automattic\WooCommerce\Utilities\FeaturesUtil')) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('cart_checkout_blocks', __FILE__, true);
    }
});

/**
 * Add direct Settings action link on the WordPress Plugins page.
 */
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    $settings_url = admin_url('admin.php?page=wc-settings&tab=checkout&section=oxpay_crypto');
    $settings_link = '<a href="' . esc_url($settings_url) . '">' . esc_html__('Settings', 'oxpay-crypto-payment-gateway-for-woocommerce') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
});

/**
 * Register WooCommerce Checkout Blocks integration when Blocks is active.
 */
add_action('woocommerce_blocks_loaded', function () {
    if (!class_exists('\Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType')) {
        return;
    }

    require_once OXPAY_WC_PLUGIN_DIR . 'includes/class-oxpay-blocks-support.php';

    add_action(
        'woocommerce_blocks_payment_method_type_registration',
        function (\Automattic\WooCommerce\Blocks\Payments\PaymentMethodRegistry $payment_method_registry) {
            $payment_method_registry->register(new WC_Gateway_OxPay_Blocks_Support());
        }
    );
});

add_action('plugins_loaded', 'oxpay_init_wc_gateway', 11);

/**
 * Initialize the OxPay WooCommerce payment gateway.
 */
function oxpay_init_wc_gateway() {
    if (!class_exists('WC_Payment_Gateway')) {
        return;
    }

    class WC_Gateway_OxPay extends WC_Payment_Gateway {
        /** @var string */
        public $api_url;

        /** @var string */
        public $api_key;

        /** @var string */
        public $webhook_secret;

        /** @var string */
        public $custody_mode;

        /** @var string */
        public $allow_fiat;

        /** @var string */
        public $fiat_fee_payer;

        /** @var bool */
        public $replay_protection;

        /** @var int */
        public $replay_window;

        public function __construct() {
            $this->id                 = 'oxpay_crypto';
            $this->method_title       = __('OxPay Crypto Gateway (OxWallet)', 'oxpay-crypto-payment-gateway-for-woocommerce');
            $this->method_description = __('Accept global crypto payments (USDT TRC-20/TON/BEP-20/Polygon/Arbitrum/Base/ERC-20, USDC, TON, SOL, BTC) in Non-Custodial or Custodial mode.', 'oxpay-crypto-payment-gateway-for-woocommerce');
            $this->has_fields         = false;
            $this->supports           = array('products');

            $this->init_form_fields();
            $this->init_settings();

            $this->title             = sanitize_text_field($this->get_option('title', 'Pay with Crypto (USDT, TON, BTC, SOL)'));
            $this->description       = wp_kses_post($this->get_option('description', 'Instant crypto checkout powered by OxPay / OxWallet. Supports USDT (TRC-20, TON, BSC, Polygon, Base), USDC, TON, SOL, BTC.'));
            $this->api_url           = untrailingslashit(esc_url_raw($this->get_option('api_url', 'https://oxwallet.app')));
            $this->api_key           = trim(sanitize_text_field($this->get_option('api_key', '')));
            $this->webhook_secret    = trim(sanitize_text_field($this->get_option('webhook_secret', '')));
            $this->custody_mode      = sanitize_key($this->get_option('custody_mode', ''));
            $this->allow_fiat        = sanitize_key($this->get_option('allow_fiat', ''));
            $this->fiat_fee_payer    = sanitize_key($this->get_option('fiat_fee_payer', ''));
            $this->replay_protection = ('yes' === $this->get_option('replay_protection', 'yes'));
            $this->replay_window     = max(60, absint($this->get_option('replay_window', 300)));

            add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));
            add_action('woocommerce_api_wc_gateway_oxpay', array($this, 'handle_webhook'));
        }

        /**
         * Define gateway admin settings fields.
         */
        public function init_form_fields() {
            $webhook_url = home_url('/?wc-api=wc_gateway_oxpay');

            $this->form_fields = array(
                'enabled' => array(
                    'title'   => __('Enable/Disable', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'    => 'checkbox',
                    'label'   => __('Enable OxPay Crypto Payment Gateway', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'default' => 'yes',
                ),
                'title' => array(
                    'title'       => __('Checkout Title', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'        => 'text',
                    'default'     => __('Pay with Crypto (USDT, TON, BTC, SOL)', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'desc_tip'    => true,
                    'description' => __('Payment method title shown to customers during checkout.', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                ),
                'description' => array(
                    'title'       => __('Description', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'        => 'textarea',
                    'default'     => __('Pay securely with USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL, or Bitcoin.', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'desc_tip'    => true,
                    'description' => __('Payment method description shown to customers during checkout.', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                ),
                'api_url' => array(
                    'title'       => __('OxPay API Base URL', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'        => 'url',
                    'default'     => 'https://oxwallet.app',
                    'description' => __('Default: https://oxwallet.app', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                ),
                'api_key' => array(
                    'title'       => __('OxPay API Key (X-OxPay-Key)', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'        => 'password',
                    'description' => __('Paste your Live (oxp_live_...) or Sandbox (oxp_test_...) API key from OxWallet -> OxPay -> API & Plugins.', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                ),
                'webhook_secret' => array(
                    'title'       => __('Webhook Secret (HMAC-SHA256)', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'        => 'password',
                    'description' => sprintf(
                        /* translators: %s: Webhook URL */
                        __('Set your OxPay Webhook URL to: %s', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                        '<code>' . esc_html($webhook_url) . '</code>'
                    ),
                ),
                'custody_mode' => array(
                    'title'   => __('Custody Mode Override', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'    => 'select',
                    'default' => '',
                    'options' => array(
                        ''              => __('Use Store Default', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                        'non_custodial' => __('Non-Custodial (Direct to Merchant Wallet)', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                        'custodial'     => __('Custodial (OxPay Merchant Vault)', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    ),
                ),
                'allow_fiat' => array(
                    'title'       => __('Allow Card / Apple Pay / Google Pay', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'        => 'select',
                    'default'     => '',
                    'description' => __('Let customers without crypto pay via Visa, Mastercard, Apple Pay, or Google Pay and automatically settle to your store in USDT.', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'options'     => array(
                        ''    => __('Use Store Default', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                        'yes' => __('Enabled (Allow Fiat Card Checkout)', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                        'no'  => __('Disabled (Crypto Only)', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    ),
                ),
                'fiat_fee_payer' => array(
                    'title'       => __('Card Checkout Fee Payer', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'        => 'select',
                    'default'     => '',
                    'description' => __('Applies when Card / Apple Pay checkout is enabled.', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'options'     => array(
                        ''         => __('Use Store Default', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                        'customer' => __('Customer Pays Card Fee', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                        'merchant' => __('Merchant Absorbs Card Fee', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    ),
                ),
                'replay_protection' => array(
                    'title'       => __('Webhook Replay Protection', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'        => 'checkbox',
                    'label'       => __('Reject webhook requests with expired timestamps', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'default'     => 'yes',
                    'description' => __('Verifies X-OxPay-Timestamp is within the configured tolerance window to prevent replay attacks.', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                ),
                'replay_window' => array(
                    'title'       => __('Replay Tolerance (Seconds)', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'type'        => 'number',
                    'default'     => '300',
                    'description' => __('Maximum allowed age in seconds for incoming webhook timestamps (minimum 60, default 300).', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                    'custom_attributes' => array(
                        'min'  => 60,
                        'step' => 10,
                    ),
                ),
            );
        }

        /**
         * Retrieve an existing invoice from the OxPay API.
         *
         * @param string $invoice_code
         * @return array|WP_Error
         */
        public function get_invoice($invoice_code) {
            $invoice_code = sanitize_text_field($invoice_code);
            if (empty($this->api_key) || empty($invoice_code)) {
                return new WP_Error('oxpay_invalid_request', 'Missing OxPay API key or invoice code.');
            }

            $response = wp_safe_remote_get(
                $this->api_url . '/v1/pay/invoices/' . rawurlencode($invoice_code),
                array(
                    'timeout' => 20,
                    'headers' => array(
                        'Accept'      => 'application/json',
                        'X-OxPay-Key' => $this->api_key,
                    ),
                )
            );

            if (is_wp_error($response)) {
                return $response;
            }

            $code = (int) wp_remote_retrieve_response_code($response);
            $body = json_decode(wp_remote_retrieve_body($response), true);
            if ($code < 200 || $code >= 300 || !is_array($body)) {
                $err = is_array($body) && !empty($body['error']) ? sanitize_text_field($body['error']) : 'Unable to fetch OxPay invoice.';
                return new WP_Error('oxpay_api_error', $err);
            }

            return $body;
        }

        /**
         * Process checkout payment and redirect customer to OxPay hosted checkout.
         *
         * @param int $order_id
         * @return array
         */
        public function process_payment($order_id) {
            $order = wc_get_order(absint($order_id));
            if (!$order) {
                wc_add_notice(__('Order not found.', 'oxpay-crypto-payment-gateway-for-woocommerce'), 'error');
                return array('result' => 'failure');
            }

            if (empty($this->api_key)) {
                wc_add_notice(__('OxPay API Key is not configured.', 'oxpay-crypto-payment-gateway-for-woocommerce'), 'error');
                return array('result' => 'failure');
            }

            $allowed_custody = array('', 'non_custodial', 'custodial');
            $custody_mode    = in_array($this->custody_mode, $allowed_custody, true) ? $this->custody_mode : '';

            $payload = array(
                'amount'      => (string) $order->get_total(),
                'currency'    => strtoupper(sanitize_text_field((string) $order->get_currency())),
                'orderId'     => (string) $order->get_id(),
                'title'       => sanitize_text_field(get_bloginfo('name') . ' Order #' . $order->get_order_number()),
                'custodyMode' => $custody_mode,
                'returnUrl'   => esc_url_raw($this->get_return_url($order)),
                'cancelUrl'   => esc_url_raw($order->get_cancel_order_url_raw()),
                'webhookUrl'  => esc_url_raw(home_url('/?wc-api=wc_gateway_oxpay')),
                'customer'    => array(
                    'email' => sanitize_email((string) $order->get_billing_email()),
                    'name'  => sanitize_text_field(trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name())),
                ),
                'metadata'    => array(
                    'platform'      => 'woocommerce',
                    'pluginVersion' => OXPAY_WC_VERSION,
                ),
            );

            if ('yes' === $this->allow_fiat) {
                $payload['allowFiat'] = true;
            } elseif ('no' === $this->allow_fiat) {
                $payload['allowFiat'] = false;
            }

            if (in_array($this->fiat_fee_payer, array('customer', 'merchant'), true)) {
                $payload['fiatFeePayer'] = $this->fiat_fee_payer;
            }

            $response = wp_safe_remote_post(
                $this->api_url . '/v1/pay/invoices',
                array(
                    'timeout' => 20,
                    'headers' => array(
                        'Content-Type' => 'application/json',
                        'X-OxPay-Key'  => $this->api_key,
                    ),
                    'body'    => wp_json_encode($payload),
                )
            );

            if (is_wp_error($response)) {
                wc_add_notice(
                    sprintf(
                        /* translators: %s: error message */
                        __('OxPay connection error: %s', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                        esc_html($response->get_error_message())
                    ),
                    'error'
                );
                return array('result' => 'failure');
            }

            $code = (int) wp_remote_retrieve_response_code($response);
            $body = json_decode(wp_remote_retrieve_body($response), true);

            if ($code < 200 || $code >= 300 || empty($body['invoice']['checkoutUrl'])) {
                $err = is_array($body) && !empty($body['error']) ? $body['error'] : __('Could not create OxPay invoice.', 'oxpay-crypto-payment-gateway-for-woocommerce');
                wc_add_notice(
                    sprintf(
                        /* translators: %s: error message */
                        __('OxPay error: %s', 'oxpay-crypto-payment-gateway-for-woocommerce'),
                        esc_html($err)
                    ),
                    'error'
                );
                return array('result' => 'failure');
            }

            $inv             = $body['invoice'];
            $invoice_code    = isset($inv['invoiceCode']) ? sanitize_text_field($inv['invoiceCode']) : '';
            $checkout_url    = esc_url_raw($inv['checkoutUrl'], array('https'));
            $checkout_scheme = strtolower((string) wp_parse_url($checkout_url, PHP_URL_SCHEME));
            if ('' === $checkout_url || 'https' !== $checkout_scheme) {
                wc_add_notice(__('OxPay returned an invalid checkout URL.', 'oxpay-crypto-payment-gateway-for-woocommerce'), 'error');
                return array('result' => 'failure');
            }

            $order->update_meta_data('_oxpay_invoice_code', $invoice_code);
            $order->update_meta_data('_oxpay_checkout_url', $checkout_url);
            $order->update_status('pending', sprintf('Awaiting OxPay crypto payment (%s).', $invoice_code));
            $order->save();

            return array(
                'result'   => 'success',
                'redirect' => $checkout_url,
            );
        }

        /**
         * Validate HMAC-SHA256 webhook signature and optional replay timestamp window.
         *
         * @param string $raw_body
         * @param string $timestamp
         * @param string $signature
         * @return true|WP_Error
         */
        protected function verify_webhook_request($raw_body, $timestamp, $signature) {
            // HIGH-07: Fail-closed if Webhook Secret is not configured!
            if (empty($this->webhook_secret)) {
                return new WP_Error(
                    'oxpay_missing_secret',
                    'OxPay Webhook Secret is not configured. Rejecting unverified webhook.'
                );
            }

            if ('' === $signature || '' === $timestamp) {
                return new WP_Error('oxpay_missing_signature', 'Missing HMAC signature or timestamp.');
            }

            if ($this->replay_protection) {
                if (!ctype_digit($timestamp)) {
                    return new WP_Error('oxpay_invalid_timestamp', 'Invalid webhook timestamp format.');
                }
                $ts_int = (int) $timestamp;
                if ($ts_int > 9999999999) {
                    $ts_int = (int) floor($ts_int / 1000);
                }
                if (abs(time() - $ts_int) > $this->replay_window) {
                    return new WP_Error('oxpay_stale_timestamp', 'Webhook timestamp outside allowed replay window.');
                }
            }

            $expected = hash_hmac('sha256', $timestamp . '.' . $raw_body, $this->webhook_secret);
            if (!hash_equals($expected, $signature)) {
                return new WP_Error('oxpay_invalid_signature', 'Invalid HMAC signature.');
            }

            return true;
        }

        /**
         * Send a JSON response and terminate execution.
         *
         * @param int   $status_code
         * @param array $payload
         */
        protected function send_json_response($status_code, array $payload) {
            wp_send_json($payload, (int) $status_code);
        }

        /**
         * Handle incoming OxPay webhook notifications.
         */
        public function handle_webhook() {
            $raw_body   = file_get_contents('php://input');
            $raw_body   = is_string($raw_body) ? $raw_body : '';
            $hdr_event  = isset($_SERVER['HTTP_X_OXPAY_EVENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_X_OXPAY_EVENT'])) : '';
            $timestamp  = isset($_SERVER['HTTP_X_OXPAY_TIMESTAMP']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_X_OXPAY_TIMESTAMP'])) : '';
            $signature  = isset($_SERVER['HTTP_X_OXPAY_SIGNATURE']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_X_OXPAY_SIGNATURE'])) : '';

            $verified = $this->verify_webhook_request($raw_body, $timestamp, $signature);
            if (is_wp_error($verified)) {
                $this->send_json_response(401, array('error' => $verified->get_error_message()));
            }

            $data = json_decode($raw_body, true);
            if (!is_array($data)) {
                $this->send_json_response(400, array('error' => 'Invalid JSON payload'));
            }

            $event = !empty($data['event']) ? sanitize_text_field($data['event']) : $hdr_event;
            if ('webhook.test' === $event) {
                $this->send_json_response(
                    200,
                    array(
                        'ok'      => true,
                        'message' => 'OxPay WooCommerce webhook verified',
                    )
                );
            }

            $inv          = isset($data['invoice']) && is_array($data['invoice']) ? $data['invoice'] : array();
            $raw_order_id = isset($inv['externalOrderId']) ? $inv['externalOrderId'] : (isset($inv['orderId']) ? $inv['orderId'] : '');
            $order_id     = absint($raw_order_id);
            $order        = $order_id ? wc_get_order($order_id) : false;

            if (!$order) {
                $this->send_json_response(404, array('error' => 'Order not found'));
            }

            if ($order->get_payment_method() !== $this->id) {
                $this->send_json_response(409, array('error' => 'Order does not use OxPay payment method'));
            }

            $status        = isset($inv['status']) ? strtoupper(sanitize_text_field($inv['status'])) : '';
            $tx_hash       = isset($inv['txHash']) ? sanitize_text_field($inv['txHash']) : '';
            $symbol        = isset($inv['symbol']) ? sanitize_text_field($inv['symbol']) : '';
            $received      = isset($inv['receivedCrypto']) ? sanitize_text_field((string) $inv['receivedCrypto']) : '';
            $invoice_code  = isset($inv['invoiceCode']) ? sanitize_text_field($inv['invoiceCode']) : '';
            $fiat_currency = isset($inv['fiatCurrency']) ? strtoupper(sanitize_text_field($inv['fiatCurrency'])) : '';
            $fiat_amount   = isset($inv['fiatAmount']) ? (float) $inv['fiatAmount'] : 0.0;

            // HIGH-07: Enforce strict invoiceCode, currency, and amount verification before completing order
            $saved_invoice_code = (string) $order->get_meta('_oxpay_invoice_code', true);
            if ('' !== $saved_invoice_code && ('' === $invoice_code || !hash_equals($saved_invoice_code, $invoice_code))) {
                $this->send_json_response(409, array('error' => 'Invoice code mismatch for this order'));
            }
            if ('PAID' === $status || 'OVERPAID' === $status) {
                if ('' !== $fiat_currency && strtoupper((string) $order->get_currency()) !== $fiat_currency) {
                    $this->send_json_response(409, array('error' => 'Invoice currency mismatch for this order'));
                }
                $expected_total = (float) $order->get_total();
                if ($expected_total > 0 && $fiat_amount > 0 && ($fiat_amount < ($expected_total * 0.985))) {
                    $this->send_json_response(409, array('error' => 'Invoice amount below order total'));
                }
            }

            if (!empty($invoice_code) && '' === $saved_invoice_code) {
                $order->update_meta_data('_oxpay_invoice_code', $invoice_code);
            }
            if (!empty($status)) {
                $order->update_meta_data('_oxpay_status', $status);
            }
            if (!empty($tx_hash)) {
                $order->update_meta_data('_oxpay_tx_hash', $tx_hash);
            }

            if ('PAID' === $status || 'OVERPAID' === $status) {
                if (!$order->is_paid()) {
                    $order->payment_complete($tx_hash);
                    $order->add_order_note(
                        sprintf('OxPay confirmed %s %s (%s). Tx: %s', $received, $symbol, $status, $tx_hash)
                    );
                }
                $order->save();
            } elseif ('PARTIALLY_PAID' === $status) {
                if (!$order->is_paid() && !$order->has_status('on-hold')) {
                    $order->update_status(
                        'on-hold',
                        sprintf('OxPay partial payment received (%s %s). Tx: %s', $received, $symbol, $tx_hash)
                    );
                }
                $order->save();
            } elseif ('EXPIRED' === $status || 'FAILED' === $status) {
                if ($order->has_status('pending')) {
                    $order->update_status(
                        'cancelled',
                        sprintf('OxPay crypto invoice %s.', strtolower($status))
                    );
                }
                $order->save();
            } else {
                $order->save();
            }

            $this->send_json_response(200, array('ok' => true));
        }
    }

    add_filter('woocommerce_payment_gateways', function ($methods) {
        $methods[] = 'WC_Gateway_OxPay';
        return $methods;
    });
}
