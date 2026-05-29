import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: "class",
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                "primary": "#8b001a", // Deep red from logo
                "on-primary": "#ffffff",
                "background": "#0a0a0a",
                "surface": "#121212",
                "on-surface": "#e5e2e1",
                "outline": "#331a1d",
                "primary-container": "#8b001a",
                "on-primary-container": "#ffffff",
                "surface-variant": "#1a1a1a",
                "on-surface-variant": "#8b001a",
                // Mapeo retrocompatible de la interfaz anterior para no romper nada abruptamente
                brand: "#8b001a",
                "surface-2": "#1a1a1a",
                "surface-3": "#331a1d",
                "text": "#e5e2e1",
                "text-muted": "#9e9e9e",
            },
            borderRadius: {
                DEFAULT: "0.125rem",
                lg: "0.25rem",
                xl: "0.5rem",
                full: "0.75rem"
            },
            spacing: {
                "gutter": "16px",
                "base": "8px",
                "margin-mobile": "16px",
                "margin-desktop": "32px",
                "touch-target": "48px"
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                "headline-md": ["Montserrat"],
                "headline-lg-mobile": ["Montserrat"],
                "body-lg": ["Inter"],
                "headline-sm": ["Montserrat"],
                "headline-lg": ["Montserrat"],
                "body-md": ["Inter"],
                "label-md": ["Inter"],
                "label-lg": ["Inter"]
            },
            fontSize: {
                "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                "headline-lg-mobile": ["26px", {"lineHeight": "32px", "fontWeight": "700"}],
                "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                "label-md": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                "label-lg": ["14px", {"lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "600"}]
            }
        },
    },

    plugins: [forms],
};
