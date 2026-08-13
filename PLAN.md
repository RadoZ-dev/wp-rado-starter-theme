# Build System & UI Modernisation Plan

Two interconnected changes:
1. **Replace Grunt with ESBuild** — the current pipeline (Grunt + Browserify + Babel + Uglify) is slow and over-engineered for a theme. ESBuild does the same job in milliseconds with a single dependency.
2. **Replace Bootstrap with Tailwind CSS** — Bootstrap is bundled in full (~319 KB) but zero Bootstrap utilities or components are used in any template. Tailwind ships only the classes you reference.

As a follow-on, **ACF Blocks** (already scaffolded in `src/ACF/ACFRegisterBlocks.php`) become the natural way to build Gutenberg UI blocks — PHP-rendered, styled with Tailwind, no separate block JS pipeline needed.

---

## New toolchain overview

```
build.mjs (ESBuild script)
  ├── JS:  src/js/default.js  →  dist/js/theme.min.js
  └── CSS: src/scss/theme.scss (Sass → PostCSS → Tailwind → Autoprefixer) → dist/css/theme.min.css
```

npm scripts replace all Grunt commands:

| Old | New |
|---|---|
| `grunt dev` | `npm run dev` |
| `grunt` | `npm run build` |
| `grunt watch` | `npm run watch` |

---

## Files to Create

### `build.mjs` (replaces `Gruntfile.js`)

```js
import * as esbuild from 'esbuild';
import { sassPlugin } from 'esbuild-sass-plugin';
import postcss from 'postcss';
import tailwindcss from 'tailwindcss';
import autoprefixer from 'autoprefixer';

const isDev   = process.argv.includes('--dev');
const isWatch = process.argv.includes('--watch');

const postcssTransform = async (source) => {
  const { css } = await postcss([tailwindcss, autoprefixer]).process(source, { from: undefined });
  return css;
};

const ctx = await esbuild.context({
  // JS bundle
  entryPoints: ['assets/public/src/js/default.js'],
  bundle: true,
  minify: !isDev,
  sourcemap: isDev,
  outfile: 'assets/public/dist/js/theme.min.js',
  target: ['es2017'],
});

const cssCtx = await esbuild.context({
  // CSS bundle (SCSS → PostCSS → Tailwind → Autoprefixer)
  entryPoints: ['assets/public/src/scss/theme.scss'],
  bundle: true,
  minify: !isDev,
  sourcemap: isDev ? 'inline' : false,
  outfile: 'assets/public/dist/css/theme.min.css',
  plugins: [sassPlugin({ transform: postcssTransform })],
});

if (isWatch) {
  await ctx.watch();
  await cssCtx.watch();
  console.log('Watching for changes...');
} else {
  await ctx.rebuild();
  await cssCtx.rebuild();
  await ctx.dispose();
  await cssCtx.dispose();
}
```

### `tailwind.config.js`

```js
/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './**/*.php',
    '!./vendor/**',
    './assets/public/src/js/**/*.js',
    './assets/public/src/scss/**/*.scss',
  ],
  theme: {
    extend: {},
    container: {
      center: true,
      padding: '1rem',
    },
  },
  plugins: [],
};
```

`container.center: true` preserves the existing `.container` class used across all template PHP files — no PHP changes needed.

---

## Files to Modify

### `package.json`

**Remove** entirely:
- `dependencies`: `bootstrap`, `gsap`, `swiper` (GSAP and Swiper are not imported anywhere), `grunt`, `postcss-sass`
- `devDependencies`: all `grunt-*` packages, `@lodder/grunt-postcss`, `babelify`, `@babel/*`
- `"main": "Gruntfile.js"`

**Add** to `devDependencies`:
```json
"esbuild": "^0.20.0",
"esbuild-sass-plugin": "^3.0.0",
"tailwindcss": "^3.4.0",
"autoprefixer": "^10.4.0",
"postcss": "^8.4.0"
```

**Update** `scripts`:
```json
"scripts": {
  "dev":   "node build.mjs --dev",
  "build": "node build.mjs",
  "watch": "node build.mjs --dev --watch"
}
```

`core-js` stays — it's needed for the Babel polyfills already in the compiled bundle (or can be removed once ESBuild's `target` handles browser compat).

### `assets/public/src/scss/theme.scss`

Add Tailwind directives at the top (ESBuild + esbuild-sass-plugin compile SCSS first, then PostCSS processes `@tailwind`):

```scss
@tailwind base;
@tailwind components;
@tailwind utilities;

// Custom styles below
```

### `assets/public/src/js/default.js`

Remove the Bootstrap import:

```js
// Delete: import bootstrap from "bootstrap";
```

### `assets/admin/dist/css/theme-admin.min.css`

Admin styles are compiled from `assets/admin/src/scss/theme-admin.scss`. Add an admin CSS entry to `build.mjs` if admin styles also need the Tailwind pipeline — otherwise a separate small Sass compile step suffices.

---

## Files to Delete

| File | Reason |
|---|---|
| `Gruntfile.js` | Replaced by `build.mjs` |
| `eslintrc.json` | ESLint config can move to `package.json` `eslintConfig` field or `.eslintrc.json` (same file, just tidying) |

---

## ACF Blocks with Tailwind

The theme already has `src/ACF/ACFRegisterBlocks.php` scaffolded. To add a block:

1. Register it in `registerBlocks()`:
```php
acf_register_block_type([
    'name'            => 'hero',
    'title'           => __('Hero', 'rado'),
    'render_template' => get_template_directory() . '/template-parts/blocks/hero.php',
    'category'        => 'theme',
    'icon'            => 'cover-image',
    'keywords'        => ['hero', 'banner'],
]);
```

2. Create `template-parts/blocks/hero.php` using Tailwind classes:
```php
<?php $fields = get_fields(); ?>
<section class="relative py-24 bg-gray-900 text-white">
    <div class="container">
        <h1 class="text-5xl font-bold"><?php echo esc_html($fields['heading']); ?></h1>
    </div>
</section>
```

3. Tailwind scans `template-parts/blocks/*.php` via the `content` glob in `tailwind.config.js` — no extra config needed.

No JS block editor build pipeline required. ACF handles the editor UI; PHP renders the front end.

---

## No PHP Template Changes Required

All template files use `.container` — covered by Tailwind's `container` utility with `center: true`.

---

## Implementation Steps

```bash
# 1. Remove old node_modules and install new deps
rm -rf node_modules
npm install

# 2. Development build
npm run dev

# 3. Watch mode (rebuilds on file save)
npm run watch

# 4. Production build (minified, no source maps)
npm run build
```

---

## Verification

1. `npm install` completes without errors
2. `npm run dev` — both `theme.min.css` and `theme.min.js` are emitted
3. `theme.min.css` file size drops dramatically from ~319 KB (Bootstrap) to a few KB on a near-empty template
4. `.container` elements center correctly in the browser (verifies Tailwind container config)
5. Add `class="bg-red-500"` to `header.php` temporarily → `npm run dev` → confirm class appears in compiled CSS → revert
6. `npm run watch` — edit `theme.scss`, confirm CSS rebuilds in under 100 ms
