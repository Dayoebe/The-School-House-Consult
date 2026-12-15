/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        navy: '#142D3A',
        orange: '#C49A62',
        ink: '#292D32',
        muted: '#737B80',
        soft: '#F2F1EC',
        line: '#E5E4DF',
        cream: '#F7F6F2',
        teal: '#344B50',
        coral: '#A87452',
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        display: ['Cormorant Garamond', 'Georgia', 'serif'],
      },
    },
  },
  plugins: [],
};
