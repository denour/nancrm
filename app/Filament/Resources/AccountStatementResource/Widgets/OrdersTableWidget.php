<?php

namespace App\Filament\Resources\AccountStatementResource\Widgets;

use App\Models\AccountStatement;
use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class OrdersTableWidget extends BaseWidget
{
    public AccountStatement $record;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Compras del Período';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->where('client_id', $this->record->client_id)
                    ->whereBetween('order_date', [
                        $this->record->period_start,
                        $this->record->period_end,
                    ])
            )
            ->columns([
                Tables\Columns\TextColumn::make('order_date')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Descripción')
                    ->limit(50),
                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state->label())
                    ->color(fn ($state) => $state->color()),
                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->money('MXN')
                    ->alignEnd(),
            ])
            ->defaultSort('order_date', 'asc')
            ->paginated(false);
    }
}
