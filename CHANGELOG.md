# Changelog

## 2.1.0 (2026-12-31)

### Features

- **payment-requests:** add optional `itemCode` to `PaymentLinkItem` when creating a payment link
- **payment-requests:** add `TaxPercentage::EIGHT` (8%)

## 2.0.1 (2026-10-30)

### Bug fixes

- **webhooks:** stricter validation of raw webhook arrays before signature verification; constant-time comparison ([GHSA-h4qh-3qph-xfm6](https://github.com/payOSHQ/payos-lib-php/security/advisories/GHSA-h4qh-3qph-xfm6))
- **client:** fail closed when a signed response is missing its signature ([GHSA-fp4v-3mhm-pwjx](https://github.com/payOSHQ/payos-lib-php/security/advisories/GHSA-fp4v-3mhm-pwjx))
- **client:** percent-encode ids interpolated into API paths and reject `.`/`..`, empty, negative and unsafe integer ids; follow 301/302/303/307/308 redirects (at most 5) in the SDK and stop sending `x-api-key`/`x-client-id`/`x-partner-code`/`authorization`/`cookie`/`proxy-authorization` once a redirect leaves the API origin; validate body-signed response data (no `&key=` sequences inside values, unsupported keys, non-finite numbers or nested objects) before verifying its signature ([GHSA-8f7v-xf7j-hc3q](https://github.com/payOSHQ/payos-lib-php/security/advisories/GHSA-8f7v-xf7j-hc3q), [GHSA-v5hc-3j8r-9h37](https://github.com/payOSHQ/payos-lib-php/security/advisories/GHSA-v5hc-3j8r-9h37))

## 2.0.0 (2025-11-05)

This is a major release that introduces several new features, improvements, and bug fixes. Please refer to the [migration guide](MIGRATION.md) for details on how to upgrade from v1 to v2.

### Features

- **api:** add `/v2/payment-request/invoices`
- **api:** add `/v1/payouts`
- **api:** add `/v1/payouts-account`
- **client:** add default value for credential read from environment variable
- **client:** add `PayOS\Crypto\CryptoProvider` to calculate signature for payment-requests and payouts signature
- **client:** add additional options to all method
- **client:** add logging with custom logger
- **client:** add pagination support for get list request
- **client:** add retry for rate limit request
- **client:** add Error subclass to handle api error, webhook error and signature error for better error handling
- **client:** add support for request download file

### Documentation

- **readme:** update readme

## 1.0.5 (2024-06-27)

### Features

- **client:** Add partner code in payOS configuration

## 1.0.4 (2024-03-22)

### Bug fixes

- **client:** Modify method name

## 1.0.3 (2024-01-31)

### Bug fixes

- **client:** Response code of confirm webhook

## 1.0.1 (2024-01-17)

### Bug fixes

- **client:** Signature from json array

## 1.0.0 (2024-01-12)

## 0.0.1 (2023-12-19)

### Features

- **client:** Create payment link
- **client:** Get payment link information
- **client:** Cancel payment link
- **client:** Confirm webhook
- **client:** Verify payment webhook data
