<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamResource\Pages;
use App\Filament\Resources\ExamResource\RelationManagers;
use App\Models\Exam;
use App\Models\Subject;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Card;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
 
class ExamResource extends Resource
{
    protected static ?string $recordTitleAttribute = 'title';
    protected static ?string $model = Exam::class;

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';
    protected static ?string $navigationLabel = 'Custom Navigation Label';
    public static function form(Form $form): Form
    {

        return $form
            ->schema([
            Card::make() // Wrap fields in a card for a clean look
            ->columns(1) // Single column layout
            ->schema([
                // Name Input
                TextInput::make('name')
                    ->label('Name')
                    ->placeholder('Enter your name')
                    ->required()
                    ->maxLength(255)
                    ->prefixIcon('heroicon-o-user'),

                // Day Picker
                DatePicker::make('date')
                    ->label('Day')
                    ->required()
                    ->placeholder('Select a date')
                    ->prefixIcon('heroicon-o-calendar'),

                // Subject Select
                Select::make('subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'name') // Make sure the relationship exists in your model
                    ->required()
                    ->searchable() // nice for many subjects
                    ->preload()    // preload all subjects
                    ->placeholder('Select a subject')
                    ->prefixIcon('heroicon-o-book-open'),
            ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
        ->label('Name')
        ->searchable()
        ->sortable()
        ->toggleable(),

    // Day column (formatted)
    TextColumn::make('date')
        ->label('Day')
        ->date('M d, Y') // format nicely
        ->sortable()
        ->toggleable(),

    // Subject column (relationship)
    TextColumn::make('subject.name')
        ->label('Subject')
        ->searchable()
        ->sortable()
        ->toggleable(),

    // Created At column with badge
    BadgeColumn::make('created_at')
        ->label('Created')
        ->dateTime('M d, Y H:i')
        ->colors([
            'primary' => fn($state) => true, // always blue
        ])
        ->sortable()
        ->toggleable(),

    // Updated At column (optional)
    BadgeColumn::make('updated_at')
        ->label('Updated')
        ->dateTime('M d, Y H:i')
        ->colors([
            'secondary' => fn($state) => true, // grey badge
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
            'index' => Pages\ListExams::route('/'),
            // 'create' => Pages\CreateExam::route('/create'),
            // 'edit' => Pages\EditExam::route('/{record}/edit'),
        ];
    }
}
