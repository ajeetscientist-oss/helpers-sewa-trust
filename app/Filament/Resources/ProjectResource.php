<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use App\Enums\Pillar;
use App\Enums\ProjectCategory;
use App\Enums\ProjectStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationGroup = 'सहयोग (Support)';

    protected static ?string $navigationLabel = 'सामाजिक परियोजनाएं (Projects)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Project Details')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Project Title')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\Select::make('pillar')
                                    ->label('Pillar')
                                    ->options(collect(Pillar::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\Select::make('category')
                                    ->label('Category')
                                    ->options(collect(ProjectCategory::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\Select::make('coordinator_id')
                                    ->label('Project Coordinator')
                                    ->relationship('coordinator', 'email')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->columnSpanFull()
                                    ->required(),
                                Forms\Components\FileUpload::make('featured_image')
                                    ->label('Featured Image')
                                    ->image(),
                            ]),
                    ]),
                Forms\Components\Section::make('Status & Financials')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('budget')
                                    ->label('Total Budget (INR)')
                                    ->numeric()
                                    ->required(),
                                Forms\Components\TextInput::make('spent')
                                    ->label('Spent Amount (INR)')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\TextInput::make('beneficiaries_count')
                                    ->label('Beneficiaries Count')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\TextInput::make('location')
                                    ->label('Location')
                                    ->required(),
                                Forms\Components\DatePicker::make('start_date')
                                    ->label('Start Date')
                                    ->required(),
                                Forms\Components\DatePicker::make('end_date')
                                    ->label('End Date'),
                                Forms\Components\Select::make('status')
                                    ->label('Project Status')
                                    ->options(collect(ProjectStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\Select::make('created_by')
                                    ->label('Created By')
                                    ->relationship('creator', 'email')
                                    ->searchable()
                                    ->preload()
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
                    ->label('Project Title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pillar')
                    ->label('Pillar')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('budget')
                    ->label('Budget (₹)')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('spent')
                    ->label('Spent (₹)')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('coordinator.name')
                    ->label('Coordinator')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('pillar')
                    ->label('Pillar')
                    ->options(collect(Pillar::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(ProjectStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
