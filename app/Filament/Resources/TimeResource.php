<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TimeResource\Pages;
use App\Filament\Resources\TimeResource\RelationManagers;
use App\Models\Time;
use App\Models\TimeTable;
use Filament\Forms;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TimeResource extends Resource
{
    protected static ?string $model = TimeTable::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make('Time Table')
    // Icon for the fieldset
    ->columns(3) // Distribute fields nicely
    ->schema([
        Forms\Components\Select::make('day')
            ->label('Day of the Week')
            ->prefixIcon('heroicon-o-calendar') // correct heroicon
            ->options([
                'monday'    => 'Monday',
                'tuesday'   => 'Tuesday',
                'wednesday' => 'Wednesday',
                'thursday'  => 'Thursday',
                'friday'    => 'Friday',
            ])
            ->required()
            ->preload()
            ->placeholder('Select a day'),

        Forms\Components\TextInput::make('period')
            ->label('Period')
            ->numeric()             // only numbers allowed
            ->required()
            ->placeholder('Enter period number')
            ->helperText('Example: 1, 2, 3...'),

        Forms\Components\Select::make('subject_id')
            ->relationship('subject', 'name')
            ->label('Subject')
            ->required()
            ->preload()
            ->searchable()          // search in case many subjects
            ->placeholder('Select a subject'),
    ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 TextColumn::make('day')
        ->label('Day')
        ->sortable()
        ->searchable()
        ->toggleable(isToggledHiddenByDefault: false)
        ->description(fn($record) => "Period: {$record->period}"),

    TextColumn::make('period')
        ->label('Period')
        ->sortable()
        ->searchable()
        ->toggleable(isToggledHiddenByDefault: true),

    TextColumn::make('subject.name')
        ->label('Subject')
        ->sortable()
        ->searchable()
        ->toggleable(),

    BadgeColumn::make('created_at')
        ->label('Created')
        ->dateTime('M d, Y H:i')
        ->colors([
            'primary' => fn($state) => true, // just a standard blue badge
        ])
        ->sortable()
        ->toggleable(),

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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTimes::route('/'),
            // 'create' => Pages\CreateTime::route('/create'),
            // 'edit' => Pages\EditTime::route('/{record}/edit'),
        ];
    }
}
