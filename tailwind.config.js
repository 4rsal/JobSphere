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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Sora', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    50: '#eef2f7',
                    100: '#d3ddea',
                    600: '#1c3a5e',
                    700: '#152c48',
                    800: '#10233f',
                    900: '#0a1729',
                },
                emerald: {
                    50: '#e9f9f2',
                    100: '#c7f0dd',
                    500: '#12b981',
                    600: '#0f9d74',
                    700: '#0c7e5d',
                },
                amber: {
                    100: '#fdecd2',
                    500: '#ea7317',
                    600: '#c8600f',
                },
            },
        },
    },

    plugins: [forms],
};
