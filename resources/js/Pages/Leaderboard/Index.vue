<script setup>
useLayout: true;
import { ref } from 'vue';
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
    MapPinIcon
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
</script>

<template>
    <Head title="लीडरबोर्ड और प्रभाव - Helper Seva Trust" />

    <PublicLayout>
        <div class="min-h-screen bg-[#FFFDFB] dark:bg-slate-950 relative overflow-hidden py-12 sm:py-16">
            <!-- Ambient glowing mesh background -->
            <div class="absolute top-10 left-10 w-96 h-96 bg-gradient-to-tr from-orange-400/5 to-red-500/5 rounded-full blur-3xl opacity-60 pointer-events-none"></div>
            <div class="absolute bottom-20 right-10 w-[500px] h-[500px] bg-gradient-to-bl from-orange-300/5 to-red-400/5 rounded-full blur-3xl opacity-40 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808003_1px,transparent_1px),linear-gradient(to_bottom,#80808003_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none"></div>

            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                
                <!-- Header -->
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 dark:bg-orange-950/30 px-3.5 py-1.5 text-xs font-extrabold text-orange-600 dark:text-orange-400 border border-orange-100/50 dark:border-orange-950/50 mb-4 shadow-sm">
                        <SparklesIcon class="w-3.5 h-3.5 text-orange-500 animate-spin" />
                        सेवा सम्मान और प्रेरणा
                    </span>
                    <h1 class="text-4xl sm:text-5xl font-black tracking-tight text-slate-900 dark:text-white font-hindi leading-[1.2]">
                        हमारा सेवा प्रभाव और लीडरबोर्ड
                    </h1>
                    <p class="mt-4 text-lg text-slate-600 dark:text-slate-300 font-hindi">
                        उन सभी निस्वार्थ नायकों को नमन जिन्होंने रक्तदान और स्वयंसेवा के माध्यम से अनगिनत लोगों की सहायता की है।
                    </p>
                </div>

                <!-- Global Trust Impact Counters -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-16">
                    <!-- Donation Counter -->
                    <div class="bg-white/60 dark:bg-slate-900/40 backdrop-blur-md p-6 rounded-2xl border border-orange-100/40 dark:border-slate-800/40 shadow-sm text-center transform hover:-translate-y-1 transition-all duration-300">
                        <div class="inline-flex p-3 rounded-xl bg-red-50 dark:bg-red-950/20 text-red-600 mb-4">
                            <HeartIcon class="w-6 h-6" />
                        </div>
                        <p class="text-3xl font-black text-slate-900 dark:text-white">{{ globalStats.total_donations }}</p>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1 font-hindi">कुल रक्तदान (Donations)</p>
                    </div>

                    <!-- Hours Counter -->
                    <div class="bg-white/60 dark:bg-slate-900/40 backdrop-blur-md p-6 rounded-2xl border border-orange-100/40 dark:border-slate-800/40 shadow-sm text-center transform hover:-translate-y-1 transition-all duration-300">
                        <div class="inline-flex p-3 rounded-xl bg-orange-50 dark:bg-orange-950/20 text-orange-600 mb-4">
                            <ClockIcon class="w-6 h-6" />
                        </div>
                        <p class="text-3xl font-black text-slate-900 dark:text-white">{{ globalStats.total_volunteer_hours }}</p>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1 font-hindi">सेवा समय (Hours)</p>
                    </div>

                    <!-- Active Volunteers -->
                    <div class="bg-white/60 dark:bg-slate-900/40 backdrop-blur-md p-6 rounded-2xl border border-orange-100/40 dark:border-slate-800/40 shadow-sm text-center transform hover:-translate-y-1 transition-all duration-300">
                        <div class="inline-flex p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 mb-4">
                            <UserGroupIcon class="w-6 h-6" />
                        </div>
                        <p class="text-3xl font-black text-slate-900 dark:text-white">{{ globalStats.total_active_volunteers }}</p>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1 font-hindi">सक्रिय स्वयंसेवक</p>
                    </div>

                    <!-- Active Donors -->
                    <div class="bg-white/60 dark:bg-slate-900/40 backdrop-blur-md p-6 rounded-2xl border border-orange-100/40 dark:border-slate-800/40 shadow-sm text-center transform hover:-translate-y-1 transition-all duration-300">
                        <div class="inline-flex p-3 rounded-xl bg-sky-50 dark:bg-sky-950/20 text-sky-600 mb-4">
                            <TrophyIcon class="w-6 h-6" />
                        </div>
                        <p class="text-3xl font-black text-slate-900 dark:text-white">{{ globalStats.total_active_donors }}</p>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1 font-hindi">सत्यापित रक्तदाता</p>
                    </div>
                </div>

                <!-- Tabs Selection -->
                <div class="flex justify-center mb-12">
                    <div class="bg-slate-100 dark:bg-slate-900 p-1.5 rounded-full flex gap-1 border border-slate-200/50 dark:border-slate-800/50">
                        <button 
                            @click="activeTab = 'donors'"
                            class="px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300 flex items-center gap-2"
                            :class="activeTab === 'donors' 
                                ? 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 shadow-sm' 
                                : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200'"
                        >
                            🩸 शीर्ष रक्तदाता (Top Donors)
                        </button>
                        <button 
                            @click="activeTab = 'volunteers'"
                            class="px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300 flex items-center gap-2"
                            :class="activeTab === 'volunteers' 
                                ? 'bg-white dark:bg-slate-800 text-orange-600 dark:text-orange-400 shadow-sm' 
                                : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200'"
                        >
                            🤝 शीर्ष स्वयंसेवक (Volunteers)
                        </button>
                    </div>
                </div>

                <!-- Tab Donors Content -->
                <div v-if="activeTab === 'donors'">
                    <div v-if="topDonors.length === 0" class="text-center py-12 bg-white/50 dark:bg-slate-900/30 rounded-3xl border border-gray-100 dark:border-slate-800">
                        <p class="text-slate-500 font-hindi">अभी तक कोई लीडरबोर्ड डेटा उपलब्ध नहीं है।</p>
                    </div>
                    
                    <div v-else class="space-y-12">
                        <!-- Top 3 Podium -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-end max-w-4xl mx-auto pt-6">
                            <div 
                                v-for="donor in getPodium(topDonors)" 
                                :key="donor.name"
                                :class="[
                                    'relative bg-white dark:bg-slate-900 rounded-3xl p-6 border text-center shadow-lg transition-transform hover:scale-105 duration-300',
                                    donor.place === 1 
                                        ? 'border-amber-400 dark:border-amber-500 md:order-2 md:-translate-y-6 shadow-[0_15px_40px_rgba(245,158,11,0.12)]' 
                                        : donor.place === 2 
                                            ? 'border-slate-300 dark:border-slate-600 md:order-1' 
                                            : 'border-amber-600/30 dark:border-amber-700/30 md:order-3'
                                ]"
                            >
                                <!-- Rank Crown/Badge -->
                                <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
                                    <div 
                                        class="w-12 h-12 rounded-full flex items-center justify-center font-black text-lg border-4"
                                        :class="[
                                            donor.place === 1 
                                                ? 'bg-amber-400 border-white text-slate-950 dark:border-slate-900' 
                                                : donor.place === 2 
                                                    ? 'bg-slate-300 border-white text-slate-800 dark:border-slate-900' 
                                                    : 'bg-amber-700 border-white text-white dark:border-slate-900'
                                        ]"
                                    >
                                        {{ donor.place }}
                                    </div>
                                </div>

                                <!-- Avatar initials -->
                                <div class="w-20 h-20 mx-auto rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl font-black text-slate-700 dark:text-slate-300 border-2 border-slate-200 dark:border-slate-700 mt-4 mb-4">
                                    {{ donor.name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() }}
                                </div>

                                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white mb-1">{{ donor.name }}</h3>
                                <p class="text-xs text-slate-500 flex items-center justify-center gap-1 mb-4">
                                    <MapPinIcon class="w-3.5 h-3.5 text-slate-400" />
                                    {{ donor.city }}
                                </p>

                                <div class="inline-flex items-center gap-1.5 bg-red-50 dark:bg-red-950/20 px-3.5 py-1.5 rounded-full text-red-600 dark:text-red-400 mb-6">
                                    <span class="text-sm font-extrabold">{{ donor.blood_group }} Group</span>
                                </div>

                                <div class="border-t border-slate-100 dark:border-slate-800/80 pt-4">
                                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">कुल रक्तदान</span>
                                    <span class="text-3xl font-black text-red-600 dark:text-red-400">{{ donor.total_donations }} बार</span>
                                </div>

                                <!-- User Badges Display -->
                                <div v-if="donor.badges.length > 0" class="mt-4 flex flex-wrap gap-1.5 justify-center">
                                    <span 
                                        v-for="badge in donor.badges" 
                                        :key="badge.name" 
                                        :title="badge.description"
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 dark:bg-amber-950/20 text-amber-700 dark:text-amber-400 border border-amber-200/50 dark:border-amber-950/50"
                                    >
                                        {{ badge.icon }} {{ badge.name }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Remaining Rank List -->
                        <div class="max-w-3xl mx-auto bg-white dark:bg-slate-900/50 rounded-3xl border border-orange-100/40 dark:border-slate-800/40 shadow-sm overflow-hidden mt-12">
                            <div class="px-6 py-4 bg-slate-50/50 dark:bg-slate-900/80 border-b border-slate-100 dark:border-slate-850 flex justify-between text-xs font-bold text-slate-400 uppercase tracking-wider">
                                <span>रैंक और नाम (Rank & Name)</span>
                                <div class="flex gap-16">
                                    <span>रक्त समूह</span>
                                    <span>कुल योगदान</span>
                                </div>
                            </div>
                            <div class="divide-y divide-slate-100 dark:divide-slate-850">
                                <div 
                                    v-for="donor in getRemainingList(topDonors)" 
                                    :key="donor.name"
                                    class="px-6 py-5 flex items-center justify-between hover:bg-orange-50/10 dark:hover:bg-slate-800/20 transition-all duration-300"
                                >
                                    <div class="flex items-center gap-4">
                                        <span class="w-6 text-sm font-bold text-slate-400 text-center">{{ donor.rank }}</span>
                                        <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-850 flex items-center justify-center text-sm font-bold text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800">
                                            {{ donor.name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() }}
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                                {{ donor.name }}
                                                <!-- Tiny Badge List -->
                                                <span v-for="b in donor.badges" :key="b.name" :title="b.description" class="cursor-help">
                                                    {{ b.icon }}
                                                </span>
                                            </h4>
                                            <p class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                                <MapPinIcon class="w-3.5 h-3.5 text-slate-300" />
                                                {{ donor.city }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-16">
                                        <span class="w-12 text-sm font-extrabold text-slate-700 dark:text-slate-300 text-center">{{ donor.blood_group }}</span>
                                        <span class="w-20 text-right text-sm font-black text-red-600 dark:text-red-400">{{ donor.total_donations }} बार</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Volunteers Content -->
                <div v-if="activeTab === 'volunteers'">
                    <div v-if="topVolunteers.length === 0" class="text-center py-12 bg-white/50 dark:bg-slate-900/30 rounded-3xl border border-gray-100 dark:border-slate-800">
                        <p class="text-slate-500 font-hindi">अभी तक कोई स्वयंसेवक लीडरबोर्ड डेटा उपलब्ध नहीं है।</p>
                    </div>
                    
                    <div v-else class="space-y-12">
                        <!-- Top 3 Podium for Volunteers -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-end max-w-4xl mx-auto pt-6">
                            <div 
                                v-for="volunteer in getPodium(topVolunteers)" 
                                :key="volunteer.name"
                                :class="[
                                    'relative bg-white dark:bg-slate-900 rounded-3xl p-6 border text-center shadow-lg transition-transform hover:scale-105 duration-300',
                                    volunteer.place === 1 
                                        ? 'border-amber-400 dark:border-amber-500 md:order-2 md:-translate-y-6 shadow-[0_15px_40px_rgba(245,158,11,0.12)]' 
                                        : volunteer.place === 2 
                                            ? 'border-slate-300 dark:border-slate-600 md:order-1' 
                                            : 'border-amber-600/30 dark:border-amber-700/30 md:order-3'
                                ]"
                            >
                                <!-- Rank Crown/Badge -->
                                <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
                                    <div 
                                        class="w-12 h-12 rounded-full flex items-center justify-center font-black text-lg border-4"
                                        :class="[
                                            volunteer.place === 1 
                                                ? 'bg-amber-400 border-white text-slate-950 dark:border-slate-900' 
                                                : volunteer.place === 2 
                                                    ? 'bg-slate-300 border-white text-slate-800 dark:border-slate-900' 
                                                    : 'bg-amber-700 border-white text-white dark:border-slate-900'
                                        ]"
                                    >
                                        {{ volunteer.place }}
                                    </div>
                                </div>

                                <!-- Avatar -->
                                <div class="w-20 h-20 mx-auto rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl font-black text-slate-700 dark:text-slate-300 border-2 border-slate-200 dark:border-slate-700 mt-4 mb-4">
                                    {{ volunteer.name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() }}
                                </div>

                                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white mb-1">{{ volunteer.name }}</h3>
                                <p class="text-xs text-slate-500 flex items-center justify-center gap-1 mb-4">
                                    <MapPinIcon class="w-3.5 h-3.5 text-slate-400" />
                                    {{ volunteer.city }}
                                </p>

                                <div class="inline-flex items-center gap-1 bg-orange-50 dark:bg-orange-950/20 px-3.5 py-1.5 rounded-full text-orange-600 dark:text-orange-400 mb-6">
                                    <SparklesIcon class="w-3.5 h-3.5" />
                                    <span class="text-xs font-bold">{{ volunteer.total_tasks }} सेवा कार्य</span>
                                </div>

                                <div class="border-t border-slate-100 dark:border-slate-800/80 pt-4">
                                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">कुल सेवा समय</span>
                                    <span class="text-3xl font-black text-orange-600 dark:text-orange-400">{{ volunteer.total_hours }} घंटे</span>
                                </div>
                            </div>
                        </div>

                        <!-- Remaining Rank List for Volunteers -->
                        <div class="max-w-3xl mx-auto bg-white dark:bg-slate-900/50 rounded-3xl border border-orange-100/40 dark:border-slate-800/40 shadow-sm overflow-hidden mt-12">
                            <div class="px-6 py-4 bg-slate-50/50 dark:bg-slate-900/80 border-b border-slate-100 dark:border-slate-850 flex justify-between text-xs font-bold text-slate-400 uppercase tracking-wider">
                                <span>रैंक और नाम (Rank & Name)</span>
                                <div class="flex gap-16">
                                    <span>कार्य पूरे किए</span>
                                    <span>सेवा समय (Hours)</span>
                                </div>
                            </div>
                            <div class="divide-y divide-slate-100 dark:divide-slate-850">
                                <div 
                                    v-for="volunteer in getRemainingList(topVolunteers)" 
                                    :key="volunteer.name"
                                    class="px-6 py-5 flex items-center justify-between hover:bg-orange-50/10 dark:hover:bg-slate-800/20 transition-all duration-300"
                                >
                                    <div class="flex items-center gap-4">
                                        <span class="w-6 text-sm font-bold text-slate-400 text-center">{{ volunteer.rank }}</span>
                                        <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-850 flex items-center justify-center text-sm font-bold text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800">
                                            {{ volunteer.name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() }}
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ volunteer.name }}</h4>
                                            <p class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                                <MapPinIcon class="w-3.5 h-3.5 text-slate-300" />
                                                {{ volunteer.city }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-16">
                                        <span class="w-20 text-sm font-bold text-slate-700 dark:text-slate-300 text-center">{{ volunteer.total_tasks }} कार्य</span>
                                        <span class="w-20 text-right text-sm font-black text-orange-600 dark:text-orange-400">{{ volunteer.total_hours }} घंटे</span>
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
