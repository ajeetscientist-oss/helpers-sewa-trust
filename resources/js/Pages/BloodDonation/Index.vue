<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { 
    HeartIcon, 
    MagnifyingGlassIcon, 
    UserPlusIcon, 
    CalendarDaysIcon,
    ArrowRightIcon
} from '@heroicons/vue/24/outline';

const props = defineProps({
    stats: {
        type: Object,
        required: true
    }
});

const features = [
    {
        name: 'रक्तदाता खोजें (Find Donors)',
        description: 'अपने आस-पास उपलब्ध रक्तदाताओं को खोजें और उनसे सीधे संपर्क करें।',
        href: route('blood-donation.search'),
        icon: MagnifyingGlassIcon,
        color: 'bg-orange-50 text-orange-600',
    },
    {
        name: 'रक्तदाता बनें (Become a Donor)',
        description: 'रक्तदान करके किसी का जीवन बचाएं। आज ही रक्तदाता के रूप में पंजीकरण करें।',
        href: route('donor.register'),
        icon: UserPlusIcon,
        color: 'bg-red-50 text-red-600',
    },
    {
        name: 'रक्त का अनुरोध (Request Blood)',
        description: 'आपातकालीन स्थिति में रक्त की आवश्यकता होने पर यहाँ अनुरोध दर्ज करें।',
        href: route('blood-requests.create'),
        icon: HeartIcon,
        color: 'bg-rose-50 text-rose-600',
    },
    {
        name: 'रक्तदान शिविर (Blood Camps)',
        description: 'आगामी रक्तदान शिविरों की जानकारी प्राप्त करें और भाग लें।',
        href: route('blood-donation.camps'),
        icon: CalendarDaysIcon,
        color: 'bg-blue-50 text-blue-600',
    },
];
</script>

