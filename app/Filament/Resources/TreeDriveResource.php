<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TreeDriveResource\Pages;
use App\Models\TreeDrive;
use App\Enums\TreeDriveStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TreeDriveResource extends Resource
{
    protected static ?string $model = TreeDrive::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationGroup = 'सेवा (Services)';

    protected static ?string $navigationLabel = 'वृक्षारोपण अभियान (Tree Drives)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Campaign Details')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Drive Title')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\DatePicker::make('date')
                                    ->label('Event Date')
                                    ->required(),
                                Forms\Components\TextInput::make('location')
                                    ->label('Location')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options(collect(TreeDriveStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]))
                                    ->required(),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->columnSpanFull()
                                    ->required(),
                                Forms\Components\FileUpload::make('banner_image')
                                    ->label('Banner Image')
                                    ->image(),
                            ]),
                    ]),
                Forms\Components\Section::make('Plantation Goals')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('target_trees')
                                    ->label('Target Trees')
                                    ->numeric()
                                    ->default(100)
                                    ->required(),
                                Forms\Components\TextInput::make('planted_count')
                                    ->label('Planted Trees Count')
                                    ->numeric()
                                    ->default(0)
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
                    ->label('Drive Title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('location')
                    ->label('Location')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('target_trees')
                    ->label('Target')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('planted_count')
                    ->label('Planted')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (TreeDriveStatus $state): string => $state->color())
                    ->formatStateUsing(fn (TreeDriveStatus $state): string => $state->label())
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(TreeDriveStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])),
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
            'index' => Pages\ListTreeDrives::route('/'),
            'create' => Pages\CreateTreeDrive::route('/create'),
            'edit' => Pages\EditTreeDrive::route('/{record}/edit'),
        ];
    }
}
