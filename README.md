<p align="center">
  <img src="public/images/happay-logo.png" alt="Happy Pay (Happay)" width="260" />
</p>

<h1 align="center">Happy Pay (Happay)</h1>

<p align="center">
  <strong>Self-hosted UPI Payment Gateway SaaS for Indian Merchants</strong><br/>
  <sub>Owned by <strong>The Cloud Link</strong>, a unit by <strong>Siddhi Vinayak</strong></sub>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12"/>
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+"/>
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL"/>
</p>

---

## Overview

**Happy Pay (Happay)** is a self-hosted UPI payment gateway SaaS platform built with Laravel 12 and PHP 8.2+, owned by **The Cloud Link (a unit by Siddhi Vinayak)**.

- **End-customers → Merchant:** Customers pay directly into the merchant's configured UPI account or hosted checkout.
- **Merchants → Platform:** Merchants subscribe to platform plans and manage API keys, UPI account rotation, live/sandbox environments, and signed webhooks from their dashboard.

---

## Key Features

- **Multi-Merchant SaaS & Subscription Billing:** Admin-managed plans (monthly/yearly pricing, trial periods, account limits, and order quotas), merchant approvals, PDF invoices, and renewal reminders.
- **Dynamic UPI Payments:** Dynamic UPI QR codes, unique order references, hosted checkout pages, and UPI intent links (`upi://pay?...`).
- **Payment Verification Providers:**
  - **Paytm PG (`paytm_pg`)** — Official Paytm Payment Gateway APIs with merchant-key-signed requests.
  - **PhonePe PG (`phonepe_pg`)** — Official OAuth-authenticated PhonePe Payment Gateway APIs.
  - **Paytm for Business (`paytm_business`)** — Legacy auto-polling integration (toggleable via `GATEWAY_ENABLE_PAYTM_BUSINESS` in `.env`).
  - **Generic UPI ID (`manual`)** — UPI QR with manual UTR submission and review.
- **UPI Account Rotation:** Configure multiple UPI accounts with daily collection limits and automatic rollover across active accounts.
- **Live & Sandbox Environments:** Isolated Live (`key_...` / `sec_...`) and Sandbox (`test_key_...` / `test_sec_...`) credentials, orders, and webhooks.
- **Signed Webhooks:** `HMAC-SHA256` signatures (`t=...,v1=...`), durable `WebhookOutbox`, SSRF protections (`SafeUrl`, IP pinning, no redirects), and exponential backoff retries.
- **Security:** Database session encryption at rest (`SESSION_ENCRYPT=true`), zero-downtime `APP_KEY` rotation (`APP_PREVIOUS_KEYS`), IP/key/plan rate limiting, and locked post-setup web installer.

---

## Quick Installation

1. Use **PHP 8.2+** with required extensions and create an empty **MySQL 8.x** or **MariaDB 10.x/11.x** database.
2. Point your web server's document root to Laravel's `public/` directory over HTTPS.
3. Open `/install` in your browser and complete the requirements check.
4. Enter the private setup token from `storage/installer-setup-token` (or run `php artisan installer:token`).
5. Test the database connection, run migrations, and create the primary administrator account. The installer locks automatically after setup.
6. Configure the Laravel scheduler (`schedule:run`) and queue worker (`queue:work`) for payment verification, webhook delivery, and renewal reminders.

| Deployment Guide | Reference |
| --- | --- |
| Installation Wizard | [docs/INSTALLATION.md](docs/INSTALLATION.md) |
| cPanel Hosting | [docs/CPANEL.md](docs/CPANEL.md) |
| Ubuntu VPS (Nginx + PHP-FPM) | [docs/VPS.md](docs/VPS.md) |

---

## API Reference

All merchant API requests require authentication headers:

```http
X-Api-Key: key_xxx
X-Api-Secret: sec_xxx
```

| Method | Endpoint | Description |
| --- | --- | --- |
| `POST` | `/api/v1/orders` | Create a payment order |
| `GET` | `/api/v1/orders/{orderNo}` | Retrieve order status |
| `GET` | `/api/v1/accounts` | List configured UPI accounts |

### Create Payment Order Example

```bash
curl -X POST https://your-domain.example/api/v1/orders \
  -H "X-Api-Key: key_xxx" \
  -H "X-Api-Secret: sec_xxx" \
  -H "Content-Type: application/json" \
  -d '{
    "amount": 199,
    "client_order_id": "INV1001"
  }'
```

---

## Running Tests

```bash
composer install
composer run test
```

---

## Ownership & Contact

- **Platform:** Happy Pay (Happay)
- **Technology Unit:** [The Cloud Link](https://www.thecloudlink.in/) — *Connecting Ideas. Creating Technology.*
- **Parent Organisation:** [Siddhi Vinayak](https://sv.thecloudlink.in/) (Proprietorship · Rajpur Sonarpur, West Bengal)
- **Support Email:** `hiisupriya@gmail.com` · **Organisation Email:** `org.siddhivinayak@gmail.com`
- **Phone / WhatsApp:** `+91 95471 10730` (`https://wa.me/919547110730`)

All rights reserved.
