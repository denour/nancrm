<?php

namespace App\Services;

use App\Models\Client;
use App\Models\NotificationLog;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function generateWhatsAppLink(Client $client, string $message): string
    {
        $phone = preg_replace('/[^0-9]/', '', $client->phone ?? '');

        return 'https://wa.me/'.$phone.'?text='.urlencode($message);
    }

    public function sendEmail(Client $client, string $subject, string $mailable): NotificationLog
    {
        Mail::to($client->email)->send(new $mailable($client));

        return NotificationLog::create([
            'client_id' => $client->id,
            'type' => 'general',
            'channel' => 'email',
            'subject' => $subject,
            'message' => "Email enviado: {$subject}",
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    public function logWhatsAppNotification(Client $client, string $message, string $type = 'cobro'): NotificationLog
    {
        return NotificationLog::create([
            'client_id' => $client->id,
            'type' => $type,
            'channel' => 'whatsapp',
            'subject' => null,
            'message' => $message,
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    public function generateCollectionMessage(Client $client): string
    {
        $balance = number_format($client->balance, 2);

        return "Hola {$client->name}, te recordamos que tienes un saldo pendiente de \${$balance}. Gracias por tu preferencia.";
    }

    public function notifyOrderStatus(Client $client, Order $order): string
    {
        $statusLabel = $order->status->label();

        return "Hola {$client->name}, tu pedido \"{$order->description}\" ha cambiado a estado: {$statusLabel}.";
    }
}
