<?php

use App\Enums\PaymentMethod;
use App\Models\Client;
use App\Models\Payment;

// Zero
it('has no payments initially', function () {
    expect(Payment::count())->toBe(0);
});

// One
it('can create a payment', function () {
    $payment = Payment::factory()->create();

    expect($payment)->toBeInstanceOf(Payment::class)
        ->and((float) $payment->amount)->toBeGreaterThan(0);
});

// Many
it('can create multiple payments for a client', function () {
    $client = Client::factory()->create();
    Payment::factory()->count(3)->create(['client_id' => $client->id]);

    expect($client->payments)->toHaveCount(3);
});

// Boundaries
it('casts payment_method to PaymentMethod enum', function () {
    $payment = Payment::factory()->create(['payment_method' => 'transfer']);

    expect($payment->payment_method)->toBe(PaymentMethod::Transfer);
});

it('casts payment_date to date', function () {
    $payment = Payment::factory()->create(['payment_date' => '2026-02-15']);

    expect($payment->payment_date)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
});

// Interface
it('belongs to a client', function () {
    $payment = Payment::factory()->create();

    expect($payment->client)->toBeInstanceOf(Client::class);
});

it('can use cash factory state', function () {
    $payment = Payment::factory()->cash()->create();

    expect($payment->payment_method)->toBe(PaymentMethod::Cash);
});

it('can use transfer factory state', function () {
    $payment = Payment::factory()->transfer()->create();

    expect($payment->payment_method)->toBe(PaymentMethod::Transfer)
        ->and($payment->reference)->not->toBeNull();
});

// Exceptional
it('allows null reference', function () {
    $payment = Payment::factory()->create(['reference' => null]);

    expect($payment->reference)->toBeNull();
});
