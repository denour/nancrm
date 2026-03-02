<?php

use App\Mail\AccountStatementMail;
use App\Mail\CollectionReminderMail;
use App\Mail\OrderStatusMail;
use App\Models\AccountStatement;
use App\Models\Client;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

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

it('renders account statement email content', function () {
    $client = Client::factory()->create(['name' => 'Ana Torres']);
    $statement = AccountStatement::factory()->create([
        'client_id' => $client->id,
        'period_start' => '2026-01-01',
        'period_end' => '2026-01-31',
        'balance' => 1500.50,
    ]);
    $mailable = new AccountStatementMail($client, $statement);

    $mailable->assertSeeInHtml('Ana Torres');
    $mailable->assertSeeInHtml('01/01/2026');
    $mailable->assertSeeInHtml('1,500.50');
});

it('has no attachments when pdf_path is null', function () {
    $client = Client::factory()->create();
    $statement = AccountStatement::factory()->create([
        'client_id' => $client->id,
        'pdf_path' => null,
    ]);
    $mailable = new AccountStatementMail($client, $statement);

    expect($mailable->attachments())->toBeEmpty();
});

it('has attachment when pdf_path exists and file exists', function () {
    Storage::fake('local');
    Storage::put('statements/test.pdf', 'fake-pdf-content');

    $client = Client::factory()->create();
    $statement = AccountStatement::factory()->create([
        'client_id' => $client->id,
        'pdf_path' => 'statements/test.pdf',
    ]);
    $mailable = new AccountStatementMail($client, $statement);

    expect($mailable->attachments())->toHaveCount(1);
});
