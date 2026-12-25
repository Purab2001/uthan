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

`npm run seed` adds the products, pages and demo checkout. Running it again updates them and overwrites edits made to those same items in the admin.

## What's where

| Path | What it holds |
|---|---|
| `themes/uthan-child/theme.json` | Colours, fonts, sizes and spacing |
| `themes/uthan-child/patterns/` | Header, footer, hero, featured pieces, materials and quote banner |
| `themes/uthan-child/templates/` | Home, shop, product, cart, checkout and page layouts |
| `themes/uthan-child/style.css` | The few styles theme.json can't express |
| `scripts/seed.php` | Sample products, pages and store settings |

## Credits

Anek Latin and Hind Siliguri are used under the SIL Open Font License. Illustrations were made for this project.
