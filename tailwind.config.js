import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'pickwash-blue': '#1B85E7', // Exact Logo Blue
                'pickwash-dark': '#1063B0',
                'pickwash-light': '#F0F7FF',
            },
            borderRadius: {
                'app': '1.5rem', 
            },
            boxShadow: {
                'app': '0 20px 25px -5px rgba(27, 133, 231, 0.1), 0 10px 10px -5px rgba(27, 133, 231, 0.04)',
            }
        },
    },

    plugins: [forms],
};