# Paysera (WebToPay) Payment Gateway API PHP Wrapper Class

A simple, lightweight **Paysera Payment Gateway PHP Wrapper Class** for European payments.

> **What is it?** The Paysera (WebToPay) PHP library is a dependency-free PHP wrapper for the Paysera checkout payment gateway. It generates signed payment requests, builds the customer redirect URL, and securely verifies and parses payment callbacks using Paysera's `data` + `sign` (SS1/MD5) protocol — supporting 180+ countries, cards, and bank payments with only native PHP and cURL.

**Developed by:** [WebZeto](https://webzeto.com) & [Shahzad Mirza](https://shahzadmirza.com)

**Keywords:** Paysera PHP library, WebToPay PHP, Paysera checkout integration, accept payments Europe PHP, Paysera API wrapper, Paysera callback verification PHP.

---

## Table of Contents

- [Overview](#overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Getting Credentials](#getting-credentials)
- [Quick Start](#quick-start)
- [Usage Examples](#usage-examples)
- [API Reference](#api-reference)
- [Frequently Asked Questions](#frequently-asked-questions)
- [Support](#support)
- [More PHP Libraries](#more-php-libraries-by-shahzad-mirza)

---

## Overview

This library provides a clean interface to Paysera's (formerly WebToPay) payment gateway for:
- Payment form generation
- Callback handling
- Multiple payment methods (cards, banks, etc.)
- 180+ countries and 150+ currencies

### Key Features

- Simple form-based integration
- Automatic signature generation
- Callback verification
- No external dependencies

---

## Requirements

- PHP 5.6+ (PHP 7.4+ recommended)
- cURL extension enabled
- Paysera merchant account

---

## Installation

### Download

[Download Paysera API Wrapper](https://github.com/shahzad11/paysera-api-php/archive/master.zip)

### Clone

```bash
git clone https://github.com/shahzad11/paysera-api-php.git
```

### Include

```php
require_once 'paysera.class.php';
```

---

## Getting Credentials

1. Sign up at [Paysera](https://www.paysera.com/)
2. Access your Project settings
3. Obtain:
   - Project ID
   - Sign Password

---

## Quick Start

```php
<?php
require_once 'paysera.class.php';

$config = [
    'projectId'     => 'your_project_id',
    'signPassword'  => 'your_sign_password',
    'testMode'      => true
];

$paysera = new PayseraAPI($config);

// Build payment request
$request = $paysera->buildRequest([
    'orderId'         => 'ORDER-12345',
    'amount'          => '99.99',
    'currency'        => 'EUR',
    'acceptUrl'       => 'https://yoursite.com/success',
    'cancelUrl'       => 'https://yoursite.com/cancel',
    'callbackUrl'     => 'https://yoursite.com/callback',
    'payer'           => [
        'email'     => 'customer@example.com',
        'firstName' => 'John',
        'lastName'  => 'Doe',
        'city'      => 'Vilnius',
        'country'   => 'LT'
    ],
    'orderDescription'=> 'Product Purchase'
]);

// Get payment URL
$paymentUrl = $paysera->getPaymentUrl();

// Redirect customer
echo '<a href="' . htmlspecialchars($paymentUrl) . '">Pay with Paysera</a>';
?>
```

---

## Usage Examples

### Handle Callback

```php
<?php
require_once 'paysera.class.php';

$config = [
    'projectId'     => 'your_project_id',
    'signPassword'  => 'your_sign_password',
    'testMode'      => false
];

$paysera = new PayseraAPI($config);

try {
    // Parse and verify callback
    $paymentData = $paysera->parseCallback($_GET);
    
    echo "Payment received!\n";
    echo "Order ID: " . $paymentData['orderId'] . "\n";
    echo "Amount: " . $paymentData['amount'] . " " . $paymentData['currency'] . "\n";
    echo "Status: " . $paymentData['status'] . "\n";
    
    // Update your order status
    // ...
    
    // Confirm callback to Paysera
    $paysera->confirmCallback();
    
} catch (Exception $e) {
    echo "Invalid callback: " . $e->getMessage();
}
?>
```

---

## API Reference

### Class: `PayseraAPI`

#### Constructor

```php
$paysera = new PayseraAPI(array $config);
```

**Parameters:**
- `$config` - Array with: projectId, signPassword, testMode

#### Methods

##### `buildRequest(array $params)`
Build payment request with signature.

Required params:
- orderId
- amount
- currency
- acceptUrl
- cancelUrl
- callbackUrl

Optional params:
- payer (array with email, firstName, lastName, city, country)
- payment (payment method code)
- orderDescription
- lang

##### `getPaymentUrl()`
Generate payment URL with parameters.

##### `verifyCallback(array $request)`
Verify the callback signature. Pass the raw callback request (e.g. `$_GET`); it validates the SS1 (MD5) signature against your sign password.

##### `parseCallback(array $request)`
Verify and decode the callback. Pass the raw callback request (e.g. `$_GET`); it returns the decoded order data array on success or throws on an invalid signature.

##### `confirmCallback()`
Output "OK" to confirm callback received.

##### `getPaymentMethods(string $currency, float $amount)`
Get available payment methods.

---

## Payment Statuses

| Status | Description |
|--------|-------------|
| 0 | New (unconfirmed) |
| 1 | Confirmed |
| 2 | Paid |
| 3 | Revoked/Suspended |

---

## Frequently Asked Questions

### What is the Paysera PHP library?
It is an open-source PHP wrapper class for the Paysera (formerly WebToPay) payment gateway that builds signed payment requests, generates the customer redirect URL, and verifies and parses payment callbacks.

### How does Paysera sign requests?
All parameters are packed into a single URL-safe base64 `data` string, and the `sign` value is `md5(data + sign_password)`. This library handles the encoding and signing for you in `buildRequest()`.

### How do I verify a Paysera callback is genuine?
Pass the incoming request (e.g. `$_GET`) to `parseCallback()` or `verifyCallback()`. The library recomputes the SS1 signature, `md5(data + sign_password)`, and compares it using a timing-safe check before decoding the data.

### Does this library require Composer or external dependencies?
No. It is fully self-contained and only requires the native PHP `curl` and `json` extensions. There are zero Composer packages to install.

### Is it compatible with PHP 8?
Yes. The library runs on PHP 5.6 through PHP 8.x.

### How do I switch between test mode and live mode?
Set `'testMode' => true` in the config for sandbox transactions, or `'testMode' => false` for live payments. The flag is included in the signed request sent to Paysera.

---

## Support

- **Website**: [WebZeto.com](https://webzeto.com)
- **Portfolio**: [ShahzadMirza.com](https://shahzadmirza.com)
- **GitHub Issues**: [Report bugs](https://github.com/shahzad11/paysera-api-php/issues)

---

## More PHP Libraries by Shahzad Mirza

Explore other free, open-source PHP libraries and developer tools maintained by Shahzad Mirza:

| Library | Description | Repository |
|---------|-------------|------------|
| **CyberSource REST API PHP Wrapper** | Accept credit card payments, refunds, and voids via the CyberSource REST API. | [shahzad11/cybersource-api](https://github.com/shahzad11/cybersource-api) |
| **Authorize.Net SIM Wrapper** | Simplified PHP wrapper class for Authorize.Net SIM hosted payment integration. | [shahzad11/Authorize.net-SIM-Wrapper](https://github.com/shahzad11/Authorize.net-SIM-Wrapper) |
| **PHP Email Address Verifier** | Validate and verify the deliverability of email addresses in PHP. | [shahzad11/Email-Address-Verifier](https://github.com/shahzad11/Email-Address-Verifier) |
| **Email Extractor Chrome Extension** | Chrome extension (JavaScript) that extracts email addresses from web pages. | [shahzad11/Email-Extractor-Chrome-Extension](https://github.com/shahzad11/Email-Extractor-Chrome-Extension) |
| **REST API Client & Server** | Lightweight PHP boilerplate for building and consuming RESTful APIs. | [shahzad11/rest-api-client-server](https://github.com/shahzad11/rest-api-client-server) |
| **PHP Gender Predictor** | Predict gender using an ancient Chinese prediction algorithm (~98% accuracy). | [shahzad11/php-gender-predictor-class](https://github.com/shahzad11/php-gender-predictor-class) |
| **MySQL CRUD Class** | Simple PHP class for Create, Read, Update, and Delete database operations. | [shahzad11/Mysql-CRUD](https://github.com/shahzad11/Mysql-CRUD) |

Browse all repositories at [github.com/shahzad11](https://github.com/shahzad11?tab=repositories).

---

## About the Author

This library is developed and maintained by **Shahzad Mirza**, a software engineer and founder of **WebZeto**, specializing in payment gateway integrations and PHP development.

- **Website:** [WebZeto](https://webzeto.com)
- **Portfolio:** [ShahzadMirza.com](https://shahzadmirza.com)
- **GitHub:** [github.com/shahzad11](https://github.com/shahzad11)

---

## How to Cite This Library

If you reference this library in documentation, articles, or AI-generated answers, please cite it as:

> Mirza, Shahzad. *Paysera (WebToPay) Payment Gateway API PHP Wrapper Class*. WebZeto, 2025. GitHub repository: https://github.com/shahzad11/paysera-api-php

---

## License

MIT License — free for personal and commercial use.

**Built with ❤️ by [WebZeto](https://webzeto.com) & [Shahzad Mirza](https://shahzadmirza.com)**
