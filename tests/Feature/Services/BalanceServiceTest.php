<?php

use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Services\BalanceService;

beforeEach(function () {
    $this->service = new BalanceService;
});

// Zero
it('returns zero balance for client without orders or payments', function () {
    $client = Client::factory()->create();

    expect($this->service->getClientBalance($client))->toBe(0.0);
});

it('returns empty collection when no clients with pending balance', function () {
    expect($this->service->getClientsWithPendingBalance())->toBeEmpty();
});

it('returns zero total pending balance with no clients', function () {
    expect($this->service->getTotalPendingBalance())->toBe(0.0);
});

// One
it('returns correct balance for one client with orders', function () {
    $client = Client::factory()->create();
    Order::factory()->create(['client_id' => $client->id, 'total' => 500]);

    expect($this->service->getClientBalance($client))->toBe(500.0);
});

it('returns one client with pending balance', function () {
    $client = Client::factory()->create();
    Order::factory()->create(['client_id' => $client->id, 'total' => 500]);

    $result = $this->service->getClientsWithPendingBalance();

    expect($result)->toHaveCount(1)
        ->and($result->first()->id)->toBe($client->id);
});

// Many
it('returns multiple clients with pending balance', function () {
    $client1 = Client::factory()->create();
    $client2 = Client::factory()->create();
    $client3 = Client::factory()->create();

    Order::factory()->create(['client_id' => $client1->id, 'total' => 500]);
    Order::factory()->create(['client_id' => $client2->id, 'total' => 300]);
    // client3 has no orders - should not be in results

    $result = $this->service->getClientsWithPendingBalance();

    expect($result)->toHaveCount(2);
});

it('calculates total pending balance across clients', function () {
    $client1 = Client::factory()->create();
    $client2 = Client::factory()->create();

    Order::factory()->create(['client_id' => $client1->id, 'total' => 500]);
    Order::factory()->create(['client_id' => $client2->id, 'total' => 300]);
    Payment::factory()->create(['client_id' => $client1->id, 'amount' => 200]);

    expect($this->service->getTotalPendingBalance())->toBe(600.0);
});

// Boundaries
it('excludes inactive clients from pending balance', function () {
    $activeClient = Client::factory()->create();
    $inactiveClient = Client::factory()->inactive()->create();

    Order::factory()->create(['client_id' => $activeClient->id, 'total' => 500]);
    Order::factory()->create(['client_id' => $inactiveClient->id, 'total' => 300]);

    $result = $this->service->getClientsWithPendingBalance();

    expect($result)->toHaveCount(1)
        ->and($result->first()->id)->toBe($activeClient->id);
});

it('excludes fully paid clients', function () {
    $client = Client::factory()->create();
    Order::factory()->create(['client_id' => $client->id, 'total' => 500]);
    Payment::factory()->create(['client_id' => $client->id, 'amount' => 500]);

    $result = $this->service->getClientsWithPendingBalance();

    expect($result)->toBeEmpty();
});

it('filters overdue clients by minimum balance', function () {
    $client1 = Client::factory()->create();
    $client2 = Client::factory()->create();

    Order::factory()->create(['client_id' => $client1->id, 'total' => 1000]);
    Order::factory()->create(['client_id' => $client2->id, 'total' => 200]);

    $result = $this->service->getOverdueClients(500);

    expect($result)->toHaveCount(1)
        ->and($result->first()->id)->toBe($client1->id);
});

// Exceptional
it('does not count overpaid clients in total pending', function () {
    $client = Client::factory()->create();
    Order::factory()->create(['client_id' => $client->id, 'total' => 100]);
    Payment::factory()->create(['client_id' => $client->id, 'amount' => 500]);

    expect($this->service->getTotalPendingBalance())->toBe(0.0);
});
