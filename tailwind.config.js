import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Lato', ...defaultTheme.fontFamily.sans],
                serif: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
            },
            // Same colors as the Home page
            colors: {
                cafe: {
                    dark: '#2B1A12',
                    brown: '#4A2A14',
                    accent: '#c8873a',
                    button: '#a96e2c',
                    cream: '#FAF3E6',
                },
            },
        },
    },

    plugins: [forms],
};
