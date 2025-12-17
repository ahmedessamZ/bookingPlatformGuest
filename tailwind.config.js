import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./node_modules/flatpickr/dist/flatpickr.min.css",
        "./node_modules/@fortawesome/fontawesome-free/**/*.css",
        "./node_modules/material-design-icons/**/*.css",
        "./node_modules/flyonui/dist/js/*.js",
        "node_modules/preline/dist/*.js",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Poppins", ...defaultTheme.fontFamily.comns],
                poppins: ["Poppins", "sans-serif"],
                arabic: ["Tajawal", "sans-serif"],
            },
            colors: {
                primary: "#6366F1",
                BackgroundType: "#F0F4FF",
                background: "#FAFBFC",
                customgray: "#64748B",
                bordercard: "#E2E8F0",
                borderbutton: "#CBD5E1",
                subtitlecolor: "#475569",
                graypayment: "#94A3B8",
                black: "#0F172A",
                dark: "#020617",
                yellow: "#F59E0B",
                green: "#10B981",
                tagcolor: "#1E293B",
                reviews: "#EC4899",
                pendingbutton: "#FEF3C7",
                pendingbuttontext: "#6366F1",
            },
            fontSize: {
                sm: "13px",
                md: "15px",
                lg: "24px",
                tabs: "17px",
                dropdown: "14px",
            },
            borderWidth: {
                1: "1px",
            },
            borderRadius: {
                'xl': '1rem',
                '2xl': '1.5rem',
                '3xl': '2rem',
            },
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
                '128': '32rem',
            },
            boxShadow: {
                "custom-shadow": "0 8px 30px rgba(99, 102, 241, 0.12)",
                "card": "0 4px 20px rgba(0, 0, 0, 0.08)",
                "hover": "0 12px 40px rgba(99, 102, 241, 0.2)",
            },
        },
    },

    plugins: [
        forms,
        require("preline/plugin"),
        require("tailwindcss-rtl"),
        require("@tailwindcss/typography"),
    ],
};
