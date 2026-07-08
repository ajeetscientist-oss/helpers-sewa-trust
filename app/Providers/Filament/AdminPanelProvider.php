<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // Inject custom stylesheet for Apple-grade redesign
        \Filament\Support\Facades\FilamentView::registerRenderHook(
            'panels::head.end',
            fn (): string => new \Illuminate\Support\HtmlString('
                <link rel="preconnect" href="https://fonts.googleapis.com">
                <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Noto+Sans+Devanagari:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
                <style>
                    /* Premium Apple-Grade Core CSS */
                    body, html, .fi-body {
                        font-family: "Outfit", "Noto Sans Devanagari", system-ui, sans-serif !important;
                        background-color: #faf9f6 !important;
                    }
                    /* Card Redesign */
                    .fi-wi-widget, .fi-ta, .fi-section, .fi-fo-section, .fi-modal-window, .fi-card {
                        border-radius: 18px !important;
                        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.015), 0 2px 10px rgba(0, 0, 0, 0.015) !important;
                        border: 1px solid rgba(0, 0, 0, 0.03) !important;
                        background: rgba(255, 255, 255, 0.95) !important;
                        backdrop-filter: blur(16px) !important;
                        overflow: hidden !important;
                        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
                    }
                    .fi-wi-widget:hover {
                        box-shadow: 0 8px 40px rgba(0, 0, 0, 0.03), 0 4px 16px rgba(0, 0, 0, 0.02) !important;
                        transform: translateY(-2px);
                    }
                    /* Stats Cards Grid spacing */
                    .fi-wi-stats-overview-stat {
                        border-radius: 14px !important;
                        background: #ffffff !important;
                        border: 1px solid rgba(0, 0, 0, 0.02) !important;
                        box-shadow: none !important;
                    }
                    /* Sidebar Apple-grade aesthetics */
                    .fi-sidebar {
                        background-color: rgba(248, 250, 252, 0.85) !important;
                        backdrop-filter: blur(24px) -webkit-backdrop-filter: blur(24px) !important;
                        border-right: 1px solid rgba(226, 232, 240, 0.7) !important;
                    }
                    .dark .fi-sidebar {
                        background-color: rgba(15, 23, 42, 0.75) !important;
                        border-right: 1px solid rgba(51, 65, 85, 0.4) !important;
                    }

                    /* Sidebar Header Styling */
                    .fi-sidebar-header {
                        background-color: transparent !important;
                        box-shadow: none !important;
                        border-bottom: 1px solid rgba(226, 232, 240, 0.5) !important;
                    }
                    .dark .fi-sidebar-header {
                        border-bottom: 1px solid rgba(51, 65, 85, 0.3) !important;
                    }
                    .fi-sidebar-header a, .fi-sidebar-header span {
                        font-weight: 800 !important;
                        letter-spacing: -0.03em !important;
                        color: #ea580c !important;
                    }
                    .dark .fi-sidebar-header a, .dark .fi-sidebar-header span {
                        color: #f59e0b !important;
                    }

                    /* Sidebar Item wrapper & items */
                    .fi-sidebar-item {
                        margin: 2px 0 !important;
                    }
                    .fi-sidebar-item-button {
                        border-radius: 12px !important;
                        margin: 1px 12px !important;
                        padding: 9px 12px !important;
                        color: #475569 !important;
                        border: 1px solid transparent !important;
                        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
                    }
                    .dark .fi-sidebar-item-button {
                        color: #94a3b8 !important;
                    }

                    /* Hover State */
                    .fi-sidebar-item-button:hover {
                        background-color: rgba(226, 232, 240, 0.6) !important;
                        border-color: rgba(226, 232, 240, 0.3) !important;
                        color: #0f172a !important;
                    }
                    .dark .fi-sidebar-item-button:hover {
                        background-color: rgba(51, 65, 85, 0.3) !important;
                        border-color: rgba(51, 65, 85, 0.2) !important;
                        color: #f8fafc !important;
                    }
                    .fi-sidebar-item-button:hover .fi-sidebar-item-icon {
                        color: #ea580c !important;
                        transform: scale(1.06);
                    }
                    .dark .fi-sidebar-item-button:hover .fi-sidebar-item-icon {
                        color: #f59e0b !important;
                    }

                    /* Icons default state */
                    .fi-sidebar-item-icon {
                        color: #64748b !important;
                        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
                    }
                    .dark .fi-sidebar-item-icon {
                        color: #475569 !important;
                    }

                    /* Active State Redesign */
                    .fi-sidebar-item-active {
                        background-color: transparent !important;
                        box-shadow: none !important;
                        border: none !important;
                    }
                    .fi-sidebar-item.fi-active .fi-sidebar-item-button {
                        background: linear-gradient(135deg, #ea580c, #f97316) !important;
                        border-color: rgba(234, 88, 12, 0.1) !important;
                        box-shadow: 0 4px 14px -1px rgba(234, 88, 12, 0.22), inset 0 1px 1px rgba(255, 255, 255, 0.15) !important;
                        color: #ffffff !important;
                    }
                    .dark .fi-sidebar-item.fi-active .fi-sidebar-item-button {
                        background: linear-gradient(135deg, #f97316, #f59e0b) !important;
                        box-shadow: 0 4px 14px -1px rgba(245, 158, 11, 0.22), inset 0 1px 1px rgba(255, 255, 255, 0.2) !important;
                        color: #1e1b4b !important;
                    }
                    .fi-sidebar-item.fi-active .fi-sidebar-item-label {
                        color: #ffffff !important;
                        font-weight: 600 !important;
                    }
                    .dark .fi-sidebar-item.fi-active .fi-sidebar-item-label {
                        color: #1e1b4b !important;
                        font-weight: 700 !important;
                    }
                    .fi-sidebar-item.fi-active .fi-sidebar-item-icon {
                        color: #ffffff !important;
                    }
                    .dark .fi-sidebar-item.fi-active .fi-sidebar-item-icon {
                        color: #1e1b4b !important;
                    }

                    /* Sidebar Groups iOS Typography */
                    .fi-sidebar-group {
                        padding: 8px 0 !important;
                    }
                    .fi-sidebar-group-button {
                        padding-left: 20px !important;
                        padding-right: 16px !important;
                    }
                    .fi-sidebar-group-label {
                        font-size: 10px !important;
                        font-weight: 700 !important;
                        text-transform: uppercase !important;
                        letter-spacing: 0.08em !important;
                        color: #94a3b8 !important;
                    }
                    .dark .fi-sidebar-group-label {
                        color: #475569 !important;
                    }
                    .fi-sidebar-group-icon {
                        color: #94a3b8 !important;
                    }
                    .dark .fi-sidebar-group-icon {
                        color: #475569 !important;
                    }
                    /* Headers & Typography */
                    h1, h2, h3, .fi-header-title {
                        letter-spacing: -0.02em !important;
                        font-weight: 700 !important;
                        color: #1e1b4b !important;
                    }
                    /* Form Controls */
                    input, select, textarea, .fi-fo-select, .fi-fo-text-input {
                        border-radius: 10px !important;
                        border: 1px solid rgba(0, 0, 0, 0.08) !important;
                        box-shadow: none !important;
                        transition: all 0.2s ease !important;
                    }
                    input:focus, select:focus, textarea:focus {
                        border-color: #f59e0b !important;
                        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15) !important;
                    }
                    /* Custom Scrollbar */
                    ::-webkit-scrollbar {
                        width: 8px;
                        height: 8px;
                    }
                    ::-webkit-scrollbar-track {
                        background: transparent;
                    }
                    ::-webkit-scrollbar-thumb {
                        background: rgba(0, 0, 0, 0.1);
                        border-radius: 4px;
                    }
                    ::-webkit-scrollbar-thumb:hover {
                        background: rgba(0, 0, 0, 0.2);
                    }
                </style>
            ')
        );

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('हेल्पर सेवा ट्रस्ट — Admin')
            ->colors([
                'primary' => Color::Amber,
                'danger' => Color::Rose,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
                'info' => Color::Sky,
            ])
            ->navigationGroups([
                'सेवा (Services)',
                'सहभागिता (Engagement)',
                'सहयोग (Support)',
                'विश्वास (Trust & Transparency)',
                'प्रशासन (Administration)',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                \App\Filament\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\PremiumWelcomeWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
