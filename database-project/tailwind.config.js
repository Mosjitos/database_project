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
            colors: {
                background: "#112D4E",   // พื้นหลังหลักเข้ม
                card: "#3F72AF",         // การ์ด / กล่องฟ้า
                accent: "#DBE2EF",       // สีขอบอ่อน
                textLight: "#F9F7F7",    // ตัวอักษร
                button: "#3F72AF",       // ปุ่มหลัก
                buttonHover: "#DBE2EF",  // ปุ่ม hover
            },
        },
    },

    plugins: [forms],
};
