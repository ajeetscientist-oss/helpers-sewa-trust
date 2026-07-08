<x-filament-widgets::widget>
    <div>
        <div class="apple-banner">
            <!-- Background shapes -->
            <div class="apple-banner-blobs apple-banner-blob-1"></div>
            <div class="apple-banner-blobs apple-banner-blob-2"></div>

            <!-- Banner Contents -->
            <div class="apple-banner-content">
                <!-- Left Info Block -->
                <div style="display: flex; align-items: center; gap: 16px; flex: 1; min-width: 280px;">
                    @if($user && method_exists($user, 'getFilamentAvatarUrl') && $avatar = $user->getFilamentAvatarUrl())
                        <img src="{{ $avatar }}" class="apple-avatar" style="object-fit: cover;" alt="Avatar">
                    @else
                        <div class="apple-avatar">
                            {{ strtoupper(substr($user->first_name ?? 'S', 0, 1)) }}{{ strtoupper(substr($user->last_name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <p style="font-size: 13px; opacity: 0.9; font-weight: 500; margin: 0;">{{ $greeting }}</p>
                        <h2 style="font-size: 26px; font-weight: 800; margin: 4px 0 0 0; letter-spacing: -0.03em; line-height: 1.2;">
                            {{ $user->first_name ?? 'Super' }} {{ $user->last_name ?? 'Admin' }}
                        </h2>
                    </div>
                </div>

                <!-- Right stats pills -->
                <div class="apple-badge-grid">
                    <div class="apple-badge">
                        <span style="font-size: 20px;">🩸</span>
                        <div style="text-align: left;">
                            <p class="apple-badge-number" style="margin: 0; line-height: 1.1;">{{ $pendingBloodRequests }}</p>
                            <p class="apple-badge-text" style="margin: 0;">सक्रिय रक्त अनुरोध</p>
                        </div>
                    </div>

                    <div class="apple-badge">
                        <span style="font-size: 20px;">🤝</span>
                        <div style="text-align: left;">
                            <p class="apple-badge-number" style="margin: 0; line-height: 1.1;">{{ $totalActiveVolunteers }}</p>
                            <p class="apple-badge-text" style="margin: 0;">सक्रिय स्वयंसेवक</p>
                        </div>
                    </div>

                    <div class="apple-badge">
                        <span style="font-size: 20px;">₹</span>
                        <div style="text-align: left;">
                            <p class="apple-badge-number" style="margin: 0; line-height: 1.1;">₹{{ number_format($todayDonations) }}</p>
                            <p class="apple-badge-text" style="margin: 0;">आज का दान</p>
                        </div>
                    </div>
                </div>
            </div>

            <p style="margin: 20px 0 0 0; font-size: 13px; opacity: 0.85; font-weight: 300; max-w: 600px; line-height: 1.6; position: relative; z-index: 10;">
                हेल्पर सेवा ट्रस्ट के प्रशासनिक पोर्टल में आपका स्वागत है। यहां से आप आपातकालीन रक्त सहायता, स्वयंसेवक कार्यों और प्राप्त दानों का प्रबंधन कर सकते हैं।
            </p>

            <!-- Glassmorphic Quick Action Cards Grid -->
            <div class="apple-actions-grid">
                <!-- Action 1 -->
                <a href="{{ $newBloodRequestUrl }}" class="apple-action-card group">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div class="apple-action-icon" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.3);">
                            🩸
                        </div>
                        <div style="text-align: left;">
                            <p style="font-size: 13px; font-weight: 700; margin: 0;">नया रक्त अनुरोध</p>
                            <p style="font-size: 9px; opacity: 0.8; margin: 2px 0 0 0;">Add Blood Request</p>
                        </div>
                    </div>
                    <span class="apple-arrow" style="font-size: 14px; font-weight: 700; transition: transform 0.2s ease;">→</span>
                </a>

                <!-- Action 2 -->
                <a href="{{ $newDonationUrl }}" class="apple-action-card group">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div class="apple-action-icon" style="background: rgba(34, 197, 94, 0.2); border: 1px solid rgba(34, 197, 94, 0.3);">
                            ₹
                        </div>
                        <div style="text-align: left;">
                            <p style="font-size: 13px; font-weight: 700; margin: 0;">नया दान दर्ज करें</p>
                            <p style="font-size: 9px; opacity: 0.8; margin: 2px 0 0 0;">Record Donation</p>
                        </div>
                    </div>
                    <span class="apple-arrow" style="font-size: 14px; font-weight: 700; transition: transform 0.2s ease;">→</span>
                </a>

                <!-- Action 3 -->
                <a href="{{ $newVolunteerUrl }}" class="apple-action-card group">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div class="apple-action-icon" style="background: rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.3);">
                            🤝
                        </div>
                        <div style="text-align: left;">
                            <p style="font-size: 13px; font-weight: 700; margin: 0;">स्वयंसेवक पंजीकरण</p>
                            <p style="font-size: 9px; opacity: 0.8; margin: 2px 0 0 0;">Register Volunteer</p>
                        </div>
                    </div>
                    <span class="apple-arrow" style="font-size: 14px; font-weight: 700; transition: transform 0.2s ease;">→</span>
                </a>
            </div>
        </div>

        <style>
            .apple-banner {
                position: relative;
                overflow: hidden;
                border-radius: 24px;
                background: linear-gradient(135deg, #c2410c, #ea580c, #f59e0b);
                padding: 32px;
                color: #ffffff;
                box-shadow: 0 10px 30px rgba(234, 88, 12, 0.15);
            }
            .apple-banner-blobs {
                position: absolute;
                width: 300px;
                height: 300px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.08);
                filter: blur(40px);
                z-index: 1;
            }
            .apple-banner-blob-1 {
                top: -150px;
                right: -100px;
            }
            .apple-banner-blob-2 {
                bottom: -150px;
                left: -100px;
                background: rgba(251, 146, 60, 0.15);
            }
            .apple-banner-content {
                position: relative;
                z-index: 10;
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 24px;
            }
            .apple-avatar {
                width: 52px;
                height: 52px;
                border-radius: 50%;
                border: 2px solid rgba(255, 255, 255, 0.5);
                background: rgba(255, 255, 255, 0.2);
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                font-size: 18px;
                backdrop-filter: blur(10px);
                box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
            }
            .apple-badge-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                position: relative;
                z-index: 10;
            }
            .apple-badge {
                display: flex;
                align-items: center;
                gap: 8px;
                background: rgba(255, 255, 255, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(10px);
                border-radius: 16px;
                padding: 8px 16px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            }
            .apple-badge-number {
                font-weight: 800;
                font-size: 16px;
            }
            .apple-badge-text {
                font-size: 10px;
                opacity: 0.9;
                font-weight: 500;
            }
            .apple-actions-grid {
                margin-top: 24px;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 16px;
                position: relative;
                z-index: 10;
            }
            .apple-action-card {
                display: flex;
                align-items: center;
                justify-content: space-between;
                background: rgba(255, 255, 255, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(10px);
                border-radius: 18px;
                padding: 16px;
                color: #ffffff;
                text-decoration: none;
                transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
                box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            }
            .apple-action-card:hover {
                background: rgba(255, 255, 255, 0.2);
                transform: translateY(-2px);
                border-color: rgba(255, 255, 255, 0.3);
                box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            }
            .apple-action-card:hover .apple-arrow {
                transform: translateX(3px);
            }
            .apple-action-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 16px;
            }
        </style>
    </div>
</x-filament-widgets::widget>
