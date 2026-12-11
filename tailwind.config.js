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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                ui: ['Inter', ...defaultTheme.fontFamily.sans],
                display: [
                    'Plus Jakarta Sans',
                    ...defaultTheme.fontFamily.sans,
                ],
                serif: ['Instrument Serif', ...defaultTheme.fontFamily.serif],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                canvas: '#F4F6F9',
                brand: {
                    50: '#EFF4FF',
                    100: '#DBEAFE',
                    200: '#BFD6FF',
                    300: '#8AB4FF',
                    400: '#3D82F0',
                    500: '#0052CC',
                    600: '#0047B3',
                    700: '#003B99',
                    800: '#003380',
                    900: '#002966',
                },
                accent: {
                    50: '#F0FDF4',
                    100: '#DCFCE7',
                    200: '#BBF7D0',
                    400: '#4ADE80',
                    500: '#16A34A',
                    600: '#166534',
                    700: '#14532D',
                },
                status: {
                    available: '#DCFCE7',
                    'available-ink': '#166534',
                    pending: '#FEF3C7',
                    'pending-ink': '#92400E',
                    booked: '#DBEAFE',
                    'booked-ink': '#1E40AF',
                    maintenance: '#F1F5F9',
                    'maintenance-ink': '#64748B',
                },
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 10px 30px -18px rgb(0 82 204 / 0.25)',
            },
        },
    },

    plugins: [forms],
};
