<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $navigationGroup = 'User';
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            Forms\Components\Section::make('User Information')
    ->description('Create or edit a user account.')
    ->icon('heroicon-o-user-circle')
    ->schema([
        Forms\Components\Grid::make(2) // 👈 puts fields side by side
            ->schema([

                Forms\Components\TextInput::make('name')
                    ->label('Full Name')
                    ->placeholder('Enter full name')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('email')
                    ->label('Email Address')
                    ->placeholder('user@example.com')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Forms\Components\Select::make('roles')
                    ->label('User Roles')
                    ->relationship('roles', 'name') // ✅ many-to-many relationship
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->helperText('Select one or more roles for this user.')
                    ->required(),

                Forms\Components\TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->placeholder('••••••••')
                    ->dehydrateStateUsing(fn ($state) => !empty($state) ? bcrypt($state) : null) // ✅ auto hash
                    ->required(fn (string $context): bool => $context === 'create') // ✅ only required on create
                    ->maxLength(255),
            ]),
    ])
    ->columns(2)
    ->collapsible()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
          Tables\Columns\TextColumn::make('name')
                ->label('Full Name')
                ->searchable()
                ->sortable()
                ->copyable()
                ->copyMessage('Name copied!')
                ->copyMessageDuration(1500),

            Tables\Columns\TextColumn::make('email')
                ->label('Email')
                ->icon('heroicon-o-envelope')
                ->searchable()
                ->sortable()
                ->copyable()
                ->copyMessage('Email copied!')
                ->copyMessageDuration(1500),

            Tables\Columns\TextColumn::make('role.name')
                ->label('Roles')
                ->badge()
                ->color('success')
                ->separator(', ')
                ->searchable(),

            Tables\Columns\IconColumn::make('email_verified_at')
                ->label('Verified')
                ->boolean()
                ->trueIcon('heroicon-o-check-circle')
                ->falseIcon('heroicon-o-x-circle')
                ->trueColor('success')
                ->falseColor('danger'),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Created')
                ->dateTime('M d, Y h:i A')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            Tables\Columns\TextColumn::make('updated_at')
                ->label('Updated')
                ->dateTime('M d, Y h:i A')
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
            'index' => Pages\ListUsers::route('/'),
            // 'create' => Pages\CreateUser::route('/create'),
            // 'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
