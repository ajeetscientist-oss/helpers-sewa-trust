<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { CalendarIcon, MapPinIcon, ClockIcon, ArrowLeftIcon, UsersIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    event: Object,
});

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('hi-IN', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const formatTime = (timeString) => {
    if (!timeString) return '';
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
    <Head :title="event.title" />

    <PublicLayout>
        <div class="bg-gray-50 py-12">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                
                <Link :href="route('events.index')" class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-gray-900 mb-8 transition-colors">
                    <ArrowLeftIcon class="h-4 w-4" />
                    सभी कार्यक्रम (Back to Events)
                </Link>

                <div class="flex flex-col lg:flex-row gap-12">
                    
                    <!-- Main Content -->
                    <div class="flex-1 lg:w-2/3">
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                            <div class="relative w-full aspect-[16/9] bg-gray-100">
                                <img :src="event.featured_image || 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'" :alt="event.title" class="object-cover w-full h-full">
                                
                                <div class="absolute top-6 right-6">
                                    <span v-if="event.status === 'upcoming'" class="inline-flex items-center rounded-full bg-green-500 px-4 py-1.5 text-sm font-bold text-white shadow-lg hindi-text">
                                        आगामी (Upcoming)
                                    </span>
                                    <span v-else-if="event.status === 'completed'" class="inline-flex items-center rounded-full bg-gray-600 px-4 py-1.5 text-sm font-bold text-white shadow-lg hindi-text">
                                        संपन्न (Completed)
                                    </span>
                                    <span v-else class="inline-flex items-center rounded-full bg-red-500 px-4 py-1.5 text-sm font-bold text-white shadow-lg hindi-text">
                                        रद्द (Cancelled)
                                    </span>
                                </div>
                            </div>
                            
                            <div class="p-8 sm:p-12">
                                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 mb-8 hindi-text leading-tight">
                                    {{ event.title }}
                                </h1>
                                
                                <div class="prose prose-lg prose-primary max-w-none hindi-text whitespace-pre-line" v-html="event.description"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:w-1/3">
                        <div class="sticky top-28 space-y-6">
                            
                            <!-- Details Card -->
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="bg-primary-50 px-6 py-4 border-b border-primary-100">
                                    <h3 class="text-lg font-bold text-primary-900 hindi-text">कार्यक्रम विवरण (Event Details)</h3>
                                </div>
                                <div class="p-6 space-y-6">
                                    <div class="flex items-start">
                                        <CalendarIcon class="h-6 w-6 text-primary-600 mr-4 shrink-0" />
                                        <div>
                                            <p class="text-sm font-medium text-gray-500 hindi-text">दिनांक (Date)</p>
                                            <p class="mt-1 text-base font-semibold text-gray-900 hindi-text">{{ formatDate(event.date) }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <ClockIcon class="h-6 w-6 text-primary-600 mr-4 shrink-0" />
                                        <div>
                                            <p class="text-sm font-medium text-gray-500 hindi-text">समय (Time)</p>
                                            <p class="mt-1 text-base font-semibold text-gray-900 hindi-text">
                                                {{ formatTime(event.start_time) }} <span v-if="event.end_time">- {{ formatTime(event.end_time) }}</span>
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <MapPinIcon class="h-6 w-6 text-primary-600 mr-4 shrink-0" />
                                        <div>
                                            <p class="text-sm font-medium text-gray-500 hindi-text">स्थान (Venue)</p>
                                            <p class="mt-1 text-base font-semibold text-gray-900 hindi-text">{{ event.venue }}</p>
                                            <p class="text-sm text-gray-600 hindi-text mt-1">{{ event.address }}</p>
                                            <p class="text-sm text-gray-600 hindi-text">{{ event.city }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start" v-if="event.max_participants">
                                        <UsersIcon class="h-6 w-6 text-primary-600 mr-4 shrink-0" />
                                        <div class="w-full">
                                            <p class="text-sm font-medium text-gray-500 hindi-text">उपस्थिति (Attendance)</p>
                                            <p class="mt-1 text-base font-semibold text-gray-900 hindi-text">
                                                {{ event.registered_count }} / {{ event.max_participants }} पंजीकृत
                                            </p>
                                            <div class="mt-2 w-full bg-gray-200 rounded-full h-1.5">
                                                <div class="bg-primary-600 h-1.5 rounded-full" :style="`width: ${(event.registered_count / event.max_participants) * 100}%`"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Registration CTA -->
                            <div v-if="event.status === 'upcoming'" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                                <h3 class="text-lg font-bold text-gray-900 mb-2 hindi-text">क्या आप इसमें भाग लेना चाहते हैं?</h3>
                                <p class="text-sm text-gray-500 mb-6 hindi-text">
                                    <span v-if="event.max_participants && event.registered_count >= event.max_participants" class="text-red-600 font-medium">क्षमा करें, रजिस्ट्रेशन पूर्ण हो चुके हैं। (Registration full)</span>
                                    <span v-else>कृपया अपनी उपस्थिति दर्ज करें ताकि हम बेहतर व्यवस्था कर सकें।</span>
                                </p>
                                
                                <button v-if="!event.max_participants || event.registered_count < event.max_participants" class="w-full rounded-xl bg-primary-600 px-4 py-3 text-sm font-bold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 transition-colors hindi-text">
                                    रजिस्टर करें (Register Now)
                                </button>
                                <button v-else disabled class="w-full rounded-xl bg-gray-300 px-4 py-3 text-sm font-bold text-gray-500 cursor-not-allowed hindi-text">
                                    सीटें फुल हैं (House Full)
                                </button>
                            </div>
                            
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </PublicLayout>
</template>
