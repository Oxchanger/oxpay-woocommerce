<?php
/**
 * Plugin Name: OxPay Crypto Payment Gateway for WooCommerce
 * Plugin URI:  https://oxwallet.app
 * Description: Accept USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, ERC-20), USDC, TON, SOL, BTC & more in WooCommerce via OxPay (Non-Custodial Direct Wallet or Custodial Vault).
 * Version:     1.0.0
 * Author:      OxWallet / OxLabs
 * Author URI:  https://oxwallet.app
 * License:     MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('plugins_loaded', 'oxpay_init_wc_gateway', 11);

function oxpay_init_wc_gateway() {
    if (!class_exists('WC_Payment_Gateway')) {
        return;
    }

    class WC_Gateway_OxPay extends WC_Payment_Gateway {
        public $api_url;
        public $api_key;
        public $webhook_secret;
        public $custody_mode;

        public function __construct() {
            $this->id                 = 'oxpay_crypto';
            $this->method_title       = 'OxPay Crypto Gateway (OxWallet)';
            $this->method_description = 'Accept global crypto payments (USDT TRC20/TON/BEP20, USDC, TON, SOL, BTC) in Non-Custodial or Custodial mode.';
            $this->has_fields         = false;
            $this->supports           = array('products');

            $this->init_form_fields();
            $this->init_settings();

            $this->title          = $this->get_option('title', 'Pay with Crypto (USDT, TON, BTC, SOL)');
            $this->description    = $this->get_option('description', 'Instant crypto checkout powered by OxPay / OxWallet. Supports USDT (TRC-20, TON, BSC, Polygon, Base), USDC, TON, SOL, BTC.');
            $this->api_url        = untrailingslashit($this->get_option('api_url', 'https://oxwallet.app'));
            $this->api_key        = trim($this->get_option('api_key', ''));
            $this->webhook_secret = trim($this->get_option('webhook_secret', ''));
            $this->custody_mode   = $this->get_option('custody_mode', '');

            add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));
            add_action('woocommerce_api_wc_gateway_oxpay', array($this, 'handle_webhook'));
        }

        public function init_form_fields() {
            $webhook_url = home_url('/?wc-api=wc_gateway_oxpay');
            $this->form_fields = array(
                'enabled' => array(
                    'title'   => 'Enable/Disable',
                    'type'    => 'checkbox',
                    'label'   => 'Enable OxPay Crypto Payment Gateway',
                    'default' => 'yes',
                ),
                'title' => array(
                    'title'   => 'Checkout Title',
                    'type'    => 'text',
                    'default' => 'Pay with Crypto (USDT, TON, BTC, SOL)',
                ),
                'description' => array(
                    'title'   => 'Description',
                    'type'    => 'textarea',
                    'default' => 'Pay securely with USDT (TRC-20, TON, BEP-20, Polygon, Base), USDC, TON, SOL, or Bitcoin.',
                ),
                'api_url' => array(
                    'title'       => 'OxPay API Base URL',
                    'type'        => 'text',
                    'default'     => 'https://oxwallet.app',
                    'description' => 'Default: https://oxwallet.app',
                ),
                'api_key' => array(
                    'title'       => 'OxPay API Key (X-OxPay-Key)',
                    'type'        => 'password',
                    'description' => 'Paste your Live (oxp_live_...) or Sandbox (oxp_test_...) API key from OxWallet -> OxPay -> API & WP.',
                ),
                'webhook_secret' => array(
                    'title'       => 'Webhook Secret (HMAC-SHA256)',
                    'type'        => 'password',
                    'description' => 'Set your OxPay Webhook URL to: <code>' . esc_html($webhook_url) . '</code>',
                ),
                'custody_mode' => array(
                    'title'   => 'Custody Mode Override',
                    'type'    => 'select',
                    'default' => '',
                    'options' => array(
                        ''              => 'Use Store Default',
                        'non_custodial' => 'Non-Custodial (Direct to Merchant Wallet)',
                        'custodial'     => 'Custodial (OxPay Merchant Vault)',
                    ),
                ),
            );
        }

        public function process_payment($order_id) {
            $order = wc_get_order($order_id);
            if (!$order) {
                wc_add_notice('Order not found.', 'error');
                return array('result' => 'failure');
            }
            if (empty($this->api_key)) {
                wc_add_notice('OxPay API Key is not configured.', 'error');
                return array('result' => 'failure');
            }

            $payload = array(
                'amount'      => (string) $order->get_total(),
                'currency'    => (string) $order->get_currency(),
                'orderId'     => (string) $order->get_id(),
                'title'       => get_bloginfo('name') . ' Order #' . $order->get_order_number(),
                'custodyMode' => $this->custody_mode,
                'returnUrl'   => $this->get_return_url($order),
                'cancelUrl'   => $order->get_cancel_order_url(),
                'webhookUrl'  => home_url('/?wc-api=wc_gateway_oxpay'),
                'customer'    => array(
                    'email' => (string) $order->get_billing_email(),
                    'name'  => trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name()),
                ),
            );

            $response = wp_remote_post($this->api_url . '/v1/pay/invoices', array(
                'timeout' => 20,
                'headers' => array(
                    'Content-Type' => 'application/json',
                    'X-OxPay-Key'  => $this->api_key,
                ),
                'body' => wp_json_encode($payload),
            ));

            if (is_wp_error($response)) {
                wc_add_notice('OxPay connection error: ' . $response->get_error_message(), 'error');
                return array('result' => 'failure');
            }

            $code = wp_remote_retrieve_response_code($response);
            $body = json_decode(wp_remote_retrieve_body($response), true);

            if ($code < 200 || $code >= 300 || empty($body['invoice']['checkoutUrl'])) {
                $err = !empty($body['error']) ? $body['error'] : 'Could not create OxPay invoice.';
                wc_add_notice('OxPay error: ' . esc_html($err), 'error');
                return array('result' => 'failure');
            }

            $inv = $body['invoice'];
            $order->update_meta_data('_oxpay_invoice_code', sanitize_text_field($inv['invoiceCode']));
            $order->update_status('pending', 'Awaiting OxPay crypto payment (' . sanitize_text_field($inv['invoiceCode']) . ').');
            $order->save();

            return array(
                'result'   => 'success',
                'redirect' => esc_url_raw($inv['checkoutUrl']),
            );
        }

        public function handle_webhook() {
            $raw_body = file_get_contents('php://input');
            $ts       = isset($_SERVER['HTTP_X_OXPAY_TIMESTAMP']) ? sanitize_text_field($_SERVER['HTTP_X_OXPAY_TIMESTAMP']) : '';
            $sig      = isset($_SERVER['HTTP_X_OXPAY_SIGNATURE']) ? sanitize_text_field($_SERVER['HTTP_X_OXPAY_SIGNATURE']) : '';

            if (!empty($this->webhook_secret)) {
                $expected = hash_hmac('sha256', $ts . '.' . $raw_body, $this->webhook_secret);
                if (!hash_equals($expected, $sig)) {
                    status_header(401);
                    echo wp_json_encode(array('error' => 'Invalid HMAC signature'));
                    exit;
                }
            }

            $data = json_decode($raw_body, true);
            $event = isset($data['event']) ? $data['event'] : '';
            if ($event === 'webhook.test') {
                status_header(200);
                echo wp_json_encode(array('ok' => true, 'message' => 'OxPay WooCommerce webhook verified'));
                exit;
            }

            $inv = isset($data['invoice']) ? $data['invoice'] : array();
            $order_id = isset($inv['externalOrderId']) ? absint($inv['externalOrderId']) : 0;
            $order = $order_id ? wc_get_order($order_id) : false;
            if (!$order) {
                status_header(404);
                echo wp_json_encode(array('error' => 'Order not found'));
                exit;
            }

            $status = isset($inv['status']) ? strtoupper($inv['status']) : '';
            $tx_hash = isset($inv['txHash']) ? sanitize_text_field($inv['txHash']) : '';
            $sym = isset($inv['symbol']) ? sanitize_text_field($inv['symbol']) : '';
            $recv = isset($inv['receivedCrypto']) ? sanitize_text_field($inv['receivedCrypto']) : '';

            if ($status === 'PAID' || $status === 'OVERPAID') {
                if (!$order->is_paid()) {
                    $order->payment_complete($tx_hash);
                    $order->add_order_note("OxPay confirmed {$recv} {$sym} ({$status}). Tx: {$tx_hash}");
                }
            } elseif ($status === 'PARTIALLY_PAID') {
                $order->update_status('on-hold', "OxPay partial payment received ({$recv} {$sym}). Tx: {$tx_hash}");
            } elseif ($status === 'EXPIRED') {
                if ($order->has_status('pending')) {
                    $order->update_status('cancelled', 'OxPay crypto invoice expired.');
                }
            }

            status_header(200);
            echo wp_json_encode(array('ok' => true));
            exit;
        }
    }

    add_filter('woocommerce_payment_gateways', function ($methods) {
        $methods[] = 'WC_Gateway_OxPay';
        return $methods;
    });
}
