=== OxWallet Crypto Checkout for WooCommerce ===
Contributors: oxwalletapp
Tags: woocommerce, crypto payments, usdt, bitcoin, ton
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.3
License: MIT
License URI: https://opensource.org/licenses/MIT
WC requires at least: 6.0
WC tested up to: 9.6

Accept USDT, USDC, TON, SOL & BTC in WooCommerce with 0.5% flat fee, zero KYC, and Non-Custodial Direct Wallet or Custodial Vault settlement.

== Description ==

**OxWallet Crypto Checkout** (by [OxWallet](https://oxwallet.app/oxpay)) lets any WooCommerce store accept global cryptocurrency payments in under 60 seconds — with **zero KYC friction**, **0.5% flat fee**, **WooCommerce HPOS & Checkout Blocks support**, and **your choice of settlement mode**:

* **Non-Custodial Direct Wallet Mode:** Customer payments settle directly into your own self-custodied wallet address.
* **Custodial Merchant Vault Mode:** Unified multi-chain reconciliation with instant ledger accounting and automated withdrawals.

= Supported Cryptocurrencies & Networks =

* **USDT:** TRON (TRC-20), TON, BNB Smart Chain (BEP-20), Polygon, Arbitrum, Base, Ethereum (ERC-20)
* **USDC:** Base, Arbitrum, Polygon, Solana, Ethereum
* **Native Coins:** Bitcoin (BTC), Toncoin (TON), Solana (SOL), TRON (TRX), Ethereum (ETH), BNB

= Key Features =

* **WooCommerce HPOS & Checkout Blocks Ready:** Fully compatible with High-Performance Order Storage (`custom_order_tables`) and modern WooCommerce Checkout Blocks as well as classic shortcode checkout.
* **Instant Hosted Checkout** in 20 languages with mobile QR code and live on-chain confirmation watcher.
* **HMAC-SHA256 Signed Webhooks & Replay Protection:** Cryptographically verified automatic order updates for `PAID`, `OVERPAID`, `PARTIALLY_PAID`, `EXPIRED`, and `FAILED` statuses, with configurable timestamp replay protection.
* **Zero KYC Onboarding:** Generate your Live (`oxp_live_...`) or Sandbox (`oxp_test_...`) API key immediately inside [OxWallet Merchant Hub](https://oxwallet.app/oxpay) or Telegram (`https://t.me/OxWalletAppBot/wallet`).
* **Open-Source MIT License:** Inspect or contribute at [github.com/Oxchanger/oxpay-woocommerce](https://github.com/Oxchanger/oxpay-woocommerce).

== External services ==

This plugin connects to the **OxWallet Payment API** (`https://oxwallet.app/v1/pay/invoices`) to create hosted cryptocurrency payment invoices and verify invoice statuses.

* **When data is sent:** Data is transmitted only when a customer chooses crypto checkout at WooCommerce checkout to initiate a payment, or when an existing invoice is queried via `get_invoice()`.
* **What data is sent:** Order total (`amount`), order `currency`, WooCommerce `orderId`, store order `title`, optional `custodyMode`, `allowFiat`, and `fiatFeePayer` overrides, customer billing `email` and `name`, store callback URLs (`returnUrl`, `cancelUrl`, `webhookUrl`), and plugin metadata (`platform`, `pluginVersion`).
* **Service provider & legal documentation:**
  * OxWallet Merchant Hub: [https://oxwallet.app/oxpay](https://oxwallet.app/oxpay)
  * Terms of Service: [https://oxwallet.app/terms](https://oxwallet.app/terms)
  * Privacy Policy: [https://oxwallet.app/privacy](https://oxwallet.app/privacy)
  * Security Architecture: [https://oxwallet.app/security](https://oxwallet.app/security)

== Installation ==

1. Install directly from the WordPress Plugin Directory, or upload the plugin ZIP via **Plugins -> Add New -> Upload Plugin**.
2. Activate **OxWallet Crypto Checkout for WooCommerce**.
3. Open [OxWallet Merchant Hub](https://oxwallet.app/oxpay) (or `https://t.me/OxWalletAppBot/wallet`), create a store, and copy your **API Key** (`X-OxPay-Key`) and **Webhook Secret**.
4. In WordPress Admin, click **Settings** under the plugin (or go to **WooCommerce -> Settings -> Payments -> OxWallet Crypto Checkout**).
5. Paste your **API Key** and **Webhook Secret**, choose your **Custody Mode**, and save changes.
6. Set your Webhook URL in OxWallet Merchant Hub to `https://YOUR-SITE.com/?wc-api=wc_gateway_oxpay` and click **Test Webhook**.

== Frequently Asked Questions ==

= Do I need KYC to use OxPay? =
No. You can create a store, generate your API key, and start accepting crypto payments immediately.

= What is the transaction fee? =
OxPay charges a transparent 0.5% flat gateway fee with no monthly subscription fees.

= Can funds go directly to my own non-custodial wallet? =
Yes. Select **Non-Custodial (Direct to Merchant Wallet)** in your store settings or per-gateway override.

= Is this plugin compatible with WooCommerce HPOS and Checkout Blocks? =
Yes. Version 1.1.0 declares full compatibility with WooCommerce High-Performance Order Storage (HPOS) and includes native WooCommerce Checkout Blocks support.

= How does webhook security work? =
Every OxPay webhook is signed with HMAC-SHA256 using `X-OxPay-Timestamp + "." + rawBody` and verified with `hash_equals()`. Optional timestamp replay protection rejects stale webhook deliveries outside the configured tolerance window.

== Screenshots ==

1. OxPay Crypto Gateway settings screen inside WooCommerce -> Settings -> Payments.
2. WooCommerce Checkout Blocks displaying the OxPay Crypto payment option.
3. OxPay hosted multi-chain checkout page with QR code and real-time on-chain confirmation status.
4. WooCommerce order details showing automatic OxPay confirmation note and transaction hash.

== Changelog ==

= 1.1.3 =
* Renamed plugin display name and slug to `OxWallet Crypto Checkout for WooCommerce` (`oxwallet-crypto-checkout-for-woocommerce`) and updated the Text Domain to match.
* Added `Requires Plugins: woocommerce` header.
* Removed "powered by" attribution from default customer-facing checkout descriptions.

= 1.1.2 =
* Added `allow_fiat` (`Allow Card / Apple Pay / Google Pay`) and `fiat_fee_payer` (`Customer` vs `Merchant`) gateway settings wired directly to `allowFiat` and `fiatFeePayer` on `POST /v1/pay/invoices`.

= 1.1.1 =
* Added `External services` disclosure section to `readme.txt` with Terms of Service, Privacy Policy, and Security links for WordPress.org Plugin Directory compliance.
* Replaced manual JSON echo with `wp_send_json()` in webhook responses.
* Switched API HTTP calls to `wp_safe_remote_get()` and `wp_safe_remote_post()` with strict HTTPS scheme validation on `checkoutUrl`.
* Hardened webhook processing to verify `$order->get_payment_method() === $this->id` and prevent `PARTIALLY_PAID` events from downgrading already paid or on-hold orders.

= 1.1.0 =
* Added WooCommerce High-Performance Order Storage (HPOS / `custom_order_tables`) compatibility declaration.
* Added native WooCommerce Checkout Blocks integration (`includes/class-oxpay-blocks-support.php` and `assets/js/oxpay-blocks.js`).
* Added direct "Settings" action link on the WordPress Plugins page.
* Added configurable webhook timestamp replay protection and `FAILED` invoice status handling.
* Added `metadata` (`platform: woocommerce`, `pluginVersion: 1.1.0`) to invoice requests and `get_invoice()` helper.
* Added `uninstall.php` for clean option removal on uninstall.
* Hardened input sanitization and output escaping across all settings and webhook handlers.

= 1.0.0 =
* Initial public release with WooCommerce hosted checkout, Non-Custodial & Custodial modes, Sandbox/Live API keys, and HMAC-SHA256 verified webhooks.

== Upgrade Notice ==

= 1.1.3 =
Updates plugin name, slug/text domain, adds `Requires Plugins: woocommerce`, and removes default "powered by" text from checkout descriptions.

= 1.1.1 =
Adds WordPress.org external services disclosure, `wp_send_json()` responses, `wp_safe_remote_*` HTTP calls with HTTPS checkout URL validation, and webhook order-state downgrade protection.

= 1.1.0 =
Adds WooCommerce HPOS & Checkout Blocks support, webhook timestamp replay protection, and WordPress.org Plugin Directory compliance.
