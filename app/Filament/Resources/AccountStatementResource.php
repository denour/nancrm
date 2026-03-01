<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccountStatementResource\Pages;
use App\Models\AccountStatement;
use Filament\Forms;
use Filament\Forms\Form;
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

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('client_id')
                    ->label('Cliente')
                    ->relationship('client', 'name')
                    ->disabled(),
                Forms\Components\DatePicker::make('period_start')
                    ->label('Desde')
                    ->disabled(),
                Forms\Components\DatePicker::make('period_end')
                    ->label('Hasta')
                    ->disabled(),
                Forms\Components\TextInput::make('total_orders')
                    ->label('Total Pedidos')
                    ->prefix('$')
                    ->disabled(),
                Forms\Components\TextInput::make('total_payments')
                    ->label('Total Pagos')
                    ->prefix('$')
                    ->disabled(),
                Forms\Components\TextInput::make('balance')
                    ->label('Saldo')
                    ->prefix('$')
                    ->disabled(),
            ]);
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
                Tables\Actions\Action::make('download')
                    ->label('Descargar PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->url(fn (AccountStatement $record): ?string => $record->pdf_path ? Storage::url($record->pdf_path) : null)
                    ->visible(fn (AccountStatement $record): bool => (bool) $record->pdf_path)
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
        ];
    }
}
