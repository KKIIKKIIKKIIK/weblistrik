<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\HtmlString;
use Filament\View\PanelsRenderHook;
use Filament\Navigation\NavigationItem;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 1. Menu Navigasi Sidebar
        Filament::serving(function () {
            Filament::registerNavigationItems([
                NavigationItem::make('Halaman Utama')
                    ->url(route('homeproduk'))
                    ->icon('heroicon-o-home')
                    ->sort(100),

                NavigationItem::make('Lihat Website')
                    ->url('/')
                    ->icon('heroicon-o-globe-alt')
                    ->sort(101)
                    ->openUrlInNewTab(true),
            ]);
        });

        // 2. Tombol Kembali di Login Form
        Filament::registerRenderHook(
            PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
            fn () => new HtmlString(
                '<div class="mt-6 text-center">
                    <a href="/" class="text-sm text-gray-500 hover:text-cyan-500 dark:text-gray-400 dark:hover:text-cyan-400 transition-all duration-300">
                        <i class="bi bi-arrow-left"></i> Kembali ke VoltParts Home
                    </a>
                </div>'
            )
        );

        // 3. Custom Branding CSS (Tema Cyber-Electric)
        Filament::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn () => new HtmlString(
                '<style>
                    /* Custom Theme VoltParts EV */

                    :root {
                        --vp-ocean: #0A6EBD;
                        --vp-cyan: #00C2E0;
                        --vp-volt: #39E27A;
                    }

                    /* Background Halaman Login */
                    .fi-simple-layout {
                        background: radial-gradient(circle at top right, #075499 0%, #0d1217 100%) !important;
                        position: relative;
                    }

                    /* Efek Cahaya di Login */
                    .fi-simple-layout::before {
                        content: "";
                        position: absolute;
                        inset: 0;
                        background: radial-gradient(circle at 50% 50%, rgba(0, 194, 224, 0.05) 0%, transparent 70%);
                        pointer-events: none;
                    }

                    /* Box Login / Card */
                    .fi-simple-layout .fi-simple-main {
                        border-top: 3px solid var(--vp-cyan) !important;
                        background: rgba(19, 24, 32, 0.9) !important;
                        backdrop-filter: blur(12px);
                        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5) !important;
                        border-radius: 4px !important;
                    }

                    /* Logo Bolt di Login */
                    .fi-simple-header-heading::before {
                        content: "⚡";
                        display: block;
                        font-size: 2.5rem;
                        text-align: center;
                        margin-bottom: 0.5rem;
                        filter: drop-shadow(0 0 10px var(--vp-cyan));
                    }

                    /* Scrollbar Futuristik */
                    ::-webkit-scrollbar { width: 6px; }
                    ::-webkit-scrollbar-track { background: #0E1217; }
                    ::-webkit-scrollbar-thumb {
                        background: linear-gradient(180deg, var(--vp-ocean), var(--vp-cyan));
                        border-radius: 10px;
                    }

                    /* Sidebar Branding */
                    .fi-sidebar-header {
                        background: linear-gradient(135deg, var(--vp-ocean) 0%, var(--vp-cyan) 100%) !important;
                        margin: 0.75rem !important;
                        border-radius: 8px !important;
                    }

                    /* Tombol Primary (Cyan-Blue) */
                    .fi-btn-primary, .fi-btn-primary-button {
                        background: linear-gradient(135deg, var(--vp-ocean) 0%, var(--vp-cyan) 100%) !important;
                        border: none !important;
                        box-shadow: 0 4px 14px rgba(0, 194, 224, 0.3) !important;
                    }

                    .fi-btn-primary:hover {
                        transform: translateY(-1px);
                        box-shadow: 0 6px 20px rgba(0, 194, 224, 0.5) !important;
                    }

                    /* Fokus Input */
                    .fi-input:focus-within {
                        border-color: var(--vp-cyan) !important;
                        ring-color: var(--vp-cyan) !important;
                    }

                    /* Sidebar Hover */
                    .fi-sidebar-item-button:hover {
                        background-color: rgba(0, 194, 224, 0.05) !important;
                        color: var(--vp-cyan) !important;
                    }
                </style>'
            )
        );

        // 4. Footer Branding
        Filament::registerRenderHook(
            PanelsRenderHook::FOOTER,
            fn () => new HtmlString(
                '<div class="fi-footer py-6 text-center border-t border-gray-200 dark:border-gray-800 mt-8">
                    <p class="font-bold text-sm tracking-widest text-gray-600 dark:text-gray-400">
                        VOLT<span style="color: #00C2E0;">PARTS</span> EV
                    </p>
                    <p class="mt-1 text-[10px] uppercase tracking-tighter text-gray-500">
                        &copy; ' . date('Y') . ' Electric Vehicle Spare Parts Management System
                    </p>
                </div>'
            )
        );
    }
}
