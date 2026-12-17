# Qahwa — a hand-coded WordPress theme and menu plugin

A small WordPress site for a specialty coffee shop in Mansoura: a custom theme written in PHP (no page builder, no theme framework) and a companion plugin that turns the menu into structured content.

**Live preview:** https://maimahmoud-dev.github.io/qahwa-wordpress-site/ - a static HTML build of the pages the theme renders (the same markup and CSS), published with GitHub Pages. It is a preview, not a running WordPress install: the cart-free site below is real WordPress + PHP, and the theme and plugin source in this repo is what runs it.

![Qahwa home page](screenshot-desktop-home.png)

## What is in here

| Folder | What it is |
| --- | --- |
| `qahwa/` | The theme: header, footer, front page, blog index, single post, page template, menu page template, 404, search form, responsive CSS, a little vanilla JS for the mobile nav. |
| `qahwa-menu/` | A menu plugin: a `qahwa_item` custom post type, a `qahwa_section` taxonomy, a price/note meta box with nonce and sanitising, an admin price column, the `[qahwa_menu]` shortcode, and a WP-CLI demo seeder. |
| `blueprint.json` | The WordPress Playground blueprint that builds the live demo from this repo. |
| the two zips at the repo root | Zipped theme and plugin, built from the folders above. The blueprint installs these. |

## The stack

- PHP 7.4+ (written against WordPress 6.4+, tested on 6.7)
- WordPress template hierarchy, `WP_Query`, custom post types, taxonomies, meta boxes, shortcodes, nonces, escaping, i18n functions
- CSS custom properties, CSS grid, one small vanilla JS file
- No Elementor, no page builder, no jQuery

## How to run it

**Option 1: the live demo.** Open the Playground link above. It boots WordPress in your browser and installs this theme and plugin from the repo.

**Option 2: locally with Playground CLI** (needs Node 24+):

```bash
npx @wp-playground/cli@latest server \
  --blueprint=blueprint.json \
  --mount=./qahwa:/wordpress/wp-content/themes/qahwa \
  --mount=./qahwa-menu:/wordpress/wp-content/plugins/qahwa-menu
```

**Option 3: a normal WordPress install.** Copy `qahwa` into `wp-content/themes/` and `qahwa-menu` into `wp-content/plugins/`, activate both, then run `wp qahwa-menu demo` to create the pages, three posts and seven menu items.

## What the plugin does

- **Menu items** are their own post type, so the cafe can add a drink without editing the page. Each item has a price (`_qahwa_price` post meta) and an optional note ("Vegan", "Contains nuts").
- **Sections** are a taxonomy (Espresso, Brew bar, Kitchen), so the menu prints in groups and a single group can be printed on its own with `[qahwa_menu section="espresso"]`.
- **The shortcode** prints escaped HTML: `[qahwa_menu]`. Prices go through `number_format_i18n()`, the currency comes from the `qahwa_menu_currency` filter.
- **Saving** checks the nonce, the autosave flag and `current_user_can( 'edit_post' )`, then sanitises the price to a decimal and drops anything that is not a number.
- **`wp qahwa-menu demo`** seeds the demo content, so the site can be rebuilt from scratch in one command.

## Screenshots

| Phone (390 px) | Desktop (1440 px) |
| --- | --- |
| ![Phone](screenshot-phone-home.png) | ![Desktop](screenshot-desktop-home.png) |

More: `screenshot-desktop-menu.png`, `screenshot-desktop-post.png`, `screenshot-phone-menu.png`.

## Notes

- The demo content, including the three blog cover images, is generated for this project. No stock photos.
- The theme has no customizer options on purpose: the brief was a small, readable theme, not a framework.
