/** @type {import('tailwindcss').Config} */
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                display: ['Space Grotesk', 'sans-serif'],
            },
            colors: {
                brand: {
                    50:  '#eff6ff',
                    100: '#dbeafe',
                    500: '#2563EB',
                    600: '#1d4ed8',
                    700: '#1e40af',
                    900: '#0F172A',
                },
                success: '#10B981',
                warning: '#F59E0B',
                danger:  '#EF4444',
            },
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                'mesh-1': 'radial-gradient(at 0% 0%, rgba(37,99,235,0.25) 0px, transparent 50%), radial-gradient(at 100% 0%, rgba(16,185,129,0.18) 0px, transparent 50%), radial-gradient(at 100% 100%, rgba(245,158,11,0.18) 0px, transparent 50%), radial-gradient(at 0% 100%, rgba(239,68,68,0.15) 0px, transparent 50%)',
            },
            boxShadow: {
                glow: '0 0 40px -10px rgba(37,99,235,0.45)',
                card: '0 10px 30px -12px rgba(15,23,42,0.18)',
            },
            animation: {
                'fade-in':   'fadeIn 0.5s ease-out',
                'slide-up':  'slideUp 0.4s ease-out',
                'pulse-soft':'pulseSoft 2s ease-in-out infinite',
                'shimmer':   'shimmer 1.6s linear infinite',
            },
            keyframes: {
                fadeIn:    { '0%': { opacity: 0 }, '100%': { opacity: 1 } },
                slideUp:   { '0%': { transform: 'translateY(12px)', opacity: 0 }, '100%': { transform: 'translateY(0)', opacity: 1 } },
                pulseSoft: { '0%,100%': { opacity: 1 }, '50%': { opacity: 0.7 } },
                shimmer:   { '0%': { backgroundPosition: '-1000px 0' }, '100%': { backgroundPosition: '1000px 0' } },
            },
        },
    },
    plugins: [forms, typography],
};
