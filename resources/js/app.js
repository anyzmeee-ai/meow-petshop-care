import { createIcons, icons } from 'lucide';

// Initialize icons automatically on DOM load
document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
});

// Provide a global function to re-render icons for dynamically added elements
window.createLucideIcons = () => {
    createIcons({ icons });
};
