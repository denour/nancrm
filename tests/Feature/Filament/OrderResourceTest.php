<?php

use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource;
use App\Filament\Resources\OrderResource\Pages\CreateOrder;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Models\Client;
use App\Models\Order;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can render the list page', function () {
    $this->get(OrderResource::getUrl('index'))
        ->assertSuccessful();
});

it('can list orders', function () {
    $orders = Order::factory()->count(3)->create();

    livewire(ListOrders::class)
        ->assertCanSeeTableRecords($orders);
});

it('can filter orders by status', function () {
    $pending = Order::factory()->create(['status' => OrderStatus::Pending]);
    $delivered = Order::factory()->delivered()->create();

    livewire(ListOrders::class)
        ->filterTable('status', OrderStatus::Pending->value)
        ->assertCanSeeTableRecords([$pending])
        ->assertCanNotSeeTableRecords([$delivered]);
});

it('can create an order', function () {
    $client = Client::factory()->create();

    livewire(CreateOrder::class)
        ->fillForm([
            'client_id' => $client->id,
            'description' => 'Zapatos Nike Air Max',
            'items' => [],
            'total' => 1500,
            'cost' => 800,
            'profit' => 700,
            'status' => OrderStatus::Pending->value,
            'order_date' => '2026-01-15',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas(Order::class, [
        'client_id' => $client->id,
        'description' => 'Zapatos Nike Air Max',
    ]);
});

it('requires client and description to create order', function () {
    livewire(CreateOrder::class)
        ->fillForm([
            'client_id' => null,
            'description' => '',
        ])
        ->call('create')
        ->assertHasFormErrors(['client_id', 'description']);
});
