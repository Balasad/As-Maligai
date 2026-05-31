/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            },
            colors: {
                primary: {
                    DEFAULT: '#1D9E75',
                    dark:    '#00694C',
                    deeper:  '#085041',
                },
                surface: {
                    green: '#E1F5EE',
                },
                brand: {
                    bg:   '#F9F9F9',
                    muted:'#3D4943',
                },
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
        },
    },
    plugins: [],
}
