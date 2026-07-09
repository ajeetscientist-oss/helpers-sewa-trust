<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    stats: Object,
    activeDrives: Array,
    completedDrives: Array,
    speciesStats: Array,
    plantedTrees: Array,
});

// Helper for status classes
const getStatusClass = (status) => {
    switch (status) {
        case 'active': return 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20';
        case 'planned': return 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/20';
        case 'completed': return 'bg-gray-50 text-gray-700 ring-1 ring-inset ring-gray-600/10';
        default: return 'bg-gray-50 text-gray-700 ring-1 ring-inset ring-gray-600/10';
    }
};

const getStatusLabel = (status) => {
    switch (status) {
        case 'active': return 'सक्रिय (Active)';
        case 'planned': return 'योजनाबद्ध (Planned)';
        case 'completed': return 'पूर्ण (Completed)';
        default: return status;
    }
};

const getTreeStatusClass = (status) => {
    switch (status) {
        case 'sapling': return 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-700/10';
        case 'healthy': return 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-700/10';
        case 'needs_care': return 'bg-amber-50 text-amber-800 ring-1 ring-inset ring-amber-600/20';
        case 'dead': return 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-700/10';
        default: return 'bg-gray-50 text-gray-700 ring-1 ring-inset ring-gray-700/10';
    }
};

const getTreeStatusLabel = (status) => {
    switch (status) {
        case 'sapling': return 'पौधा (Sapling)';
        case 'healthy': return 'स्वस्थ (Healthy)';
        case 'needs_care': return 'देखभाल आवश्यक (Needs Care)';
        case 'dead': return 'सूख गया (Dead)';
        default: return status;
    }
};
</script>

