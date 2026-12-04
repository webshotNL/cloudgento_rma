# Cloudgento EU Withdrawal Button for Magento 2

`cloudgento/module-rma` (`Cloudgento_Rma`): the withdrawal function of EU Directive 2023/2673. Customers
and guests withdraw from a contract in two steps (look up the order with order number, postcode and email,
then confirm), without logging in.

- Withdrawal page at `/returns`, or at your own URL path (for example `herroepen`).
- Link in the footer, a button on the order pages of the customer account and a disclosure text in the
  checkout.
- Withdrawal is refused for orders older than 14 days.
- Confirmation email to the customer; optional notification email to the merchant.
- Admin grid with all requests and the order details.
- English and Dutch.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or newer, PHP 8.1 or newer (see `composer.json`).
- The Cloudgento Dashboard module (`cloudgento/module-dashboard` ^1.1, `Cloudgento_Dashboard`): the Returns
  menu sits under the Cloudgento admin menu and the settings page uses its Help button. Composer installs it
  as a dependency; for a manual install, install it first.

## Installation

With Composer:

```bash
composer require cloudgento/module-rma
bin/magento module:enable Cloudgento_Rma
bin/magento setup:upgrade
bin/magento setup:di:compile                 # production mode
bin/magento setup:static-content:deploy      # production mode
bin/magento cache:flush
```

Manually: copy the module to `app/code/Cloudgento/Rma` and run the same `bin/magento` commands.

## Configuration

Stores > Configuration > Cloudgento > Withdrawal (EU Directive 2023/2673), also under the Cloudgento
menu > Returns > Configuration. The requests are under Cloudgento > Returns > Return Requests.

| Group | Setting | Meaning |
|---|---|---|
| General | Enable Withdrawal Module | On by default. |
| General | Custom URL Path | Empty = `/returns`. No leading slash. |
| General | Footer Link Label | Text of the footer link (also the order-page button). Empty = "Return order" (Dutch: "Retourneren"). |
| General | Checkout Disclosure Text | Shown in the checkout; empty hides it. The default text is Dutch. `%footer_label%` is replaced by the footer link text (the older `{{footer_label}}` still works). |
| Return Page Content | Introduction Content | HTML above the withdrawal form. |
| Notifications | Notify Merchant on Withdrawal | Off by default. |
| Notifications | Merchant Notification Email | Address that receives the notifications. |

Config paths start with `cloudgento_rma/`.
