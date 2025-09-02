<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HtBookingResource\Pages;
use App\Filament\Resources\HtBookingResource\RelationManagers;
use App\Filament\Resources\HtBookingResource\RelationManagers\RoomsRelationManager;
use App\Filament\Resources\HtBookingResource\RelationManagers\FoodsRelationManager;
use App\Filament\Resources\HtBookingResource\Pages\ManageAddress;
use App\Models\HtBooking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HtBookingResource extends Resource
{
    protected static ?string $model = HtBooking::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Hotel Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options([
                    'pending' => 'Pending',
                    'confirmed' => 'Confirmed',
                    'cancelled' => 'Cancelled',
                    ])
                    ->required(),
                Forms\Components\Select::make('payment_status')
                    ->options([
                    'unpaid' => 'Unpaid',
                    'paid' => 'Paid',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('total_amount')
                    ->numeric()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('user.name')->label('User'),
                TextColumn::make('status')->badge(),
                TextColumn::make('payment_status')->badge(),
                TextColumn::make('total_amount')->money('idr'),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            RoomsRelationManager::class,
            FoodsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHtBookings::route('/'),
            'create' => Pages\CreateHtBooking::route('/create'),
            'edit' => Pages\EditHtBooking::route('/{record}/edit'),
            'address' => Pages\ManageAddress::route('/{record}/address'),
        ];
    }
}
