/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './resources/views/**/*.blade.php',
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#2563EB', // biru — sesuai tema yang diminta
          50: '#eff6ff',
          600: '#2563EB',
          700: '#1d4ed8',
        },
      },
    },
  },
  plugins: [],
}
