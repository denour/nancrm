<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    /** @use HasFactory<\Database\Factories\MessageTemplateFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'subject',
        'body',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function replaceTags(Client $client, ?Order $order = null): string
    {
        $body = $this->attributes['body'];

        $replacements = [
            '[cliente]' => $client->name,
            '[saldo]' => '$'.number_format($client->balance, 2),
            '[fecha]' => now()->format('d/m/Y'),
        ];

        if ($order) {
            $replacements['[pedido]'] = $order->description;
        }

        return str_replace(array_keys($replacements), array_values($replacements), $body);
    }
}
