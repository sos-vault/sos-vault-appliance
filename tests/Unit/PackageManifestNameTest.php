<?php

it('pins the npm package name so lockfile rebuilds in other directories keep it', function () {
    $manifest = json_decode(file_get_contents(base_path('package.json')), true);
    $lock = json_decode(file_get_contents(base_path('package-lock.json')), true);

    expect($manifest['name'] ?? null)->toBe('sos-vault')
        ->and($lock['name'] ?? null)->toBe('sos-vault')
        ->and($lock['packages']['']['name'] ?? null)->toBe('sos-vault');
});
