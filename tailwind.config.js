/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./src/**/*.{js,jsx,ts,tsx}"],
  theme: {
    container: {
      center: true,
      padding: {
        DEFAULT: "1rem",
        sm: "2rem",
        lg: "4rem",
        xl: "5rem",
        "2xl": "6rem",
      },
      fontFamily: {
        BRFirma: ["BR-Firma", "sans-serif"],
      },
    },
    extend: {
      backgroundImage: {
        "about-us-banner":
          "url('/src/assests/images/AboutPage/about-us-hero-banner.webp')",
      },
    },
  },
  // plugins: [],
  // plugins: [require('@tailwindcss/forms')],
};
