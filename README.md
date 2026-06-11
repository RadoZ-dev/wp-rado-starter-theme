# Rado Theme

A modern WordPress starter theme built with **Vite**, **Tailwind CSS** and **ACF Blocks**. Classic theme architecture (PHP templates) with first-class Gutenberg support — PSR-4 autoloaded classes, a `theme.json` design config, and a zero-config pipeline for custom blocks.

Based on [_s (underscores)](https://underscores.me/), modernized.

## Features

- ⚡ **Vite** build system — fast dev/watch builds, minified production output
- 🎨 **Tailwind CSS 3** — utility-first styling, unused classes purged in production
- 🧩 **Custom blocks pipeline** — drop a folder with a `block.json` into `blocks/` and it is auto-registered; the Vite blocks config bundles the editor JS and generates the `.asset.php` dependency files WordPress expects
- 🔧 **ACF integration** — Theme Settings options page and shortcode rendering in textarea fields (requires [ACF Pro](https://www.advancedcustomfields.com/))
- 🏗️ **PSR-4 PHP architecture** — clean, namespaced classes under `src/`, wired up via Composer's autoloader
- 📐 **theme.json** — color palette, font scale and layout sizes exposed to the block editor
- 🌍 **Translation-ready** — text domain `rado`, POT file included

## Requirements

| Tool | Version |
|---|---|
| WordPress | 6.3+ |
| PHP | 8.0+ |
| Node.js | 18+ |
| Composer | only needed for PHP linting — the runtime autoloader is committed |

## Installation

```bash
cd wp-content/themes
git clone https://github.com/RadoZ-dev/wp-rado-theme.git
cd wp-rado-theme

npm install
npm run build
```

Then activate **Rado Theme** under *Appearance → Themes*.

For the ACF features (Theme Settings page, ACF-powered blocks), install and activate **ACF Pro**. The theme works without it — those features simply stay inactive.

## Development

| Command | What it does |
|---|---|
| `npm run dev` | Development build (unminified, sourcemaps) |
| `npm run watch` | Rebuild theme CSS/JS on every save |
| `npm run build` | Production build (minified) |
| `npm run dev:blocks` | Development build of custom blocks |
| `npm run watch:blocks` | Rebuild blocks on every save |
| `npm run build:blocks` | Production build of custom blocks |
| `npm run build:all` | Production build of everything |

Theme source lives in `assets/public/src/` (front-end) and `assets/admin/src/` (wp-admin styles). Compiled files go to `assets/public/dist/` — never edit those by hand.

### Styling

Tailwind is configured in [tailwind.config.js](tailwind.config.js); it scans all PHP templates, `src/` classes and `blocks/` for class names. Add project-specific CSS in [assets/public/src/scss/theme.scss](assets/public/src/scss/theme.scss), preferably inside `@layer components`. The design tokens (colors, font sizes, content widths) exposed to the block editor live in [theme.json](theme.json).

## Creating a custom block

Create a folder in `blocks/` with a `block.json`:

```
blocks/
└── hero/
    ├── block.json
    ├── index.js        ← editor script (JSX welcome, @wordpress/* imports supported)
    └── render.php      ← server-side render template
```

`block.json` essentials:

```json
{
  "$schema": "https://schemas.wp.org/trunk/block.json",
  "apiVersion": 3,
  "name": "rado/hero",
  "title": "Hero",
  "category": "design",
  "editorScript": "file:./build/index.js",
  "render": "file:./render.php"
}
```

Then run `npm run build:blocks`. The blocks pipeline:

1. bundles `index.js` to `build/index.js`, treating `@wordpress/*`, `react` and `react-dom` as externals (they load from WordPress core),
2. generates `build/index.asset.php` with the detected script dependencies and a content-hash version,
3. routes any CSS imported from `index.js` into the block's `build/` folder.

Every folder in `blocks/` containing a `block.json` is registered automatically on `init` by [src/Blocks/Loader.php](src/Blocks/Loader.php) — no PHP registration code needed. For ACF-powered blocks, add the `acf` key to `block.json` per the [ACF docs](https://www.advancedcustomfields.com/resources/blocks/) and point `renderTemplate` at a file in `template-parts/blocks/`.

## PHP architecture

```
functions.php            → defines RADO_VERSION, boots RadoTheme\ThemeInit
src/
├── ThemeInit.php        → instantiates all theme services
├── Controllers/
│   └── Enqueue.php      → front-end / admin / block-editor asset loading
├── Blocks/
│   └── Loader.php       → auto-registers blocks from blocks/*/block.json
├── ACF/
│   └── ACFSettings.php  → ACF options page + textarea shortcode support
├── ThemeSettings/
│   ├── ThemeSetup.php   → theme supports, menus, widget area
│   ├── Customizer.php   → live-preview Customizer bindings
│   └── TemplateTags.php → post meta / thumbnail helpers for templates
└── Traits/
    └── Singleton.php
```

Add a new service by creating a class under `src/`, giving it the `Singleton` trait, hooking WordPress actions in its constructor, and adding one `YourClass::getInstance();` line to `ThemeInit`.

## Linting

PHP linting uses [WordPress Coding Standards](https://github.com/WordPress/WordPress-Coding-Standards) + [PHPCompatibilityWP](https://github.com/PHPCompatibility/PHPCompatibilityWP), configured in [phpcs.xml.dist](phpcs.xml.dist):

```bash
composer install   # installs phpcs + standards (dev only, not committed)
composer lint      # check
composer lint:fix  # auto-fix
```

## License

[GPL-2.0-or-later](LICENSE). Based on [_s](https://github.com/Automattic/_s) by Automattic.
