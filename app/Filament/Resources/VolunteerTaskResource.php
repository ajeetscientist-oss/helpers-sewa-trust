<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VolunteerTaskResource\Pages;
use App\Models\VolunteerTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VolunteerTaskResource extends Resource
{
    protected static ?string $model = VolunteerTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'सहभागिता (Engagement)';

    protected static ?string $navigationLabel = 'स्वयंसेवक कार्य (Volunteer Tasks)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Task Information')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Task Title')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\Select::make('volunteer_id')
                                    ->label('Assigned Volunteer')
                                    ->relationship('volunteer', 'id')
                                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->user->name ?? 'ID: ' . $record->id)
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                Forms\Components\Select::make('assigned_by')
                                    ->label('Assigned By Staff')
                                    ->relationship('assignedBy', 'email')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                Forms\Components\Select::make('project_id')
                                    ->label('Associated Project')
                                    ->relationship('project', 'title')
                                    ->searchable()
                                    ->preload(),
                                Forms\Components\Select::make('event_id')
                                    ->label('Associated Event')
                                    ->relationship('event', 'title')
                                    ->searchable()
                                    ->preload(),
                            ]),
                        Forms\Components\Textarea::make('description')
                            ->label('Task Description')
                            ->columnSpanFull()
                            ->required(),
                    ]),
                Forms\Components\Section::make('Schedule & Logging')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('start_date')
                                    ->label('Start Date')
                                    ->required(),
                                Forms\Components\DatePicker::make('end_date')
                                    ->label('Due Date')
                                    ->required(),
                                Forms\Components\TextInput::make('hours_logged')
                                    ->label('Hours Logged')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'assigned' => 'Assigned (सौंपा गया)',
                                        'in_progress' => 'In Progress (प्रगति पर)',
                                        'completed' => 'Completed (पूर्ण)',
                                        'cancelled' => 'Cancelled (रद्द)',
                                    ])
                                    ->required(),
                            ]),
                    ]),
                Forms\Components\Section::make('Feedback & Quality')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('rating')
                                    ->label('Rating (1-5)')
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(5),
                                Forms\Components\Textarea::make('feedback')
                                    ->label('Feedback')
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Task Title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('volunteer.user.name')
                    ->label('Volunteer')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Start')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Due')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('hours_logged')
                    ->label('Hours')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'assigned' => 'gray',
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    })
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'assigned' => 'Assigned',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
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
            'index' => Pages\ListVolunteerTasks::route('/'),
            'create' => Pages\CreateVolunteerTask::route('/create'),
            'edit' => Pages\EditVolunteerTask::route('/{record}/edit'),
        ];
    }
}
