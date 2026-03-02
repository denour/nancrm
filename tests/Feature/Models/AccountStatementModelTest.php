<?php

use App\Models\AccountStatement;
use App\Models\Client;

it('can be created with factory', function () {
    $statement = AccountStatement::factory()->create();

    expect($statement)->toBeInstanceOf(AccountStatement::class)
        ->and($statement->exists)->toBeTrue();
});

it('belongs to a client', function () {
    $client = Client::factory()->create();
    $statement = AccountStatement::factory()->create(['client_id' => $client->id]);

    expect($statement->client)->toBeInstanceOf(Client::class)
        ->and($statement->client->id)->toBe($client->id);
});

it('casts dates properly', function () {
    $statement = AccountStatement::factory()->create([
        'period_start' => '2026-01-01',
        'period_end' => '2026-01-31',
        'generated_at' => '2026-02-01 08:00:00',
    ]);

    $statement->refresh();

    expect($statement->period_start)->toBeInstanceOf(\Illuminate\Support\Carbon::class)
        ->and($statement->period_end)->toBeInstanceOf(\Illuminate\Support\Carbon::class)
        ->and($statement->generated_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
});

it('casts balance to decimal', function () {
    $statement = AccountStatement::factory()->create(['balance' => 1500.50]);

    $statement->refresh();

    expect((float) $statement->balance)->toBe(1500.50);
});
