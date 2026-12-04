# TrafficFlow Dynamic Pricing Addon

Add-on for WooCommerce that enables **role-based discounts** when using the [Dynamic Pricing for WooCommerce](https://woocommerce.com/products/dynamic-pricing/) extension.

## Requirements

- WordPress 6.5+
- WooCommerce 8.0+
- Dynamic Pricing for WooCommerce (`woocommerce-dynamic-pricing`)

## Features

- **Role-based discounts** — Apply percentage or fixed-price discounts per pricing rule set
- **Product-level configuration** — Set discounts per product in the WooCommerce product editor
- **Simple & variable products** — Full support for both product types
- **Campaign dates** — Two independent windows: the Dynamic Pricing rule set's own start/end dates gate the whole set (outside it the customer pays the regular price), while the addon's discount dates gate only the additional discount (outside it the quantity tier price still applies)
- **Cart & checkout** — Discounts apply correctly in cart, subtotals, and totals, including right after a quantity change or line removal without a page load (checkout-page cart form, mini cart)
- **Editor-safe saves** — Dynamic Pricing shows its panel only to users who can manage WooCommerce, but deletes the product's rule sets on every save that lacks the panel. For everyone else the addon skips that save step, and the matching EU zone step of Price Based on Country Pro, so an editor fixing a text no longer wipes the prices of the product and its translations
- **Polylang** — Translatable strings registered for multilingual stores
- **Blocksy theme** — Integrates with Blocksy WooCommerce hooks

## Usage

1. Install and activate WooCommerce and Dynamic Pricing for WooCommerce.
2. Activate this addon.
3. Edit a product and configure Dynamic Pricing rule sets as usual.
4. In the **Pricing** section, set a discount type (None, Price Discount, or Percentage Discount) and value for each pricing group.
5. Discounts apply automatically based on the logged-in user’s role. The product-page price follows the same rule as the cart: a pricing group for everyone also reaches resellers, pharmacies and staff.
6. Optionally set the rule set's **Dates: (Inclusive)** fields to limit the whole set to a campaign period. Outside that window the set is skipped entirely, so the customer pays the regular price.
7. Optionally set the addon's **Discount dates: (Inclusive)** fields to limit just the additional discount. Outside that window the set's quantity tiers still apply — only the extra discount stops.
8. On products that mix printed and digital variations (e.g. brochures), set the rule set's **Quantities based on** to **Variation Quantity**. With the preselected **Product Quantity**, every digital copy in the cart counts towards the printed copies' tiers.

Both date pairs use the same semantics and the same date picker: inclusive whole days in the site timezone, `YYYY-MM-DD`, and either bound may be left empty for an open-ended window. Leaving both empty means no date restriction. An end date earlier than the start date is discarded on save, since such a window could never match.

## Development

Lint rules, tests and the release come from the [Dev Toolbox](https://github.com/trafficflowhq/trafficflow-dev-toolbox) at `v2.0.0`.

```bash
composer install && pnpm install
```

```bash
composer lint:php && composer phpstan && composer test:php
```

```bash
pnpm lint:js && pnpm lint:css && pnpm test:js
```

The code came from the kingnature repo with version 1.2.5. Its lint findings from that day are frozen, so only new code must pass every rule: per file and rule in `phpcs.xml.dist`, in `phpstan-baseline.neon`, in `eslint-suppressions.json`, and in the `overrides` of `stylelint.config.cjs`. When you fix a finding, remove it from the frozen list.

## Release

1. Raise `Version:` in the plugin header and `TRAFFICFLOW_DYNAMIC_PRICING_ADDON_VERSION` in a PR.
2. After the merge, tag the merge commit with the same version:

    ```bash
    git tag v1.2.6
    ```

    ```bash
    git push origin v1.2.6
    ```

3. The release workflow builds `trafficflow-dynamic-pricing-addon.zip` and attaches it to the GitHub release. Each shop takes it in its own update PR. Never change the plugin inside a shop repo.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
