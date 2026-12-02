<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QuietSitResource\Pages;
use App\Models\QuietSit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuietSitResource extends Resource
{
    protected static ?string $model = QuietSit::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Stillness';

    protected static ?string $modelLabel = 'Christian Meditation';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sit_name')->label('Sit')->required()->maxLength(180),
                Forms\Components\DatePicker::make('sat_on')->label('Date'),
                Forms\Components\TextInput::make('verse_line')->label('Repeated verse')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('alone')->label('Alone in the nave'),
                Forms\Components\Select::make('method')->label('Method')->options(['jesus_prayer' => 'Jesus Prayer', 'lectio' => 'Lectio', 'silence' => 'Silence', 'examen' => 'Examen'])->required(),
                Forms\Components\Textarea::make('afterword')->label('Afterword')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sit_name')->label('Sit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sat_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('verse_line')->label('Repeated verse')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('alone')->label('Alone in the nave')->boolean(),
                Tables\Columns\TextColumn::make('method')->label('Method')->badge()->searchable(),
                Tables\Columns\TextColumn::make('afterword')->label('Afterword')->limit(40)->toggleable(),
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
