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
        "404-background":
          "url('https://cdn.dribbble.com/users/285475/screenshots/2083086/dribbble_1.gif')",
      },
      boxShadow: {
        "blog-card": "rgba(0, 0, 0, 0.15) 0px 2px 8px",
      },
    },
  },
  // plugins: [],
  // plugins: [require('@tailwindcss/forms')],
};
