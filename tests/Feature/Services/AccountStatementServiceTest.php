<?php

use App\Models\AccountStatement;
use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Services\AccountStatementService;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
    $this->service = new AccountStatementService;
});

// Zero
it('generates statement with zero totals when no orders or payments in period', function () {
    $client = Client::factory()->create();

    $statement = $this->service->generate($client, '2026-01-01', '2026-01-31');

    expect($statement)->toBeInstanceOf(AccountStatement::class)
        ->and((float) $statement->total_orders)->toBe(0.0)
        ->and((float) $statement->total_payments)->toBe(0.0)
        ->and((float) $statement->balance)->toBe(0.0);
});

// One
it('generates statement with one order', function () {
    $client = Client::factory()->create();
    Order::factory()->create([
        'client_id' => $client->id,
        'total' => 500,
        'order_date' => '2026-01-15',
    ]);

    $statement = $this->service->generate($client, '2026-01-01', '2026-01-31');

    expect((float) $statement->total_orders)->toBe(500.0)
        ->and((float) $statement->balance)->toBe(500.0);
});

// Many
it('generates statement with multiple orders and payments', function () {
    $client = Client::factory()->create();

    Order::factory()->create(['client_id' => $client->id, 'total' => 300, 'order_date' => '2026-01-10']);
    Order::factory()->create(['client_id' => $client->id, 'total' => 200, 'order_date' => '2026-01-20']);
    Payment::factory()->create(['client_id' => $client->id, 'amount' => 150, 'payment_date' => '2026-01-15']);

    $statement = $this->service->generate($client, '2026-01-01', '2026-01-31');

    expect((float) $statement->total_orders)->toBe(500.0)
        ->and((float) $statement->total_payments)->toBe(150.0)
        ->and((float) $statement->balance)->toBe(350.0);
});

// Boundaries
it('only includes orders and payments within the period', function () {
    $client = Client::factory()->create();

    Order::factory()->create(['client_id' => $client->id, 'total' => 500, 'order_date' => '2026-01-15']);
    Order::factory()->create(['client_id' => $client->id, 'total' => 999, 'order_date' => '2026-02-15']);
    Payment::factory()->create(['client_id' => $client->id, 'amount' => 100, 'payment_date' => '2025-12-15']);

    $statement = $this->service->generate($client, '2026-01-01', '2026-01-31');

    expect((float) $statement->total_orders)->toBe(500.0)
        ->and((float) $statement->total_payments)->toBe(0.0);
});

// Interface
it('creates a PDF file', function () {
    $client = Client::factory()->create();

    $statement = $this->service->generate($client, '2026-01-01', '2026-01-31');

    expect($statement->pdf_path)->not->toBeNull();
    Storage::assertExists($statement->pdf_path);
});

it('stores the statement in the database', function () {
    $client = Client::factory()->create();

    $this->service->generate($client, '2026-01-01', '2026-01-31');

    expect(AccountStatement::count())->toBe(1);
});

it('sets generated_at timestamp', function () {
    $client = Client::factory()->create();

    $statement = $this->service->generate($client, '2026-01-01', '2026-01-31');

    expect($statement->generated_at)->not->toBeNull();
});
