<?php

namespace App\Filament\Resources\AccountStatementResource\Pages;

use App\Filament\Resources\AccountStatementResource;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewAccountStatement extends ViewRecord
{
    protected static string $resource = AccountStatementResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Estado de Cuenta - '.$this->record->client->name;
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Resumen')
                    ->schema([
                        TextEntry::make('client.name')
                            ->label('Cliente'),
                        TextEntry::make('period_start')
                            ->label('Desde')
                            ->date('d/m/Y'),
                        TextEntry::make('period_end')
                            ->label('Hasta')
                            ->date('d/m/Y'),
                        TextEntry::make('total_orders')
                            ->label('Total Compras')
                            ->money('MXN'),
                        TextEntry::make('total_payments')
                            ->label('Total Abonos')
                            ->money('MXN'),
                        TextEntry::make('balance')
                            ->label('Saldo')
                            ->money('MXN')
                            ->color(fn ($state): string => (float) $state > 0 ? 'danger' : 'success'),
                        TextEntry::make('generated_at')
                            ->label('Generado')
                            ->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(4),
            ]);
    }

    protected function getFooterWidgets(): array
    {
        return [
            AccountStatementResource\Widgets\OrdersTableWidget::class,
            AccountStatementResource\Widgets\PaymentsTableWidget::class,
        ];
    }
}
