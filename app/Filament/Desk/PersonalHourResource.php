<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PersonalHourResource\Pages;
use App\Models\PersonalHour;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalHourResource extends Resource
{
    protected static ?string $model = PersonalHour::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Hours';

    protected static ?string $modelLabel = 'Time Tracker Personal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('label')->label('Label')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\Toggle::make('planned')->label('Planned'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')->label('Label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\IconColumn::make('planned')->label('Planned')->boolean(),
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
