<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;

class ActivityLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationGroup = 'विश्वास (Trust & Transparency)';

    protected static ?string $navigationLabel = 'ऑडिट लॉग (Audit Logs)';

    protected static ?int $navigationSort = 99;

    protected static ?string $modelLabel = 'Activity Log';

    protected static ?string $pluralModelLabel = 'Activity Logs';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('दिनांक (Date)')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('causer.first_name')
                    ->label('उपयोगकर्ता (User)')
                    ->formatStateUsing(function ($record) {
                        if ($record->causer) {
                            return ($record->causer->first_name ?? '') . ' ' . ($record->causer->last_name ?? '');
                        }
                        return 'System';
                    })
                    ->searchable(),

                Tables\Columns\TextColumn::make('event')
                    ->label('क्रिया (Event)')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject_type')
                    ->label('मॉडल (Model)')
                    ->formatStateUsing(fn (?string $state) => $state ? class_basename($state) : '—')
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject_id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('विवरण (Description)')
                    ->limit(50)
                    ->wrap(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('event')
                    ->label('क्रिया (Event)')
                    ->options([
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'deleted' => 'Deleted',
                    ]),

                Tables\Filters\SelectFilter::make('subject_type')
                    ->label('मॉडल (Model)')
                    ->options(
                        Activity::distinct()
                            ->pluck('subject_type')
                            ->filter()
                            ->mapWithKeys(fn ($type) => [$type => class_basename($type)])
                            ->toArray()
                    ),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('विवरण देखें'),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
            'view' => Pages\ViewActivityLog::route('/{record}'),
        ];
    }

    public static function infolist(\Filament\Infolists\Infolist $infolist): \Filament\Infolists\Infolist
    {
        return $infolist
            ->schema([
                \Filament\Infolists\Components\Section::make('गतिविधि विवरण (Activity Details)')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('description')
                            ->label('विवरण (Description)'),
                        \Filament\Infolists\Components\TextEntry::make('event')
                            ->label('क्रिया (Event)')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'created' => 'success',
                                'updated' => 'warning',
                                'deleted' => 'danger',
                                default => 'gray',
                            }),
                        \Filament\Infolists\Components\TextEntry::make('subject_type')
                            ->label('मॉडल (Model)')
                            ->formatStateUsing(fn (?string $state) => $state ? class_basename($state) : '—'),
                        \Filament\Infolists\Components\TextEntry::make('subject_id')
                            ->label('Record ID'),
                        \Filament\Infolists\Components\TextEntry::make('causer.first_name')
                            ->label('उपयोगकर्ता (User)')
                            ->formatStateUsing(function ($record) {
                                if ($record->causer) {
                                    return ($record->causer->first_name ?? '') . ' ' . ($record->causer->last_name ?? '');
                                }
                                return 'System';
                            }),
                        \Filament\Infolists\Components\TextEntry::make('created_at')
                            ->label('दिनांक (Date)')
                            ->dateTime('d M Y, H:i:s'),
                    ])->columns(3),

                \Filament\Infolists\Components\Section::make('परिवर्तन विवरण (Changes — Old vs New)')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('properties')
                            ->label('')
                            ->formatStateUsing(function ($state) {
                                if (empty($state)) return 'No properties recorded.';

                                $props = is_string($state) ? json_decode($state, true) : (array) $state;
                                $html = '<table style="width:100%; border-collapse:collapse; font-size:13px;">';
                                $html .= '<tr style="background:#f8fafc;"><th style="padding:8px; border:1px solid #e2e8f0; text-align:left;">Field</th><th style="padding:8px; border:1px solid #e2e8f0; text-align:left;">Old Value</th><th style="padding:8px; border:1px solid #e2e8f0; text-align:left;">New Value</th></tr>';

                                $old = $props['old'] ?? [];
                                $attributes = $props['attributes'] ?? [];
                                $allKeys = array_unique(array_merge(array_keys($old), array_keys($attributes)));

                                foreach ($allKeys as $key) {
                                    $oldVal = $old[$key] ?? '—';
                                    $newVal = $attributes[$key] ?? '—';
                                    $highlight = ($oldVal !== $newVal) ? 'background:#fef3c7;' : '';
                                    $html .= "<tr style='{$highlight}'><td style='padding:6px 8px; border:1px solid #e2e8f0; font-weight:600;'>{$key}</td><td style='padding:6px 8px; border:1px solid #e2e8f0; color:#ef4444;'>{$oldVal}</td><td style='padding:6px 8px; border:1px solid #e2e8f0; color:#16a34a;'>{$newVal}</td></tr>";
                                }

                                $html .= '</table>';
                                return $html;
                            })
                            ->html(),
                    ]),
            ]);
    }
}
