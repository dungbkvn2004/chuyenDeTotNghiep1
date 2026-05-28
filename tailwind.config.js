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
            keyframes: {
                'auth-card-enter': {
                    '0%': { opacity: '0', transform: 'translateY(1rem) scale(0.99)' },
                    '100%': { opacity: '1', transform: 'translateY(0) scale(1)' },
                },
                'auth-form-enter': {
                    '0%': { opacity: '0', transform: 'translateY(0.75rem)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'auth-social-enter': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                'auth-blob': {
                    '0%, 100%': { transform: 'scale(1)', opacity: '0.75' },
                    '50%': { transform: 'scale(1.06)', opacity: '1' },
                },
                'shop-fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(1.25rem)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'shop-fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                'shop-hero-img': {
                    '0%': { opacity: '0', transform: 'translateX(1.5rem) rotate(4deg) scale(0.96)' },
                    '100%': { opacity: '1', transform: 'translateX(0) rotate(3deg) scale(1)' },
                },
                'shop-listing-card': {
                    '0%': { opacity: '0', transform: 'translateY(0.6rem)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'shop-detail-cta': {
                    '0%': { transform: 'scale(1)' },
                    '50%': { transform: 'scale(1.02)' },
                    '100%': { transform: 'scale(1)' },
                },
                'shop-detail-pop': {
                    '0%': { transform: 'scale(1)' },
                    '45%': { transform: 'scale(1.2)' },
                    '100%': { transform: 'scale(1)' },
                },
                'shop-input-shake': {
                    '0%, 100%': { transform: 'translateX(0)' },
                    '20%': { transform: 'translateX(-6px)' },
                    '40%': { transform: 'translateX(6px)' },
                    '60%': { transform: 'translateX(-4px)' },
                    '80%': { transform: 'translateX(4px)' },
                },
            },
            animation: {
                'auth-card-enter': 'auth-card-enter 0.6s cubic-bezier(0.22, 1, 0.36, 1) both',
                'auth-form-enter': 'auth-form-enter 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both',
                'auth-social-enter': 'auth-social-enter 0.45s ease-out 0.2s both',
                'auth-blob': 'auth-blob 14s ease-in-out infinite',
                'shop-fade-up': 'shop-fade-up 0.7s cubic-bezier(0.22, 1, 0.36, 1) both',
                'shop-fade-in': 'shop-fade-in 0.6s ease-out both',
                'shop-hero-img': 'shop-hero-img 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.15s both',
                'shop-listing-card': 'shop-listing-card 0.45s cubic-bezier(0.22, 1, 0.36, 1) both',
                'shop-detail-cta': 'shop-detail-cta 0.35s ease-out',
                'shop-detail-pop': 'shop-detail-pop 0.45s cubic-bezier(0.34, 1.56, 0.64, 1)',
                'shop-input-shake': 'shop-input-shake 0.45s ease-in-out',
            },
        },
    },

    plugins: [forms],
};
