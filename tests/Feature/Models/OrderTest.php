<?php

use App\Enums\OrderStatus;
use App\Models\Client;
use App\Models\Order;

// Zero
it('has no orders initially', function () {
    expect(Order::count())->toBe(0);
});

// One
it('can create an order', function () {
    $order = Order::factory()->create();

    expect($order)->toBeInstanceOf(Order::class)
        ->and($order->description)->not->toBeEmpty()
        ->and($order->status)->toBe(OrderStatus::Pending);
});

// Many
it('can create multiple orders for a client', function () {
    $client = Client::factory()->create();
    Order::factory()->count(5)->create(['client_id' => $client->id]);

    expect($client->orders)->toHaveCount(5);
});

// Boundaries
it('casts status to OrderStatus enum', function () {
    $order = Order::factory()->create(['status' => 'delivered']);

    expect($order->status)->toBe(OrderStatus::Delivered);
});

it('casts items to array', function () {
    $items = [
        ['name' => 'Zapatos', 'quantity' => 2, 'price' => 150.00],
        ['name' => 'Bolso', 'quantity' => 1, 'price' => 300.00],
    ];
    $order = Order::factory()->create(['items' => $items]);

    expect($order->items)->toBeArray()->toHaveCount(2)
        ->and($order->items[0]['name'])->toBe('Zapatos');
});

it('casts dates properly', function () {
    $order = Order::factory()->create([
        'order_date' => '2026-01-15',
        'delivery_date' => '2026-01-20',
    ]);

    expect($order->order_date)->toBeInstanceOf(\Illuminate\Support\Carbon::class)
        ->and($order->delivery_date)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
});

// Interface
it('belongs to a client', function () {
    $order = Order::factory()->create();

    expect($order->client)->toBeInstanceOf(Client::class);
});

it('can use factory states', function () {
    $purchased = Order::factory()->purchased()->create();
    $delivered = Order::factory()->delivered()->create();
    $cancelled = Order::factory()->cancelled()->create();

    expect($purchased->status)->toBe(OrderStatus::Purchased)
        ->and($delivered->status)->toBe(OrderStatus::Delivered)
        ->and($cancelled->status)->toBe(OrderStatus::Cancelled);
});

// Exceptional
it('allows null delivery date', function () {
    $order = Order::factory()->create(['delivery_date' => null]);

    expect($order->delivery_date)->toBeNull();
});

it('allows null items', function () {
    $order = Order::factory()->create(['items' => null]);

    expect($order->items)->toBeNull();
});
