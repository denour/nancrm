<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Services\BalanceService;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class OverdueBalancesWidget extends BaseWidget
{
    protected static ?string $heading = 'Clientes con Saldo Pendiente';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $overdueClientIds = (new BalanceService)->getClientsWithPendingBalance()->pluck('id');

        return $table
            ->query(
                Client::query()->whereIn('id', $overdueClientIds)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Cliente'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Teléfono'),
                Tables\Columns\TextColumn::make('balance')
                    ->label('Saldo Pendiente')
                    ->money('MXN')
                    ->getStateUsing(fn (Client $record): float => $record->balance)
                    ->color('danger'),
            ])
            ->paginated(false);
    }
}
