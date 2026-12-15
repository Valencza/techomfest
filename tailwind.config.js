
/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                wellbeing: {
                    background: '#F7F8F4',
                    sage: '#DCE8DC',
                    muted: '#78947B',
                    forest: '#263B32',
                    charcoal: '#343C37',
                },
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
