<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TopClientsTable extends BaseWidget
{
    protected static ?string $heading = 'Top 5 Clientes por Volumen';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Client::query()
                    ->where('is_active', true)
                    ->withSum('orders', 'total')
                    ->orderByDesc('orders_sum_total')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Cliente'),
                Tables\Columns\TextColumn::make('orders_sum_total')
                    ->label('Total Pedidos')
                    ->money('MXN')
                    ->default(0),
                Tables\Columns\TextColumn::make('balance')
                    ->label('Saldo')
                    ->money('MXN')
                    ->getStateUsing(fn (Client $record): float => $record->balance)
                    ->color(fn (Client $record): string => $record->balance > 0 ? 'danger' : 'success'),
            ])
            ->paginated(false);
    }
}
