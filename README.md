<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Checkout Success Notice

**Shows the payment instructions of bank transfer, cash on delivery and other offline methods on the Magento order success page.**

[![Magento](https://img.shields.io/badge/Magento-2.4.6%20–%202.4.6--p15-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.2-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)

[Why](#why) · [What it does](#what-it-does) · [Requirements](#requirements) · [Install](#install) · [Configuration](#configuration) · [Uninstall](#uninstall)

<br>

<a href="media/readme/success-page.png"><img src="media/readme/success-page.png" alt="The order success page with the bank transfer instructions under the order number" width="900"></a>

<sub>The success page right after a bank transfer order: the method title and its instructions under the order number (demo text).</sub>

</div>

---

## Why

Offline payment methods such as **Bank Transfer Payment** and **Cash On Delivery** have an
**Instructions** field: the account to pay into, the reference to write, when the order ships.
Magento prints it in the order confirmation email and on the order page of the customer account,
but not on the page the customer sees right after placing the order, where it is needed most.

## What it does

<table>
<tr>
<td width="33%" valign="top">

### 🏦 Instructions after the order
The success page gets the payment method title and its instructions, under the order number.

</td>
<td width="33%" valign="top">

### ✍️ Text you already have
The method's own Instructions field, per store view: one place to edit it for the page, the
email and the account.

</td>
<td width="33%" valign="top">

### 🙈 Only where needed
Card, PayPal and other methods without instructions show nothing extra.

</td>
</tr>
<tr>
<td valign="top">

### 📧 Same text as the email
Read as Magento reads it for the email: the instructions kept on the order, else the current
setting of the store view.

</td>
<td valign="top">

### 🎨 Theme styling
Rendered as the theme's info message in Magento's own slot for extra order information; no CSS
or JavaScript of its own.

</td>
<td valign="top">

### 🧩 Any offline method
Works for every payment method whose info block is Magento's `Payment\Block\Info\Instructions`,
third-party ones included.

</td>
</tr>
</table>

## Requirements

- Magento Open Source / Adobe Commerce 2.4.6 or later, tested up to 2.4.6-p15
- PHP 8.1 – 8.2
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) 1.27.0 or later

## Install

**Prerequisites:** a Magento store with Composer, and
[SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) 1.27.0 or later
(Composer installs it as a dependency).

```bash
composer require smcstylus/module-checkout-success-notice
bin/magento module:enable SMCstylus_CheckoutSuccessNotice
bin/magento setup:upgrade
bin/magento setup:di:compile   # production mode
bin/magento cache:flush
```

<details>
<summary>Without Composer</summary>

Copy the module to `app/code/SMCstylus/CheckoutSuccessNotice` (and SMCstylus_MainCore to
`app/code/SMCstylus/MainCore` if it is not there yet), then run the four `bin/magento` commands
above.

</details>

**First run:** write the instructions (see [Configuration](#configuration)), then place an order
with that payment method. The success page shows the method title and the instructions under the
order number.

**Update:** `composer update smcstylus/module-checkout-success-notice`, then `setup:upgrade`,
`setup:di:compile` (production mode) and `cache:flush`.

## Configuration

The module has no settings of its own. The text is the **Instructions** field of each payment
method:

1. **Stores → Configuration → Sales → Payment Methods** (the **Configure** button on the module's
   About and Help pages opens it).
2. At the end of the page, after the PayPal and Braintree blocks, open **Other Payment Methods**,
   then **Bank Transfer Payment** (or **Cash On Delivery Payment**).
3. Switch the scope, top left, to the store view of a language, clear **Use Website** next to
   **Instructions** and write the text. Repeat for each language.

- Line breaks are kept; HTML is shown as text, as in the email.
- Orders keep the text they were placed with, so a later change applies to new orders.

**About this module**

<a href="media/readme/admin-about.png"><img src="media/readme/admin-about.png" alt="The About page of the module in the Magento admin: what it shows and how to set it up" width="900"></a>

<sub>SMCstylus Tools, Checkout Success Notice, About: what the module shows and the three setup steps.</sub>

## Uninstall

The module has no settings, tables or files of its own, so nothing is left behind.

```bash
bin/magento module:disable SMCstylus_CheckoutSuccessNotice
composer remove smcstylus/module-checkout-success-notice
bin/magento setup:upgrade
bin/magento setup:di:compile   # production mode
bin/magento cache:flush
```

## Where things are

- Admin: **SMCstylus Tools → Checkout Success Notice → Help / About**
- Block: `Block/Notice.php`, in the `order.success.additional.info` container of
  `checkout_onepage_success`

## Links

- Repository: <https://github.com/smcstylus/magento2-checkout-success-notice>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-checkout-success-notice/issues>
- Packagist: <https://packagist.org/packages/smcstylus/module-checkout-success-notice>

## License

MIT. See [LICENSE](LICENSE).

© Mihai-Călin SIMION · smcstylus@gmail.com · [www.smcstylus.com](https://www.smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
