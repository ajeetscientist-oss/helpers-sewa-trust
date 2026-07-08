<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    campaign: Object,
});
</script>

<template>
    <Head :title="campaign.title" />

    <PublicLayout>
        <div class="bg-white">
            <div class="px-6 py-16 mx-auto max-w-7xl sm:py-24 lg:px-8">
                <div class="grid grid-cols-1 gap-x-8 gap-y-16 lg:grid-cols-2">
                    
                    <!-- Left: Campaign Image & Description -->
                    <div>
                        <div class="relative w-full rounded-2xl overflow-hidden aspect-[4/3]">
                            <img :src="campaign.featured_image || 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'" alt="Campaign Image" class="object-cover w-full h-full" />
                        </div>
                        <div class="mt-8 prose prose-lg text-gray-600 max-w-none hindi-text">
                            <h2 class="text-2xl font-bold tracking-tight text-gray-900 hindi-text">अभियान के बारे में (About Campaign)</h2>
                            <p class="whitespace-pre-line">{{ campaign.description }}</p>
                        </div>
                    </div>

                    <!-- Right: Campaign Details & Donation Panel -->
                    <div>
                        <div class="sticky top-28 bg-white border border-gray-200 shadow-sm rounded-2xl p-8">
                            <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl hindi-text">{{ campaign.title }}</h1>
                            
                            <div class="mt-8">
                                <div class="flex justify-between items-baseline mb-2">
                                    <span class="text-3xl font-bold text-gray-900">₹{{ campaign.raised_amount }}</span>
                                    <span class="text-lg text-gray-500 font-medium">लक्ष्य: ₹{{ campaign.target_amount }}</span>
                                </div>
                                
                                <!-- Progress Bar -->
                                <div class="w-full bg-gray-200 rounded-full h-4 mb-4">
                                    <div class="bg-primary-600 h-4 rounded-full transition-all duration-500 ease-in-out" :style="`width: ${campaign.progress_percent}%`"></div>
                                </div>
                                
                                <div class="flex justify-between text-sm text-gray-600 font-medium">
                                    <span class="bg-gray-100 px-3 py-1 rounded-full">{{ campaign.progress_percent }}% पूर्ण</span>
                                    <span class="bg-gray-100 px-3 py-1 rounded-full">{{ campaign.donor_count }} दानकर्ता</span>
                                </div>
                            </div>

                            <div class="mt-10">
                                <Link :href="route('donate.checkout', { campaign: campaign.uuid })" class="flex w-full items-center justify-center rounded-xl border border-transparent bg-primary-600 px-8 py-4 text-lg font-bold text-white hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2 transition-transform transform hover:scale-[1.02] hindi-text shadow-lg hover:shadow-xl">
                                    इस अभियान के लिए दान करें (Donate Now)
                                </Link>
                                <p class="mt-4 text-center text-sm text-gray-500 hindi-text">
                                    सभी दान 80G के तहत कर छूट के लिए योग्य हैं (All donations are tax exempt under 80G).
                                </p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
