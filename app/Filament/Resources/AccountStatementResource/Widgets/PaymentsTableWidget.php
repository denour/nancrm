<?php

namespace App\Filament\Resources\AccountStatementResource\Widgets;

use App\Models\AccountStatement;
use App\Models\Payment;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PaymentsTableWidget extends BaseWidget
{
    public AccountStatement $record;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Abonos del Período';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Payment::query()
                    ->where('client_id', $this->record->client_id)
                    ->whereBetween('payment_date', [
                        $this->record->period_start,
                        $this->record->period_end,
                    ])
            )
            ->columns([
                Tables\Columns\TextColumn::make('payment_date')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Método')
                    ->formatStateUsing(fn ($state) => $state->label())
                    ->badge(),
                Tables\Columns\TextColumn::make('reference')
                    ->label('Referencia'),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Monto')
                    ->money('MXN')
                    ->alignEnd(),
            ])
            ->defaultSort('payment_date', 'asc')
            ->paginated(false);
    }
}
