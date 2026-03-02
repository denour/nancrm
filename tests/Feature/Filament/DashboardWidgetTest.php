<?php

use App\Filament\Widgets\OverdueBalancesWidget;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\TopClientsTable;
use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

// OverdueBalancesWidget tests

it('can render the overdue balances widget', function () {
    livewire(OverdueBalancesWidget::class)
        ->assertSuccessful();
});

it('shows clients with pending balance in overdue balances widget', function () {
    $client = Client::factory()->create(['is_active' => true]);

    Order::factory()->create([
        'client_id' => $client->id,
        'total' => 1000.00,
        'order_date' => now(),
    ]);

    Payment::factory()->create([
        'client_id' => $client->id,
        'amount' => 400.00,
        'payment_date' => now(),
    ]);

    livewire(OverdueBalancesWidget::class)
        ->assertCanSeeTableRecords([$client]);
});

it('does not show clients with zero balance in overdue balances widget', function () {
    $client = Client::factory()->create(['is_active' => true]);

    Order::factory()->create([
        'client_id' => $client->id,
        'total' => 500.00,
        'order_date' => now(),
    ]);

    Payment::factory()->create([
        'client_id' => $client->id,
        'amount' => 500.00,
        'payment_date' => now(),
    ]);

    livewire(OverdueBalancesWidget::class)
        ->assertCanNotSeeTableRecords([$client]);
});

// RevenueChart tests

it('can render revenue chart widget', function () {
    livewire(RevenueChart::class)
        ->assertSuccessful();
});

it('returns correct data structure from revenue chart', function () {
    $client = Client::factory()->create();

    Order::factory()->create([
        'client_id' => $client->id,
        'cost' => 200.00,
        'total' => 400.00,
        'order_date' => now(),
    ]);

    Payment::factory()->create([
        'client_id' => $client->id,
        'amount' => 300.00,
        'payment_date' => now(),
    ]);

    $widget = new RevenueChart;
    $data = invade($widget)->getData();

    expect($data)
        ->toHaveKey('datasets')
        ->toHaveKey('labels')
        ->and($data['datasets'])->toHaveCount(2)
        ->and($data['labels'])->toHaveCount(6)
        ->and($data['datasets'][0]['label'])->toBe('Ingresos (Pagos)')
        ->and($data['datasets'][1]['label'])->toBe('Costos (Pedidos)');
});

// TopClientsTable tests

it('can render top clients widget', function () {
    livewire(TopClientsTable::class)
        ->assertSuccessful();
});

it('shows active clients with orders in top clients widget', function () {
    $activeClient = Client::factory()->create(['is_active' => true]);

    Order::factory()->create([
        'client_id' => $activeClient->id,
        'total' => 1500.00,
        'order_date' => now(),
    ]);

    livewire(TopClientsTable::class)
        ->assertCanSeeTableRecords([$activeClient]);
});

it('does not show inactive clients in top clients widget', function () {
    $inactiveClient = Client::factory()->create(['is_active' => false]);

    Order::factory()->create([
        'client_id' => $inactiveClient->id,
        'total' => 2000.00,
        'order_date' => now(),
    ]);

    livewire(TopClientsTable::class)
        ->assertCanNotSeeTableRecords([$inactiveClient]);
});
