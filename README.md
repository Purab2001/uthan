# Uthan

A concept store for made-to-order furniture, built with WordPress and WooCommerce. No real orders are taken.

The theme is a child of [Twenty Twenty-Five](https://wordpress.org/themes/twentytwentyfive/). It adds its own colours, type, templates and editable sections, and leaves the basics to the parent.

## Run it locally

You need Docker and Node.js.

```bash
npm install
npm start
npm run seed
```

Open http://localhost:8888. The admin is at `/wp-admin`, with the standard wp-env login (`admin` / `password`). Use it on your own computer only.

`npm run seed` adds the products, pages and demo checkout. Running it again updates them and overwrites edits made to those same items in the admin. Run it after changing `.wp-env.json` too, because wp-env then empties the uploads folder.

`npm test` checks the configurator's prices, choices and orders against a real cart. It removes everything it creates.

## The configurator

`plugins/uthan-configurator` lets shoppers choose a size and materials, with a drawing, price and measurements that follow each choice.

- The browser sends only the names of the chosen options. The server checks them and works out the price, so a changed request can't change what's charged.
- Choices stay with the item through the cart, checkout, order and "order again".
- If an option is withdrawn, items using it leave the cart and the shopper is told why.
- Shop staff edit options under **Products > Edit > Configurator**.
- Options are normal form fields, so buying also works without JavaScript.

## The browser demo

`npm run demo` packs the store into `playground/uthan-demo.zip`, which [WordPress Playground](https://wordpress.org/playground/) can open without a server. Run it again after changing the theme, plugin or sample content, and commit the new file.

[Open the full store in your browser](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/Purab2001/uthan/configurator-plugin/playground/uthan-demo.zip)

To try it on your own computer first (needs Node.js 24.18 or later):

```bash
npx @wp-playground/cli@3.1.72 server --blueprint=playground/uthan-demo.zip
```

The first start is slow, because it downloads and installs WordPress and WooCommerce.

## What's where

| Path | What it holds |
|---|---|
| `themes/uthan-child/theme.json` | Colours, fonts, sizes and spacing |
| `themes/uthan-child/patterns/` | Header, footer, hero, featured pieces, materials and quote banner |
| `themes/uthan-child/templates/` | Home, shop, product, cart, checkout and page layouts |
| `themes/uthan-child/style.css` | The few styles theme.json can't express |
| `plugins/uthan-configurator/` | Product options, live drawings, pricing and tests |
| `playground/` | Setup steps for the browser demo |
| `scripts/seed.php` | Sample products, pages and store settings |

## Credits

Anek Latin and Hind Siliguri are used under the SIL Open Font License. Illustrations were made for this project.
