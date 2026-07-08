<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BloodRequestResource\Pages;
use App\Models\BloodRequest;
use App\Enums\BloodGroup;
use App\Enums\BloodComponent;
use App\Enums\BloodRequestStatus;
use App\Enums\Urgency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BloodRequestResource extends Resource
{
    protected static ?string $model = BloodRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-plus';

    protected static ?string $navigationGroup = 'सेवा (Services)';

    protected static ?string $navigationLabel = 'रक्त अनुरोध (Blood Requests)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Patient Details')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('patient_name')
                                    ->label('Patient Name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('patient_age')
                                    ->label('Patient Age')
                                    ->numeric()
                                    ->required(),
                                Forms\Components\Select::make('blood_group')
                                    ->label('Blood Group')
                                    ->options(collect(BloodGroup::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\Select::make('component')
                                    ->label('Component')
                                    ->options(collect(BloodComponent::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\TextInput::make('units_required')
                                    ->label('Units Required')
                                    ->numeric()
                                    ->required(),
                            ]),
                    ]),
                Forms\Components\Section::make('Hospital & Contact Details')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('hospital_name')
                                    ->label('Hospital Name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('hospital_address')
                                    ->label('Hospital Address')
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
                                Forms\Components\TextInput::make('contact_name')
                                    ->label('Contact Person')
                                    ->required(),
                                Forms\Components\TextInput::make('contact_phone')
                                    ->label('Contact Phone')
                                    ->tel()
                                    ->required(),
                                Forms\Components\DateTimePicker::make('required_before')
                                    ->label('Required Before')
                                    ->required(),
                            ]),
                    ]),
                Forms\Components\Section::make('Status & Verification')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('urgency')
                                    ->label('Urgency')
                                    ->options(collect(Urgency::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\Select::make('status')
                                    ->label('Request Status')
                                    ->options(collect(BloodRequestStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\Select::make('requested_by')
                                    ->label('Requested By')
                                    ->relationship('requestedBy', 'email')
                                    ->searchable()
                                    ->preload(),
                                Forms\Components\Select::make('verified_by')
                                    ->label('Verified By Staff')
                                    ->relationship('verifiedBy', 'email')
                                    ->searchable()
                                    ->preload(),
                            ]),
                        Forms\Components\Textarea::make('notes')
                            ->label('Internal Notes')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient_name')
                    ->label('Patient')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('blood_group')
                    ->label('Blood Group')
                    ->badge()
                    ->color('danger')
                    ->sortable(),
                Tables\Columns\TextColumn::make('units_required')
                    ->label('Units')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('hospital_name')
                    ->label('Hospital')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('required_before')
                    ->label('Needed By')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('urgency')
                    ->label('Urgency')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('blood_group')
                    ->label('Blood Group')
                    ->options(collect(BloodGroup::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(BloodRequestStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
                Tables\Filters\SelectFilter::make('urgency')
                    ->label('Urgency')
                    ->options(collect(Urgency::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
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
            'index' => Pages\ListBloodRequests::route('/'),
            'create' => Pages\CreateBloodRequest::route('/create'),
            'edit' => Pages\EditBloodRequest::route('/{record}/edit'),
        ];
    }
}
