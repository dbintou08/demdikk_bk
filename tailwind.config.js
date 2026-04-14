/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50:  '#3996d4',
          100: '#e0f2fe',
          500: '#0ea5e9',
          600: '#0284c7',
          700: '#0369a1',
          800: '#075985',
          900: '#0c4a6e',
        },
        demdikk: {
          green:  '#16a34a',
          orange: '#ea580c',
        }
      }
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}