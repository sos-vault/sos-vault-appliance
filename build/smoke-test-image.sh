#!/bin/bash
# build/smoke-test-image.sh — prove that an app image can serve web pages.
#
# publish-images.sh runs this between `docker build` and `docker push`. The
# 2.2.4-2.2.8 images returned a 500 on every page while every artisan command
# worked: they had a stale Filament component cache baked in, which Filament
# only reads OUTSIDE the console. So the requests here go through php-fpm, the
# same SAPI production uses — an artisan check (or `php -S`) does not catch it.
#
# The container is throwaway: no network, no host mounts, its own sqlite DB.
#
# Usage:
#     build/smoke-test-image.sh ghcr.io/sos-vault/app:X.Y.Z

set -euo pipefail

IMAGE="${1:-}"
[[ -n "$IMAGE" ]] || { echo "usage: $0 <image>" >&2; exit 2; }

docker run --rm -i --network none --entrypoint bash "$IMAGE" -s <<'CONTAINER'
set -euo pipefail
cd /var/www/site

mkdir -p storage/framework/{cache/data,sessions,views} storage/logs storage/app/{public,db}
touch storage/app/db/database.sqlite
cat > .env <<ENV
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:$(head -c 32 /dev/urandom | base64)
APP_URL=https://localhost:2002
DB_CONNECTION=sqlite
DB_DATABASE=/var/www/site/storage/app/db/database.sqlite
CACHE_DRIVER=file
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
LOG_CHANNEL=single
ENV

for step in "migrate --force" "db:seed --force"; do
    # shellcheck disable=SC2086
    php artisan $step >/tmp/setup.log 2>&1 </dev/null \
        || { tail -n 30 /tmp/setup.log; echo "FAIL: artisan $step"; exit 1; }
done

# Only errors raised while serving pages are of interest from here on.
rm -f storage/logs/*.log
chown -R www-data:www-data storage bootstrap/cache
php-fpm -D >/tmp/fpm.log 2>&1 </dev/null || { cat /tmp/fpm.log; echo "FAIL: php-fpm did not start"; exit 1; }

cat > /tmp/request.php <<'PHP'
<?php
// Minimal FastCGI client: prints the HTTP status php-fpm returns for a path.
$socket = false;
for ($i = 0; $i < 20 && ! $socket; $i++) {
    $socket = @fsockopen('127.0.0.1', 9000) ?: (usleep(250000) ?? false);
}
if (! $socket) {
    exit('no-connection');
}
stream_set_timeout($socket, 30);

$params = '';
foreach ([
    'REQUEST_METHOD' => 'GET',
    'SCRIPT_FILENAME' => '/var/www/site/public/index.php',
    'SCRIPT_NAME' => '/index.php',
    'REQUEST_URI' => $argv[1],
    'QUERY_STRING' => '',
    'DOCUMENT_ROOT' => '/var/www/site/public',
    'SERVER_PROTOCOL' => 'HTTP/1.1',
    'HTTP_HOST' => 'localhost:2002',
    'SERVER_NAME' => 'localhost',
    'SERVER_PORT' => '2002',
    'HTTPS' => 'on',
    'REMOTE_ADDR' => '127.0.0.1',
    'HTTP_ACCEPT' => 'text/html',
] as $name => $value) {
    $params .= chr(strlen($name)).chr(strlen($value)).$name.$value;
}
$record = fn (int $type, string $body): string => pack('CCnnCC', 1, $type, 1, strlen($body), 0, 0).$body;
fwrite($socket, $record(1, pack('nCx5', 1, 0)).$record(4, $params).$record(4, '').$record(5, ''));

$out = '';
$ended = false;
while (! $ended && strlen($head = (string) stream_get_contents($socket, 8)) === 8) {
    $h = unpack('Cversion/Ctype/nid/nlength/Cpadding/Creserved', $head);
    $size = $h['length'] + $h['padding'];
    $body = $size > 0 ? (string) stream_get_contents($socket, $size) : '';
    $out .= $h['type'] === 6 ? substr($body, 0, $h['length']) : '';
    $ended = $h['type'] === 3;
}
// php-fpm omits the Status header on a 200.
echo ! $ended || $out === '' ? 'no-response' : (preg_match('/^Status: (\d+)/m', $out, $m) ? $m[1] : '200');
PHP

failed=0
check() {
    local path="$1" allowed="$2" status
    status="$(php /tmp/request.php "$path" </dev/null)"
    if [[ " $allowed " == *" $status "* ]]; then
        echo "  ok   $status $path"
    else
        echo "  FAIL $status $path (expected: $allowed)"
        failed=1
    fi
}
# The login page must render; the others may redirect a guest to it.
check /auth/login "200"
check /           "200 302"
check /dashboard  "200 302"
check /admin      "200 302"

if [[ "$failed" -ne 0 ]]; then
    grep -hE '\.(ERROR|CRITICAL|ALERT|EMERGENCY): ' storage/logs/*.log 2>/dev/null | cut -c1-300 | sort -u | head -n 10 || true
    exit 1
fi
CONTAINER
