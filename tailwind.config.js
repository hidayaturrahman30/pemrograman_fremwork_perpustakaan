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
            colors: {
                brand: {
                    50: '#fff1f2',
                    100: '#ffe4e6',
                    500: '#f43f5e',
                    600: '#ed2939',
                    700: '#c81e2c',
                },
                ink: {
                    800: '#202126',
                    900: '#15161a',
                    950: '#101114',
                },
                aqua: {
                    400: '#00c8ed',
                    500: '#00b3d4',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', '"Figtree"', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                card: '0 10px 35px -12px rgba(15, 23, 42, 0.18)',
                glow: '0 12px 30px -10px rgba(237, 41, 57, 0.55)',
            },
            borderRadius: {
                '2xl': '1rem',
                '3xl': '1.5rem',
            },
        },
    },

    plugins: [forms],
};
