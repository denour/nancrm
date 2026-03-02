<?php

use App\Models\Client;
use App\Models\NotificationLog;
use App\Models\Order;
use App\Services\NotificationService;

beforeEach(function () {
    $this->service = new NotificationService;
});

// Zero
it('generates whatsapp link for client without phone', function () {
    $client = Client::factory()->create(['phone' => null]);

    $link = $this->service->generateWhatsAppLink($client, 'Hola');

    expect($link)->toContain('https://wa.me/')
        ->and($link)->toContain('text=Hola');
});

// One
it('generates whatsapp link with proper phone format', function () {
    $client = Client::factory()->create(['phone' => '+52 55 1234 5678']);

    $link = $this->service->generateWhatsAppLink($client, 'Hola');

    expect($link)->toBe('https://wa.me/525512345678?text=Hola');
});

it('logs whatsapp notification', function () {
    $client = Client::factory()->create();

    $log = $this->service->logWhatsAppNotification($client, 'Test message');

    expect($log)->toBeInstanceOf(NotificationLog::class)
        ->and($log->channel)->toBe('whatsapp')
        ->and($log->status)->toBe('sent')
        ->and($log->sent_at)->not->toBeNull();
});

// Interface
it('generates collection message with client name and balance', function () {
    $client = Client::factory()->create(['name' => 'María López']);
    Order::factory()->create(['client_id' => $client->id, 'total' => 750]);

    $message = $this->service->generateCollectionMessage($client);

    expect($message)->toContain('María López')
        ->and($message)->toContain('750.00');
});

it('generates order status notification message', function () {
    $client = Client::factory()->create(['name' => 'Juan']);
    $order = Order::factory()->delivered()->create([
        'client_id' => $client->id,
        'description' => 'Zapatos Nike',
    ]);

    $message = $this->service->notifyOrderStatus($client, $order);

    expect($message)->toContain('Juan')
        ->and($message)->toContain('Zapatos Nike')
        ->and($message)->toContain('Entregado');
});

// Many
it('can log multiple notifications for same client', function () {
    $client = Client::factory()->create();

    $this->service->logWhatsAppNotification($client, 'Message 1');
    $this->service->logWhatsAppNotification($client, 'Message 2');
    $this->service->logWhatsAppNotification($client, 'Message 3');

    expect(NotificationLog::where('client_id', $client->id)->count())->toBe(3);
});

// Boundaries
it('encodes special characters in whatsapp message', function () {
    $client = Client::factory()->create(['phone' => '5512345678']);

    $link = $this->service->generateWhatsAppLink($client, 'Hola, ¿cómo estás?');

    expect($link)->toContain(urlencode('Hola, ¿cómo estás?'));
});

it('sends email and creates notification log', function () {
    \Illuminate\Support\Facades\Mail::fake();

    $client = Client::factory()->create(['email' => 'test@example.com']);

    $service = new NotificationService;
    $log = $service->sendEmail($client, 'Test Subject', \App\Mail\CollectionReminderMail::class);

    \Illuminate\Support\Facades\Mail::assertQueued(\App\Mail\CollectionReminderMail::class);
    expect($log)->toBeInstanceOf(NotificationLog::class)
        ->and($log->channel)->toBe('email')
        ->and($log->status)->toBe('sent')
        ->and($log->subject)->toBe('Test Subject');
});
