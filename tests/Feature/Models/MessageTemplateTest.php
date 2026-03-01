<?php

use App\Models\Client;
use App\Models\MessageTemplate;
use App\Models\Order;

// Zero
it('has no templates initially', function () {
    expect(MessageTemplate::count())->toBe(0);
});

// One
it('can create a message template', function () {
    $template = MessageTemplate::factory()->create();

    expect($template)->toBeInstanceOf(MessageTemplate::class)
        ->and($template->body)->not->toBeEmpty();
});

// Interface - Tag replacement
it('replaces client tags in body', function () {
    $client = Client::factory()->create(['name' => 'María López']);
    $template = MessageTemplate::factory()->create([
        'body' => 'Hola [cliente], tu saldo es [saldo].',
    ]);

    $result = $template->replaceTags($client);

    expect($result)->toContain('María López')
        ->and($result)->toContain('$');
});

it('replaces order tags when order is provided', function () {
    $client = Client::factory()->create(['name' => 'Juan']);
    $order = Order::factory()->create([
        'client_id' => $client->id,
        'description' => 'Zapatos Nike Air',
    ]);
    $template = MessageTemplate::factory()->create([
        'body' => 'Hola [cliente], tu pedido [pedido] está listo.',
    ]);

    $result = $template->replaceTags($client, $order);

    expect($result)->toContain('Juan')
        ->and($result)->toContain('Zapatos Nike Air');
});

it('replaces fecha tag with current date', function () {
    $client = Client::factory()->create();
    $template = MessageTemplate::factory()->create([
        'body' => 'Fecha: [fecha]',
    ]);

    $result = $template->replaceTags($client);

    expect($result)->toContain(now()->format('d/m/Y'));
});

// Boundaries
it('can be whatsapp type', function () {
    $template = MessageTemplate::factory()->whatsapp()->create();

    expect($template->type)->toBe('whatsapp');
});

it('can be email type', function () {
    $template = MessageTemplate::factory()->email()->create();

    expect($template->type)->toBe('email')
        ->and($template->subject)->not->toBeNull();
});
