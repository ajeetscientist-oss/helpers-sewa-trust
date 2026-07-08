<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { PhotoIcon, PlayCircleIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    albums: Object,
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
    <Head title="गैलरी (Gallery)" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="bg-primary-900 py-16 sm:py-24 relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute inset-0 bg-gradient-to-r from-primary-900 to-transparent mix-blend-multiply"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl hindi-text drop-shadow-md">गैलरी (Gallery)</h2>
                <p class="mt-4 text-lg leading-8 text-primary-100 hindi-text max-w-2xl mx-auto">
                    हेल्पर सेवा ट्रस्ट के कार्यों, आयोजनों और समाज पर हमारे प्रभाव की झलकियाँ।
                </p>
            </div>
        </div>

        <div class="bg-gray-50 py-12 sm:py-16">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                
                <div v-if="albums.data.length === 0" class="text-center py-16 bg-white rounded-2xl border border-dashed border-gray-300">
                    <PhotoIcon class="mx-auto h-12 w-12 text-gray-300 mb-4" />
                    <p class="text-gray-500 hindi-text text-lg">अभी गैलरी में कोई एल्बम नहीं है।</p>
                </div>

                <div v-else class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <Link v-for="album in albums.data" :key="album.id" :href="route('gallery.show', album.slug)" class="group relative flex flex-col bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        
                        <!-- Thumbnail (Uses first media item if available) -->
                        <div class="relative w-full aspect-[4/3] bg-gray-200 overflow-hidden">
                            <img v-if="album.media && album.media.length > 0" 
                                 :src="album.media[0].file_path" 
                                 :alt="album.title" 
                                 class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500">
                            <div v-else class="w-full h-full flex items-center justify-center bg-gray-100">
                                <PhotoIcon class="h-16 w-16 text-gray-300" />
                            </div>
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 to-transparent"></div>
                            
                            <!-- Type Badge -->
                            <div class="absolute top-4 right-4">
                                <span v-if="album.album_type === 'video'" class="inline-flex items-center gap-1.5 rounded-full bg-white/20 backdrop-blur-md px-3 py-1 text-xs font-semibold text-white shadow-sm ring-1 ring-white/30 hindi-text">
                                    <PlayCircleIcon class="h-4 w-4" />
                                    वीडियो
                                </span>
                                <span v-else class="inline-flex items-center gap-1.5 rounded-full bg-white/20 backdrop-blur-md px-3 py-1 text-xs font-semibold text-white shadow-sm ring-1 ring-white/30 hindi-text">
                                    <PhotoIcon class="h-4 w-4" />
                                    तस्वीरें
                                </span>
                            </div>
                            
                            <!-- Bottom Info overlaying image -->
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <p class="text-xs font-medium text-gray-300 mb-1 hindi-text">{{ formatDate(album.created_at) }}</p>
                                <h3 class="text-xl font-bold leading-6 group-hover:text-primary-300 transition-colors hindi-text line-clamp-1">
                                    {{ album.title }}
                                </h3>
                                <div class="mt-2 text-xs font-medium text-gray-300 hindi-text flex items-center justify-between">
                                    <span>
                                        {{ album.media?.length || 0 }} आइटम
                                    </span>
                                </div>
                            </div>
                        </div>
                    </Link>
                </div>
                
                <!-- Pagination -->
                <div class="mt-12 flex justify-center" v-if="albums.links && albums.links.length > 3">
                    <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                        <template v-for="(link, index) in albums.links" :key="index">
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
