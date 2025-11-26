const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors:{
                'lion':"#aa8453",
                'lion-dark':"#937248",
                'errie-black':"#222222",
                'coyote':"#80633e",
                'platinum':"#e0e0e0",
                'nero':"#202020",
                'nero-dark':"#1e1e1e",
                'light-gray':"#e9e9e9",
            },
            fontFamily: {
                'barlow': ['Barlow', 'sans-serif'],
                'gilda': ['Barlow Condensed', 'sans-serif'],
                'mont': ['Gilda Display', 'serif'],
                'barlow-cond': ['Montserrat', 'sans-serif']
            }
        }
    },

    plugins: [require('@tailwindcss/forms')],
};
