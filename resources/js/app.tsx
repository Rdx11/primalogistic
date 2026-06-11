import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import { initializeTheme } from '@/hooks/use-appearance';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: async (name) => {
        const pages = import.meta.glob('./Pages/**/*.{jsx,tsx}');
        const importPage = pages[`./Pages/${name}.jsx`] || pages[`./Pages/${name}.tsx`];
        return importPage ? await importPage() : Promise.reject(new Error(`Page not found: ${name}`));
    },
    setup({ el, App, props }) {
        const root = createRoot(el);
        root.render(<App {...props} />);
    },
});

// Initialize theme (dark/light mode)
initializeTheme();
