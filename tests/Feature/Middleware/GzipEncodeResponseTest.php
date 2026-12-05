<?php

use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Route;

/**
 * Guards GzipEncodeResponse against Filament's global PublishNotifications
 * middleware (prepended in Filament 4.17+). That middleware runs after ours and
 * re-serializes Livewire JSON with setData() when a notification is pending,
 * so a gzipped Livewire body ended up as plain JSON under a stale
 * Content-Encoding: gzip header — sos Browser never finished opening a
 * sosreport (ERR_CONTENT_DECODING_FAILED).
 */
beforeEach(function () {
    Route::middleware('web')->get('/__test/gzip/livewire-json', function () {
        Notification::make()->title('Opening Summary')->send();

        return response()->json(['components' => [['snapshot' => '{}', 'effects' => ['html' => str_repeat('x', 2048)]]]]);
    })->name('test.gzip.livewire-json');

    Route::middleware('web')->get('/__test/gzip/plain-json', function () {
        return response()->json(['data' => str_repeat('x', 2048)]);
    })->name('test.gzip.plain-json');
});

it('does not gzip a Livewire response that Filament rewrites with a pending notification', function () {
    $response = $this->get('/__test/gzip/livewire-json', [
        'X-Livewire' => 'true',
        'Accept-Encoding' => 'gzip, deflate, br, zstd',
    ]);

    $response->assertOk();

    expect($response->headers->has('Content-Encoding'))->toBeFalse();

    $payload = json_decode($response->getContent());

    expect($payload)->not->toBeNull()
        ->and($payload->components)->toBeArray()
        ->and($payload->filamentNotifications ?? null)->toBeTrue();
});

it('never sends a gzip header with a body that is not gzip', function () {
    $response = $this->get('/__test/gzip/livewire-json', [
        'X-Livewire' => 'true',
        'Accept-Encoding' => 'gzip',
    ]);

    if ($response->headers->get('Content-Encoding') === 'gzip') {
        expect(@gzdecode($response->getContent()))->not->toBeFalse();
    } else {
        expect(json_decode($response->getContent()))->not->toBeNull();
    }
});

it('still gzips ordinary JSON responses when the client accepts gzip', function () {
    $response = $this->get('/__test/gzip/plain-json', ['Accept-Encoding' => 'gzip']);

    $response->assertOk();

    expect($response->headers->get('Content-Encoding'))->toBe('gzip')
        ->and(json_decode(gzdecode($response->getContent()), true)['data'])->toBe(str_repeat('x', 2048));
});
