=== OxPay Crypto Payment Gateway for WooCommerce ===
Contributors: oxchanger
Tags: woocommerce, crypto payments, usdt, bitcoin, ton
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.1.0
License: MIT
License URI: https://opensource.org/licenses/MIT
WC requires at least: 6.0
WC tested up to: 9.6

Accept USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL & BTC in WooCommerce with 0.5% flat fee and Non-Custodial or Custodial mode.

== Description ==

**OxPay** (by [OxWallet / OxLabs](https://oxwallet.app/oxpay)) lets any WooCommerce store accept global cryptocurrency payments in under 60 seconds — with **zero KYC friction**, **0.5% flat fee**, **WooCommerce HPOS & Checkout Blocks support**, and **your choice of settlement mode**:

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

== Installation ==

1. Install directly from the WordPress Plugin Directory, or upload `oxpay-woocommerce.zip` via **Plugins -> Add New -> Upload Plugin**.
2. Activate **OxPay Crypto Payment Gateway for WooCommerce**.
3. Open [OxWallet Merchant Hub](https://oxwallet.app/oxpay) (or `https://t.me/OxWalletAppBot/wallet`), create a store, and copy your **API Key** (`X-OxPay-Key`) and **Webhook Secret**.
4. In WordPress Admin, click **Settings** under the plugin (or go to **WooCommerce -> Settings -> Payments -> OxPay Crypto Gateway**).
5. Paste your **API Key** and **Webhook Secret**, choose your **Custody Mode**, and save changes.
6. Set your OxPay Webhook URL in OxWallet Merchant Hub to `https://YOUR-SITE.com/?wc-api=wc_gateway_oxpay` and click **Test Webhook**.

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

= 1.1.0 =
Adds WooCommerce HPOS & Checkout Blocks support, webhook timestamp replay protection, and WordPress.org Plugin Directory compliance.
