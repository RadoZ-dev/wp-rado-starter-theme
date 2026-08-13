import { defineConfig } from "vite";
import { resolve } from "path";
import { fileURLToPath } from "url";
import { readdirSync, existsSync } from "fs";
import { createHash } from "crypto";

const __dirname = fileURLToPath(new URL(".", import.meta.url));
const blocksDir = resolve(__dirname, "blocks");

// @wordpress/block-editor  →  wp.blockEditor
function wpGlobal(id) {
  if (id === "react") return "React";
  if (id === "react-dom") return "ReactDOM";
  const name = id.replace("@wordpress/", "");
  return "wp." + name.replace(/-([a-z])/g, (_, l) => l.toUpperCase());
}

// @wordpress/block-editor  →  wp-block-editor
function wpHandle(id) {
  if (id === "react") return "react";
  if (id === "react-dom") return "react-dom";
  return id.replace("@wordpress/", "wp-");
}

// Discover blocks that have an index.js entry point
function getBlockEntries() {
  if (!existsSync(blocksDir)) return {};

  return Object.fromEntries(
    readdirSync(blocksDir, { withFileTypes: true })
      .filter((d) => d.isDirectory())
      .filter(({ name }) => existsSync(resolve(blocksDir, name, "index.js")))
      .map(({ name }) => [
        `${name}/build/index`,
        resolve(blocksDir, name, "index.js"),
      ])
  );
}

// Generates a <entry>.asset.php alongside each built block script.
// WordPress reads this file to resolve script dependencies and bust caches.
function wpAssetPlugin() {
  return {
    name: "wp-asset-php",
    generateBundle(_, bundle) {
      for (const [fileName, chunk] of Object.entries(bundle)) {
        if (chunk.type !== "chunk" || !fileName.endsWith("index.js")) continue;

        // Collect @wordpress/* / react externals imported by this chunk
        const deps = new Set();
        for (const moduleId of chunk.moduleIds ?? []) {
          const info = this.getModuleInfo(moduleId);
          for (const imp of info?.importedIds ?? []) {
            if (imp.startsWith("@wordpress/") || imp === "react" || imp === "react-dom") {
              deps.add(wpHandle(imp));
            }
          }
        }

        const version = createHash("md5").update(chunk.code).digest("hex").slice(0, 8);
        const depsPhp = [...deps].map((d) => `'${d}'`).join(", ");

        this.emitFile({
          type: "asset",
          fileName: fileName.replace(/\.js$/, ".asset.php"),
          source: `<?php return array( 'dependencies' => array( ${depsPhp} ), 'version' => '${version}' );`,
        });
      }
    },
  };
}

const entries = getBlockEntries();

if (Object.keys(entries).length === 0) {
  console.log("No blocks found in blocks/ — skipping build.");
  process.exit(0);
}

export default defineConfig(({ mode }) => {
  const isDev = mode === "development";

  return {
    plugins: [wpAssetPlugin()],
    build: {
      outDir: "blocks",
      emptyOutDir: false,
      sourcemap: isDev,
      minify: isDev ? false : "esbuild",
      rollupOptions: {
        input: entries,
        external: /^@wordpress\/|^react(-dom)?$/,
        output: {
          // blocks/my-block/build/index.js
          entryFileNames: "[name].js",
          chunkFileNames: "chunks/[name]-[hash].js",
          // Route CSS back into the originating block's build/ folder
          assetFileNames: (assetInfo) => {
            const src = (assetInfo.originalFileNames ?? [])[0] ?? "";
            const match = src.match(/blocks[/\\]([^/\\]+)[/\\]/);
            if (match && assetInfo.name?.endsWith(".css")) {
              return `${match[1]}/build/[name][extname]`;
            }
            return "[name][extname]";
          },
          globals: (id) => wpGlobal(id),
        },
      },
    },
  };
});
