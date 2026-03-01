<?php

use App\Mail\AccountStatementMail;
use App\Mail\CollectionReminderMail;
use App\Mail\OrderStatusMail;
use App\Models\AccountStatement;
use App\Models\Client;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

it('can send collection reminder email', function () {
    Mail::fake();

    $client = Client::factory()->create(['email' => 'test@example.com']);

    Mail::to($client->email)->send(new CollectionReminderMail($client));

    Mail::assertQueued(CollectionReminderMail::class, function ($mail) {
        return $mail->hasSubject('Recordatorio de Saldo Pendiente');
    });
});

it('can send order status email', function () {
    Mail::fake();

    $client = Client::factory()->create();
    $order = Order::factory()->delivered()->create(['client_id' => $client->id]);

    Mail::to($client->email)->send(new OrderStatusMail($client, $order));

    Mail::assertQueued(OrderStatusMail::class, function ($mail) use ($order) {
        return str_contains($mail->envelope()->subject, $order->description);
    });
});

it('can send account statement email', function () {
    Mail::fake();

    $client = Client::factory()->create();
    $statement = AccountStatement::factory()->create(['client_id' => $client->id]);

    Mail::to($client->email)->send(new AccountStatementMail($client, $statement));

    Mail::assertQueued(AccountStatementMail::class, function ($mail) use ($client) {
        return str_contains($mail->envelope()->subject, $client->name);
    });
});

it('renders collection reminder email content', function () {
    $client = Client::factory()->create(['name' => 'María López']);
    $mailable = new CollectionReminderMail($client);

    $mailable->assertSeeInHtml('María López');
    $mailable->assertSeeInHtml('Recordatorio de Saldo Pendiente');
});

it('renders order status email content', function () {
    $client = Client::factory()->create(['name' => 'Juan']);
    $order = Order::factory()->delivered()->create([
        'client_id' => $client->id,
        'description' => 'Zapatos Nike',
    ]);
    $mailable = new OrderStatusMail($client, $order);

    $mailable->assertSeeInHtml('Juan');
    $mailable->assertSeeInHtml('Zapatos Nike');
    $mailable->assertSeeInHtml('Entregado');
});
