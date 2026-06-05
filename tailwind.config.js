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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                kerjaku: {
                    primary: '#89A8B2',
                    secondary: '#B3C8CF',
                    neutral: '#E5E1DA',
                    bg: '#F1F0E8',
                    dark: '#3E4E54', // Kontras teks gelap
                }
            }
        },
    },

    plugins: [forms],
};
