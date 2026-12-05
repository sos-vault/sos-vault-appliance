<?php

use Illuminate\Support\Facades\Process;

/**
 * The repo's .gnupg/ is the appliance's PUBLIC verification keyring. GnuPG
 * keeps secret keys under private-keys-v1.d/, so that directory (and the
 * local tofu.db) must be gitignored and must never hold tracked files —
 * in the private repo and in the public mirror's .gitignore alike.
 */
it('gitignores secret-key material inside the repo keyring', function (string $path) {
    $result = Process::path(base_path())->run(['git', 'check-ignore', '-q', '--no-index', $path]);

    expect($result->exitCode())->toBe(0, "{$path} is not gitignored");
})->with([
    '.gnupg/private-keys-v1.d/ABCDEF0123456789ABCDEF0123456789ABCDEF01.key',
    '.gnupg/tofu.db',
]);

it('tracks no files under .gnupg/private-keys-v1.d', function () {
    $tracked = Process::path(base_path())->run(['git', 'ls-files', '.gnupg/private-keys-v1.d']);

    expect(trim($tracked->output()))->toBe('');
});

it('ignores secret-key material in the public mirror .gitignore too', function () {
    $mirrorIgnore = (string) file_get_contents(base_path('public-docs/.gitignore'));

    expect($mirrorIgnore)->toContain('.gnupg/private-keys-v1.d/')
        ->toContain('.gnupg/tofu.db');
});

it('tracks no TLS key or certificate files under docker-compose/nginx/ssl', function () {
    // The dev sos-vault.com key was once committed (a .gitignore typo) and
    // published to the open-core mirror. Appliances mint their own per-install pair.
    $tracked = Process::path(base_path())->run(['git', 'ls-files', 'docker-compose/nginx/ssl']);
    $pems = array_filter(explode("\n", trim($tracked->output())), fn (string $f): bool => str_ends_with($f, '.pem'));

    expect($pems)->toBe([]);

    $ignored = Process::path(base_path())->run(['git', 'check-ignore', '-q', '--no-index', 'docker-compose/nginx/ssl/any-host/privkey.pem']);
    expect($ignored->exitCode())->toBe(0, 'TLS .pem files under docker-compose/nginx/ssl are not gitignored');
});

it('tracks no file containing a real private key block', function () {
    // A real PEM/OpenSSH/PGP private key carries long base64 lines; test
    // placeholders such as "-----BEGIN PRIVATE KEY-----\\nx\\n" do not.
    $result = Process::path(base_path())->run(['git', 'grep', '-l', '-I', '-E', '-e', '-----BEGIN ([A-Z]+ )?PRIVATE KEY( BLOCK)?-----', '--', '.', ':!vendor', ':!node_modules']);
    $offenders = [];
    foreach (array_filter(explode("\n", trim($result->output()))) as $file) {
        if (preg_match('/-----BEGIN ([A-Z]+ )?PRIVATE KEY( BLOCK)?-----\s*(\S+:.*\s+)*[A-Za-z0-9+\/=]{40,}/', (string) file_get_contents(base_path($file)))) {
            $offenders[] = $file;
        }
    }

    expect($offenders)->toBe([]);
});

it('strips TLS .pem files from the open-core mirror (defense in depth)', function () {
    expect((string) file_get_contents(base_path('scripts/opencore-deny-list.txt')))
        ->toContain('docker-compose/nginx/ssl/*/*.pem');
});
