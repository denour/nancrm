<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Filament\Resources\OrderResource;
use App\Filament\Resources\OrderResource\Pages\EditOrder;
use App\Filament\Resources\PaymentResource;
use App\Filament\Resources\PaymentResource\Pages\EditPayment;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

// --- Order Edit Page ---

it('can render the order edit page', function () {
    $order = Order::factory()->create();

    $this->get(OrderResource::getUrl('edit', ['record' => $order]))
        ->assertSuccessful();
});

it('can update an order', function () {
    $order = Order::factory()->create();

    livewire(EditOrder::class, ['record' => $order->getRouteKey()])
        ->fillForm([
            'description' => 'Updated Description',
            'total' => 999.99,
            'status' => OrderStatus::Purchased->value,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas(Order::class, [
        'id' => $order->id,
        'description' => 'Updated Description',
    ]);
});

it('can delete an order from edit page', function () {
    $order = Order::factory()->create();

    livewire(EditOrder::class, ['record' => $order->getRouteKey()])
        ->callAction('delete');

    $this->assertModelMissing($order);
});

// --- Payment Edit Page ---

it('can render the payment edit page', function () {
    $payment = Payment::factory()->create();

    $this->get(PaymentResource::getUrl('edit', ['record' => $payment]))
        ->assertSuccessful();
});

it('can update a payment', function () {
    $payment = Payment::factory()->create();

    livewire(EditPayment::class, ['record' => $payment->getRouteKey()])
        ->fillForm([
            'amount' => 750.50,
            'payment_method' => PaymentMethod::Card->value,
            'reference' => 'CARD-5678',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas(Payment::class, [
        'id' => $payment->id,
        'amount' => 750.50,
    ]);
});

it('can delete a payment from edit page', function () {
    $payment = Payment::factory()->create();

    livewire(EditPayment::class, ['record' => $payment->getRouteKey()])
        ->callAction('delete');

    $this->assertModelMissing($payment);
});
