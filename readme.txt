=== Rado Theme ===

Contributors: zdravkovicradoslav
Tags: custom-background, custom-logo, custom-menu, featured-images, threaded-comments, translation-ready, block-styles, wide-blocks

Requires at least: 6.3
Tested up to: 6.5
Requires PHP: 8.0
Stable tag: 2.0.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Modern WordPress starter theme built with Vite, Tailwind CSS, and ACF Blocks.

== Description ==

Rado Theme is a modern, hybrid WordPress starter theme for professional projects.

Features:
* Vite build system (fast dev/watch/build with HMR-ready setup)
* Tailwind CSS — utility-first styling, zero unused CSS in production
* ACF Blocks — PHP-rendered Gutenberg blocks styled with Tailwind
* Gutenberg block editor support (wide alignment, editor styles, theme.json)
* PSR-4 autoloaded PHP classes (Composer)
* ACF Options Page integration

== Installation ==

1. Upload the theme folder to /wp-content/themes/
2. Run `npm install` then `npm run build` inside the theme folder
3. Activate the theme in Appearance > Themes

== Build Commands ==

* `npm run dev`   — development build (sourcemaps, unminified)
* `npm run build` — production build (minified, no sourcemaps)
* `npm run watch` — watch mode, rebuilds on file save

== Adding Blocks ==

Create a folder in blocks/ with a block.json (and optionally an
index.js editor script and render.php template) — it is registered
automatically on init. Run `npm run build:blocks` to bundle editor
scripts. For ACF-powered blocks, point the render template at a file
in template-parts/blocks/. Use Tailwind classes freely — the content
glob in tailwind.config.js scans all PHP files automatically.

== Changelog ==

= 2.0.0 =
* Replaced Grunt with Vite
* Replaced Bootstrap with Tailwind CSS
* Added theme.json and full Gutenberg block editor support
* Cleaned up all _s / Underscores dependencies

= 1.0.0 =
* Initial release based on Underscores starter theme
