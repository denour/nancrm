<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Services\AiService;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;

class AiInsightsWidget extends Widget
{
    protected static ?int $sort = 5;

    protected static string $view = 'filament.widgets.ai-insights-widget';

    protected int|string|array $columnSpan = 'full';

    public string $insights = '';

    public bool $isLoading = false;

    public function analyze(): void
    {
        $this->isLoading = true;

        try {
            $stats = [
                'total_clients' => Client::where('is_active', true)->count(),
                'total_orders_this_month' => Order::whereMonth('order_date', now()->month)->count(),
                'revenue_this_month' => Payment::whereMonth('payment_date', now()->month)->sum('amount'),
                'total_pending_balance' => Client::where('is_active', true)->get()->sum(fn ($c) => max(0, $c->balance)),
                'orders_by_status' => Order::selectRaw('status, count(*) as count')->groupBy('status')->pluck('count', 'status')->toArray(),
            ];

            $service = new AiService;
            $this->insights = $service->analyzeClientData($stats);
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error al analizar datos')
                ->body($e->getMessage())
                ->danger()
                ->send();

            $this->insights = 'No se pudo obtener el análisis. Verifica la configuración de OpenAI.';
        }

        $this->isLoading = false;
    }
}
