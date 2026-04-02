# OpenTaler WooCommerce

GNU Taler payment gateway for WooCommerce.

## Overview

OpenTaler WooCommerce enables merchants to accept GNU Taler payments in WooCommerce.
This repository provides a production-oriented v2 scaffold with:

- WooCommerce legacy checkout gateway
- Checkout Blocks scaffold
- Taler merchant backend health diagnostics
- Order lifecycle sync for pending/paid states
- Refund service scaffold
- Admin configuration validation
- Structured WooCommerce logging

## Status

This is an integration scaffold intended to accelerate MVP and pilot deployments.
You should test it against your own GNU Taler Merchant Backend before production use.

## Requirements

- WordPress 6.5+
- WooCommerce 8+
- PHP 8.1+
- GNU Taler Merchant Backend
- HTTPS

## Installation

1. Copy the plugin folder to `wp-content/plugins/opentaler-woocommerce`
2. Activate the plugin from WordPress admin
3. Go to **WooCommerce > Settings > Payments > GNU Taler**
4. Configure:
   - Merchant Base URL
   - Instance ID
   - API Token
   - Currency
5. Save settings and place a test order

## Repository structure

```text
opentaler-woocommerce/
├─ README.md
├─ composer.json
├─ package.json
├─ opentaler-woocommerce.php
├─ uninstall.php
├─ assets/
│  ├─ js/
│  │  ├─ thankyou-poller.js
│  │  └─ blocks.js
│  ├─ css/
│  │  └─ opentaler.css
│  └─ img/
│     └─ taler-mark.svg
├─ includes/
│  ├─ helpers.php
│  ├─ class-opentaler-bootstrap.php
│  ├─ class-opentaler-logger.php
│  ├─ class-opentaler-config-validator.php
│  ├─ class-opentaler-api-client.php
│  ├─ class-opentaler-order-service.php
│  ├─ class-opentaler-refund-service.php
│  ├─ class-opentaler-gateway.php
│  ├─ class-opentaler-rest-controller.php
│  ├─ class-opentaler-admin.php
│  └─ class-opentaler-blocks-support.php
├─ templates/
│  ├─ payment-instructions.php
│  └─ admin-status-panel.php
├─ languages/
│  └─ opentaler-woocommerce.pot
└─ tests/
   └─ smoke-checklist.md
```

## Recommended roadmap

### v2.1
- local QR generation library
- merchant test button in admin
- stronger order ownership checks on REST status endpoint
- transaction ID mapping in WooCommerce admin

### v2.2
- complete Checkout Blocks registration class
- refund status tracking
- retry/backoff policies
- better admin diagnostics panel

### v3
- Dokan and marketplace compatibility
- merchant reporting/export
- multi-instance routing
- wallet UX improvements

## Suggested GitHub description

Open-source WooCommerce payment gateway for GNU Taler, enabling privacy-preserving digital payments for European SMEs.

## Suggested topics

`woocommerce`, `wordpress`, `php`, `gnu-taler`, `ecommerce`, `payments`, `privacy`, `foss`, `europe`
