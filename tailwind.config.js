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
                sans: ['Public Sans', 'ui-sans-serif', 'system-ui', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                serif: ['Georgia', '"Times New Roman"', 'Times', 'serif'],
            },
            colors: {
                brand: {
                    50: '#f1f7fe',
                    100: '#e0eefd',
                    200: '#c4dff9',
                    300: '#9ec9f5',
                    400: '#6ea9ec',
                    500: '#3f8be0',
                    600: '#176fc1',
                    700: '#0b58a2',
                    800: '#064480',
                    900: '#043260',
                    950: '#022040',
                },
                canvas: '#f4f6f9',
                surface: '#ffffff',
                sunken: '#eaeff4',
                line: '#d7dee6',
                ink: {
                    DEFAULT: '#131a22',
                    soft: '#363e47',
                    muted: '#565e68',
                },
                success: {
                    DEFAULT: '#036639',
                    bg: '#e7f9ec',
                    line: '#b9e4c6',
                },
                warning: {
                    DEFAULT: '#774f02',
                    bg: '#fff3e5',
                    line: '#efd3ac',
                },
                danger: {
                    DEFAULT: '#963730',
                    bg: '#ffefed',
                    line: '#fdc9c2',
                },
            },
            borderRadius: {
                xs: '4px',
            },
        },
    },

    plugins: [forms],
};
