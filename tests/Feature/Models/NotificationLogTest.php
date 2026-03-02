<?php

use App\Models\Client;
use App\Models\NotificationLog;

it('can be created with factory', function () {
    $log = NotificationLog::factory()->create();

    expect($log)->toBeInstanceOf(NotificationLog::class)
        ->and($log->exists)->toBeTrue();
});

it('belongs to a client', function () {
    $client = Client::factory()->create();
    $log = NotificationLog::factory()->create(['client_id' => $client->id]);

    expect($log->client)->toBeInstanceOf(Client::class)
        ->and($log->client->id)->toBe($client->id);
});

it('casts sent_at to datetime', function () {
    $log = NotificationLog::factory()->create(['sent_at' => '2026-01-15 10:30:00']);

    $log->refresh();

    expect($log->sent_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
});
