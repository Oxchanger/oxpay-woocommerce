# OxPay Crypto Payment Gateway for WooCommerce

[![Live Gateway](https://img.shields.io/badge/Live-oxwallet.app%2Foxpay-7c3aed)](https://oxwallet.app/oxpay)
[![Telegram Mini App](https://img.shields.io/badge/Telegram-@OxWalletAppBot-229ED9)](https://t.me/OxWalletAppBot/wallet)
[![Security Proof](https://img.shields.io/badge/Security-Open--Source%20Proof-10b981)](https://github.com/Oxchanger/oxwallet-security-proof)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

Accept **USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL, BTC & more** directly in **WooCommerce** with **0.5% flat fee**, **zero KYC**, and **optional Non-Custodial Direct Wallet settlement**.

## Why OxPay?

- **Non-Custodial OR Custodial:** Receive payments directly to your own self-custodied wallet address, or use the OxPay Merchant Vault for unified multi-chain ledger management.
- **Instant Onboarding (No KYC):** Create your store and generate Live (`oxp_live_...`) or Sandbox (`oxp_test_...`) keys in 30 seconds inside [OxWallet Web/PWA](https://oxwallet.app/#oxpay) or [Telegram Mini App](https://t.me/OxWalletAppBot/wallet).
- **20-Language Mobile Checkout:** Fast QR + 1-tap address/amount copy + automatic on-chain confirmation watcher.
- **HMAC-SHA256 Verified Webhooks:** Cryptographically signed order status updates (`PAID`, `OVERPAID`, `PARTIALLY_PAID`, `EXPIRED`).
- **0.5% Flat Fee:** No monthly fees, no chargebacks, no arbitrary account freezes.

## Quick Installation (2 Minutes)

1. Download the latest [`oxpay-woocommerce.zip`](https://github.com/Oxchanger/oxpay-woocommerce/releases/latest) (or directly from [`https://oxwallet.app/v1/pay/plugins/woocommerce.zip`](https://oxwallet.app/v1/pay/plugins/woocommerce.zip)).
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**, upload `oxpay-woocommerce.zip`, and click **Activate**.
3. Open **[OxWallet Merchant Hub](https://oxwallet.app/#oxpay)** → create a store → copy your **API Key (`X-OxPay-Key`)** and **Webhook Secret**.
4. In WordPress, go to **WooCommerce → Settings → Payments → OxPay Crypto Gateway**:
   - Paste your **API Key** and **Webhook Secret**.
   - Choose your preferred **Custody Mode** (`Non-Custodial` or `Custodial`).
   - Copy the displayed Webhook URL (`https://yourstore.com/?wc-api=wc_gateway_oxpay`) into your OxPay Merchant Hub settings and click **Test Webhook**.

## REST API (Non-WooCommerce / Custom Stores)

Need crypto checkout in Node.js, Python, PHP, or a Telegram Bot? Create an invoice with one request:

```bash
curl -X POST https://oxwallet.app/v1/pay/invoices \
  -H "X-OxPay-Key: oxp_live_YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "amount": "29.00",
    "currency": "USD",
    "orderId": "ORD-1001",
    "title": "Pro Subscription",
    "custodyMode": "non_custodial"
  }'
```

## Security & Ecosystem

- **Merchant Overview:** [https://oxwallet.app/oxpay](https://oxwallet.app/oxpay)
- **Open-Source Non-Custodial Client Proof:** [https://github.com/Oxchanger/oxwallet-security-proof](https://github.com/Oxchanger/oxwallet-security-proof)
- **Security Verification Guide:** [https://oxwallet.app/security](https://oxwallet.app/security)
- **Zero-Server SMS / Link Crypto Transfers:** [https://oxwallet.app/sms-pay](https://oxwallet.app/sms-pay)

## License

MIT License — see [LICENSE](LICENSE).
