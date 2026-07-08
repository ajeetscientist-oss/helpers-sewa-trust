<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { CalendarIcon, MapPinIcon, UsersIcon, CurrencyRupeeIcon } from '@heroicons/vue/24/outline';
import { CheckCircleIcon } from '@heroicons/vue/20/solid';

const props = defineProps({
    project: Object,
});

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('hi-IN', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};
</script>

<template>
    <Head :title="project.title" />

    <PublicLayout>
        <!-- Hero Image -->
        <div class="relative w-full h-[40vh] sm:h-[50vh] md:h-[60vh] overflow-hidden bg-gray-900">
            <img :src="project.featured_image || 'https://images.unsplash.com/photo-1593113563332-e147ce367df0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'" :alt="project.title" class="object-cover w-full h-full opacity-60">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
            
            <div class="absolute bottom-0 left-0 w-full">
                <div class="mx-auto max-w-7xl px-6 lg:px-8 pb-12 sm:pb-16">
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <span class="inline-flex items-center rounded-full bg-primary-500/20 px-3 py-1 text-sm font-medium text-primary-200 ring-1 ring-inset ring-primary-500/30 backdrop-blur-sm hindi-text">
                            {{ project.category_label }}
                        </span>
                        <span v-if="project.status === 'active'" class="inline-flex items-center rounded-full bg-green-500/20 px-3 py-1 text-sm font-medium text-green-200 ring-1 ring-inset ring-green-500/30 backdrop-blur-sm hindi-text">
                            <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                            सक्रिय (Active)
                        </span>
                        <span v-else-if="project.status === 'planned'" class="inline-flex items-center rounded-full bg-blue-500/20 px-3 py-1 text-sm font-medium text-blue-200 ring-1 ring-inset ring-blue-500/30 backdrop-blur-sm hindi-text">
                            योजनाबद्ध (Planned)
                        </span>
                        <span v-else class="inline-flex items-center rounded-full bg-gray-500/20 px-3 py-1 text-sm font-medium text-gray-200 ring-1 ring-inset ring-gray-500/30 backdrop-blur-sm hindi-text">
                            पूर्ण (Completed)
                        </span>
                    </div>
                    <h1 class="text-3xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl hindi-text drop-shadow-lg">{{ project.title }}</h1>
                </div>
            </div>
        </div>

        <div class="bg-white">
            <div class="mx-auto max-w-7xl px-6 py-12 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-12">
                    
                    <!-- Main Content -->
                    <div class="flex-1 lg:w-2/3">
                        <div class="prose prose-lg max-w-none text-gray-600 hindi-text prose-headings:text-gray-900 prose-a:text-primary-600 hover:prose-a:text-primary-500">
                            <h2 class="text-2xl font-bold mb-6">परियोजना के बारे में (About Project)</h2>
                            <p class="whitespace-pre-line text-lg leading-relaxed">{{ project.description }}</p>
                        </div>

                        <!-- Project Updates Timeline -->
                        <div class="mt-16 border-t border-gray-200 pt-16">
                            <h2 class="text-2xl font-bold text-gray-900 mb-8 hindi-text">प्रोजेक्ट अपडेट्स (Project Updates)</h2>
                            
                            <div v-if="!project.updates || project.updates.length === 0" class="text-center py-10 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
                                <p class="text-gray-500 hindi-text">अभी तक कोई अपडेट नहीं है। (No updates yet.)</p>
                            </div>
                            
                            <div v-else class="flow-root">
                                <ul role="list" class="-mb-8">
                                    <li v-for="(update, updateIdx) in project.updates" :key="update.id">
                                        <div class="relative pb-8">
                                            <span v-if="updateIdx !== project.updates.length - 1" class="absolute left-5 top-5 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                            <div class="relative flex items-start space-x-3">
                                                <div class="relative">
                                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-100 ring-8 ring-white">
                                                        <CheckCircleIcon class="h-6 w-6 text-primary-600" aria-hidden="true" />
                                                    </div>
                                                </div>
                                                <div class="min-w-0 flex-1 bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                                    <div>
                                                        <div class="text-sm">
                                                            <span class="font-medium text-gray-900 hindi-text">{{ update.posted_by?.name || 'Admin' }}</span>
                                                        </div>
                                                        <p class="mt-0.5 text-sm text-gray-500">
                                                            {{ formatDate(update.created_at) }}
                                                        </p>
                                                    </div>
                                                    <div class="mt-4 text-gray-700 hindi-text">
                                                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ update.title }}</h3>
                                                        <p class="whitespace-pre-line">{{ update.content }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:w-1/3">
                        <div class="sticky top-28 space-y-6">
                            
                            <!-- Stats Card -->
                            <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                                <h3 class="text-lg font-bold text-gray-900 mb-6 hindi-text border-b border-gray-200 pb-4">प्रोजेक्ट विवरण (Details)</h3>
                                
                                <dl class="space-y-6">
                                    <div class="flex gap-4">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                                            <UsersIcon class="h-6 w-6 text-primary-600" aria-hidden="true" />
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 hindi-text">लाभार्थी (Beneficiaries)</dt>
                                            <dd class="mt-1 text-xl font-bold text-gray-900">{{ project.beneficiaries_count }}+</dd>
                                        </div>
                                    </div>
                                    
                                    <div class="flex gap-4" v-if="project.location">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                                            <MapPinIcon class="h-6 w-6 text-primary-600" aria-hidden="true" />
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 hindi-text">स्थान (Location)</dt>
                                            <dd class="mt-1 text-base font-semibold text-gray-900">{{ project.location }}</dd>
                                        </div>
                                    </div>
                                    
                                    <div class="flex gap-4">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                                            <CalendarIcon class="h-6 w-6 text-primary-600" aria-hidden="true" />
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 hindi-text">प्रारंभ तिथि (Start Date)</dt>
                                            <dd class="mt-1 text-base font-semibold text-gray-900">{{ formatDate(project.start_date) }}</dd>
                                            <dd v-if="project.end_date" class="mt-1 text-sm text-gray-500">End: {{ formatDate(project.end_date) }}</dd>
                                        </div>
                                    </div>
                                    
                                    <div class="flex gap-4" v-if="project.budget > 0">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                                            <CurrencyRupeeIcon class="h-6 w-6 text-primary-600" aria-hidden="true" />
                                        </div>
                                        <div class="flex-1">
                                            <dt class="text-sm font-medium text-gray-500 hindi-text">बजट (Budget)</dt>
                                            <dd class="mt-1 text-xl font-bold text-gray-900">₹{{ project.budget }}</dd>
                                            
                                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-primary-600 h-2 rounded-full" :style="`width: ${project.progress_percent}%`"></div>
                                            </div>
                                            <div class="flex justify-between mt-1">
                                                <span class="text-xs text-gray-500 font-medium">₹{{ project.spent }} खर्च</span>
                                                <span class="text-xs text-primary-600 font-bold">{{ project.progress_percent }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                </dl>
                            </div>
                            
                            <!-- Call to Action -->
                            <div class="bg-primary-50 rounded-2xl p-8 border border-primary-100 text-center">
                                <h3 class="text-lg font-bold text-primary-900 mb-2 hindi-text">इस प्रयास में हमारा साथ दें</h3>
                                <p class="text-sm text-primary-700 mb-6 hindi-text">आप भी इस परियोजना का हिस्सा बन सकते हैं।</p>
                                
                                <div class="space-y-3">
                                    <Link :href="route('donate.index')" class="flex w-full items-center justify-center rounded-xl bg-primary-600 px-4 py-3 text-sm font-bold text-white shadow-sm hover:bg-primary-500 transition-colors hindi-text">
                                        आर्थिक सहयोग करें (Donate)
                                    </Link>
                                    <Link :href="route('volunteer.index')" class="flex w-full items-center justify-center rounded-xl bg-white px-4 py-3 text-sm font-bold text-primary-700 shadow-sm ring-1 ring-inset ring-primary-200 hover:bg-primary-50 transition-colors hindi-text">
                                        स्वयंसेवक बनें (Volunteer)
                                    </Link>
                                </div>
                            </div>
                            
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </PublicLayout>
</template>
