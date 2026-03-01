<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Purchased = 'purchased';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::Purchased => 'Comprado',
            self::Delivered => 'Entregado',
            self::Cancelled => 'Cancelado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Purchased => 'info',
            self::Delivered => 'success',
            self::Cancelled => 'danger',
        };
    }
}
