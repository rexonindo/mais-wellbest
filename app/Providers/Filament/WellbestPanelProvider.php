<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Navigation\NavigationGroup;
use Filament\Facades\Filament;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets;
use Filament\Support\Colors\Color;

use Filament\View\PanelsRenderHook;

use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Assets\Js;

use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

use App\Http\Responses\CompanyLoginResponse;
use App\Filament\Resources\NGRwkStandardResource\Pages\ManageNGRwkStandards;

class WellbestPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('wellbest')
            ->path('wellbest')
            ->renderHook(
                'panels::head.end',
                fn (): string => <<<HTML
                    <link rel="manifest" href="/manifest.json">
                    <meta name="theme-color" content="#1a73e8">
                    <script type="module" src="/build/assets/pwa.js"></script>
                    
                    <style>
                        /* 1. Target the custom class for data cells */
                        .fi-ta-cell.sticky-column {
                            position: sticky !important;
                            left: 0 !important;
                            z-index: 10 !important;
                            background-color: white !important;
                            box-shadow: 2px 0 5px -2px rgba(0,0,0,0.1);
                        }

                        /* 2. Target the table header so the title stays put too */
                        .fi-ta-header-cell.sticky-column {
                            position: sticky !important;
                            left: 0 !important;
                            z-index: 20 !important;
                            background-color: #f9fafb !important;
                        }

                        /* 3. Dark mode support */
                        .dark .fi-ta-cell.sticky-column {
                            background-color: #09090b !important;
                            box-shadow: 2px 0 5px -2px rgba(0,0,0,0.5);
                        }
                        .dark .fi-ta-header-cell.sticky-column {
                            background-color: #18181b !important;
                        }

                        /* 4. Optional: Freeze the Actions column (Right side) */
                        .fi-ta-actions-cell {
                            position: sticky !important;
                            right: 0 !important;
                            z-index: 10 !important;
                            background-color: white !important;
                            background-clip: padding-box;
                        }
                        .dark .fi-ta-actions-cell {
                            background-color: #09090b !important;
                        }
                    </style>
                HTML             
            )
            ->bootUsing(function () {
                // Register PWA assets
                FilamentAsset::register([
                    \Filament\Support\Assets\Js::make(
                        'pwa-js',
                        asset('build/assets/pwa-DwUm5zTl.js')
                    ),
                ], 'wellbest-pwa');

                // Customize login redirect
                app()->bind(LoginResponse::class, function () {
                    return new class implements LoginResponse {
                        public function toResponse($request): \Illuminate\Http\RedirectResponse|\Livewire\Features\SupportRedirects\Redirector
                        {
                            if ($request->user()?->hasRole('dashboard')) {
                                return redirect('/wellbest/company-dashboard-a');
                            }

                            // Everyone else keeps the existing behavior
                            return app(\App\Http\Responses\CompanyLoginResponse::class)->toResponse($request);
                        }
                    };
                });
            })
            ->login()
            ->sidebarCollapsibleOnDesktop()
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): string => Blade::render(<<<'HTML'
                    @if ($isDashboard)
                        <style>
                            .fi-topbar,
                            .fi-sidebar,
                            .fi-sidebar-close-overlay,
                            .fi-topbar-open-sidebar-btn,
                            .fi-topbar-close-sidebar-btn,
                            .fi-topbar-open-collapse-sidebar-btn,
                            .fi-topbar-close-collapse-sidebar-btn {
                                display: none !important;
                            }
                            .fi-main-ctn {
                                padding-inline-start: 0 !important;
                            }
                            /* topbar height is given back to the dashboard */
                            .cd-wrap {
                                height: calc(100vh - 1.5rem) !important;
                            }
                        </style>
                    @endif                
                    <script>
                        document.addEventListener('alpine:initialized', () => {
                            const sidebar = Alpine.store('sidebar');
                            if (!sidebar) return;

                            const group = @js($isProduction ? 'production' : 'default');

                            try {
                                if (localStorage.getItem('sidebarRoleGroup') !== group) {
                                    localStorage.setItem('sidebarRoleGroup', group);
                                    group === 'production' ? sidebar.close() : sidebar.open();
                                }
                            } catch (e) {}
                        });
                    </script>
                HTML, [
                    'isProduction' => (bool) Auth::user()?->hasRole('production'),
                    'isDashboard'  => (bool) Auth::user()?->hasRole('dashboard'),
                ]),
            )

            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => new HtmlString('
                    <style>
                        /* scrollable grid area so the header can stick */
                        .fi-ta-content {
                            max-height: calc(100vh - 280px);
                            overflow-y: auto;
                        }
                        /* freeze the column header row */
                        .fi-ta-content thead th {
                            position: sticky;
                            top: 0;
                            z-index: 15;
                            background-color: rgb(249 250 251);
                        }
                        .dark .fi-ta-content thead th {
                            background-color: rgb(24 24 27);
                        }
                    </style>
                '),
                scopes: ManageNGRwkStandards::class,
            )            

            ->brandName('MAIS - Wellbest')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
                \App\Http\Middleware\CheckAppActivation::class,                
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->navigationGroups([
                NavigationGroup::make()->label('Master Data'),
                NavigationGroup::make()->label('Process & Flow'),
                NavigationGroup::make()->label('Production Planning'),
                NavigationGroup::make()->label('Actual Production'),
                NavigationGroup::make()->label('Quality Control'),
                NavigationGroup::make()->label('Reports'),
                NavigationGroup::make()->label('Administration'),
            ])            
            ->viteTheme('resources/css/filament/wellbest/theme.css');
    }

    public function navigation(\Filament\Navigation\NavigationBuilder $builder): \Filament\Navigation\NavigationBuilder
    {
        $user = Filament::auth()->user();

        return $builder->groups([
            NavigationGroup::make('Master Data')
                ->visible(fn() => $user && ($user->hasRole('admin') || $user->hasRole('master data'))),

            NavigationGroup::make('Process & Flow')
                ->visible(fn() => $user && ($user->hasRole('admin') || $user->hasRole('master data') || $user->hasRole('ppic'))),

            NavigationGroup::make('Production Planning')
                ->visible(fn() => $user && ($user->hasRole('admin') || $user->hasRole('ppic'))),

            NavigationGroup::make('Actual Production')
                ->visible(fn() => $user && ($user->hasRole('admin') || $user->hasRole('production'))),

            NavigationGroup::make('Quality Control')
                ->visible(fn() => $user && ($user->hasRole('admin') || $user->hasRole('quality control'))),

            NavigationGroup::make('Reports')
                ->visible(fn() => $user && ($user->hasRole('admin') || $user->hasRole('management') || $user->hasRole('master data') || $user->hasRole('ppic') || $user->hasRole('production') || $user->hasRole('quality control'))),

            NavigationGroup::make('Administration')
                ->visible(fn() => $user && $user->hasRole('admin')),
        ]);
    }

    public function boot(): void
    {
        // No parent::boot() required
    }
}
