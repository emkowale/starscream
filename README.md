# Starscream — WooCommerce theme for The Bear Traxs

[![Release](https://img.shields.io/github/v/release/emkowale/starscream?display_name=tag)](https://github.com/emkowale/starscream/releases)
[![Last commit](https://img.shields.io/github/last-commit/emkowale/starscream)](https://github.com/emkowale/starscream/commits/main)
[![Issues](https://img.shields.io/github/issues/emkowale/starscream)](https://github.com/emkowale/starscream/issues)

A lightweight, modular WooCommerce theme for **The Bear Traxs** and affiliates. Starscream favors **small files (≤100 lines)** and “**add-only**” development so live sites can adopt new behavior safely.

> WP 6.0+ (tested 6.6) • PHP 7.4+  
> Update URI: `https://github.com/emkowale/starscream`

---

## Features

- WooCommerce-first templates & image sizes  
- Customizer-driven palette/typography (CSS vars like `--accent-color`)  
- Navigation:
  - Desktop tab layout (layout only; colors from your options)
  - Mobile hamburger with **full-screen** overlay
- Product UX:
  - **Variations:** single-choice/internal attrs auto-select & row hidden (keeps native `<select>` so “Add to Cart” works)
  - **Gallery:** lightbox disabled; hover zoom retained; main image clicks do nothing
- GitHub releases → **update notices** on affiliate sites
- Auto-generated **CHANGELOG.md** (via GitHub Actions + git-cliff)
- Popup Store employee coupon support, tied to the Popup Store schedule

---

## Install

```bash
# In wp-content/themes
git clone https://github.com/emkowale/starscream.git
# If Git complains about dubious ownership (root environments):
git config --global --add safe.directory "/absolute/path/to/wp-content/themes/starscream"
```

Activate **Starscream** (or a **starscream-child**) in WP Admin.

---

## Child theme

```
wp-content/themes/
├─ starscream/          # this repo
└─ starscream-child/    # per-site overrides (preferred)
```

All includes use `starscream_locate()` so the child version wins automatically.

## Popup Store employee coupon

In **Appearance → Customize → Popup Store**, set the shared employee coupon code. Configure that WooCommerce coupon as a `$300` fixed-cart discount. When the Popup Store is enabled and before its closing time, the banner advertises the code, and cart/checkout show the remaining discount on the current order. The code is rejected while the Popup Store is off or after it closes.

For a QR link that applies the configured code, add `?btx_employee_coupon=CODE` to the store URL. If the cart is empty, Starscream holds the coupon in the shopper's session and applies it when their first item is added. The shared code can be redeemed on multiple separate orders while the Popup Store is active; this does not track an individual employee's lifetime allowance.

---

## Included modules (add-only)

- **Nav base**: `inc/enqueue/nav-lite.php` + `assets/css/nav-lite.css`  
- **Nav tabs**: `inc/enqueue/nav-tabs.php` + `assets/css/nav-tabs.css`  
- **Nav layout** (menu under logo; mobile overlay):  
  `inc/enqueue/nav-layout.php` + `assets/css/nav-layout.css` + `assets/js/nav-lite.js`  
- **Menu injection** (if header lacks nav):  
  `inc/theme/menus-lite.php` + `inc/inject/nav-output.php`  
- **Variations UX**: `inc/woo/variations-lite.php` + `assets/js/woo-variations-lite.js`  
- **Gallery quiet**: `inc/woo/gallery-quiet.php` +  
  `assets/css/product-gallery-quiet.css` + `assets/js/product-gallery-quiet.js`

All CSS is color-agnostic and respects your Starscream options via CSS variables.

---

## Updates from GitHub

1. Bump `Version:` in `style.css` (e.g. `1.4.40`)  
2. Tag & release:
   ~~~bash
   git add -A
   git commit -m "chore(release): v1.4.40"
   git tag -a v1.4.40 -m "v1.4.40"
   git push && git push --tags
   ~~~
3. Publish a GitHub Release for that tag.  
   Affiliate sites will see the update (or “Check again” in Dashboard → Updates).

---

## Changelog automation

Add once to the repo:

```
.github/workflows/changelog.yml   # generates CHANGELOG.md on push/release
.gitcliff.toml                    # formatting rules
CHANGELOG.md                      # placeholder (auto-updated)
```

Use Conventional Commits (`feat:`, `fix:`, `docs:`, `chore:`…) for nice grouping.

---

## Project layout

```
starscream/
├─ assets/
│  ├─ css/ (nav-lite.css, nav-tabs.css, nav-layout.css, product-gallery-quiet.css)
│  └─ js/  (nav-lite.js, woo-variations-lite.js, product-gallery-quiet.js)
├─ inc/
│  ├─ admin/ enqueue/ frontend/ frontpage/ inject/ lib/ theme/ woo/
├─ template-parts/
├─ functions.php
├─ style.css
└─ README.md
```

---

## Contributing

- Keep modules ≤100 lines  
- Prefer “add-only” files + `starscream_require('inc/...')`  
- Clear caches after CSS/JS changes (Autoptimize, page cache)

---

## License

See `LICENSE` (or add one).
