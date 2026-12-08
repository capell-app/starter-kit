<?php

declare(strict_types=1);

use Filament\Facades\Filament;

// Without a built Filament theme the Capell Admin views use Tailwind classes that no stylesheet
// contains, so icons render at their natural size. The panel must load the Vite theme, and the
// theme file and its Vite input must ship in the repository so a fresh install builds it.
it('points the admin panel at a Vite theme that is committed and built', function (): void {
    $panel = Filament::getPanel('admin');

    expect($panel->getViteTheme())->toBe('resources/css/filament/admin/theme.css')
        ->and(base_path('resources/css/filament/admin/theme.css'))->toBeFile()
        ->and(file_get_contents(base_path('vite.config.js')))->toContain('resources/css/filament/admin/theme.css');
});

it('scans the Capell package views for admin classes', function (): void {
    expect(file_get_contents(base_path('resources/css/filament/admin/theme.css')))
        ->toContain("@source '../../../../vendor/capell-app/*/resources/views/**/*.blade.php';");
});

it('does not ignore the admin theme in git', function (): void {
    $ignored = shell_exec('git check-ignore resources/css/filament/admin/theme.css 2>&1 || true');

    expect(trim((string) $ignored))->toBe('');
});
