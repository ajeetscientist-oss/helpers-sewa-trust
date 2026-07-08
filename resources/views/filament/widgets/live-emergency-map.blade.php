<x-filament-widgets::widget>
    <div>
        <x-filament::section>
            <x-slot name="heading">
                <div class="flex items-center gap-2">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                    <span class="text-lg font-bold">लाइव आपातकालीन रक्त अनुरोध मैप (Live Emergency Map)</span>
                    <span class="ml-2 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-semibold">{{ $requestCount }} सक्रिय</span>
                </div>
            </x-slot>

            <div id="admin-emergency-map" style="height: 400px; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;"></div>

            @if($requestCount === 0)
                <div class="text-center py-8 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    <p class="font-medium">कोई सक्रिय आपातकालीन अनुरोध नहीं</p>
                    <p class="text-sm">No active emergency requests at this time.</p>
                </div>
            @endif
        </x-filament::section>

        <script>
        (function () {
            function initAdminMapWrapper() {
                const mapEl = document.getElementById('admin-emergency-map');
                if (!mapEl) return;

                if (typeof L !== 'undefined') {
                    initAdminMap();
                } else {
                    if (!document.getElementById('leaflet-css-admin')) {
                        const css = document.createElement('link');
                        css.id = 'leaflet-css-admin';
                        css.rel = 'stylesheet';
                        css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                        document.head.appendChild(css);
                    }
                    if (!document.getElementById('leaflet-js-admin')) {
                        const js = document.createElement('script');
                        js.id = 'leaflet-js-admin';
                        js.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                        js.onload = function () { initAdminMap(); };
                        document.head.appendChild(js);
                    }
                }
            }

            function initAdminMap() {
                const mapEl = document.getElementById('admin-emergency-map');
                if (!mapEl || !window.L) return;

                // Safely destroy existing map instance to prevent "Map container is already initialized" error
                if (window.adminEmergencyMap) {
                    try {
                        window.adminEmergencyMap.off();
                        window.adminEmergencyMap.remove();
                    } catch (e) {
                        console.error('Error removing map instance:', e);
                    }
                    window.adminEmergencyMap = null;
                }

                const map = L.map('admin-emergency-map').setView([20.5937, 78.9629], 5);
                window.adminEmergencyMap = map;

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap',
                    maxZoom: 18
                }).addTo(map);

                const requests = {!! $requests !!};

                requests.forEach(function (req) {
                    const color = req.urgency === 'critical' ? '#ef4444' : (req.urgency === 'urgent' ? '#f59e0b' : '#3b82f6');

                    const icon = L.divIcon({
                        className: 'custom-marker',
                        html: `<div style="
                            width: 16px; height: 16px;
                            background: ${color};
                            border-radius: 50%;
                            border: 3px solid white;
                            box-shadow: 0 0 10px ${color}80, 0 2px 8px rgba(0,0,0,0.3);
                            animation: pulse-marker 2s infinite;
                        "></div>`,
                        iconSize: [16, 16],
                        iconAnchor: [8, 8]
                    });

                    L.marker([req.lat, req.lng], { icon: icon })
                        .addTo(map)
                        .bindPopup(`
                            <div style="font-family: system-ui; min-width: 180px;">
                                <div style="font-weight: 700; font-size: 14px; color: ${color}; margin-bottom: 4px;">
                                    🩸 ${req.blood_group} — ${req.units} यूनिट
                                </div>
                                <div style="font-size: 12px; color: #475569;">
                                    🏥 ${req.hospital || 'Unknown'}<br>
                                    👤 ${req.contact || 'N/A'}<br>
                                    ⚡ ${req.urgency.toUpperCase()}
                                </div>
                            </div>
                        `);
                });
            }

            // Hook into both standard load and Livewire navigation events
            document.addEventListener('DOMContentLoaded', initAdminMapWrapper);
            document.addEventListener('livewire:navigated', initAdminMapWrapper);

            // Execute immediately if we are reloading dynamically
            initAdminMapWrapper();
        })();
        </script>

        <style>
        #admin-emergency-map {
            border: 1px solid rgba(0, 0, 0, 0.06) !important;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02) !important;
        }
        .dark #admin-emergency-map {
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        @keyframes pulse-marker {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.3); opacity: 0.7; }
        }
        </style>
    </div>
</x-filament-widgets::widget>
