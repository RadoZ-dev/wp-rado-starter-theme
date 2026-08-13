import { defineConfig } from "vite";
import { resolve } from "path";
import { fileURLToPath } from "url";

const __dirname = fileURLToPath(new URL(".", import.meta.url));

export default defineConfig(({ mode }) => {
  const isDev = mode === "development";

  return {
    build: {
      outDir: "assets/public/dist",
      emptyOutDir: true,
      sourcemap: isDev,
      minify: isDev ? false : "esbuild",
      rollupOptions: {
        input: {
          theme: resolve(__dirname, "assets/public/src/js/default.js"),
          "theme-admin": resolve(__dirname, "assets/admin/src/scss/theme-admin.scss"),
        },
        output: {
          entryFileNames: "js/[name].min.js",
          chunkFileNames: "js/chunks/[name].min.js",
          assetFileNames: (assetInfo) => {
            if (assetInfo.name?.endsWith(".css")) return "css/[name].min.css";
            if (/\.(png|jpe?g|gif|svg|webp|ico)$/.test(assetInfo.name ?? "")) return "img/[name][extname]";
            return "[name][extname]";
          },
        },
      },
    },
    // PostCSS (Tailwind + Autoprefixer) is picked up from postcss.config.js automatically
  };
});
