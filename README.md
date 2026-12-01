# Hinay Café

A WordPress concept project for a fictional café in Cebu: a custom classic theme and a companion plugin, with no page builder and no build step.

![Home page](themes/hinay-cafe/screenshot.png)

## The brief

A small café needs a site its staff can update without a developer: change today's prices, mark a dish as sold out, publish news and receive table requests.

## What it does

| Task | How |
| --- | --- |
| Update prices, mark items sold out | Menu Items screen, with sortable price and availability columns |
| Tell the café's story | Dedicated About template with a daily timeline filled with live prices, editable under Customize > About page |
| Show the menu | Home page menu board grouped by category, plus a **Café menu** block for any page or post |
| Reuse menu data elsewhere | `GET /wp-json/hinay/v1/menu?category=coffee` |
| Take table requests | `[hinay_reservation_form]`, stored privately, emailed and optionally sent to a webhook |
| Edit text, hours and photos | Appearance > Customize > Café content, with preview edit shortcuts |
| Share links | Description and Open Graph tags, skipped when a common SEO plugin is active |

## Decisions

- **Content lives in the plugin, presentation in the theme.** Switching themes keeps the menu and reservations.
- **One source for menu data.** The theme, block and REST endpoint all call `hinay_get_menu()`.
- **Server-rendered block.** Saved pages never show stale prices.
- **No build step.** The block editor script is plain JavaScript using the `wp.*` packages.
- **Progressive enhancement.** The menu and navigation work without JavaScript. Motion uses CSS and is switched off for visitors who prefer reduced motion.

## Security and privacy

- Nonce check, honeypot, server-side validation and an hourly limit on reservations
- Reservation records visible only to editors and administrators
- Only a hash of the visitor's IP address is kept, for one hour, for rate limiting
- Output is escaped, and the public REST endpoint returns menu data only

## Structure

    plugins/hinay-cafe-core
      includes/                     menu, REST route, reservations, settings
      blocks/menu/                  block.json, editor script, render and styles
    themes/hinay-cafe
      inc/                          setup, Customizer, helpers, link previews
      template-parts/               home page sections, post card
      templates/                    About page template
      patterns/                     block pattern
      *.php, style.css, theme.json  templates and styles
    tests/                          plugin logic tests
    .github/workflows/ci.yml        syntax checks and tests on PHP 7.4 and 8.3

## Install

1. Zip each folder under `plugins/` and `themes/`, or use the provided zip files.
2. In WordPress, upload and activate the plugin, then the theme.

Update the plugin before the theme when upgrading from version 1.

## Tests

    php tests/run.php

The tests use small stand-ins for WordPress functions. They check the plugin's logic and do not replace testing inside WordPress.

## Known limits

- The form's accepted times (8:00 AM to 8:00 PM) are set in code, separately from the displayed opening hours.
- "Sold out today" is cleared by hand.
- Fonts load from Google Fonts.
- Text is ready for translation in PHP, but no translation files are included.

## Note

Hinay Café is not a real business. The menu, prices and address are sample content.