<template>
    <Head title="पर्यावरण एवं वृक्षारोपण ड्राइव" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="relative isolate overflow-hidden bg-gradient-to-b from-green-100/20 to-white py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center rounded-md bg-green-50 px-3 py-1 text-sm font-medium text-green-700 ring-1 ring-inset ring-green-600/20 mb-4">
                        पर्यावरण संरक्षण (Seva Pillar)
                    </span>
                    <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-5xl hindi-text">
                        पर्यावरण एवं वृक्षारोपण
                    </h1>
                    <p class="mt-4 text-lg leading-8 text-gray-600 hindi-text">
                        हमारी भावी पीढ़ियों के लिए एक हरित, स्वस्थ और स्वच्छ वातावरण बनाने का हमारा संकल्प। आप भी एक पेड़ गोद लें या हमारे अभियानों में भागीदार बनें।
                    </p>
                </div>
            </div>
        </div>

        <!-- Impact / Stats Counter -->
        <div class="bg-white py-12 border-y border-gray-100">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <dl class="grid grid-cols-1 gap-x-8 gap-y-16 text-center lg:grid-cols-4 sm:grid-cols-2">
                    <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                        <dt class="text-base leading-7 text-gray-600 hindi-text">कुल वृक्षारोपण अभियान</dt>
                        <dd class="order-first text-3xl font-extrabold tracking-tight text-green-600 sm:text-5xl">
                            {{ stats.total_drives }}
                        </dd>
                    </div>
                    <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                        <dt class="text-base leading-7 text-gray-600 hindi-text">लगाए गए कुल पेड़</dt>
                        <dd class="order-first text-3xl font-extrabold tracking-tight text-green-600 sm:text-5xl">
                            {{ stats.total_planted }}
                        </dd>
                    </div>
                    <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                        <dt class="text-base leading-7 text-gray-600 hindi-text">गोद लिए गए/स्पॉन्सर्ड पेड़</dt>
                        <dd class="order-first text-3xl font-extrabold tracking-tight text-green-600 sm:text-5xl">
                            {{ stats.sponsored_trees }}
                        </dd>
                    </div>
                    <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                        <dt class="text-base leading-7 text-gray-600 hindi-text">लक्ष्य वृक्षारोपण</dt>
                        <dd class="order-first text-3xl font-extrabold tracking-tight text-green-600 sm:text-5xl">
                            {{ stats.target_trees }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Active and Planned Drives -->
        <div class="bg-gray-50 py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center mb-16">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl hindi-text">
                        आगामी एवं सक्रिय वृक्षारोपण अभियान
                    </h2>
                    <p class="mt-4 text-base leading-7 text-gray-600 hindi-text">
                        हमारे साथ जुड़ें और इन अभियानों का हिस्सा बनें। आप भी अपने नाम से पेड़ लगा सकते हैं।
                    </p>
                </div>

                <div v-if="activeDrives.length === 0" class="text-center py-12 bg-white rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-gray-500 hindi-text">वर्तमान में कोई सक्रिय अभियान नहीं है। जल्द ही नए अभियान जोड़े जाएंगे।</p>
                </div>

                <div v-else class="mx-auto grid max-w-none grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                    <div v-for="drive in activeDrives" :key="drive.id" class="flex flex-col bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div class="relative aspect-[16/9]">
                            <img :src="drive.banner_image || 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=800&auto=format&fit=crop&q=80'" :alt="drive.title" class="object-cover w-full h-full" />
                            <div class="absolute top-4 right-4">
                                <span :class="['inline-flex items-center rounded-md px-2.5 py-0.5 text-xs font-semibold backdrop-blur-sm', getStatusClass(drive.status)]">
                                    {{ getStatusLabel(drive.status) }}
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-col flex-1 p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-2 hindi-text line-clamp-1">
                                {{ drive.title }}
                            </h3>
                            <p class="text-sm text-gray-600 mb-6 line-clamp-3 hindi-text">
                                {{ drive.description }}
                            </p>

                            <div class="mt-auto border-t border-gray-100 pt-4">
                                <div class="flex justify-between text-xs text-gray-500 mb-2 hindi-text">
                                    <span>स्थान: <strong>{{ drive.location }}</strong></span>
                                    <span>दिनांक: <strong>{{ new Date(drive.date).toLocaleDateString('hi-IN') }}</strong></span>
                                </div>
                                <div class="flex justify-between text-xs text-gray-500 mb-1 hindi-text">
                                    <span>प्रगति (Planted / Target):</span>
                                    <span class="font-bold text-green-700">{{ drive.planted_count }} / {{ drive.target_trees }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-600 h-2 rounded-full" :style="`width: ${Math.min(100, (drive.planted_count / drive.target_trees) * 100)}%`"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Species Distribution and Recent Trees -->
        <div class="bg-white py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-3">
                    
                    <!-- Species Stats -->
                    <div class="lg:col-span-1 bg-gray-50 rounded-3xl p-8 border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 hindi-text">पौधों की प्रजातियां</h3>
                        <p class="text-sm text-gray-500 mb-6 hindi-text">जैव विविधता बनाए रखने के लिए विभिन्न स्थानीय प्रजातियों के पौधे लगाए जा रहे हैं।</p>
                        
                        <div v-if="speciesStats.length === 0" class="text-center py-6 text-gray-400">
                            <p class="hindi-text">प्रजातियों के आंकड़े उपलब्ध नहीं हैं।</p>
                        </div>
                        <ul v-else class="space-y-4">
                            <li v-for="spec in speciesStats" :key="spec.species" class="flex flex-col">
                                <div class="flex justify-between text-sm text-gray-800 mb-1 font-medium">
                                    <span class="hindi-text">{{ spec.species }}</span>
                                    <span>{{ spec.total }} पौधे</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-green-500 h-1.5 rounded-full" :style="`width: ${Math.min(100, (spec.total / stats.total_planted) * 100)}%`"></div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Recent Planted Trees Log -->
                    <div class="lg:col-span-2">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 hindi-text">हाल ही में लगाए गए पौधों का विवरण (Live Registry)</h3>
                        <div class="overflow-hidden border border-gray-200 rounded-2xl">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-900 hindi-text">प्रजाति (Species)</th>
                                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-900 hindi-text">स्पॉन्सर (Sponsor)</th>
                                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-900 hindi-text">दिनांक</th>
                                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-900 hindi-text">लोकेशन (Lat, Lng)</th>
                                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-900 hindi-text">स्थिति (Status)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        <tr v-if="plantedTrees.length === 0">
                                            <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500 hindi-text">लगाए गए पेड़ों की सूची खाली है।</td>
                                        </tr>
                                        <tr v-for="tree in plantedTrees" :key="tree.id">
                                            <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-900 hindi-text">{{ tree.species }}</td>
                                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 hindi-text">
                                                {{ tree.sponsor ? tree.sponsor.name : 'गुप्त दानदाता (Anonymous)' }}
                                            </td>
                                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                                {{ new Date(tree.planted_date).toLocaleDateString('hi-IN') }}
                                            </td>
                                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 font-mono">
                                                {{ tree.latitude }}, {{ tree.longitude }}
                                            </td>
                                            <td class="whitespace-nowrap px-6 py-4 text-sm">
                                                <span :class="['inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium', getTreeStatusClass(tree.status)]">
                                                    {{ getTreeStatusLabel(tree.status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Adopting Section / Sponsor CTA -->
        <div class="bg-green-900 py-16 sm:py-24 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-green-700 via-green-900 to-green-950 opacity-90"></div>
            <div class="relative mx-auto max-w-5xl px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl hindi-text">एक पेड़ गोद लें (Sponsor a Tree)</h2>
                <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-green-100 hindi-text">
                    आप हमारे किसी भी सक्रिय वृक्षारोपण अभियान में एक पेड़ स्पॉन्सर कर सकते हैं। आपके पेड़ की प्रगति, स्थिति और जियो-लोकेशन आपको लगातार प्रदान की जाएगी।
                </p>
                <div class="mt-10 flex items-center justify-center gap-x-6">
                    <Link :href="route('donate.index')" class="rounded-xl bg-orange-600 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition-colors hindi-text">
                        पेड़ स्पॉन्सर करें (Sponsor Now)
                    </Link>
                    <Link :href="route('contact.show')" class="text-sm font-semibold leading-6 text-white hover:text-green-200 hindi-text">
                        संपर्क करें &rarr;
                    </Link>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
