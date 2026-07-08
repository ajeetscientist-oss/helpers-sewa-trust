<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VolunteerResource\Pages;
use App\Models\Volunteer;
use App\Enums\VolunteerAvailability;
use App\Enums\VolunteerStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VolunteerResource extends Resource
{
    protected static ?string $model = Volunteer::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'सेवा (Services)';

    protected static ?string $navigationLabel = 'स्वयंसेवक (Volunteers)';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Volunteer Profile')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('user_id')
                                    ->label('User Account')
                                    ->relationship('user', 'email')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                Forms\Components\TagsInput::make('skills')
                                    ->label('Skills')
                                    ->placeholder('Add a skill...')
                                    ->required(),
                                Forms\Components\Select::make('availability')
                                    ->label('Availability')
                                    ->options(collect(VolunteerAvailability::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\TextInput::make('total_hours')
                                    ->label('Total Hours Contributed')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\TextInput::make('total_tasks')
                                    ->label('Total Tasks Completed')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options(collect(VolunteerStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\DatePicker::make('joined_at')
                                    ->label('Joined Date')
                                    ->required()
                                    ->default(now()),
                            ]),
                        Forms\Components\Textarea::make('bio')
                            ->label('Biography')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Volunteer Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('skills')
                    ->label('Skills')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('availability')
                    ->label('Availability')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_hours')
                    ->label('Hours')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('joined_at')
                    ->label('Joined At')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(VolunteerStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
                Tables\Filters\SelectFilter::make('availability')
                    ->label('Availability')
                    ->options(collect(VolunteerAvailability::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    \App\Filament\Actions\SendBulkNotificationAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVolunteers::route('/'),
            'create' => Pages\CreateVolunteer::route('/create'),
            'edit' => Pages\EditVolunteer::route('/{record}/edit'),
        ];
    }
}
