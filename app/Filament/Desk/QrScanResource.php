<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QrScanResource\Pages;
use App\Models\QrScan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QrScanResource extends Resource
{
    protected static ?string $model = QrScan::class;

    protected static ?string $navigationIcon = 'heroicon-o-qr-code';

    protected static ?string $navigationLabel = 'Scans';

    protected static ?string $modelLabel = 'QR Code Scanner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('label')->label('Label')->required()->maxLength(180),
                Forms\Components\TextInput::make('points_to')->label('Points to')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('scanned_at')->label('Scanned'),
                Forms\Components\Toggle::make('trusted')->label('Trusted'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')->label('Label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('points_to')->label('Points to')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('scanned_at')->label('Scanned')->date()->sortable(),
                Tables\Columns\IconColumn::make('trusted')->label('Trusted')->boolean(),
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
