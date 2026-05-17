/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./src/**/*.{php,html,js}", // all files inside src
  ],
  theme: {
    extend: {
      fontFamily: {
        baloo: ['"Baloo 2"', "sans-serif"],
        poppins: ['"Poppins"', "sans-serif"],
      },
    },
  },
  plugins: [require("daisyui")],
};
