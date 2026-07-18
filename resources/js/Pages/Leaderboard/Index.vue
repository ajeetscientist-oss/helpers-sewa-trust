<script setup>
useLayout: true;
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { 
    TrophyIcon, 
    GiftIcon, 
    HeartIcon, 
    AcademicCapIcon, 
    ClockIcon, 
    SparklesIcon,
    UserGroupIcon,
    MapPinIcon,
    StarIcon
} from '@heroicons/vue/24/solid';

const props = defineProps({
    topDonors: {
        type: Array,
        default: () => []
    },
    topVolunteers: {
        type: Array,
        default: () => []
    },
    globalStats: {
        type: Object,
        default: () => ({
            total_donations: 0,
            total_volunteer_hours: 0,
            total_active_volunteers: 0,
            total_active_donors: 0
        })
    }
});

const activeTab = ref('donors'); // 'donors' or 'volunteers'

// Top 3 for Podium
const getPodium = (list) => {
    if (!list || list.length === 0) return [];
    const podium = [];
    // Order should be: Rank 2 (left), Rank 1 (center), Rank 3 (right)
    if (list[1]) podium.push({ ...list[1], place: 2 });
    if (list[0]) podium.push({ ...list[0], place: 1 });
    if (list[2]) podium.push({ ...list[2], place: 3 });
    return podium;
};

// Ranks 4+ for List
const getRemainingList = (list) => {
    if (!list || list.length <= 3) return [];
    return list.slice(3);
};

// Max values to calculate progress bar percentages
const maxDonations = computed(() => {
    if (props.topDonors.length === 0) return 1;
    return Math.max(...props.topDonors.map(d => d.total_donations), 1);
});

const maxHours = computed(() => {
    if (props.topVolunteers.length === 0) return 1;
    return Math.max(...props.topVolunteers.map(v => v.total_hours), 1);
});
</script>

