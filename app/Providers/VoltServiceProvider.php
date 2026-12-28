<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Folio\FolioManager;
use Livewire\Volt\Volt;

class VoltServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Volt::mount([
            config('livewire.view_path', resource_path('views/livewire')),
            resource_path('views/pages'),
        ]);

        // After every provider has booted, so the theme (ThemesServiceProvider)
        // and modules have registered their Folio page directories.
        $this->app->booted(fn () => static::trustFolioPagesForVoltFragments());
    }

    /**
     * Volt 1.11+ only resolves an inline @volt fragment when its page lives
     * under a Volt-mounted directory, a view path or the compiled-view path.
     * Folio page directories (the theme's pages/, module pages) are none of
     * those, so every fragment page failed with ComponentNotFoundException.
     * They can't be Volt-mounted either: Volt's ExtractTemplate would strip
     * their PHP blocks. Trust them as view paths for fragment resolution.
     */
    public static function trustFolioPagesForVoltFragments(): void
    {
        $folioPaths = collect(app(FolioManager::class)->mountPaths())
            ->map(fn ($mountPath): string => $mountPath->path)
            ->all();

        config(['view.paths' => array_values(array_unique(
            array_merge(config('view.paths', []), $folioPaths),
        ))]);
    }
}
