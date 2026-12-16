# OxPay Crypto Payment Gateway for WooCommerce

[![Live Gateway](https://img.shields.io/badge/Live-oxwallet.app%2Foxpay-7c3aed)](https://oxwallet.app/oxpay)
[![Telegram Mini App](https://img.shields.io/badge/Telegram-@OxWalletAppBot-229ED9)](https://t.me/OxWalletAppBot/wallet)
[![Version](https://img.shields.io/badge/Version-1.1.1-10b981)](https://github.com/Oxchanger/oxpay-woocommerce)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

Accept **USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL, BTC & more** directly in **WooCommerce** with **0.5% flat fee**, **zero KYC**, **HPOS + Checkout Blocks support**, and **optional Non-Custodial Direct Wallet settlement**.

## Features

- **WooCommerce HPOS & Checkout Blocks Ready:** Declares `custom_order_tables` and `cart_checkout_blocks` compatibility with native Checkout Blocks registration.
- **Non-Custodial OR Custodial:** Receive payments directly to your own self-custodied wallet address, or use the OxPay Merchant Vault for unified multi-chain ledger management.
- **Instant Onboarding (No KYC):** Create your store and generate Live (`oxp_live_...`) or Sandbox (`oxp_test_...`) keys inside [OxWallet Merchant Hub](https://oxwallet.app/oxpay) or [Telegram Mini App](https://t.me/OxWalletAppBot/wallet).
- **HMAC-SHA256 Signed Webhooks + Replay Protection:** Verifies `X-OxPay-Signature` and `X-OxPay-Timestamp` with `hash_equals()` and handles `PAID`, `OVERPAID`, `PARTIALLY_PAID`, `EXPIRED`, and `FAILED` idempotently.
- **Clean Uninstall:** Removes plugin configuration cleanly via `uninstall.php`.

## Quick Installation

1. Upload `oxpay-woocommerce.zip` in **WordPress Admin -> Plugins -> Add New -> Upload Plugin** and click **Activate**.
2. Open **[OxWallet Merchant Hub](https://oxwallet.app/oxpay)** (or [Telegram Mini App](https://t.me/OxWalletAppBot/wallet)) -> create a store -> copy your **API Key (`X-OxPay-Key`)** and **Webhook Secret**.
3. Click **Settings** on the plugin row (or go to **WooCommerce -> Settings -> Payments -> OxPay Crypto Gateway**).
4. Paste your **API Key** and **Webhook Secret**, select your **Custody Mode**, and save.
5. Set your OxPay Webhook URL to `https://yourstore.com/?wc-api=wc_gateway_oxpay` and click **Test Webhook**.

## Webhook Events Handled

| Status / Event | WooCommerce Action |
| --- | --- |
| `webhook.test` | Returns HTTP 200 `{"ok": true, "message": "OxPay WooCommerce webhook verified"}` |
| `PAID` / `OVERPAID` | Idempotently completes payment (`payment_complete`), stores `_oxpay_tx_hash`, adds order note |
| `PARTIALLY_PAID` | Sets order status to `on-hold` and logs partial amount + txHash |
| `EXPIRED` / `FAILED` | Cancels order if still `pending` |

## Links

- **OxPay Merchant Hub:** https://oxwallet.app/oxpay
- **Telegram Mini App:** https://t.me/OxWalletAppBot/wallet
- **GitHub Repository:** https://github.com/Oxchanger/oxpay-woocommerce

<!-- oxpay-seo-links-v1 -->
## Merchant Resources & Comparisons

- **Founding 50 Offer (0% up to $10K, then 0.5% flat):** [OxPay Merchant Hub](https://oxwallet.app/oxpay?utm_source=github&utm_campaign=plugin_woocommerce)
- **Migrating from Custodial Gateways:** [OxPay vs Cryptomus & NOWPayments (No-KYC Comparison)](https://oxwallet.app/cryptomus-alternative?utm_source=github&utm_campaign=plugin_woocommerce)
- **No-Code Invoices & Telegram Billing:** [Hosted Crypto Payment Links (`/paylink`)](https://oxwallet.app/crypto-payment-links?utm_source=github&utm_campaign=plugin_woocommerce)
- **Instant Multi-Chain Swaps (USDT, BTC, XMR, TON, SOL):** [No-KYC Crypto Swap](https://oxwallet.app/no-kyc-crypto-swap?utm_source=github&utm_campaign=plugin_woocommerce)
- **All 25 Official MIT Plugins:** [Oxchanger/oxpay-plugins](https://github.com/Oxchanger/oxpay-plugins)

## License

MIT License — see [LICENSE](LICENSE).
