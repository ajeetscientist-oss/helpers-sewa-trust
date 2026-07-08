<?php

namespace App\Filament\Actions;

use App\Jobs\SendBulkNotificationJob;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\BulkAction;
use Illuminate\Support\Collection;

class SendBulkNotificationAction
{
    public static function make(): BulkAction
    {
        return BulkAction::make('sendBulkNotification')
            ->label('📧 संदेश भेजें (Send Message)')
            ->icon('heroicon-o-paper-airplane')
            ->color('primary')
            ->form([
                Forms\Components\TextInput::make('subject')
                    ->label('विषय (Subject)')
                    ->required()
                    ->maxLength(255),
                Forms\Components\RichEditor::make('body')
                    ->label('संदेश (Message)')
                    ->required(),
                Forms\Components\Radio::make('channel')
                    ->label('माध्यम (Channel)')
                    ->options([
                        'email' => 'ईमेल (Email)',
                        'whatsapp' => 'व्हाट्सएप (WhatsApp)',
                    ])
                    ->default('email')
                    ->required(),
            ])
            ->action(function (Collection $records, array $data): void {
                $count = 0;
                foreach ($records as $record) {
                    $userId = $record->user_id ?? null;
                    if ($userId) {
                        SendBulkNotificationJob::dispatch(
                            $userId,
                            $data['subject'],
                            $data['body'],
                            $data['channel']
                        );
                        $count++;
                    }
                }

                Notification::make()
                    ->title("{$count} संदेश कतार (Queue) में जोड़े गए।")
                    ->success()
                    ->send();
            });
    }
}
