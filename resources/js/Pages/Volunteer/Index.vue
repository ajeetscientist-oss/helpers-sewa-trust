<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { 
    UserGroupIcon, 
    HeartIcon, 
    AcademicCapIcon, 
    GlobeAsiaAustraliaIcon 
} from '@heroicons/vue/24/outline';

const features = [
    {
        name: 'समाज सेवा',
        description: 'ज़रूरतमंदों की मदद करें और समाज में सकारात्मक बदलाव लाएं।',
        icon: HeartIcon,
    },
    {
        name: 'शिक्षा और कौशल',
        description: 'गरीब बच्चों को पढ़ाएं या युवाओं को कौशल विकास में मदद करें।',
        icon: AcademicCapIcon,
    },
    {
        name: 'पर्यावरण संरक्षण',
        description: 'वृक्षारोपण और स्वच्छता अभियानों में भाग लें।',
        icon: GlobeAsiaAustraliaIcon,
    },
    {
        name: 'समुदाय निर्माण',
        description: 'समान विचारधारा वाले लोगों से जुड़ें और एक मजबूत समुदाय बनाएं।',
        icon: UserGroupIcon,
    },
];
</script>

<template>
    <Head title="स्वयंसेवक बनें (Become a Volunteer)" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="relative bg-white isolate">
            <div class="px-6 py-24 sm:px-6 sm:py-32 lg:px-8">
                <div class="max-w-2xl mx-auto text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl hindi-text">
                        स्वयंसेवक बनें, समाज बदलें
                    </h2>
                    <p class="max-w-xl mx-auto mt-6 text-lg leading-8 text-gray-600 hindi-text">
                        हेल्पर सेवा ट्रस्ट के साथ जुड़कर समाज की भलाई के लिए अपना समय और कौशल योगदान करें। आपका एक छोटा सा कदम किसी की ज़िंदगी बदल सकता है।
                    </p>
                    <div class="flex items-center justify-center mt-10 gap-x-6">
                        <Link :href="route('volunteer.apply')" class="rounded-md bg-primary-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 hindi-text">
                            अभी आवेदन करें (Apply Now)
                        </Link>
                        <Link :href="route('register')" class="text-sm font-semibold leading-6 text-gray-900 hindi-text">
                            नया खाता बनाएँ <span aria-hidden="true">→</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-24 bg-gray-50 sm:py-32">
            <div class="px-6 mx-auto max-w-7xl lg:px-8">
                <div class="max-w-2xl mx-auto lg:text-center">
                    <h2 class="text-base font-semibold leading-7 text-primary-600 hindi-text">हमारे स्वयंसेवक क्या करते हैं?</h2>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl hindi-text">
                        समाज सेवा के विभिन्न क्षेत्र
                    </p>
                </div>
                <div class="max-w-2xl mx-auto mt-16 sm:mt-20 lg:mt-24 lg:max-w-4xl">
                    <dl class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-10 lg:max-w-none lg:grid-cols-2 lg:gap-y-16">
                        <div v-for="feature in features" :key="feature.name" class="relative pl-16">
                            <dt class="text-base font-semibold leading-7 text-gray-900 hindi-text">
                                <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-primary-600">
                                    <component :is="feature.icon" class="w-6 h-6 text-white" aria-hidden="true" />
                                </div>
                                {{ feature.name }}
                            </dt>
                            <dd class="mt-2 text-base leading-7 text-gray-600 hindi-text">{{ feature.description }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
