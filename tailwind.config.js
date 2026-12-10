import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                serif: ['Instrument Serif', ...defaultTheme.fontFamily.serif],
                mono: ['IBM Plex Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                canvas: '#F5F3FA',
                brand: {
                    50: '#F5F2FF',
                    100: '#EDE7FF',
                    200: '#DCD2FF',
                    300: '#C3B1FE',
                    400: '#A084F8',
                    500: '#7F5AF0',
                    600: '#6C46E0',
                    700: '#5A35C4',
                    800: '#4A2CA0',
                    900: '#3D2683',
                },
                accent: {
                    50: '#FFF1F7',
                    100: '#FFE4F0',
                    200: '#FECDD3',
                    400: '#F472B6',
                    500: '#EF4F9B',
                    600: '#DB2777',
                    700: '#BE185D',
                },
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 10px 30px -18px rgb(76 29 149 / 0.25)',
            },
        },
    },

    plugins: [forms],
};
