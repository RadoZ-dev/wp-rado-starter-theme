/** @type {import("tailwindcss").Config} */
export default {
  content: [
    "./*.php",
    "./template-parts/**/*.php",
    "./src/**/*.php",
    "./assets/public/src/js/**/*.js",
    "!./vendor/**",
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
