<template>
    <PublicLayout title="Our Impact & Transparency | Helper Seva Trust">

        <div>
            <!-- Hero Section -->
            <section class="bg-orange-50 dark:bg-slate-900 py-16 sm:py-24 border-b border-orange-100 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-4">
                        Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-amber-500">Impact</span>
                    </h1>
                    <p class="mt-4 max-w-2xl text-xl text-slate-600 dark:text-slate-300 mx-auto">
                        Transparency and measurable change are the core of our operations. See how your contributions are transforming lives.
                    </p>
                </div>
            </section>

            <!-- Stats Grid -->
            <section class="py-16 sm:py-24 bg-white dark:bg-slate-950">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                        
                        <!-- Stat Card 1 -->
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-8 text-center transform transition duration-500 hover:scale-105 hover:shadow-lg">
                            <div class="inline-flex items-center justify-center p-3 bg-red-100 dark:bg-red-900/30 rounded-full text-red-600 dark:text-red-400 mb-4">
                                <HeartIcon class="w-8 h-8" />
                            </div>
                            <h3 class="text-4xl font-bold text-slate-900 dark:text-white mb-2">{{ stats.total_donors }}</h3>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Blood Donors</p>
                        </div>

                        <!-- Stat Card 2 -->
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-8 text-center transform transition duration-500 hover:scale-105 hover:shadow-lg">
                            <div class="inline-flex items-center justify-center p-3 bg-green-100 dark:bg-green-900/30 rounded-full text-green-600 dark:text-green-400 mb-4">
                                <UsersIcon class="w-8 h-8" />
                            </div>
                            <h3 class="text-4xl font-bold text-slate-900 dark:text-white mb-2">{{ stats.total_volunteers }}</h3>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Active Volunteers</p>
                        </div>

                        <!-- Stat Card 3 -->
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-8 text-center transform transition duration-500 hover:scale-105 hover:shadow-lg">
                            <div class="inline-flex items-center justify-center p-3 bg-blue-100 dark:bg-blue-900/30 rounded-full text-blue-600 dark:text-blue-400 mb-4">
                                <BriefcaseIcon class="w-8 h-8" />
                            </div>
                            <h3 class="text-4xl font-bold text-slate-900 dark:text-white mb-2">{{ stats.total_projects }}</h3>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Social Projects</p>
                        </div>

                        <!-- Stat Card 4 -->
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-8 text-center transform transition duration-500 hover:scale-105 hover:shadow-lg">
                            <div class="inline-flex items-center justify-center p-3 bg-orange-100 dark:bg-orange-900/30 rounded-full text-orange-600 dark:text-orange-400 mb-4">
                                <CurrencyRupeeIcon class="w-8 h-8" />
                            </div>
                            <h3 class="text-4xl font-bold text-slate-900 dark:text-white mb-2">₹{{ formatNumber(stats.total_donations_inr) }}</h3>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Funds Raised</p>
                        </div>

                    </div>
                    
                    <div class="mt-16 text-center">
                        <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white">
                            Estimated <span class="text-orange-600 dark:text-orange-500">{{ formatNumber(stats.lives_impacted) }}+</span> Lives Impacted
                        </h2>
                        <p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-3xl mx-auto">
                            Through our combined efforts across healthcare, education, women empowerment, and disaster relief.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Annual Reports -->
            <section class="py-16 sm:py-24 bg-slate-50 dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="md:flex md:items-center md:justify-between mb-10">
                        <div>
                            <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Annual Reports</h2>
                            <p class="mt-2 text-slate-600 dark:text-slate-400">Download our audited financial and activity reports.</p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-950 shadow-sm rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800">
                        <ul role="list" class="divide-y divide-slate-200 dark:divide-slate-800">
                            <li v-for="report in annualReports" :key="report.year" class="p-6 hover:bg-slate-50 dark:hover:bg-slate-900 transition duration-150 flex items-center justify-between">
                                <div class="flex items-center">
                                    <DocumentArrowDownIcon class="h-8 w-8 text-orange-500 mr-4" />
                                    <div>
                                        <p class="text-lg font-medium text-slate-900 dark:text-white">Annual Report {{ report.year }}</p>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">PDF • {{ report.size }}</p>
                                    </div>
                                </div>
                                <a :href="report.url" class="inline-flex items-center px-4 py-2 border border-orange-600 text-sm font-medium rounded-full text-orange-600 hover:bg-orange-50 dark:hover:bg-orange-900/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
                                    Download
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </PublicLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { 
    HeartIcon, 
    UsersIcon, 
    BriefcaseIcon, 
    CurrencyRupeeIcon,
    DocumentArrowDownIcon
} from '@heroicons/vue/24/outline';

defineProps({
    stats: {
        type: Object,
        required: true
    },
    annualReports: {
        type: Array,
        default: () => []
    }
});

const formatNumber = (num) => {
    if (!num) return '0';
    return new Intl.NumberFormat('en-IN').format(num);
};
</script>
