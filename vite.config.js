import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { capellViteInputs } from './vendor/capell-app/frontend/resources/js/capell-vite-inputs.js';

const inputs = capellViteInputs();

// Filament's admin panel reads this stylesheet through ->viteTheme() in AdminPanelProvider.
const adminTheme = 'resources/css/filament/admin/theme.css';

if (inputs.length === 0) {
    throw new Error(
        'Capell has not generated the frontend stylesheet inputs yet. Run "php artisan capell:frontend-after-install --apply", then build again.',
    );
}

export default defineConfig({
    plugins: [
        laravel({
            input: [...inputs, adminTheme],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
