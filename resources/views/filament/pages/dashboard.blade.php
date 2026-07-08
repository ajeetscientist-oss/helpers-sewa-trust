<div>
    <x-filament-panels::page class="fi-dashboard-page">
        <div class="space-y-8">
            <div class="w-full">
                @livewire(\App\Filament\Widgets\PremiumWelcomeWidget::class)
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-4">
                
                <div class="lg:col-span-8 flex flex-col gap-8">
                    
                    <div>
                        <div class="flex items-center justify-between mb-3 px-1">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">मुख्य आँकड़े (Key Metrics)</h3>
                        </div>
                        @livewire(\App\Filament\Widgets\StatsOverviewWidget::class)
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3 px-1">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">विश्लेषण (Analytics)</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="p-1">
                                @livewire(\App\Filament\Widgets\BloodSupplyDemandChart::class)
                            </div>
                            <div class="p-1">
                                @livewire(\App\Filament\Widgets\FinancialOverviewChart::class)
                            </div>
                        </div>
                    </div>

                </div>

                <div class="lg:col-span-4 flex flex-col gap-8">
                    
                    <div>
                        <div class="flex items-center justify-between mb-3 px-1">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">लाइव स्थिति (Live Map)</h3>
                        </div>
                        @livewire(\App\Filament\Widgets\LiveEmergencyMapWidget::class)
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3 px-1">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">स्वयंसेवक गतिविधि (Volunteers)</h3>
                        </div>
                        @livewire(\App\Filament\Widgets\VolunteerEngagementWidget::class)
                    </div>

                    <div class="rounded-3xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4 border-b border-slate-100 dark:border-slate-800 pb-3">
                            <h3 class="text-sm font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                                <span class="text-orange-500">🔔</span> हालिया गतिविधियाँ (Recent Audit Logs)
                            </h3>
                            <a href="{{ \App\Filament\Resources\ActivityLogResource::getUrl('index') }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700 transition">सभी देखें →</a>
                        </div>

                        @php
                            $recentActivities = \Spatie\Activitylog\Models\Activity::with('causer')
                                ->latest()
                                ->take(5)
                                ->get();
                        @endphp

                        <div class="flex flex-col gap-4">
                            @forelse($recentActivities as $activity)
                                <div class="flex items-start gap-3 text-xs leading-relaxed">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full font-bold
                                        @if($activity->event === 'created') bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400
                                        @elseif($activity->event === 'updated') bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-400
                                        @else bg-rose-50 text-rose-600 dark:bg-rose-950 dark:text-rose-400
                                        @endif">
                                        @if($activity->event === 'created') +
                                        @elseif($activity->event === 'updated') ~
                                        @else -
                                        @endif
                                    </span>
                                    <div class="flex-1">
                                        <p class="text-slate-800 dark:text-slate-200">
                                            <span class="font-bold text-slate-900 dark:text-white">
                                                {{ $activity->causer ? ($activity->causer->first_name . ' ' . $activity->causer->last_name) : 'System' }}
                                            </span> 
                                            {{ $activity->description }}
                                        </p>
                                        <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">
                                            {{ $activity->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center py-6 text-slate-400">कोई हालिया गतिविधि दर्ज नहीं है।</p>
                            @endforelse
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </x-filament-panels::page>
</div>