<template>
    <Head title="रक्तदान (Blood Donation) - Helper Seva Trust" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="relative isolate overflow-hidden bg-white dark:bg-slate-950 border-b border-slate-100 dark:border-slate-900">
            <!-- Background dot grid & soft red accent glow -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#8080800a_1px,transparent_1px),linear-gradient(to_bottom,#8080800a_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none"></div>
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-red-100/50 dark:bg-red-950/20 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
            
            <div class="mx-auto max-w-7xl px-6 pb-24 pt-10 sm:pb-32 lg:flex lg:px-8 lg:py-40 relative">
                <div class="mx-auto max-w-2xl lg:mx-0 lg:max-w-xl lg:flex-shrink-0 lg:pt-8">
                    <div class="mt-24 sm:mt-32 lg:mt-16">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 dark:bg-red-950/30 px-3 py-1 text-xs font-bold text-red-600 dark:text-red-400 ring-1 ring-inset ring-red-600/10">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                            </span>
                            जीवन रक्षक पहल (Life Saving Initiative)
                        </span>
                    </div>
                    <h1 class="mt-8 text-5xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-red-600 via-orange-500 to-amber-500 sm:text-6xl font-hindi leading-tight">
                        रक्तदान महादान
                    </h1>
                    <p class="mt-6 text-lg leading-relaxed text-slate-600 dark:text-slate-300 font-hindi">
                        आपका एक यूनिट रक्त 3 लोगों की जान बचा सकता है। Helper Seva Trust के साथ जुड़कर इस पुनीत कार्य में अपना योगदान दें। आपातकाल में रक्त खोजें या स्वेच्छा से रक्तदाता बनें।
                    </p>
                    <div class="mt-10 flex items-center gap-x-6">
                        <Link :href="route('donor.register')" 
                              class="rounded-full bg-gradient-to-r from-red-600 to-orange-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-500/20 hover:shadow-xl hover:shadow-red-500/30 transition duration-150 transform hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600">
                            रक्तदाता बनें (Become Donor)
                        </Link>
                        <Link :href="route('blood-requests.create')" 
                              class="text-sm font-bold leading-6 text-slate-700 dark:text-slate-300 hover:text-red-600 dark:hover:text-red-400 flex items-center gap-1 group transition-colors">
                            रक्त की आवश्यकता है (Need Blood)
                            <ArrowRightIcon class="w-4 h-4 transition-transform group-hover:translate-x-1.5" />
                        </Link>
                    </div>
                </div>
                
                <!-- Glowing Image Card Frame -->
                <div class="mx-auto mt-16 flex max-w-2xl sm:mt-24 lg:ml-12 lg:mr-0 lg:mt-0 lg:max-w-none lg:flex-none xl:ml-24 justify-center items-center">
                    <div class="relative group max-w-md sm:max-w-xl">
                        <!-- Blur backdrop glow -->
                        <div class="absolute -inset-1.5 bg-gradient-to-r from-red-600 to-orange-500 rounded-3xl blur-lg opacity-25 group-hover:opacity-40 transition duration-300 pointer-events-none"></div>
                        <!-- Main Card -->
                        <div class="relative bg-white dark:bg-slate-950 rounded-3xl overflow-hidden shadow-2xl border border-slate-100 dark:border-slate-900">
                            <img src="https://images.unsplash.com/photo-1615461066841-6116e61058f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Blood Donation" 
                                 class="w-[36rem] h-[24rem] sm:h-[26rem] object-cover transform group-hover:scale-[1.02] transition-transform duration-500" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-orange-50 py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl lg:max-w-none">
                    <div class="text-center">
                        <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl font-hindi">हमारा प्रभाव</h2>
                        <p class="mt-4 text-lg leading-8 text-gray-600">अब तक किए गए प्रयासों की एक झलक</p>
                    </div>
                    <dl class="mt-16 grid grid-cols-1 gap-0.5 overflow-hidden rounded-2xl text-center sm:grid-cols-2 lg:grid-cols-4">
                        <div class="flex flex-col bg-white p-8">
                            <dt class="text-sm font-semibold leading-6 text-gray-600 font-hindi">पंजीकृत रक्तदाता</dt>
                            <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900">{{ stats.total_donors ?? 0 }}</dd>
                        </div>
                        <div class="flex flex-col bg-white p-8">
                            <dt class="text-sm font-semibold leading-6 text-gray-600 font-hindi">कुल अनुरोध प्राप्त</dt>
                            <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900">{{ stats.total_requests ?? 0 }}</dd>
                        </div>
                        <div class="flex flex-col bg-white p-8">
                            <dt class="text-sm font-semibold leading-6 text-gray-600 font-hindi">सक्रिय अनुरोध</dt>
                            <dd class="order-first text-3xl font-semibold tracking-tight text-orange-600">{{ stats.active ?? 0 }}</dd>
                        </div>
                        <div class="flex flex-col bg-white p-8">
                            <dt class="text-sm font-semibold leading-6 text-gray-600 font-hindi">सफल रक्तदान</dt>
                            <dd class="order-first text-3xl font-semibold tracking-tight text-green-600">{{ stats.fulfilled ?? 0 }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-24 sm:py-32">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-base font-semibold leading-7 text-orange-600 font-hindi">सेवाएं</h2>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl font-hindi">आपकी सुविधा के लिए</p>
                </div>
                <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-none">
                    <dl class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-16 lg:max-w-none lg:grid-cols-4">
                        <div v-for="feature in features" :key="feature.name" class="flex flex-col">
                            <dt class="text-base font-semibold leading-7 text-gray-900 font-hindi">
                                <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-lg" :class="feature.color">
                                    <component :is="feature.icon" class="h-6 w-6" aria-hidden="true" />
                                </div>
                                {{ feature.name }}
                            </dt>
                            <dd class="mt-1 flex flex-auto flex-col text-base leading-7 text-gray-600 font-hindi">
                                <p class="flex-auto">{{ feature.description }}</p>
                                <p class="mt-6">
                                    <Link :href="feature.href" class="text-sm font-semibold leading-6 text-orange-600 flex items-center gap-1 group">
                                        आगे बढ़ें <ArrowRightIcon class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                                    </Link>
                                </p>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
