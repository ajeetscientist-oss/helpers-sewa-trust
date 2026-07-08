<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { CalendarIcon, MapPinIcon, ClockIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    events: Object,
    filters: Object,
});

const currentType = ref(props.filters.type || '');

const types = [
    { value: '', label: 'सभी (All)' },
    { value: 'camp', label: 'रक्तदान शिविर (Blood Camp)' },
    { value: 'workshop', label: 'कार्यशाला (Workshop)' },
    { value: 'seminar', label: 'संगोष्ठी (Seminar)' },
    { value: 'meeting', label: 'बैठक (Meeting)' },
];

watch(currentType, (newVal) => {
    router.get(route('events.index'), { type: newVal }, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
});

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('hi-IN', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const formatTime = (timeString) => {
    if (!timeString) return '';
    // timeString is like "10:00:00"
    const [hour, minute] = timeString.split(':');
    const date = new Date();
    date.setHours(parseInt(hour, 10));
    date.setMinutes(parseInt(minute, 10));
    return date.toLocaleTimeString('hi-IN', {
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
};
</script>

<template>
    <Head title="कार्यक्रम और आयोजनों (Events)" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="bg-primary-900 py-16 sm:py-24 relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute inset-0 bg-gradient-to-r from-primary-900 to-transparent mix-blend-multiply"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl hindi-text drop-shadow-md">कार्यक्रम और आयोजनों</h2>
                <p class="mt-4 text-lg leading-8 text-primary-100 hindi-text max-w-2xl mx-auto">
                    हमारे आगामी और पिछले कार्यक्रमों के बारे में जानें। समाज सेवा के इन प्रयासों में हमारे साथ जुड़ें।
                </p>
            </div>
        </div>

        <div class="bg-gray-50 py-12 sm:py-16">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                
                <!-- Type Filter -->
                <div class="flex flex-wrap justify-center gap-2 mb-12">
                    <button v-for="type in types" :key="type.value" 
                        @click="currentType = type.value"
                        :class="[
                            currentType === type.value ? 'bg-primary-600 text-white shadow-md' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-200',
                            'px-5 py-2.5 text-sm font-medium rounded-full transition-all hindi-text'
                        ]">
                        {{ type.label }}
                    </button>
                </div>

                <!-- Events Grid -->
                <div v-if="events.data.length === 0" class="text-center py-16 bg-white rounded-2xl border border-dashed border-gray-300">
                    <p class="text-gray-500 hindi-text text-lg">इस श्रेणी में अभी कोई कार्यक्रम नहीं है।</p>
                </div>

                <div v-else class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                    <article v-for="event in events.data" :key="event.id" class="flex flex-col bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group transform hover:-translate-y-1">
                        
                        <div class="relative w-full h-48 bg-gray-200 overflow-hidden">
                            <img :src="event.featured_image || 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" :alt="event.title" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500">
                            
                            <!-- Date Badge -->
                            <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm rounded-lg shadow-md px-3 py-2 text-center border border-white/20">
                                <span class="block text-primary-600 font-bold text-xl leading-none">
                                    {{ new Date(event.date).getDate() }}
                                </span>
                                <span class="block text-gray-500 text-xs font-semibold uppercase tracking-widest mt-1">
                                    {{ new Date(event.date).toLocaleString('default', { month: 'short' }) }}
                                </span>
                            </div>

                            <div class="absolute top-4 right-4">
                                <span v-if="event.status === 'upcoming'" class="inline-flex items-center rounded-full bg-green-500/90 px-3 py-1 text-xs font-bold text-white shadow-sm backdrop-blur-sm hindi-text">
                                    आगामी (Upcoming)
                                </span>
                                <span v-else-if="event.status === 'completed'" class="inline-flex items-center rounded-full bg-gray-500/90 px-3 py-1 text-xs font-bold text-white shadow-sm backdrop-blur-sm hindi-text">
                                    संपन्न (Completed)
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex flex-col flex-1 p-6">
                            <div class="flex items-center gap-2 text-xs font-semibold text-primary-600 mb-3 uppercase tracking-wider">
                                {{ types.find(t => t.value === event.type)?.label.split('(')[0].trim() || event.type }}
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-900 mb-3 hindi-text line-clamp-2">
                                <Link :href="route('events.show', event.slug)">
                                    <span class="absolute inset-0"></span>
                                    {{ event.title }}
                                </Link>
                            </h3>
                            
                            <div class="space-y-2 mb-6 mt-auto pt-4">
                                <div class="flex items-start text-sm text-gray-600">
                                    <ClockIcon class="h-5 w-5 text-gray-400 mr-2 shrink-0" />
                                    <span class="hindi-text">{{ formatTime(event.start_time) }} <span v-if="event.end_time">- {{ formatTime(event.end_time) }}</span></span>
                                </div>
                                <div class="flex items-start text-sm text-gray-600">
                                    <MapPinIcon class="h-5 w-5 text-gray-400 mr-2 shrink-0" />
                                    <span class="hindi-text line-clamp-1">{{ event.venue }}, {{ event.city }}</span>
                                </div>
                            </div>
                            
                            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                                <div class="text-sm text-gray-500 hindi-text" v-if="event.max_participants">
                                    <span class="font-bold text-gray-900">{{ event.registered_count }}</span> / {{ event.max_participants }} पंजीकृत
                                </div>
                                <div v-else class="text-sm text-gray-500 hindi-text">
                                    <span class="font-bold text-gray-900">{{ event.registered_count }}</span> पंजीकृत
                                </div>

                                <span class="text-primary-600 font-medium group-hover:text-primary-700">
                                    &rarr;
                                </span>
                            </div>
                        </div>
                    </article>
                </div>
                
                <!-- Pagination -->
                <div class="mt-12 flex justify-center" v-if="events.links && events.links.length > 3">
                    <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                        <template v-for="(link, index) in events.links" :key="index">
                            <Link 
                                v-if="link.url"
                                :href="link.url"
                                v-html="link.label"
                                :class="[
                                    link.active ? 'z-10 bg-primary-600 text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600' : 'text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:outline-offset-0 bg-white',
                                    'relative inline-flex items-center px-4 py-2 text-sm font-semibold'
                                ]"
                                preserve-scroll
                            />
                            <span v-else v-html="link.label" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-400 ring-1 ring-inset ring-gray-300 bg-gray-50"></span>
                        </template>
                    </nav>
                </div>

            </div>
        </div>
    </PublicLayout>
</template>
