<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package OxPay_WooCommerce
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('woocommerce_oxpay_crypto_settings');

if (is_multisite()) {
    $site_ids = get_sites(array('fields' => 'ids'));
    foreach ($site_ids as $site_id) {
        switch_to_blog((int) $site_id);
        delete_option('woocommerce_oxpay_crypto_settings');
        restore_current_blog();
    }
}
