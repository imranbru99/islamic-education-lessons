<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MadrasaLessonResource\Pages;
use App\Models\MadrasaLesson;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MadrasaLessonResource extends Resource
{
    protected static ?string $model = MadrasaLesson::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Classes';

    protected static ?string $modelLabel = 'Islamic Education Lessons';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('class_name')->label('Class')->required()->maxLength(180),
                Forms\Components\TextInput::make('book_name')->label('Book')->required()->maxLength(180),
                Forms\Components\TextInput::make('teacher_name')->label('Teacher')->required()->maxLength(180),
                Forms\Components\DatePicker::make('taught_on')->label('Taught'),
                Forms\Components\TextInput::make('homework_ayah')->label('Homework ayah')->required()->maxLength(180),
                Forms\Components\Toggle::make('ready')->label('Ready'),
                Forms\Components\Textarea::make('plan')->label('Plan')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('class_name')->label('Class')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('book_name')->label('Book')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('teacher_name')->label('Teacher')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('taught_on')->label('Taught')->date()->sortable(),
                Tables\Columns\TextColumn::make('homework_ayah')->label('Homework ayah')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('ready')->label('Ready')->boolean(),
                Tables\Columns\TextColumn::make('plan')->label('Plan')->limit(40)->toggleable(),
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
