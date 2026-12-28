<?php

use App\Providers\DataTools;
use Illuminate\Support\Facades\File;

/**
 * DataTools::getErrorsData() greps sos_strings/ and var/log/ for errors. find
 * exits non-zero when any starting path is missing, so every sosreport without
 * sos_strings/ (most of them) returned null and the Summary lost its errors
 * section. With neither directory, zgrep must not run (it would block on stdin).
 */
function errorsDataFor(array $files): mixed
{
    $dir = sys_get_temp_dir().'/errors-data-'.bin2hex(random_bytes(6));
    File::ensureDirectoryExists($dir);

    foreach ($files as $relative => $content) {
        File::ensureDirectoryExists(dirname("{$dir}/{$relative}"));
        file_put_contents("{$dir}/{$relative}", $content);
    }

    $dtools = Mockery::mock(DataTools::class)->makePartial();
    $reflection = new ReflectionClass(DataTools::class);
    foreach (['path' => $dir, 'cached' => 0] as $property => $value) {
        $reflection->getProperty($property)->setValue($dtools, $value);
    }

    try {
        return $dtools->getErrorsData();
    } finally {
        File::deleteDirectory($dir);
    }
}

it('finds errors in var/log when the report has no sos_strings directory', function () {
    $errors = errorsDataFor([
        'var/log/messages' => "Dec  5 10:00:01 host kernel: java invoked oom-killer: gfp_mask=0x140cca, order=0\nDec  5 10:00:02 host systemd: Started foo.\n",
    ]);

    expect($errors)->toBeArray()->toHaveKey('/var/log/messages')
        ->and($errors['/var/log/messages'])->toHaveCount(1)
        ->and($errors['/var/log/messages'][0])->toContain('oom-killer');
});

it('searches both sos_strings and var/log when both exist', function () {
    $errors = errorsDataFor([
        'var/log/messages' => "Dec  5 10:00:01 host app: ERROR something failed\n",
        'sos_strings/logs/journalctl_--no-pager' => "Dec  5 10:00:03 host kernel: critical temperature reached\n",
    ]);

    expect(array_keys($errors))->toEqualCanonicalizing(['/var/log/messages', '/sos_strings/logs/journalctl_--no-pager']);
});

it('returns an empty result, without blocking, when neither log directory exists', function () {
    $started = microtime(true);

    $errors = errorsDataFor(['sos_commands/process/ps_auxwww' => "USER PID\n"]);

    expect($errors)->toBe([])
        ->and(microtime(true) - $started)->toBeLessThan(5);
});
