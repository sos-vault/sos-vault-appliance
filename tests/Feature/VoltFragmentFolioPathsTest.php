<?php

use App\Providers\VoltServiceProvider;
use Laravel\Folio\Folio;
use Livewire\Volt\ComponentResolver;
use Livewire\Volt\FragmentAlias;

/**
 * Volt 1.11+ refuses to resolve an inline @volt fragment unless its page lives
 * under a Volt-mounted directory, a view path or the compiled-view path. Every
 * Folio page with a fragment (sos Browser, Summary, Alerts, settings…) failed
 * with ComponentNotFoundException until Folio page directories were trusted.
 */
it('adds every Folio page directory to view.paths', function () {
    $themePages = realpath(resource_path('themes/anchor/pages'));

    expect(config('view.paths'))->toContain($themePages);
});

it('is idempotent', function () {
    VoltServiceProvider::trustFolioPagesForVoltFragments();
    VoltServiceProvider::trustFolioPagesForVoltFragments();

    $paths = config('view.paths');

    expect($paths)->toBe(array_values(array_unique($paths)));
});

it('picks up Folio directories registered later, such as module pages', function () {
    $modulePages = sys_get_temp_dir().'/volt-folio-'.bin2hex(random_bytes(4));
    mkdir($modulePages);

    try {
        Folio::path($modulePages);
        VoltServiceProvider::trustFolioPagesForVoltFragments();

        expect(config('view.paths'))->toContain($modulePages);
    } finally {
        rmdir($modulePages);
    }
});

it('lets Volt resolve a fragment from a theme Folio page', function () {
    $alias = FragmentAlias::encode('summary', resource_path('themes/anchor/pages/sosTool/[vid]/[did]/Summary/[caseid].blade.php'));

    expect(app(ComponentResolver::class)->resolve($alias, []))->not->toBeNull();
});
