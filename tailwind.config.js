/** @type {import("tailwindcss").Config} */
export default {
  content: [
    "./*.php",
    "./template-parts/**/*.php",
    "./src/**/*.php",
    "./blocks/**/*.{php,js,jsx}",
    "./assets/public/src/js/**/*.js",
    "!./vendor/**",
    "!./blocks/**/build/**",
  ],
  theme: {
    extend: {},
    container: {
      center: true,
      padding: {
        DEFAULT: "1rem",
        sm:      "1.5rem",
        lg:      "2rem",
      },
    },
  },
  plugins: [],
};
