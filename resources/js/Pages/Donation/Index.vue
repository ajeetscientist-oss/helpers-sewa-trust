<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { CurrencyRupeeIcon } from '@heroicons/vue/24/outline';

defineProps({
    campaigns: Array,
});

const form = useForm({
    amount: 1000,
});

const submitGeneralDonation = () => {
    form.get(route('donate.checkout'));
};
</script>

<template>
    <Head title="दान करें (Donate)" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="relative bg-white isolate">
            <div class="px-6 py-24 sm:px-6 sm:py-32 lg:px-8">
                <div class="max-w-2xl mx-auto text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl hindi-text">
                        आपका दान, किसी का जीवन बदल सकता है
                    </h2>
                    <p class="max-w-xl mx-auto mt-6 text-lg leading-8 text-gray-600 hindi-text">
                        हेल्पर सेवा ट्रस्ट के माध्यम से ज़रूरतमंदों की सहायता करें। आपका छोटा सा योगदान समाज में एक बड़ा बदलाव ला सकता है।
                    </p>
                    <div class="flex items-center justify-center mt-10 gap-x-6">
                        <form @submit.prevent="submitGeneralDonation" class="flex gap-2">
                            <div class="relative rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-gray-500 sm:text-sm">₹</span>
                                </div>
                                <input type="number" v-model="form.amount" class="block w-full rounded-md border-0 py-2.5 pl-7 pr-12 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6" placeholder="0.00" aria-describedby="price-currency">
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-gray-500 sm:text-sm" id="price-currency">INR</span>
                                </div>
                            </div>
                            <button type="submit" class="rounded-md bg-primary-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 hindi-text">
                                अभी दान करें (Donate Now)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Campaigns -->
        <div class="py-24 bg-gray-50 sm:py-32" v-if="campaigns && campaigns.length > 0">
            <div class="px-6 mx-auto max-w-7xl lg:px-8">
                <div class="max-w-2xl mx-auto text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl hindi-text">सक्रिय अभियान (Active Campaigns)</h2>
                    <p class="mt-2 text-lg leading-8 text-gray-600 hindi-text">
                        इन विशेष अभियानों में योगदान दें और सीधे प्रभाव डालें।
                    </p>
                </div>
                
                <div class="grid max-w-2xl grid-cols-1 gap-8 mx-auto mt-16 sm:mt-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                    <article v-for="campaign in campaigns" :key="campaign.id" class="flex flex-col items-start justify-between bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="relative w-full">
                            <img :src="campaign.featured_image || 'https://images.unsplash.com/photo-1593113563332-e147ce367df0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" alt="" class="aspect-[16/9] w-full object-cover sm:aspect-[2/1] lg:aspect-[3/2]">
                            <div class="absolute inset-0 rounded-t-2xl ring-1 ring-inset ring-gray-900/10"></div>
                        </div>
                        <div class="max-w-xl p-6">
                            <div class="flex items-center gap-x-4 text-xs">
                                <time :datetime="campaign.start_date" class="text-gray-500">{{ campaign.start_date }}</time>
                                <span class="relative z-10 rounded-full bg-primary-50 px-3 py-1.5 font-medium text-primary-600 hover:bg-primary-100 hindi-text">अभियान</span>
                            </div>
                            <div class="group relative">
                                <h3 class="mt-3 text-lg font-semibold leading-6 text-gray-900 group-hover:text-gray-600 hindi-text">
                                    <Link :href="route('donate.campaign.show', campaign.slug)">
                                        <span class="absolute inset-0"></span>
                                        {{ campaign.title }}
                                    </Link>
                                </h3>
                                <p class="mt-2 line-clamp-3 text-sm leading-6 text-gray-600 hindi-text">{{ campaign.description }}</p>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="mt-6 w-full">
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600 font-medium">₹{{ campaign.raised_amount }} एकत्र हुए</span>
                                    <span class="text-gray-500">लक्ष्य: ₹{{ campaign.target_amount }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-primary-600 h-2.5 rounded-full" :style="`width: ${campaign.progress_percent}%`"></div>
                                </div>
                                <div class="flex justify-between text-xs mt-2 text-gray-500">
                                    <span>{{ campaign.progress_percent }}% पूर्ण</span>
                                    <span>{{ campaign.donor_count }} दानकर्ता</span>
                                </div>
                            </div>
                            
                            <div class="mt-6 w-full">
                                <Link :href="route('donate.checkout', { campaign: campaign.uuid })" class="flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-primary-600 shadow-sm ring-1 ring-inset ring-primary-300 hover:bg-primary-50 hindi-text">
                                    इस अभियान के लिए दान करें
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
