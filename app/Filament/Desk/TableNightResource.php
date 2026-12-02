<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TableNightResource\Pages;
use App\Models\TableNight;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TableNightResource extends Resource
{
    protected static ?string $model = TableNight::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Gatherings';

    protected static ?string $modelLabel = 'Interfaith Community';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('gathering_name')->label('Gathering')->required()->maxLength(180),
                Forms\Components\TextInput::make('host_name')->label('Host')->required()->maxLength(180),
                Forms\Components\DatePicker::make('meets_on')->label('Meets'),
                Forms\Components\TextInput::make('traditions')->label('Traditions present')->required()->maxLength(180),
                Forms\Components\TextInput::make('seats')->label('Seats')->numeric(),
                Forms\Components\Toggle::make('debate_off')->label('Debate stayed off'),
                Forms\Components\Textarea::make('question')->label('Shared question')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('gathering_name')->label('Gathering')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('host_name')->label('Host')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('meets_on')->label('Meets')->date()->sortable(),
                Tables\Columns\TextColumn::make('traditions')->label('Traditions present')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('seats')->label('Seats')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('debate_off')->label('Debate stayed off')->boolean(),
                Tables\Columns\TextColumn::make('question')->label('Shared question')->limit(40)->toggleable(),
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
