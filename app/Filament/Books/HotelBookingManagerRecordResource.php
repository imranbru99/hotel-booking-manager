<?php

namespace App\Filament\Books;

use App\Filament\Books\HotelBookingManagerRecordResource\Pages;
use App\Models\HotelBookingManagerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HotelBookingManagerRecordResource extends Resource
{
    protected static ?string $model = HotelBookingManagerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Hotel Booking Manager';

    protected static ?string $modelLabel = 'Hotel Booking Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('folio_no')->label('Folio')->required()->maxLength(180),
                Forms\Components\TextInput::make('room_code')->label('Room')->required()->maxLength(180),
                Forms\Components\Toggle::make('checked_in')->label('Checked in'),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('folio_no')->label('Folio')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('room_code')->label('Room')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('checked_in')->label('Checked in')->boolean(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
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
