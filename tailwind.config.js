import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    DEFAULT: '#FC8C12',
                    hover: '#E67D08',
                    soft: '#FFF4E5',
                },
                ink: {
                    900: '#0F1419',
                    700: '#2D3338',
                    500: '#6B7177',
                    300: '#EEF1F3',
                    100: '#E1E4E8',
                    50: '#F7F8FA',
                },
            },
            boxShadow: {
                card: '0 1px 2px rgba(15, 20, 25, .06), 0 1px 3px rgba(15, 20, 25, .04)',
                cardHover: '0 4px 16px rgba(15, 20, 25, .10)',
            },
            borderRadius: {
                xl2: '14px',
            },
        },
    },
    plugins: [forms],
};
