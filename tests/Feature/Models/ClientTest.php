<?php

use App\Models\AccountStatement;
use App\Models\Client;
use App\Models\NotificationLog;
use App\Models\Order;
use App\Models\Payment;

// Zero
it('has no clients initially', function () {
    expect(Client::count())->toBe(0);
});

// One
it('can create a client', function () {
    $client = Client::factory()->create();

    expect($client)->toBeInstanceOf(Client::class)
        ->and($client->name)->not->toBeEmpty()
        ->and($client->is_active)->toBeTrue();
});

// Many
it('can create multiple clients', function () {
    Client::factory()->count(5)->create();

    expect(Client::count())->toBe(5);
});

// Boundaries
it('defaults is_active to true', function () {
    $client = Client::factory()->create();

    expect($client->is_active)->toBeTrue();
});

it('can create inactive client', function () {
    $client = Client::factory()->inactive()->create();

    expect($client->is_active)->toBeFalse();
});

it('allows nullable fields', function () {
    $client = Client::factory()->create([
        'email' => null,
        'phone' => null,
        'address' => null,
        'notes' => null,
    ]);

    expect($client->email)->toBeNull()
        ->and($client->phone)->toBeNull()
        ->and($client->address)->toBeNull()
        ->and($client->notes)->toBeNull();
});

// Interface - Relationships
it('has many orders', function () {
    $client = Client::factory()->create();
    Order::factory()->count(3)->create(['client_id' => $client->id]);

    expect($client->orders)->toHaveCount(3);
});

it('has many payments', function () {
    $client = Client::factory()->create();
    Payment::factory()->count(2)->create(['client_id' => $client->id]);

    expect($client->payments)->toHaveCount(2);
});

it('has many account statements', function () {
    $client = Client::factory()->create();
    AccountStatement::factory()->count(2)->create(['client_id' => $client->id]);

    expect($client->accountStatements)->toHaveCount(2);
});

it('has many notification logs', function () {
    $client = Client::factory()->create();
    NotificationLog::factory()->count(2)->create(['client_id' => $client->id]);

    expect($client->notificationLogs)->toHaveCount(2);
});

// Interface - Balance calculation
it('calculates balance as zero when no orders or payments', function () {
    $client = Client::factory()->create();

    expect($client->balance)->toBe(0.0);
});

it('calculates balance with orders only', function () {
    $client = Client::factory()->create();
    Order::factory()->create(['client_id' => $client->id, 'total' => 500]);

    expect($client->balance)->toBe(500.0);
});

it('calculates balance with orders and payments', function () {
    $client = Client::factory()->create();
    Order::factory()->create(['client_id' => $client->id, 'total' => 1000]);
    Payment::factory()->create(['client_id' => $client->id, 'amount' => 300]);

    expect($client->balance)->toBe(700.0);
});

it('calculates negative balance when overpaid', function () {
    $client = Client::factory()->create();
    Order::factory()->create(['client_id' => $client->id, 'total' => 200]);
    Payment::factory()->create(['client_id' => $client->id, 'amount' => 500]);

    expect($client->balance)->toBe(-300.0);
});

// Exceptional
it('cascades delete to orders', function () {
    $client = Client::factory()->create();
    Order::factory()->count(3)->create(['client_id' => $client->id]);

    $client->delete();

    expect(Order::count())->toBe(0);
});

it('cascades delete to payments', function () {
    $client = Client::factory()->create();
    Payment::factory()->count(2)->create(['client_id' => $client->id]);

    $client->delete();

    expect(Payment::count())->toBe(0);
});
