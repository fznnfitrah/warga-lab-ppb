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
                forest: {
                    950: '#0D1F17',
                    900: '#132A13',
                    800: '#1B4332',
                    700: '#2D6A4F',
                    600: '#40916C',
                    100: '#D8F3DC',
                    50: '#F3F7F2',
                },
                bone: '#F5F7F2',
                ink: '#111814',
                limecard: '#D9F99D',
                sunbadge: '#FDE68A',
                coralbadge: '#FCA5A5',
                mintbadge: '#86EFAC',
            },
            boxShadow: {
                brutal: '4px 4px 0px #0D1F17',
                'brutal-sm': '2px 2px 0px #0D1F17',
                'brutal-lg': '6px 6px 0px #0D1F17',
                'brutal-forest': '4px 4px 0px #1B4332',
            },
        },
    },

    plugins: [forms],
};