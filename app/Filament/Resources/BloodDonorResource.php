<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BloodDonorResource\Pages;
use App\Models\BloodDonor;
use App\Enums\BloodGroup;
use App\Enums\HealthStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BloodDonorResource extends Resource
{
    protected static ?string $model = BloodDonor::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationGroup = 'सेवा (Services)';

    protected static ?string $navigationLabel = 'रक्तदाता (Blood Donors)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Donor Profile')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('user_id')
                                    ->label('User Account')
                                    ->relationship('user', 'email')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                Forms\Components\Select::make('blood_group')
                                    ->label('Blood Group')
                                    ->options(collect(BloodGroup::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\DatePicker::make('last_donation_date')
                                    ->label('Last Donation Date'),
                                Forms\Components\TextInput::make('total_donations')
                                    ->label('Total Donations')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\TextInput::make('weight_kg')
                                    ->label('Weight (kg)')
                                    ->numeric()
                                    ->required(),
                                Forms\Components\Select::make('health_status')
                                    ->label('Health Status')
                                    ->options(collect(HealthStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                            ]),
                        Forms\Components\Toggle::make('is_available')
                            ->label('Available for Donation')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Donor Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('blood_group')
                    ->label('Blood Group')
                    ->badge()
                    ->color('danger')
                    ->sortable(),
                Tables\Columns\TextColumn::make('health_status')
                    ->label('Health Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('last_donation_date')
                    ->label('Last Donation')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_donations')
                    ->label('Total Donations')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_available')
                    ->label('Available')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('blood_group')
                    ->label('Blood Group')
                    ->options(collect(BloodGroup::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
                Tables\Filters\SelectFilter::make('health_status')
                    ->label('Health Status')
                    ->options(collect(HealthStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
                Tables\Filters\TernaryFilter::make('is_available')
                    ->label('Availability'),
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
            'index' => Pages\ListBloodDonors::route('/'),
            'create' => Pages\CreateBloodDonor::route('/create'),
            'edit' => Pages\EditBloodDonor::route('/{record}/edit'),
        ];
    }
}
