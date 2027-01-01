<?php

use App\Providers\SosServiceProvider;
use Illuminate\Support\Facades\Log;

/**
 * One Summary section failing to parse an unexpected file (e.g. ALT Linux's lsof
 * usage text) used to crash the whole Summary page. Each section is now built in
 * isolation: a failure is logged and that section becomes null (SummaryBadge
 * skips nulls) while every other section still renders.
 */
const SUMMARY_SECTION_BUILDERS = [
    'host' => 'getHostInfo', 'cpu' => 'getCpuInfo', 'memory' => 'getMemoryInfo',
    'disk' => 'getDiskInfo', 'procs' => 'getProcsInfo', 'conn' => 'getNetInfo',
    'files' => 'getFilesInfo', 'errors' => 'getErrors', 'firewall' => 'getFWInfo',
    'inventory' => 'getInventoryInfo', 'limits' => 'getLimitsInfo',
    'packages' => 'getPackagesInfo', 'kernel' => 'getKernelInfo',
    'tcpip' => 'getTcpIpInfo', 'systemd' => 'getSystemdInfo',
];

function summaryProviderWithFailing(array $failingSections): SosServiceProvider
{
    $provider = Mockery::mock(SosServiceProvider::class)->makePartial();

    foreach (SUMMARY_SECTION_BUILDERS as $section => $method) {
        $expectation = $provider->shouldReceive($method);

        in_array($section, $failingSections, true)
            ? $expectation->andThrow(new ErrorException('Undefined property: stdClass::$4.99.6'))
            : $expectation->andReturn((object) ['component' => $section, 'badgeData' => (object) ['subTitle' => $section]]);
    }

    $dtools = Mockery::mock();
    $dtools->shouldReceive('getSosData')->andReturnNull();

    $reflection = new ReflectionClass(SosServiceProvider::class);
    foreach (['dtools' => $dtools, 'cid' => null, 'vid' => 60, 'did' => 30850] as $property => $value) {
        $reflection->getProperty($property)->setValue($provider, $value);
    }

    return $provider;
}

it('keeps every other Summary section when one section throws', function () {
    Log::spy();

    $summary = summaryProviderWithFailing(['files'])->getSummary();

    expect($summary->files)->toBeNull();

    foreach (array_keys(SUMMARY_SECTION_BUILDERS) as $section) {
        if ($section !== 'files') {
            expect($summary->{$section}?->component)->toBe($section);
        }
    }

    Log::shouldHaveReceived('warning')
        ->withArgs(fn (string $message, array $context): bool => str_contains($message, "Summary section 'files' skipped")
            && str_contains($message, '$4.99.6')
            && $context['did'] === 30850)
        ->once();
});

it('isolates every section, including host', function (string $section) {
    Log::spy();

    $summary = summaryProviderWithFailing([$section])->getSummary();

    expect($summary->{$section})->toBeNull();
    Log::shouldHaveReceived('warning')->once();
})->with(array_keys(SUMMARY_SECTION_BUILDERS));

it('logs nothing when every section builds cleanly', function () {
    Log::spy();

    $summary = summaryProviderWithFailing([])->getSummary();

    expect(collect((array) $summary)->filter()->count())->toBe(count(SUMMARY_SECTION_BUILDERS));
    Log::shouldNotHaveReceived('warning');
});
