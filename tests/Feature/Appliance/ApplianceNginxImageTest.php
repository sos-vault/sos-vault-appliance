<?php

/**
 * Guards the appliance nginx base image. nginx:alpine3.23-slim went stale while
 * the Nov 18 2026 advisories (HTTP/2 RCEs CVE-2026-123633 / CVE-2026-123007 and
 * eight others) were fixed in 1.30.7, then CVE-2026-132779 in 1.30.8. The image
 * must track the patched 1.30 stable line, refuse an older cached base, and the
 * release build must always pull fresh bases.
 */
it('builds the appliance nginx image on the nginx 1.30 stable line', function () {
    $dockerfile = file_get_contents(base_path('docker-compose/nginx/Dockerfile'));

    expect($dockerfile)->toContain('FROM nginx:1.30-alpine-slim')
        ->and($dockerfile)->not->toContain('alpine3.23-slim');
});

it('fails the nginx image build when the base is older than 1.30.8', function () {
    $dockerfile = file_get_contents(base_path('docker-compose/nginx/Dockerfile'));

    expect($dockerfile)->toContain("printf '%s\\n1.30.8\\n' \"\$v\" | sort -V -c -r 2>/dev/null");
});

it('rejects nginx versions below 1.30.8 with the Dockerfile version check', function (string $version, bool $accepted) {
    $check = sprintf("printf '%%s\\n1.30.8\\n' %s | sort -V -c -r 2>/dev/null", escapeshellarg($version));
    exec($check, $output, $exitCode);

    expect($exitCode === 0)->toBe($accepted);
})->with([
    ['1.30.8', true],
    ['1.30.12', true],
    ['1.31.10', true],
    ['1.30.7', false],
    ['1.30.1', false],
    ['1.29.9', false],
]);

it('publish-images.sh always builds both images with --pull', function () {
    $script = file_get_contents(base_path('build/publish-images.sh'));

    expect(substr_count($script, 'run docker build --pull'))->toBe(2)
        ->and(preg_match('/run docker build \\\\\n/', $script))->toBe(0);
});