<template>
    <Head title="डोनर और स्वयंसेवक लीडरबोर्ड - Helper Seva Trust" />

    <PublicLayout>
        <div class="min-h-screen bg-[#FFFDFB] dark:bg-slate-950 relative overflow-hidden py-12 sm:py-20">
            <!-- Ambient glowing mesh background -->
            <div class="absolute top-10 left-10 w-96 h-96 bg-gradient-to-tr from-orange-500/10 to-red-500/10 rounded-full blur-3xl opacity-70 pointer-events-none"></div>
            <div class="absolute bottom-20 right-10 w-[600px] h-[600px] bg-gradient-to-bl from-orange-400/5 to-red-500/5 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808003_1px,transparent_1px),linear-gradient(to_bottom,#80808003_1px,transparent_1px)] bg-[size:20px_30px] pointer-events-none"></div>

            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                
                <!-- Saffron Glow Title Header -->
                <div class="text-center max-w-3xl mx-auto mb-20">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-orange-500/10 to-red-500/10 px-4 py-1.5 text-xs font-black text-orange-600 dark:text-orange-400 border border-orange-100 dark:border-slate-800 shadow-sm mb-4">
                        <SparklesIcon class="w-4 h-4 text-orange-500 animate-spin" />
                        🏆 सेवा और सहभागिता सम्मान 2026
                    </span>
                    <h1 class="text-4xl sm:text-6xl font-black tracking-tight text-slate-900 dark:text-white font-hindi leading-[1.25] bg-gradient-to-r from-slate-900 via-orange-600 to-red-700 bg-clip-text text-transparent dark:from-white dark:via-orange-400 dark:to-red-400">
                        हमारा सेवा प्रभाव और लीडरबोर्ड
                    </h1>
                    <p class="mt-4 text-lg sm:text-xl text-slate-600 dark:text-slate-300 font-hindi">
                        उन सभी परोपकारी नायकों को सम्मानित करना जिन्होंने रक्तदान और निःस्वार्थ सेवा के माध्यम से अमूल्य जानें बचाई हैं।
                    </p>
                </div>

                <!-- Global Trust Impact Counters -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-20">
                    <!-- Donation Counter -->
                    <div class="bg-white/70 dark:bg-slate-900/60 backdrop-blur-xl p-8 rounded-3xl border border-orange-100/40 dark:border-slate-800/40 shadow-[0_10px_30px_rgba(239,68,68,0.04)] text-center group hover:scale-[1.03] transition-all duration-300">
                        <div class="inline-flex p-4 rounded-2xl bg-red-50 dark:bg-red-950/30 text-red-600 mb-5 group-hover:scale-110 transition-transform">
                            <HeartIcon class="w-7 h-7" />
                        </div>
                        <p class="text-4xl font-black text-slate-900 dark:text-white font-mono">{{ globalStats.total_donations }}</p>
                        <p class="text-xs font-extrabold text-slate-500 uppercase tracking-widest mt-2 font-hindi">कुल रक्तदान (Donations)</p>
                    </div>

                    <!-- Hours Counter -->
                    <div class="bg-white/70 dark:bg-slate-900/60 backdrop-blur-xl p-8 rounded-3xl border border-orange-100/40 dark:border-slate-800/40 shadow-[0_10px_30px_rgba(249,115,22,0.04)] text-center group hover:scale-[1.03] transition-all duration-300">
                        <div class="inline-flex p-4 rounded-2xl bg-orange-50 dark:bg-orange-950/30 text-orange-600 mb-5 group-hover:scale-110 transition-transform">
                            <ClockIcon class="w-7 h-7" />
                        </div>
                        <p class="text-4xl font-black text-slate-900 dark:text-white font-mono">{{ globalStats.total_volunteer_hours }}</p>
                        <p class="text-xs font-extrabold text-slate-500 uppercase tracking-widest mt-2 font-hindi">सेवा समय (Hours)</p>
                    </div>

                    <!-- Active Volunteers -->
                    <div class="bg-white/70 dark:bg-slate-900/60 backdrop-blur-xl p-8 rounded-3xl border border-orange-100/40 dark:border-slate-800/40 shadow-[0_10px_30px_rgba(16,185,129,0.04)] text-center group hover:scale-[1.03] transition-all duration-300">
                        <div class="inline-flex p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 mb-5 group-hover:scale-110 transition-transform">
                            <UserGroupIcon class="w-7 h-7" />
                        </div>
                        <p class="text-4xl font-black text-slate-900 dark:text-white font-mono">{{ globalStats.total_active_volunteers }}</p>
                        <p class="text-xs font-extrabold text-slate-500 uppercase tracking-widest mt-2 font-hindi">सक्रिय स्वयंसेवक</p>
                    </div>

                    <!-- Active Donors -->
                    <div class="bg-white/70 dark:bg-slate-900/60 backdrop-blur-xl p-8 rounded-3xl border border-orange-100/40 dark:border-slate-800/40 shadow-[0_10px_30px_rgba(14,165,233,0.04)] text-center group hover:scale-[1.03] transition-all duration-300">
                        <div class="inline-flex p-4 rounded-2xl bg-sky-50 dark:bg-sky-950/30 text-sky-600 mb-5 group-hover:scale-110 transition-transform">
                            <TrophyIcon class="w-7 h-7" />
                        </div>
                        <p class="text-4xl font-black text-slate-900 dark:text-white font-mono">{{ globalStats.total_active_donors }}</p>
                        <p class="text-xs font-extrabold text-slate-500 uppercase tracking-widest mt-2 font-hindi">सत्यापित रक्तदाता</p>
                    </div>
                </div>

                <!-- World-Class Tabs Controller -->
                <div class="flex justify-center mb-16">
                    <div class="bg-slate-100/80 dark:bg-slate-900/80 backdrop-blur-md p-1.5 rounded-full flex gap-2 border border-slate-200/50 dark:border-slate-850">
                        <button 
                            @click="activeTab = 'donors'"
                            class="px-8 py-3 rounded-full text-sm font-extrabold transition-all duration-300 flex items-center gap-2"
                            :class="activeTab === 'donors' 
                                ? 'bg-gradient-to-r from-red-600 to-orange-500 text-white shadow-md shadow-red-500/20 scale-105' 
                                : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200'"
                        >
                            🩸 शीर्ष रक्तदाता (Top Donors)
                        </button>
                        <button 
                            @click="activeTab = 'volunteers'"
                            class="px-8 py-3 rounded-full text-sm font-extrabold transition-all duration-300 flex items-center gap-2"
                            :class="activeTab === 'volunteers' 
                                ? 'bg-gradient-to-r from-orange-500 to-red-500 text-white shadow-md shadow-orange-500/20 scale-105' 
                                : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200'"
                        >
                            🤝 शीर्ष स्वयंसेवक (Volunteers)
                        </button>
                    </div>
                </div>

                <!-- Tab Donors Content -->
                <div v-if="activeTab === 'donors'">
                    <div v-if="topDonors.length === 0" class="text-center py-16 bg-white/50 dark:bg-slate-900/30 rounded-3xl border border-gray-100 dark:border-slate-800">
                        <p class="text-slate-500 font-hindi">अभी तक कोई लीडरबोर्ड डेटा उपलब्ध नहीं है।</p>
                    </div>
                    
                    <div v-else class="space-y-16">
                        <!-- Top 3 Podium (World Class Styled) -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-end max-w-4xl mx-auto pt-10">
                            
                            <!-- Loop over podium in 2, 1, 3 order -->
                            <div 
                                v-for="donor in getPodium(topDonors)" 
                                :key="donor.name"
                                :class="[
                                    'relative rounded-[32px] p-8 text-center border transition-all duration-500 group',
                                    donor.place === 1 
                                        ? 'bg-gradient-to-b from-amber-400/20 via-orange-500/10 to-transparent border-amber-400/40 dark:border-amber-400/30 md:order-2 md:-translate-y-8 shadow-[0_30px_60px_rgba(245,158,11,0.15)] ring-2 ring-amber-400/20' 
                                        : donor.place === 2 
                                            ? 'bg-gradient-to-b from-slate-300/10 to-transparent border-slate-300/30 dark:border-slate-600/30 md:order-1 shadow-[0_20px_40px_rgba(148,163,184,0.05)]' 
                                            : 'bg-gradient-to-b from-amber-600/10 to-transparent border-amber-600/20 dark:border-amber-700/20 md:order-3 shadow-[0_20px_40px_rgba(180,83,9,0.05)]'
                                ]"
                            >
                                <!-- Floating Rank Crown/Badge -->
                                <div class="absolute -top-7 left-1/2 transform -translate-x-1/2">
                                    <div 
                                        class="w-14 h-14 rounded-full flex items-center justify-center font-black text-xl border-4 shadow-md transition-transform group-hover:scale-110"
                                        :class="[
                                            donor.place === 1 
                                                ? 'bg-gradient-to-r from-amber-400 to-orange-500 border-white text-slate-950 dark:border-slate-950 shadow-orange-500/20' 
                                                : donor.place === 2 
                                                    ? 'bg-gradient-to-r from-slate-200 to-slate-400 border-white text-slate-800 dark:border-slate-950' 
                                                    : 'bg-gradient-to-r from-amber-700 to-amber-800 border-white text-white dark:border-slate-950'
                                        ]"
                                    >
                                        {{ donor.place === 1 ? '👑' : donor.place }}
                                    </div>
                                </div>

                                <!-- Ring Highlight & Avatar -->
                                <div class="relative w-24 h-24 mx-auto mt-6 mb-6">
                                    <div 
                                        class="absolute inset-0 rounded-full blur-md opacity-40 group-hover:opacity-60 transition-opacity"
                                        :class="[
                                            donor.place === 1 ? 'bg-orange-500 animate-pulse' : donor.place === 2 ? 'bg-slate-400' : 'bg-amber-700'
                                        ]"
                                    ></div>
                                    <div class="relative w-24 h-24 rounded-full bg-slate-50 dark:bg-slate-900 border-4 flex items-center justify-center text-3xl font-black text-slate-800 dark:text-slate-200"
                                         :class="[
                                             donor.place === 1 ? 'border-amber-400' : donor.place === 2 ? 'border-slate-350' : 'border-amber-700/60'
                                         ]">
                                        {{ donor.name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() }}
                                    </div>
                                </div>

                                <h3 class="text-xl font-extrabold text-slate-900 dark:text-white mb-1 group-hover:text-orange-500 transition-colors">
                                    {{ donor.name }}
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center justify-center gap-1 mb-5">
                                    <MapPinIcon class="w-4 h-4 text-slate-400" />
                                    {{ donor.city }}
                                </p>

                                <div class="inline-flex items-center gap-1.5 bg-red-50 dark:bg-red-950/20 px-4 py-2 rounded-full text-red-600 dark:text-red-400 border border-red-150/50 dark:border-red-950/50 mb-8 shadow-sm">
                                    <span class="text-xs font-black tracking-wider">{{ donor.blood_group }} Group</span>
                                </div>

                                <div class="border-t border-slate-100 dark:border-slate-850/80 pt-6">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">कुल योगदान (Donations)</span>
                                    <span class="text-4xl font-black bg-gradient-to-r from-red-600 to-orange-500 bg-clip-text text-transparent">{{ donor.total_donations }} बार</span>
                                </div>

                                <!-- Earned Badges -->
                                <div v-if="donor.badges.length > 0" class="mt-6 flex flex-wrap gap-2 justify-center">
                                    <span 
                                        v-for="badge in donor.badges" 
                                        :key="badge.name" 
                                        :title="badge.description"
                                        class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 dark:bg-amber-950/20 text-amber-700 dark:text-amber-400 border border-amber-200/40 dark:border-amber-950/40 shadow-sm cursor-help hover:scale-105 transition-transform"
                                    >
                                        <span class="mr-1">{{ badge.icon }}</span>
                                        {{ badge.name }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Remaining Rank List (World Class Glassmorphism) -->
                        <div class="max-w-3xl mx-auto bg-white/70 dark:bg-slate-900/40 backdrop-blur-2xl rounded-3xl border border-orange-100/30 dark:border-slate-850 shadow-[0_20px_50px_rgba(0,0,0,0.02)] overflow-hidden mt-16">
                            <div class="px-8 py-5 bg-slate-50/50 dark:bg-slate-900/80 border-b border-slate-100 dark:border-slate-850 flex justify-between text-xs font-black text-slate-450 uppercase tracking-widest">
                                <span>रैंक और नाम</span>
                                <div class="flex gap-20">
                                    <span>रक्त समूह</span>
                                    <span>योगदान मीटर</span>
                                </div>
                            </div>
                            <div class="divide-y divide-slate-100/70 dark:divide-slate-850">
                                <div 
                                    v-for="donor in getRemainingList(topDonors)" 
                                    :key="donor.name"
                                    class="px-8 py-6 flex items-center justify-between hover:bg-orange-50/20 dark:hover:bg-slate-800/10 transition-all duration-300 group"
                                >
                                    <div class="flex items-center gap-4 flex-1">
                                        <span class="w-8 text-sm font-black text-slate-400 text-center">{{ donor.rank }}</span>
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-850 flex items-center justify-center text-sm font-black text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800 shadow-sm group-hover:scale-105 transition-transform">
                                            {{ donor.name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() }}
                                        </div>
                                        <div class="ml-2">
                                            <h4 class="text-base font-extrabold text-slate-900 dark:text-white flex items-center gap-2 group-hover:text-orange-500 transition-colors">
                                                {{ donor.name }}
                                                <!-- Mini badge icons -->
                                                <span v-for="b in donor.badges" :key="b.name" :title="b.description + ' (' + b.name + ')'" class="cursor-help text-sm hover:scale-110 transition-transform">
                                                    {{ b.icon }}
                                                </span>
                                            </h4>
                                            <p class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                                <MapPinIcon class="w-3.5 h-3.5 text-slate-350" />
                                                {{ donor.city }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-12 sm:gap-20">
                                        <span class="w-12 text-sm font-extrabold text-slate-750 dark:text-slate-200 text-center">{{ donor.blood_group }}</span>
                                        <div class="w-32 text-right">
                                            <span class="text-base font-black text-red-600 dark:text-red-400">{{ donor.total_donations }} बार</span>
                                            <!-- Progress bar comparing to max donations -->
                                            <div class="w-full bg-slate-100 dark:bg-slate-800 h-1.5 rounded-full overflow-hidden mt-1.5 shadow-inner">
                                                <div class="bg-gradient-to-r from-red-500 to-orange-500 h-full rounded-full transition-all duration-1000"
                                                     :style="{ width: (donor.total_donations / maxDonations * 100) + '%' }"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Volunteers Content -->
                <div v-if="activeTab === 'volunteers'">
                    <div v-if="topVolunteers.length === 0" class="text-center py-16 bg-white/50 dark:bg-slate-900/30 rounded-3xl border border-gray-100 dark:border-slate-800">
                        <p class="text-slate-500 font-hindi">अभी तक कोई स्वयंसेवक लीडरबोर्ड डेटा उपलब्ध नहीं है।</p>
                    </div>
                    
                    <div v-else class="space-y-16">
                        <!-- Top 3 Podium for Volunteers -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-end max-w-4xl mx-auto pt-10">
                            
                            <div 
                                v-for="volunteer in getPodium(topVolunteers)" 
                                :key="volunteer.name"
                                :class="[
                                    'relative rounded-[32px] p-8 text-center border transition-all duration-500 group',
                                    volunteer.place === 1 
                                        ? 'bg-gradient-to-b from-amber-400/20 via-orange-500/10 to-transparent border-amber-400/40 dark:border-amber-400/30 md:order-2 md:-translate-y-8 shadow-[0_30px_60px_rgba(245,158,11,0.15)] ring-2 ring-amber-400/20' 
                                        : volunteer.place === 2 
                                            ? 'bg-gradient-to-b from-slate-300/10 to-transparent border-slate-300/30 dark:border-slate-600/30 md:order-1 shadow-[0_20px_40px_rgba(148,163,184,0.05)]' 
                                            : 'bg-gradient-to-b from-amber-600/10 to-transparent border-amber-600/20 dark:border-amber-700/20 md:order-3 shadow-[0_20px_40px_rgba(180,83,9,0.05)]'
                                ]"
                            >
                                <!-- Rank Crown/Badge -->
                                <div class="absolute -top-7 left-1/2 transform -translate-x-1/2">
                                    <div 
                                        class="w-14 h-14 rounded-full flex items-center justify-center font-black text-xl border-4 shadow-md transition-transform group-hover:scale-110"
                                        :class="[
                                            volunteer.place === 1 
                                                ? 'bg-gradient-to-r from-amber-400 to-orange-500 border-white text-slate-950 dark:border-slate-950 shadow-orange-500/20' 
                                                : volunteer.place === 2 
                                                    ? 'bg-gradient-to-r from-slate-200 to-slate-400 border-white text-slate-800 dark:border-slate-950' 
                                                    : 'bg-gradient-to-r from-amber-700 to-amber-800 border-white text-white dark:border-slate-950'
                                        ]"
                                    >
                                        {{ volunteer.place === 1 ? '👑' : volunteer.place }}
                                    </div>
                                </div>

                                <!-- Avatar -->
                                <div class="relative w-24 h-24 mx-auto mt-6 mb-6">
                                    <div 
                                        class="absolute inset-0 rounded-full blur-md opacity-40 group-hover:opacity-60 transition-opacity"
                                        :class="[
                                            volunteer.place === 1 ? 'bg-orange-500 animate-pulse' : volunteer.place === 2 ? 'bg-slate-400' : 'bg-amber-700'
                                        ]"
                                    ></div>
                                    <div class="relative w-24 h-24 rounded-full bg-slate-50 dark:bg-slate-900 border-4 flex items-center justify-center text-3xl font-black text-slate-800 dark:text-slate-200"
                                         :class="[
                                             volunteer.place === 1 ? 'border-amber-400' : volunteer.place === 2 ? 'border-slate-350' : 'border-amber-700/60'
                                         ]">
                                        {{ volunteer.name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() }}
                                    </div>
                                </div>

                                <h3 class="text-xl font-extrabold text-slate-900 dark:text-white mb-1 group-hover:text-orange-500 transition-colors">
                                    {{ volunteer.name }}
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center justify-center gap-1 mb-5">
                                    <MapPinIcon class="w-4 h-4 text-slate-400" />
                                    {{ volunteer.city }}
                                </p>

                                <div class="inline-flex items-center gap-1 bg-orange-50 dark:bg-orange-950/20 px-4 py-2 rounded-full text-orange-600 dark:text-orange-400 border border-orange-100/50 dark:border-orange-950/50 mb-8 shadow-sm">
                                    <SparklesIcon class="w-3.5 h-3.5 text-orange-500 animate-bounce" />
                                    <span class="text-xs font-black tracking-wider">{{ volunteer.total_tasks }} सेवा कार्य पूरे किए</span>
                                </div>

                                <div class="border-t border-slate-100 dark:border-slate-850/80 pt-6">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">कुल सेवा योगदान</span>
                                    <span class="text-4xl font-black bg-gradient-to-r from-orange-500 to-red-500 bg-clip-text text-transparent">{{ volunteer.total_hours }} घंटे</span>
                                </div>
                            </div>
                        </div>

                        <!-- Remaining Rank List for Volunteers -->
                        <div class="max-w-3xl mx-auto bg-white/70 dark:bg-slate-900/40 backdrop-blur-2xl rounded-3xl border border-orange-100/30 dark:border-slate-850 shadow-[0_20px_50px_rgba(0,0,0,0.02)] overflow-hidden mt-16">
                            <div class="px-8 py-5 bg-slate-50/50 dark:bg-slate-900/80 border-b border-slate-100 dark:border-slate-850 flex justify-between text-xs font-black text-slate-450 uppercase tracking-widest">
                                <span>रैंक और नाम</span>
                                <div class="flex gap-20">
                                    <span>पूरे किए गए कार्य</span>
                                    <span>सेवा समय (Hours)</span>
                                </div>
                            </div>
                            <div class="divide-y divide-slate-100/70 dark:divide-slate-850">
                                <div 
                                    v-for="volunteer in getRemainingList(topVolunteers)" 
                                    :key="volunteer.name"
                                    class="px-8 py-6 flex items-center justify-between hover:bg-orange-50/20 dark:hover:bg-slate-800/10 transition-all duration-300 group"
                                >
                                    <div class="flex items-center gap-4 flex-1">
                                        <span class="w-8 text-sm font-black text-slate-400 text-center">{{ volunteer.rank }}</span>
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-850 flex items-center justify-center text-sm font-black text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800 shadow-sm group-hover:scale-105 transition-transform">
                                            {{ volunteer.name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() }}
                                        </div>
                                        <div class="ml-2">
                                            <h4 class="text-base font-extrabold text-slate-900 dark:text-white group-hover:text-orange-500 transition-colors">
                                                {{ volunteer.name }}
                                            </h4>
                                            <p class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                                <MapPinIcon class="w-3.5 h-3.5 text-slate-350" />
                                                {{ volunteer.city }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-12 sm:gap-20">
                                        <span class="w-24 text-sm font-bold text-slate-700 dark:text-slate-300 text-center">{{ volunteer.total_tasks }} कार्य</span>
                                        <div class="w-32 text-right">
                                            <span class="text-base font-black text-orange-600 dark:text-orange-400">{{ volunteer.total_hours }} घंटे</span>
                                            <!-- Progress bar comparing to max volunteer hours -->
                                            <div class="w-full bg-slate-100 dark:bg-slate-800 h-1.5 rounded-full overflow-hidden mt-1.5 shadow-inner">
                                                <div class="bg-gradient-to-r from-orange-500 to-red-500 h-full rounded-full transition-all duration-1000"
                                                     :style="{ width: (volunteer.total_hours / maxHours * 100) + '%' }"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </PublicLayout>
</template>
