<?php

namespace App\Filament\Desk;

use App\Filament\Desk\InvoiceStencilResource\Pages;
use App\Models\InvoiceStencil;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceStencilResource extends Resource
{
    protected static ?string $model = InvoiceStencil::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationLabel = 'Templates';

    protected static ?string $modelLabel = 'Invoice Templates';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Template')->required()->maxLength(180),
                Forms\Components\Textarea::make('default_note')->label('Default note')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('taxed')->label('Tax line'),
                Forms\Components\TextInput::make('currency')->label('Currency')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Template')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('default_note')->label('Default note')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('taxed')->label('Tax line')->boolean(),
                Tables\Columns\TextColumn::make('currency')->label('Currency')->searchable()->sortable(),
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
