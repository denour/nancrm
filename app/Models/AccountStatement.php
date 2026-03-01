<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountStatement extends Model
{
    /** @use HasFactory<\Database\Factories\AccountStatementFactory> */
    use HasFactory;

    protected $fillable = [
        'client_id',
        'period_start',
        'period_end',
        'total_orders',
        'total_payments',
        'balance',
        'pdf_path',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'total_orders' => 'decimal:2',
            'total_payments' => 'decimal:2',
            'balance' => 'decimal:2',
            'generated_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
