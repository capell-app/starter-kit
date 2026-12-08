<?php

declare(strict_types=1);

use App\Providers\Filament\AdminPanelProvider;
use Filament\Panel;
use Illuminate\Support\Facades\File;

// Without a built Filament theme the Capell Admin views use Tailwind classes that no stylesheet
// contains, so icons render at their natural size. The panel loads the Vite theme once the build
// has produced it. Registering it before then makes Filament throw on a missing manifest entry,
// so a project that has not run the frontend build yet must keep Filament's stock styles.
beforeEach(function (): void {
    $this->manifest = public_path('build/manifest.json');
    $this->original = is_file($this->manifest) ? file_get_contents($this->manifest) : null;
});

afterEach(function (): void {
    $this->original === null ? File::delete($this->manifest) : File::put($this->manifest, $this->original);
});

function adminPanelWithManifest(?array $manifest): Panel
{
    $path = public_path('build/manifest.json');
    File::ensureDirectoryExists(dirname($path));
    $manifest === null ? File::delete($path) : File::put($path, json_encode($manifest));

    return (new AdminPanelProvider(app()))->panel(Panel::make());
}

it('registers the admin theme once the build contains it', function (): void {
    $panel = adminPanelWithManifest([
        'resources/css/filament/admin/theme.css' => ['file' => 'assets/theme-test.css', 'isEntry' => true],
    ]);

    expect($panel->getViteTheme())->toBe('resources/css/filament/admin/theme.css');
});

it('keeps the stock admin styles before the frontend has been built', function (): void {
    expect(adminPanelWithManifest(null)->getViteTheme())->toBeNull()
        ->and(adminPanelWithManifest(['resources/css/capell/frontend.css' => ['file' => 'assets/frontend.css']])->getViteTheme())->toBeNull();
});

it('ships the theme stylesheet that scans Capell package views and builds it with Vite', function (): void {
    expect(file_get_contents(base_path('resources/css/filament/admin/theme.css')))
        ->toContain("@source '../../../../vendor/capell-app/*/resources/views/**/*.blade.php';")
        ->and(file_get_contents(base_path('vite.config.js')))->toContain('resources/css/filament/admin/theme.css');
});
