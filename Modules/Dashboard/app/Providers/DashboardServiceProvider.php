<?php

namespace Modules\Dashboard\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Modules\Dashboard\App\Console\Commands\MakeCrud;
use Nwidart\Modules\Traits\PathNamespace;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class DashboardServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Dashboard';

    protected string $nameLower = 'dashboard';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
        $this->registerBladeDirectives();
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeCrud::class,
            ]);
        }
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        // $this->app->booted(function () {
        //     $schedule = $this->app->make(Schedule::class);
        //     $schedule->command('inspire')->hourly();
        // });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->nameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->nameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->name, 'lang'), $this->nameLower);
            $this->loadJsonTranslationsFrom(module_path($this->name, 'lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $configPath = module_path($this->name, config('modules.paths.generator.config.path'));

        if (is_dir($configPath)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($configPath));

            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $config = str_replace($configPath.DIRECTORY_SEPARATOR, '', $file->getPathname());
                    $config_key = str_replace([DIRECTORY_SEPARATOR, '.php'], ['.', ''], $config);
                    $segments = explode('.', $this->nameLower.'.'.$config_key);

                    // Remove duplicated adjacent segments
                    $normalized = [];
                    foreach ($segments as $segment) {
                        if (end($normalized) !== $segment) {
                            $normalized[] = $segment;
                        }
                    }

                    $key = ($config === 'config.php') ? $this->nameLower : implode('.', $normalized);

                    $this->publishes([$file->getPathname() => config_path($config)], 'config');
                    $this->merge_config_from($file->getPathname(), $key);
                }
            }
        }
    }

    /**
     * Merge config from the given path recursively.
     */
    protected function merge_config_from(string $path, string $key): void
    {
        $existing = config($key, []);
        $module_config = require $path;

        config([$key => array_replace_recursive($existing, $module_config)]);
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->nameLower);
        $sourcePath = module_path($this->name, 'resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->nameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->nameLower);

        // Register anonymous components
        Blade::anonymousComponentPath(module_path($this->name, 'resources/views/components'), $this->nameLower);

        // Register class-based components
        Blade::componentNamespace(config('modules.namespace').'\\'.$this->name.'\\View\\Components', $this->nameLower);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->nameLower)) {
                $paths[] = $path.'/modules/'.$this->nameLower;
            }
        }

        return $paths;
    }

    /**
     * Register custom Blade directives for permissions
     */
    protected function registerBladeDirectives(): void
    {
        // @canAccessRoute('dashboard.users.index')
        Blade::if('canAccessRoute', function ($routeName) {
            $admin = auth('dashboard')->user();

            return $admin && $admin->canAccessRoute($routeName);
        });

        // @canViewResource('users')
        Blade::if('canViewResource', function ($resource) {
            $admin = auth('dashboard')->user();

            return $admin && $admin->canView($resource);
        });

        // @canCreateResource('users')
        Blade::if('canCreateResource', function ($resource) {
            $admin = auth('dashboard')->user();

            return $admin && $admin->canCreate($resource);
        });

        // @canEditResource('users')
        Blade::if('canEditResource', function ($resource) {
            $admin = auth('dashboard')->user();

            return $admin && $admin->canEdit($resource);
        });

        // @canDeleteResource('users')
        Blade::if('canDeleteResource', function ($resource) {
            $admin = auth('dashboard')->user();

            return $admin && $admin->canDelete($resource);
        });

        // @isSuperAdmin
        Blade::if('isSuperAdmin', function () {
            $admin = auth('dashboard')->user();

            return $admin && $admin->hasRole('super-admin');
        });

        // @moduleEnabled('Product')
        Blade::if('moduleEnabled', function ($moduleName) {
            try {
                return \Nwidart\Modules\Facades\Module::isEnabled($moduleName);
            } catch (\Throwable $e) {
                return false;
            }
        });

        // @routeExists('product.products.index')
        Blade::if('routeExists', function ($routeName) {
            return \Illuminate\Support\Facades\Route::has($routeName);
        });
    }
}
