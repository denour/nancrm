<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccountStatementResource\Pages;
use App\Models\AccountStatement;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class AccountStatementResource extends Resource
{
    protected static ?string $model = AccountStatement::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Estados de Cuenta';

    protected static ?string $modelLabel = 'Estado de Cuenta';

    protected static ?string $pluralModelLabel = 'Estados de Cuenta';

    protected static ?int $navigationSort = 4;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client.name')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('period_start')
                    ->label('Desde')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('period_end')
                    ->label('Hasta')
                    ->date('d/m/Y'),
                Tables\Columns\TextColumn::make('total_orders')
                    ->label('Pedidos')
                    ->money('MXN'),
                Tables\Columns\TextColumn::make('total_payments')
                    ->label('Pagos')
                    ->money('MXN'),
                Tables\Columns\TextColumn::make('balance')
                    ->label('Saldo')
                    ->money('MXN')
                    ->color(fn (AccountStatement $record): string => (float) $record->balance > 0 ? 'danger' : 'success'),
                Tables\Columns\TextColumn::make('generated_at')
                    ->label('Generado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('generated_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('client_id')
                    ->label('Cliente')
                    ->relationship('client', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('download')
                    ->label('Descargar PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->url(fn (AccountStatement $record): ?string => $record->pdf_path ? Storage::url($record->pdf_path) : null)
                    ->visible(fn (AccountStatement $record): bool => (bool) $record->pdf_path)
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('whatsapp')
                    ->label('Enviar WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('success')
                    ->url(function (AccountStatement $record): string {
                        $client = $record->client;
                        $phone = preg_replace('/\D/', '', $client->phone ?? '');

                        $message = "Hola {$client->name}, te compartimos tu estado de cuenta:\n\n"
                            ."Período: {$record->period_start->format('d/m/Y')} - {$record->period_end->format('d/m/Y')}\n"
                            .'Total Pedidos: $'.number_format($record->total_orders, 2)."\n"
                            .'Total Pagos: $'.number_format($record->total_payments, 2)."\n"
                            .'Saldo: $'.number_format($record->balance, 2)."\n\n"
                            .'Gracias por tu preferencia.';

                        return 'https://wa.me/'.$phone.'?text='.urlencode($message);
                    })
                    ->visible(fn (AccountStatement $record): bool => (bool) $record->client?->phone)
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAccountStatements::route('/'),
            'view' => Pages\ViewAccountStatement::route('/{record}'),
        ];
    }
}
