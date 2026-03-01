<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Payment;
use Filament\Widgets\ChartWidget;

class RevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Ingresos vs Costos (6 meses)';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));

        $payments = $months->map(function ($date) {
            return Payment::whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->sum('amount');
        });

        $costs = $months->map(function ($date) {
            return Order::whereMonth('order_date', $date->month)
                ->whereYear('order_date', $date->year)
                ->sum('cost');
        });

        return [
            'datasets' => [
                [
                    'label' => 'Ingresos (Pagos)',
                    'data' => $payments->toArray(),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                ],
                [
                    'label' => 'Costos (Pedidos)',
                    'data' => $costs->toArray(),
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                ],
            ],
            'labels' => $months->map(fn ($d) => $d->format('M Y'))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
