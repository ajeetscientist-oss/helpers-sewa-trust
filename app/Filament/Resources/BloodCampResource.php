<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BloodCampResource\Pages;
use App\Models\BloodCamp;
use App\Enums\CampStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BloodCampResource extends Resource
{
    protected static ?string $model = BloodCamp::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationGroup = 'सेवा (Services)';

    protected static ?string $navigationLabel = 'रक्तदान शिविर (Blood Camps)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Camp Details')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Camp Title')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('organizer')
                                    ->label('Organizer Name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->columnSpanFull(),
                                Forms\Components\FileUpload::make('featured_image')
                                    ->label('Camp Photo')
                                    ->image(),
                            ]),
                    ]),
                Forms\Components\Section::make('Location & Schedule')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('venue')
                                    ->label('Venue')
                                    ->required(),
                                Forms\Components\TextInput::make('address')
                                    ->label('Address')
                                    ->required(),
                                Forms\Components\TextInput::make('city')
                                    ->label('City')
                                    ->required(),
                                Forms\Components\TextInput::make('district')
                                    ->label('District')
                                    ->required(),
                                Forms\Components\TextInput::make('state')
                                    ->label('State')
                                    ->required()
                                    ->default('Delhi'),
                                Forms\Components\DatePicker::make('date')
                                    ->label('Camp Date')
                                    ->required(),
                                Forms\Components\TextInput::make('start_time')
                                    ->label('Start Time')
                                    ->placeholder('09:00 AM')
                                    ->required(),
                                Forms\Components\TextInput::make('end_time')
                                    ->label('End Time')
                                    ->placeholder('04:00 PM')
                                    ->required(),
                            ]),
                    ]),
                Forms\Components\Section::make('Metrics & Status')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('max_donors')
                                    ->label('Target Donors Limit')
                                    ->numeric()
                                    ->default(100),
                                Forms\Components\TextInput::make('registered_count')
                                    ->label('Registered Count')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\TextInput::make('actual_donors')
                                    ->label('Actual Blood Units Collected')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\Select::make('status')
                                    ->label('Camp Status')
                                    ->options(collect(CampStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\TextInput::make('contact_name')
                                    ->label('Camp Coordinator')
                                    ->required(),
                                Forms\Components\TextInput::make('contact_phone')
                                    ->label('Coordinator Phone')
                                    ->tel()
                                    ->required(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Camp')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('venue')
                    ->label('Venue')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('actual_donors')
                    ->label('Units Collected')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(CampStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListBloodCamps::route('/'),
            'create' => Pages\CreateBloodCamp::route('/create'),
            'edit' => Pages\EditBloodCamp::route('/{record}/edit'),
        ];
    }
}
