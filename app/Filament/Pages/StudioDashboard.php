<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Widgets\StudioSettingsWidget;
use Capell\Admin\Filament\Pages\CapellDashboard;
use Override;

/**
 * Capell's dashboard opens with each role's default widgets until a person saves a layout, so a widget
 * registered with registerDashboardFilamentWidget() stays off it. This page puts the studio settings on
 * everyone's dashboard; a person who hides it in Edit dashboard keeps it hidden.
 */
class StudioDashboard extends CapellDashboard
{
    #[Override]
    protected function pageDefaultWidgets(): array
    {
        return [StudioSettingsWidget::class];
    }
}
