<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RepeatInvoiceResource\Pages;
use App\Models\RepeatInvoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RepeatInvoiceResource extends Resource
{
    protected static ?string $model = RepeatInvoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';

    protected static ?string $navigationLabel = 'Recurring';

    protected static ?string $modelLabel = 'Recurring Invoices';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('client')->label('Client')->required()->maxLength(180),
                Forms\Components\Select::make('cadence')->label('Cadence')->options(['monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'yearly' => 'Yearly'])->required(),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\DatePicker::make('next_on')->label('Next'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client')->label('Client')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cadence')->label('Cadence')->badge()->searchable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_on')->label('Next')->date()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
