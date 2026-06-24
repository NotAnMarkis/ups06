import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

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
                sans: ['Tahoma', 'Verdana', 'Geneva', ...defaultTheme.fontFamily.sans],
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
                    50: '#ECEAE0',
                },
            },
            boxShadow: {
                card: '3px 3px 0 0 #0F1419',
                cardHover: '6px 6px 0 0 #0F1419',
            },
            borderRadius: {
                xl2: '0px',
            },
        },
    },
    plugins: [forms],
};
