=== OxPay Crypto Payment Gateway for WooCommerce ===
Contributors: oxchanger
Tags: woocommerce, crypto payments, usdt, bitcoin, ton, non-custodial, payment gateway
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Accept USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL & BTC in WooCommerce with 0.5% flat fee and optional Non-Custodial Direct Wallet mode.

== Description ==

**OxPay** (by [OxWallet](https://oxwallet.app/oxpay)) lets any WooCommerce store accept global cryptocurrency payments in under 60 seconds — with **zero KYC friction**, **0.5% flat fee**, and **your choice of settlement mode**:

* **Non-Custodial Direct Wallet Mode:** Customer payments settle directly into your own self-custodied wallet address.
* **Custodial Merchant Vault Mode:** Unified multi-chain reconciliation with instant ledger accounting and automated withdrawals.

= Supported Cryptocurrencies & Networks =

* **USDT:** TRON (TRC-20), TON, BNB Smart Chain (BEP-20), Polygon, Arbitrum, Base, Ethereum (ERC-20)
* **USDC:** Base, Arbitrum, Polygon, Solana, Ethereum
* **Native Coins:** Bitcoin (BTC), Toncoin (TON), Solana (SOL), TRON (TRX), Ethereum (ETH), BNB

= Key Features =

* **Instant Hosted Checkout** in 20 languages with mobile QR code & live on-chain confirmation watcher
* **HMAC-SHA256 Signed Webhooks** for automatic WooCommerce order completion (`PAID`, `OVERPAID`, `PARTIALLY_PAID`, `EXPIRED`)
* **Zero KYC Onboarding:** Generate your Live (`oxp_live_...`) or Sandbox (`oxp_test_...`) API key immediately inside [OxWallet Merchant Hub](https://oxwallet.app/#oxpay) or Telegram (`@OxWalletAppBot`)
* **Verifiable Non-Custodial Client Proof:** Inspect the open-source client security modules at [oxwallet.app/security](https://oxwallet.app/security)

== Installation ==

1. Download `oxpay-woocommerce.zip` from [GitHub Releases](https://github.com/Oxchanger/oxpay-woocommerce/releases) or [oxwallet.app/v1/pay/plugins/woocommerce.zip](https://oxwallet.app/v1/pay/plugins/woocommerce.zip).
2. In WordPress Admin, go to **Plugins -> Add New -> Upload Plugin** and upload `oxpay-woocommerce.zip`.
3. Activate **OxPay Crypto Payment Gateway for WooCommerce**.
4. Open [OxWallet Merchant Hub](https://oxwallet.app/#oxpay) (or `@OxWalletAppBot` on Telegram), create a store, and copy your **API Key** and **Webhook Secret**.
5. In WordPress Admin, go to **WooCommerce -> Settings -> Payments -> OxPay Crypto Gateway**, paste your API Key & Webhook Secret, and set your OxPay Webhook URL to `https://YOUR-SITE.com/?wc-api=wc_gateway_oxpay`.

== Frequently Asked Questions ==

= Do I need KYC to use OxPay? =
No. You can create a store, get your API key, and start accepting crypto payments immediately.

= What is the transaction fee? =
OxPay charges a transparent 0.5% flat gateway fee with no monthly subscription fees.

= Can funds go directly to my own non-custodial wallet? =
Yes. Select **Non-Custodial (Direct to Merchant Wallet)** in your store settings or per-gateway override.

== Changelog ==

= 1.0.0 =
* Initial public release with WooCommerce hosted checkout, Non-Custodial & Custodial modes, Sandbox/Live API keys, and HMAC-SHA256 verified webhooks.
