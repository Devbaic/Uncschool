<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MarkResource\Pages;
use App\Filament\Resources\MarkResource\RelationManagers;
use App\Models\Mark;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Card;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
class MarkResource extends Resource
{
    protected static ?string $model = Mark::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make() // wrap fields in a card for a clean look
                ->columns(3) // 3 fields side by side if screen is wide
                ->schema([
                    // Student Select
                    Select::make('student_id')
                        ->label('Student')
                        ->relationship('students', 'name') // make sure the relationship exists
                        ->required()
                        ->preload()
                        ->searchable() // allows searching students
                         // loads all students
                        ->placeholder('Select a student')
                        ->prefixIcon('heroicon-o-user'),

        // Exam Select
        Select::make('exam_id')
            ->label('Exam')
            ->relationship('exams','name') // make sure the relationship exists
            ->required()
            ->searchable()
            ->preload()
            ->placeholder('Select an exam')
            ->prefixIcon('heroicon-o-document-text'),

        // Marks Input
        TextInput::make('marks_obtained')
            ->label('Marks Obtained')
            ->numeric()  // only allow numbers
            ->required()
            ->minValue(0)  // optional: minimum marks
            ->maxValue(100) // optional: maximum marks
            ->placeholder('Enter marks')
            ->prefixIcon('heroicon-o-pencil'),
            ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('students.name')
            ->label('Student')
            ->searchable()
            ->sortable()
            ->toggleable(),

        // Exam Column (relationship)
        TextColumn::make('exams.name')
            ->label('Exam')
            ->searchable()
            ->sortable()
            ->toggleable(),

        // Marks Obtained Column
        TextColumn::make('marks_obtained')
            ->label('Marks')
            ->sortable()
            ->toggleable()
            ->color('primary') // optional: color text
          , // tooltip for extra info

        // Created At Column
        BadgeColumn::make('created_at')
            ->label('Created')
            ->dateTime('M d, Y H:i')
            ->colors([
                'primary' => fn($state) => true, // always blue
            ])
            ->sortable()
            ->toggleable(),

        // Updated At Column
        BadgeColumn::make('updated_at')
            ->label('Updated')
            ->dateTime('M d, Y H:i')
            ->colors([
                'secondary' => fn($state) => true, // grey
        ])
        ->sortable()
        ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMarks::route('/'),
            // 'create' => Pages\CreateMark::route('/create'),
            // 'edit' => Pages\EditMark::route('/{record}/edit'),
        ];
    }
}
