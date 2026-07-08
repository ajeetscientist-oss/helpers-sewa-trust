<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'डैशबोर्ड (Dashboard)';

    protected static string $view = 'filament.pages.dashboard';

    public function getSubheading(): ?string
    {
        return now()->translatedFormat('l, d F Y') . ' — Helper Seva Trust Command Center';
    }

    // We override getWidgets to return empty array so that Filament doesn't auto-render
    // them at the bottom. We will render them manually in our custom Blade view.
    public function getWidgets(): array
    {
        return [];
    }
}
