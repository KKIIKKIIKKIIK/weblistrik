<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\HtmlString;
use Filament\View\PanelsRenderHook;
use Filament\Navigation\NavigationItem;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Tambah menu di sidebar Filament dengan icon yang lebih sesuai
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

        // Tambah link "Kembali ke Home" di halaman login Filament dengan styling yang lebih menarik
        Filament::registerRenderHook(
            PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
            fn () => new HtmlString(
                '<div class="mt-6 text-center">
                    <a href="/" class="text-sm text-gray-500 hover:text-primary-600 dark:text-gray-400 dark:hover:text-primary-400 transition">
                        ← Kembali ke Home
                    </a>
                </div>'
            )
        );

        // Tambah custom branding CSS di halaman login dan admin panel
        Filament::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn () => new HtmlString(
                '<style>
                    /* Custom Theme untuk Toko Otomotif */

                    /* Login Page Background */
                    .fi-simple-layout {
                        background: linear-gradient(135deg, #0d0d0d 0%, #001f3f 50%, #0a2540 100%) !important;
                        position: relative;
                        overflow: hidden;
                    }

                    /* Animated particles background */
                    .fi-simple-layout::before {
                        content: "";
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        bottom: 0;
                        background:
                            radial-gradient(circle at 20% 50%, rgba(220, 0, 0, 0.15) 0%, transparent 50%),
                            radial-gradient(circle at 80% 80%, rgba(0, 31, 63, 0.25) 0%, transparent 50%);
                        animation: pulse 8s ease-in-out infinite;
                        pointer-events: none;
                    }

                    @keyframes pulse {
                        0%, 100% { opacity: 0.5; }
                        50% { opacity: 1; }
                    }

                    /* Login Card Enhancement */
                    .fi-simple-layout .fi-simple-main {
                        background: linear-gradient(135deg, rgba(10, 37, 64, 0.95) 0%, rgba(0, 31, 63, 0.95) 100%) !important;
                        backdrop-filter: blur(20px);
                        border: 3px solid rgba(220, 0, 0, 0.3);
                        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.8);
                    }

                    /* Brand Logo in Login */
                    .fi-simple-header-heading::before {
                        content: "🔧";
                        display: block;
                        font-size: 3rem;
                        text-align: center;
                        margin-bottom: 1rem;
                        filter: drop-shadow(0 0 20px rgba(220, 0, 0, 0.5));
                    }

                    /* Custom Scrollbar */
                    ::-webkit-scrollbar {
                        width: 10px;
                        height: 10px;
                    }

                    ::-webkit-scrollbar-track {
                        background: #1a1a1a;
                    }

                    ::-webkit-scrollbar-thumb {
                        background: linear-gradient(135deg, #dc0000, #b30000);
                        border-radius: 5px;
                    }

                    ::-webkit-scrollbar-thumb:hover {
                        background: linear-gradient(135deg, #b30000, #dc0000);
                    }

                    /* Navigation Item Hover Effect */
                    .fi-sidebar-item-button:hover {
                        transform: translateX(4px);
                        transition: transform 0.2s ease;
                    }

                    /* Sidebar Header Gradient */
                    .fi-sidebar-header {
                        background: linear-gradient(135deg, #dc0000 0%, #b30000 100%);
                        border-radius: 0.75rem;
                        padding: 1rem;
                        margin: 0.5rem;
                    }

                    /* Button Primary Enhancement */
                    .fi-btn-primary {
                        background: linear-gradient(135deg, #dc0000 0%, #b30000 100%) !important;
                        border: none !important;
                        box-shadow: 0 10px 30px rgba(220, 0, 0, 0.4) !important;
                        transition: all 0.3s ease !important;
                    }

                    .fi-btn-primary:hover {
                        transform: translateY(-2px) !important;
                        box-shadow: 0 15px 40px rgba(220, 0, 0, 0.6) !important;
                    }

                    /* Input Focus Effect */
                    .fi-input:focus,
                    .fi-select:focus {
                        border-color: #dc0000 !important;
                        box-shadow: 0 0 0 3px rgba(220, 0, 0, 0.1) !important;
                    }

                    /* Table Hover Effect */
                    .fi-ta-row:hover {
                        background-color: rgba(220, 0, 0, 0.05) !important;
                    }

                    /* Badge Styling */
                    .fi-badge {
                        font-weight: 700;
                        letter-spacing: 0.5px;
                    }

                    /* Card Enhancement */
                    .fi-section {
                        border-radius: 1rem;
                        border: 1px solid rgba(220, 0, 0, 0.1);
                    }

                    /* Stats Card Glow */
                    .fi-stats-card {
                        transition: all 0.3s ease;
                    }

                    .fi-stats-card:hover {
                        transform: translateY(-4px);
                        box-shadow: 0 10px 30px rgba(220, 0, 0, 0.2);
                    }

                    /* Loading Animation */
                    @keyframes spin {
                        to { transform: rotate(360deg); }
                    }

                    .fi-loading-indicator {
                        animation: spin 1s linear infinite;
                    }
                </style>'
            )
        );

        // Tambah footer branding
        Filament::registerRenderHook(
            PanelsRenderHook::FOOTER,
            fn () => new HtmlString(
                '<div class="fi-footer py-4 text-center text-xs text-gray-500 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700 mt-8">
                    <p class="font-semibold text-sm">
                        🔧 Toko Otomotif - Admin Panel
                    </p>
                    <p class="mt-1 text-xs">
                        © ' . date('Y') . ' Sistem Manajemen Suku Cadang Otomotif
                    </p>
                </div>'
            )
        );
    }
}
