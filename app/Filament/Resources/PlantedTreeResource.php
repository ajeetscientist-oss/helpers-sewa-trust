<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlantedTreeResource\Pages;
use App\Models\PlantedTree;
use App\Enums\TreeStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PlantedTreeResource extends Resource
{
    protected static ?string $model = PlantedTree::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationGroup = 'सेवा (Services)';

    protected static ?string $navigationLabel = 'लगाए गए पेड़ (Planted Trees)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Tree Details')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('tree_drive_id')
                                    ->label('Plantation Drive')
                                    ->relationship('treeDrive', 'title')
                                    ->searchable()
                                    ->preload(),
                                Forms\Components\Select::make('sponsored_by_id')
                                    ->label('Sponsored By')
                                    ->relationship('sponsor', 'name')
                                    ->searchable()
                                    ->preload(),
                                Forms\Components\TextInput::make('species')
                                    ->label('Tree Species')
                                    ->placeholder('e.g. Neem, Peepal, Mango')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\Select::make('status')
                                    ->label('Health Status')
                                    ->options(collect(TreeStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]))
                                    ->required(),
                                Forms\Components\DatePicker::make('planted_date')
                                    ->label('Planted Date')
                                    ->default(now())
                                    ->required(),
                            ]),
                    ]),
                Forms\Components\Section::make('Location Details (GPS)')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('latitude')
                                    ->label('Latitude')
                                    ->numeric()
                                    ->placeholder('e.g. 19.9975')
                                    ->minValue(-90)
                                    ->maxValue(90),
                                Forms\Components\TextInput::make('longitude')
                                    ->label('Longitude')
                                    ->numeric()
                                    ->placeholder('e.g. 73.7898')
                                    ->minValue(-180)
                                    ->maxValue(180),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('species')
                    ->label('Species')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('treeDrive.title')
                    ->label('Drive')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sponsor.name')
                    ->label('Sponsor')
                    ->placeholder('Anonymous')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('latitude')
                    ->label('Latitude')
                    ->numeric(8)
                    ->sortable(),
                Tables\Columns\TextColumn::make('longitude')
                    ->label('Longitude')
                    ->numeric(8)
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (TreeStatus $state): string => $state->color())
                    ->formatStateUsing(fn (TreeStatus $state): string => $state->label())
                    ->sortable(),
                Tables\Columns\TextColumn::make('planted_date')
                    ->label('Planted Date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(TreeStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])),
                Tables\Filters\SelectFilter::make('tree_drive_id')
                    ->label('Plantation Drive')
                    ->relationship('treeDrive', 'title'),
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
            'index' => Pages\ListPlantedTrees::route('/'),
            'create' => Pages\CreatePlantedTree::route('/create'),
            'edit' => Pages\EditPlantedTree::route('/{record}/edit'),
        ];
    }
}
