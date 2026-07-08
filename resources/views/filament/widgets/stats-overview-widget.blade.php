<x-filament-widgets::widget>
    <div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
            <!-- Card 1: Users -->
            <div class="apple-stat-card apple-stat-card-users">
                <div class="apple-card-content">
                    <div class="flex items-center justify-between">
                        <span class="apple-card-title">कुल उपयोगकर्ता (Users)</span>
                        <div class="apple-card-icon-container bg-indigo-50 border border-indigo-100 dark:bg-indigo-950/40 dark:border-indigo-900/30">
                            <span class="text-base">👥</span>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="apple-card-value">{{ $users['count'] }}</div>
                        <div class="apple-card-badge mt-2 bg-indigo-50/50 text-indigo-600 dark:bg-indigo-950/20 dark:text-indigo-400 border border-indigo-100/50 dark:border-indigo-900/30">
                            पंजीकृत सदस्य
                        </div>
                    </div>
                </div>
                
                <!-- Bottom Sparkline -->
                <div class="apple-card-sparkline">
                    <svg class="apple-sparkline-svg" width="100%" height="100%" viewBox="0 0 140 30" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="grad-users" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#6366f1" stop-opacity="0.18" />
                                <stop offset="100%" stop-color="#6366f1" stop-opacity="0.0" />
                            </linearGradient>
                        </defs>
                        <path d="{{ $users['sparkline']['fillPath'] }}" fill="url(#grad-users)" />
                        <path class="sparkline-path" d="{{ $users['sparkline']['path'] }}" fill="none" stroke="#6366f1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>

            <!-- Card 2: Donors -->
            <div class="apple-stat-card apple-stat-card-donors">
                <div class="apple-card-content">
                    <div class="flex items-center justify-between">
                        <span class="apple-card-title">रक्तदाता (Blood Donors)</span>
                        <div class="apple-card-icon-container bg-rose-50 border border-rose-100 dark:bg-rose-950/40 dark:border-rose-900/30">
                            <span class="text-base">🩸</span>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="apple-card-value">{{ $donors['count'] }}</div>
                        <div class="flex mt-2">
                            @if($donors['trend'] >= 0)
                                <div class="apple-card-badge bg-emerald-50/60 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30 flex items-center gap-1 font-semibold">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                                    </svg>
                                    +{{ $donors['trend'] }}% इस माह
                                </div>
                            @else
                                <div class="apple-card-badge bg-rose-50/60 text-rose-600 dark:bg-rose-950/30 dark:text-rose-400 border border-rose-100/50 dark:border-rose-900/30 flex items-center gap-1 font-semibold">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 4.5l-15 15m0 0h11.25m-11.25 0V8.25" />
                                    </svg>
                                    {{ $donors['trend'] }}% इस माह
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Bottom Sparkline -->
                <div class="apple-card-sparkline">
                    <svg class="apple-sparkline-svg" width="100%" height="100%" viewBox="0 0 140 30" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="grad-donors" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#f43f5e" stop-opacity="0.18" />
                                <stop offset="100%" stop-color="#f43f5e" stop-opacity="0.0" />
                            </linearGradient>
                        </defs>
                        <path d="{{ $donors['sparkline']['fillPath'] }}" fill="url(#grad-donors)" />
                        <path class="sparkline-path" d="{{ $donors['sparkline']['path'] }}" fill="none" stroke="#f43f5e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>

            <!-- Card 3: Volunteers -->
            <div class="apple-stat-card apple-stat-card-volunteers">
                <div class="apple-card-content">
                    <div class="flex items-center justify-between">
                        <span class="apple-card-title">स्वयंसेवक (Volunteers)</span>
                        <div class="apple-card-icon-container bg-emerald-50 border border-emerald-100 dark:bg-emerald-950/40 dark:border-emerald-900/30">
                            <span class="text-base">🤝</span>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="apple-card-value">{{ $volunteers['count'] }}</div>
                        <div class="apple-card-badge mt-2 bg-emerald-50/50 text-emerald-600 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30">
                            सक्रिय स्वयंसेवक
                        </div>
                    </div>
                </div>
                
                <!-- Bottom Sparkline -->
                <div class="apple-card-sparkline">
                    <svg class="apple-sparkline-svg" width="100%" height="100%" viewBox="0 0 140 30" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="grad-volunteers" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#10b981" stop-opacity="0.18" />
                                <stop offset="100%" stop-color="#10b981" stop-opacity="0.0" />
                            </linearGradient>
                        </defs>
                        <path d="{{ $volunteers['sparkline']['fillPath'] }}" fill="url(#grad-volunteers)" />
                        <path class="sparkline-path" d="{{ $volunteers['sparkline']['path'] }}" fill="none" stroke="#10b981" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>

            <!-- Card 4: Donations -->
            <div class="apple-stat-card apple-stat-card-donations">
                <div class="apple-card-content">
                    <div class="flex items-center justify-between">
                        <span class="apple-card-title">कुल दान (Donations)</span>
                        <div class="apple-card-icon-container bg-amber-50 border border-amber-100 dark:bg-amber-950/40 dark:border-amber-900/30">
                            <span class="text-base">💝</span>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="apple-card-value">{{ $donations['amount'] }}</div>
                        <div class="flex mt-2">
                            @if($donations['trend'] >= 0)
                                <div class="apple-card-badge bg-emerald-50/60 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30 flex items-center gap-1 font-semibold">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                                    </svg>
                                    +{{ $donations['trend'] }}% इस माह
                                </div>
                            @else
                                <div class="apple-card-badge bg-rose-50/60 text-rose-600 dark:bg-rose-950/30 dark:text-rose-400 border border-rose-100/50 dark:border-rose-900/30 flex items-center gap-1 font-semibold">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 4.5l-15 15m0 0h11.25m-11.25 0V8.25" />
                                    </svg>
                                    {{ $donations['trend'] }}% इस माह
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Bottom Sparkline -->
                <div class="apple-card-sparkline">
                    <svg class="apple-sparkline-svg" width="100%" height="100%" viewBox="0 0 140 30" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="grad-donations" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.18" />
                                <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.0" />
                            </linearGradient>
                        </defs>
                        <path d="{{ $donations['sparkline']['fillPath'] }}" fill="url(#grad-donations)" />
                        <path class="sparkline-path" d="{{ $donations['sparkline']['path'] }}" fill="none" stroke="#f59e0b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>

            <!-- Card 5: Projects -->
            <div class="apple-stat-card apple-stat-card-projects">
                <div class="apple-card-content">
                    <div class="flex items-center justify-between">
                        <span class="apple-card-title">सक्रिय परियोजनाएं (Projects)</span>
                        <div class="apple-card-icon-container bg-sky-50 border border-sky-100 dark:bg-sky-950/40 dark:border-sky-900/30">
                            <span class="text-base">🌱</span>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="apple-card-value">{{ $projects['count'] }}</div>
                        <div class="apple-card-badge mt-2 bg-sky-50/50 text-sky-600 dark:bg-sky-950/20 dark:text-sky-400 border border-sky-100/50 dark:border-sky-900/30">
                            {{ $projects['beneficiaries'] }} लाभार्थी
                        </div>
                    </div>
                </div>
                
                <!-- Bottom Sparkline -->
                <div class="apple-card-sparkline">
                    <svg class="apple-sparkline-svg" width="100%" height="100%" viewBox="0 0 140 30" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="grad-projects" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#0ea5e9" stop-opacity="0.18" />
                                <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.0" />
                            </linearGradient>
                        </defs>
                        <path d="{{ $projects['sparkline']['fillPath'] }}" fill="url(#grad-projects)" />
                        <path class="sparkline-path" d="{{ $projects['sparkline']['path'] }}" fill="none" stroke="#0ea5e9" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </div>

        <style>
            .apple-stat-card {
                position: relative;
                overflow: hidden;
                border-radius: 24px;
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(241, 245, 249, 0.9);
                padding: 24px 24px 32px 24px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                min-height: 155px;
                box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.02), 0 2px 6px -1px rgba(15, 23, 42, 0.01);
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .dark .apple-stat-card {
                background: rgba(15, 23, 42, 0.55);
                border: 1px solid rgba(51, 65, 85, 0.4);
                box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.1), 0 2px 6px -1px rgba(0, 0, 0, 0.05);
            }
            .apple-stat-card:hover {
                transform: translateY(-4px);
                border-color: rgba(226, 232, 240, 0.8);
            }
            .dark .apple-stat-card:hover {
                border-color: rgba(71, 85, 105, 0.6);
            }
            
            /* Custom card shadows on hover */
            .apple-stat-card-users:hover {
                box-shadow: 0 16px 36px -4px rgba(99, 102, 241, 0.08), 0 4px 12px -2px rgba(99, 102, 241, 0.04);
            }
            .apple-stat-card-donors:hover {
                box-shadow: 0 16px 36px -4px rgba(244, 63, 94, 0.08), 0 4px 12px -2px rgba(244, 63, 94, 0.04);
            }
            .apple-stat-card-volunteers:hover {
                box-shadow: 0 16px 36px -4px rgba(16, 185, 129, 0.08), 0 4px 12px -2px rgba(16, 185, 129, 0.04);
            }
            .apple-stat-card-donations:hover {
                box-shadow: 0 16px 36px -4px rgba(245, 158, 11, 0.08), 0 4px 12px -2px rgba(245, 158, 11, 0.04);
            }
            .apple-stat-card-projects:hover {
                box-shadow: 0 16px 36px -4px rgba(14, 165, 233, 0.08), 0 4px 12px -2px rgba(14, 165, 233, 0.04);
            }

            .apple-card-content {
                position: relative;
                z-index: 10;
            }
            .apple-card-title {
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                color: #94a3b8;
            }
            .dark .apple-card-title {
                color: #64748b;
            }
            .apple-card-icon-container {
                width: 34px;
                height: 34px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            }
            .apple-card-value {
                font-size: 32px;
                font-weight: 800;
                letter-spacing: -0.03em;
                line-height: 1;
                color: #0f172a;
            }
            .dark .apple-card-value {
                color: #f8fafc;
            }
            .apple-card-badge {
                display: inline-flex;
                align-items: center;
                font-size: 11px;
                padding: 3px 10px;
                border-radius: 9999px;
            }
            
            /* Bottom Sparkline Positioning */
            .apple-card-sparkline {
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                height: 38px;
                width: 100%;
                z-index: 1;
                pointer-events: none;
            }
            .apple-sparkline-svg {
                width: 100%;
                height: 100%;
                display: block;
            }
            
            /* Path stroke animations */
            .sparkline-path {
                transition: stroke-width 0.3s ease;
            }
            .apple-stat-card:hover .sparkline-path {
                stroke-width: 2.8px;
            }
        </style>
    </div>
</x-filament-widgets::widget>
