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
                sans: ['Inter', 'Open Sans', ...defaultTheme.fontFamily.sans],
                serif: ['Merriweather', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                // Philippine Flag Colors
                'ph-blue': '#0038A8',
                'ph-red': '#CE1126', 
                'ph-yellow': '#FCD116',
                
                // Manila City Branding
                'manila-blue': '#003366',
                'manila-gold': '#FFD700',
                'manila-gray': '#4B5563',
                
                // Government Primary Palette (Philippine Blue)
                'gov-primary': {
                    50: '#f0f4ff',
                    100: '#e0e7ff',
                    200: '#c7d2fe',
                    300: '#a5b4fc',
                    400: '#818cf8',
                    500: '#0038A8', // Main Philippine Blue
                    600: '#002d87',
                    700: '#002366',
                    800: '#001845',
                    900: '#000d24',
                    950: '#000612',
                },
                
                // Government Secondary Palette (Philippine Red)
                'gov-secondary': {
                    50: '#fef2f2',
                    100: '#fee2e2',
                    200: '#fecaca',
                    300: '#fca5a5',
                    400: '#f87171',
                    500: '#CE1126', // Main Philippine Red
                    600: '#a50e1f',
                    700: '#7c0b18',
                    800: '#530711',
                    900: '#2a040a',
                    950: '#150203',
                },
                
                // Government Accent Palette (Philippine Yellow)
                'gov-accent': {
                    50: '#fffef0',
                    100: '#fffce0',
                    200: '#fff9c2',
                    300: '#fff395',
                    400: '#ffeb68',
                    500: '#FCD116', // Main Philippine Yellow
                    600: '#d6b012',
                    700: '#b1900e',
                    800: '#8c700a',
                    900: '#465006',
                    950: '#232803',
                },
                
                // Success, Warning, Danger
                success: {
                    50: '#f0fdf4',
                    100: '#dcfce7', 
                    200: '#bbf7d0',
                    300: '#86efac',
                    400: '#4ade80',
                    500: '#22c55e',
                    600: '#16a34a',
                    700: '#15803d',
                    800: '#166534',
                    900: '#14532d',
                    950: '#052e16',
                },
                warning: {
                    50: '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a', 
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                    950: '#451a03',
                },
                danger: {
                    50: '#fef2f2',
                    100: '#fee2e2',
                    200: '#fecaca',
                    300: '#fca5a5', 
                    400: '#f87171',
                    500: '#ef4444',
                    600: '#dc2626',
                    700: '#b91c1c',
                    800: '#991b1b',
                    900: '#7f1d1d',
                    950: '#450a0a',
                },
            },
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
                '128': '32rem',
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'slide-up': 'slideUp 0.3s ease-out',
                'bounce-subtle': 'bounceSubtle 2s infinite',
                'pulse-slow': 'pulse 3s infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(100%)' },
                    '100%': { transform: 'translateY(0)' },
                },
                bounceSubtle: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-5px)' },
                },
            },
            boxShadow: {
                'soft': '0 2px 8px rgba(0, 0, 0, 0.06), 0 1px 3px rgba(0, 0, 0, 0.1)',
                'medium': '0 4px 12px rgba(0, 0, 0, 0.1), 0 2px 6px rgba(0, 0, 0, 0.06)',
                'strong': '0 8px 25px rgba(0, 0, 0, 0.15), 0 4px 10px rgba(0, 0, 0, 0.1)',
                'gov': '0 4px 14px 0 rgba(0, 56, 168, 0.15)',
                'gov-lg': '0 8px 25px 0 rgba(0, 56, 168, 0.2)',
            },
            backdropBlur: {
                xs: '2px',
            },
        },
    },

    plugins: [forms],
};
