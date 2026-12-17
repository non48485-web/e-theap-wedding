import defaultTheme from 'tailwindcss/defaultTheme';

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
                sans: ['"Kantumruy Pro"', '"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                khmer: ['"Kantumruy Pro"', '"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                moul: ['"Moul"', 'serif'],
                display: ['"Playfair Display"', '"Moul"', 'serif'],
            },
            animation: {
                'spin-slow': 'spin 8s linear infinite',
                'float-gentle': 'floatGentle 4s ease-in-out infinite',
            },
            keyframes: {
                floatGentle: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-6px)' },
                },
            },
        },
    },
    plugins: [],
};
