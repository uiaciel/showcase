<?php

namespace Uiaciel\Showcase;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class ShowcaseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\Uiaciel\Showcase\Services\ShowcaseService::class);
        $this->app->singleton(\Uiaciel\Showcase\Services\ThemeService::class);

        // Merge config
        $this->mergeConfigFrom(__DIR__ . '/../config/showcase.php', 'showcase');

        // Set default showcase setting
        $this->app->instance('showcase.setting', null);
        $this->app->instance('showcase.is_showcase', false);
    }

    public function boot(): void
    {

        // Load routes
        $this->loadRoutes();

        // Load views
        $this->loadViews();

        // Load migrations
        $this->loadMigrations();

        $this->loadMiddleware();

        // Register Livewire components
        $this->registerLivewireComponents();

        // Load helper functions
        $this->loadHelpers();

        // Publish config
        $this->publishConfig();

        // Register commands
        $this->registerCommands();

        // Register admin menu
        $this->registerAdminMenu();

    }

    protected function loadMiddleware(): void
    {
        // Daftarkan middleware untuk route showcase
        Route::aliasMiddleware('showcase.theme', \Uiaciel\Showcase\Middleware\ShowcaseThemeMiddleware::class);

    }

    /**
     * Load routes
     */
    protected function loadRoutes(): void
    {
        Route::group([
            'middleware' => 'web',
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../routes/showcase.php');
        });
    }

    /**
     * Load views
     */
    protected function loadViews(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'showcase');
    }

    /**
     * Load migrations
     */
    protected function loadMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    /**
     * Register Livewire components
     */
    protected function registerLivewireComponents(): void
    {
        if (class_exists(\Livewire\Livewire::class)) {
            \Livewire\Livewire::component('showcase-grid', \Uiaciel\Showcase\Http\Livewire\ShowcaseGrid::class);
            \Livewire\Livewire::component('admin-showcase-manager', \Uiaciel\Showcase\Http\Livewire\AdminShowcaseManager::class);
        }
    }

    /**
     * Load helper functions
     */
    protected function loadHelpers(): void
    {
        require __DIR__ . '/Helpers/showcase.php';
    }

    /**
     * Publish config
     */
    protected function publishConfig(): void
    {
        $this->publishes([
            __DIR__ . '/../config/showcase.php' => config_path('showcase.php'),
        ], 'showcase-config');
    }

    /**
     * Register Artisan commands
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                \Uiaciel\Showcase\Commands\ShowcaseInstallCommand::class,
            ]);
        }
    }

    /**
     * Register admin menu
     */
    protected function registerAdminMenu(): void
    {
        // Register admin menu jika ada function register_admin_menupackage
        if (function_exists('register_admin_menupackage')) {
            register_admin_menupackage('Showcase', [
                [
                    'label' => 'Manage Showcase',
                    'icon' => 'fas fa-globe',
                    'route' => '/admin/showcase',
                ],
            ]);
        }
    }

}
