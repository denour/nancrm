<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Filament\Resources\ClientResource\Pages\EditClient;
use App\Filament\Resources\ClientResource\RelationManagers\OrdersRelationManager;
use App\Filament\Resources\ClientResource\RelationManagers\PaymentsRelationManager;
use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

// --- OrdersRelationManager ---

it('can render orders relation manager', function () {
    $client = Client::factory()->create();

    livewire(OrdersRelationManager::class, ['ownerRecord' => $client, 'pageClass' => EditClient::class])
        ->assertSuccessful();
});

it('can list orders for a client', function () {
    $client = Client::factory()->create();
    $orders = Order::factory()->count(3)->create(['client_id' => $client->id]);

    livewire(OrdersRelationManager::class, ['ownerRecord' => $client, 'pageClass' => EditClient::class])
        ->assertCanSeeTableRecords($orders);
});

it('can create an order from relation manager', function () {
    $client = Client::factory()->create();

    livewire(OrdersRelationManager::class, ['ownerRecord' => $client, 'pageClass' => EditClient::class])
        ->callTableAction('create', data: [
            'description' => 'Test Order Description',
            'items' => [],
            'total' => 150.00,
            'cost' => 100.00,
            'profit' => 50.00,
            'status' => OrderStatus::Pending->value,
            'order_date' => '2026-03-01',
            'notes' => 'Some notes',
        ])
        ->assertHasNoTableActionErrors();

    $this->assertDatabaseHas(Order::class, [
        'client_id' => $client->id,
        'description' => 'Test Order Description',
    ]);
});

it('can delete an order from relation manager', function () {
    $client = Client::factory()->create();
    $order = Order::factory()->create(['client_id' => $client->id]);

    livewire(OrdersRelationManager::class, ['ownerRecord' => $client, 'pageClass' => EditClient::class])
        ->callTableAction('delete', $order);

    $this->assertModelMissing($order);
});

// --- PaymentsRelationManager ---

it('can render payments relation manager', function () {
    $client = Client::factory()->create();

    livewire(PaymentsRelationManager::class, ['ownerRecord' => $client, 'pageClass' => EditClient::class])
        ->assertSuccessful();
});

it('can list payments for a client', function () {
    $client = Client::factory()->create();
    $payments = Payment::factory()->count(3)->create(['client_id' => $client->id]);

    livewire(PaymentsRelationManager::class, ['ownerRecord' => $client, 'pageClass' => EditClient::class])
        ->assertCanSeeTableRecords($payments);
});

it('can create a payment from relation manager', function () {
    $client = Client::factory()->create();

    livewire(PaymentsRelationManager::class, ['ownerRecord' => $client, 'pageClass' => EditClient::class])
        ->callTableAction('create', data: [
            'amount' => 500.00,
            'payment_method' => PaymentMethod::Transfer->value,
            'reference' => 'TRF-1234-ABCD',
            'payment_date' => '2026-03-01',
            'notes' => 'Payment notes',
        ])
        ->assertHasNoTableActionErrors();

    $this->assertDatabaseHas(Payment::class, [
        'client_id' => $client->id,
        'amount' => 500.00,
    ]);
});

it('can delete a payment from relation manager', function () {
    $client = Client::factory()->create();
    $payment = Payment::factory()->create(['client_id' => $client->id]);

    livewire(PaymentsRelationManager::class, ['ownerRecord' => $client, 'pageClass' => EditClient::class])
        ->callTableAction('delete', $payment);

    $this->assertModelMissing($payment);
});
