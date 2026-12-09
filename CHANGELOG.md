# Changelog

All notable changes to this module are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.0.3] - 2026-12-09

### Changed

- Author identity and contact details (name Mihai-Călin SIMION, smcstylus@gmail.com, www.smcstylus.com); single author.

## [1.0.2] - 2026-11-12

### Added

- A Configure button on the About and Help pages that opens Stores > Configuration > Sales >
  Payment Methods.

### Fixed

- The setup texts say where Other Payment Methods is: at the end of the Payment Methods page,
  after the PayPal and Braintree blocks.

## [1.0.1] - 2026-11-12

### Fixed

- The About and Help pages and the README give the full path to the Instructions field:
  Payment Methods → Other Payment Methods → the method, with the scope switched to each store view.

## [1.0.0] - 2026-11-12

### Added

- First public release, under the MIT licence: shows the payment method title and its
  instructions (Bank Transfer Payment, Cash On Delivery and any method with an Instructions field)
  on the checkout success page, where Magento leaves them out although the order email and the
  customer account show them. The text is read as Magento reads it for the email; methods without
  instructions show nothing extra. Needs SMCstylus Main Core 1.27.0 or later.
