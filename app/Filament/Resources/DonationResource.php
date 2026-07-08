<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DonationResource\Pages;
use App\Models\Donation;
use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-rupee';

    protected static ?string $navigationGroup = 'सहयोग (Support)';

    protected static ?string $navigationLabel = 'प्राप्त दान (Donations)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Donor Info')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('donor_id')
                                    ->label('Donor (Registered)')
                                    ->relationship('donor', 'email')
                                    ->searchable()
                                    ->preload(),
                                Forms\Components\TextInput::make('donor_name')
                                    ->label('Donor Name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('donor_email')
                                    ->label('Donor Email')
                                    ->email()
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('donor_phone')
                                    ->label('Donor Phone')
                                    ->tel()
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('donor_pan')
                                    ->label('Donor PAN (for 80G)')
                                    ->maxLength(10),
                                Forms\Components\Toggle::make('is_anonymous')
                                    ->label('Donate Anonymously')
                                    ->default(false),
                            ]),
                    ]),
                Forms\Components\Section::make('Payment Info')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('campaign_id')
                                    ->label('Campaign')
                                    ->relationship('campaign', 'title')
                                    ->searchable()
                                    ->preload(),
                                Forms\Components\TextInput::make('amount')
                                    ->label('Amount (INR)')
                                    ->numeric()
                                    ->required(),
                                Forms\Components\Select::make('payment_method')
                                    ->label('Payment Method')
                                    ->options(collect(PaymentMethod::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\TextInput::make('transaction_id')
                                    ->label('Transaction ID')
                                    ->maxLength(255),
                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options(collect(DonationStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                                    ->required(),
                                Forms\Components\DateTimePicker::make('donated_at')
                                    ->label('Donated At')
                                    ->required()
                                    ->default(now()),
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
                Tables\Columns\TextColumn::make('donor_name')
                    ->label('Donor')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount (₹)')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Method')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('donated_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(DonationStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->value])),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('downloadReceipt')
                    ->label('📥 रसीद')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('warning')
                    ->visible(fn (Donation $record) => $record->status === DonationStatus::SUCCESS)
                    ->action(function (Donation $record) {
                        return app(\App\Services\Donation\PdfService::class)->generateReceipt($record);
                    }),
                Tables\Actions\Action::make('download80G')
                    ->label('📜 80G')
                    ->icon('heroicon-o-document-check')
                    ->color('success')
                    ->visible(fn (Donation $record) => $record->status === DonationStatus::SUCCESS && !empty($record->donor_pan))
                    ->action(function (Donation $record) {
                        return app(\App\Services\Donation\PdfService::class)->generate80GCertificate($record);
                    }),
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
            'index' => Pages\ListDonations::route('/'),
            'create' => Pages\CreateDonation::route('/create'),
            'edit' => Pages\EditDonation::route('/{record}/edit'),
        ];
    }
}
