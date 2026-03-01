<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Services\BalanceService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $balanceService = new BalanceService;

        return [
            Stat::make('Clientes Activos', Client::where('is_active', true)->count())
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make('Pedidos del Mes', Order::whereMonth('order_date', now()->month)->whereYear('order_date', now()->year)->count())
                ->icon('heroicon-o-shopping-bag')
                ->color('info'),
            Stat::make('Ingresos del Mes', '$'.number_format(Payment::whereMonth('payment_date', now()->month)->whereYear('payment_date', now()->year)->sum('amount'), 2))
                ->icon('heroicon-o-banknotes')
                ->color('success'),
            Stat::make('Saldo por Cobrar', '$'.number_format($balanceService->getTotalPendingBalance(), 2))
                ->icon('heroicon-o-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
