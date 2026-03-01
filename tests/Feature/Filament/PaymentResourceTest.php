<?php

use App\Enums\PaymentMethod;
use App\Filament\Resources\PaymentResource;
use App\Filament\Resources\PaymentResource\Pages\CreatePayment;
use App\Filament\Resources\PaymentResource\Pages\ListPayments;
use App\Models\Client;
use App\Models\Payment;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can render the list page', function () {
    $this->get(PaymentResource::getUrl('index'))
        ->assertSuccessful();
});

it('can list payments', function () {
    $payments = Payment::factory()->count(3)->create();

    livewire(ListPayments::class)
        ->assertCanSeeTableRecords($payments);
});

it('can create a payment', function () {
    $client = Client::factory()->create();

    livewire(CreatePayment::class)
        ->fillForm([
            'client_id' => $client->id,
            'amount' => 500,
            'payment_method' => PaymentMethod::Transfer->value,
            'reference' => 'TRF-1234',
            'payment_date' => '2026-01-15',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas(Payment::class, [
        'client_id' => $client->id,
        'amount' => 500,
    ]);
});

it('requires client and amount to create payment', function () {
    livewire(CreatePayment::class)
        ->fillForm([
            'client_id' => null,
            'amount' => null,
        ])
        ->call('create')
        ->assertHasFormErrors(['client_id', 'amount']);
});
