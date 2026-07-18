<script setup>
import { computed } from 'vue';
import { ShareIcon, ArrowDownTrayIcon, CheckBadgeIcon } from '@heroicons/vue/20/solid';

const props = defineProps({
    donor: {
        type: Object,
        required: true
    },
    badges: {
        type: Array,
        default: () => []
    }
});

const qrData = computed(() => {
    return `Helper Seva Trust - Blood Donor\nName: ${props.donor.user?.first_name} ${props.donor.user?.last_name || ''}\nBlood Group: ${props.donor.blood_group}\nDonor ID: ${props.donor.uuid}`;
});

const qrUrl = computed(() => {
    return `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(qrData.value)}&color=b91c1c`;
});

const downloadCard = () => {
    // In a real implementation, you might use html2canvas to capture the card
    alert('This feature will download your card as a PDF/Image.');
};
</script>

<template>
    <div class="relative w-full max-w-sm mx-auto group perspective-1000">
        <!-- Card Container -->
        <div class="relative w-full h-[520px] rounded-3xl overflow-hidden shadow-2xl transition-all duration-500 bg-white border border-gray-100 flex flex-col">
            
            <!-- Top Branding Section -->
            <div class="h-32 bg-gradient-to-br from-red-600 to-red-800 p-6 relative overflow-hidden shrink-0">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmZmYiLz48L3N2Zz4=')]"></div>
                
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <h2 class="text-white font-black text-xl tracking-wide uppercase">Helper Seva Trust</h2>
                        <p class="text-red-100 text-xs tracking-wider uppercase font-bold mt-1">Verified Blood Donor</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center border border-white/30">
                        <span class="text-white text-xl">🩸</span>
                    </div>
                </div>
            </div>

            <!-- Profile Info Section -->
            <div class="flex-1 px-6 pb-6 pt-16 relative bg-white flex flex-col">
                <!-- Avatar & Blood Group -->
                <div class="absolute -top-12 left-6 flex gap-4 items-end">
                    <!-- Photo Placeholder -->
                    <div class="w-24 h-24 rounded-2xl bg-white p-1.5 shadow-xl border border-gray-100">
                        <div class="w-full h-full rounded-xl bg-gray-100 flex items-center justify-center overflow-hidden">
                            <img v-if="donor.user?.avatar" :src="donor.user.avatar" class="w-full h-full object-cover" />
                            <UserIcon v-else class="w-12 h-12 text-gray-400" />
                        </div>
                    </div>
                    
                    <!-- Blood Group Badge -->
                    <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-red-500 to-red-700 p-1 shadow-lg shadow-red-500/30 transform -translate-y-2">
                        <div class="w-full h-full rounded-lg bg-white/10 backdrop-blur-sm border border-white/20 flex flex-col items-center justify-center">
                            <span class="text-white font-black text-xl leading-none">{{ donor.blood_group }}</span>
                        </div>
                    </div>
                </div>

                <!-- Donor Details -->
                <div class="mt-2 space-y-1">
                    <h3 class="text-2xl font-black text-gray-900 flex items-center gap-2">
                        {{ donor.user?.first_name }} {{ donor.user?.last_name || '' }}
                        <CheckBadgeIcon class="w-6 h-6 text-blue-500" title="Verified Donor" />
                    </h3>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest flex items-center gap-1.5">
                        ID: {{ donor.uuid ? donor.uuid.split('-')[0] : 'N/A' }}
                    </p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 gap-4 mt-6">
                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                        <p class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">Total Donations</p>
                        <p class="text-xl font-black text-gray-900">{{ donor.total_donations }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                        <p class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">Status</p>
                        <div class="flex items-center gap-1.5 mt-1">
                            <span class="w-2 h-2 rounded-full" :class="donor.is_available ? 'bg-green-500' : 'bg-red-500'"></span>
                            <p class="text-sm font-bold text-gray-900">{{ donor.is_available ? 'Available' : 'Unavailable' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Badges -->
                <div class="mt-6" v-if="badges.length > 0">
                    <p class="text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Honors</p>
                    <div class="flex flex-wrap gap-2">
                        <div v-for="badge in badges" :key="badge.id" 
                             class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-orange-50 border border-orange-100 text-orange-700 text-xs font-bold"
                             :title="badge.description">
                            <span>{{ badge.icon || '🏅' }}</span>
                            {{ badge.name }}
                        </div>
                    </div>
                </div>

                <!-- Spacer to push QR code to bottom -->
                <div class="flex-1"></div>

                <!-- QR Code & Footer -->
                <div class="flex items-center justify-between mt-6 pt-6 border-t border-gray-100 border-dashed">
                    <div class="space-y-1">
                        <p class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">Issued On</p>
                        <p class="text-sm font-bold text-gray-900">{{ new Date().toLocaleDateString() }}</p>
                    </div>
                    <div class="w-16 h-16 rounded-lg bg-gray-50 p-1.5 border border-gray-100">
                        <img :src="qrUrl" alt="Donor QR Code" class="w-full h-full object-contain mix-blend-multiply" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons (Outside Card) -->
        <div class="flex justify-center gap-4 mt-6">
            <button @click="downloadCard" class="flex items-center justify-center gap-2 px-6 py-3 bg-gray-900 hover:bg-gray-800 text-white rounded-xl text-sm font-bold shadow-lg shadow-gray-900/20 transition-all hover:-translate-y-0.5">
                <ArrowDownTrayIcon class="w-4 h-4" />
                Download
            </button>
            <button class="flex items-center justify-center gap-2 px-6 py-3 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-xl text-sm font-bold shadow-sm transition-all hover:-translate-y-0.5">
                <ShareIcon class="w-4 h-4" />
                Share
            </button>
        </div>
    </div>
</template>
