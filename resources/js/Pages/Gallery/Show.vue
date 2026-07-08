<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { ArrowLeftIcon, XMarkIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    album: Object,
});

// Simple Lightbox state
const lightboxOpen = ref(false);
const currentMediaIndex = ref(0);

const openLightbox = (index) => {
    currentMediaIndex.value = index;
    lightboxOpen.value = true;
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
};

const closeLightbox = () => {
    lightboxOpen.value = false;
    document.body.style.overflow = '';
};

const nextMedia = () => {
    if (currentMediaIndex.value < props.album.media.length - 1) {
        currentMediaIndex.value++;
    }
};

const prevMedia = () => {
    if (currentMediaIndex.value > 0) {
        currentMediaIndex.value--;
    }
};
</script>

<template>
    <Head :title="album.title + ' - गैलरी'" />

    <PublicLayout>
        <div class="bg-white py-12">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                
                <Link :href="route('gallery.index')" class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-gray-900 mb-8 transition-colors">
                    <ArrowLeftIcon class="h-4 w-4" />
                    सभी एल्बम (Back to Gallery)
                </Link>

                <div class="max-w-3xl mb-12">
                    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 mb-4 hindi-text leading-tight">
                        {{ album.title }}
                    </h1>
                    <p v-if="album.description" class="text-lg text-gray-600 hindi-text whitespace-pre-line">
                        {{ album.description }}
                    </p>
                </div>

                <div v-if="!album.media || album.media.length === 0" class="text-center py-16 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
                    <p class="text-gray-500 hindi-text text-lg">इस एल्बम में अभी कोई मीडिया नहीं है।</p>
                </div>

                <!-- Masonry-ish Grid -->
                <div v-else class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <div v-for="(item, index) in album.media" :key="item.id" 
                         @click="openLightbox(index)"
                         class="group relative aspect-square bg-gray-100 rounded-xl overflow-hidden cursor-pointer shadow-sm hover:shadow-md transition-shadow">
                        
                        <template v-if="item.file_type.startsWith('image')">
                            <img :src="item.file_path" :alt="item.caption || album.title" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500">
                        </template>
                        
                        <!-- Simple placeholder for videos in grid -->
                        <template v-else-if="item.file_type.startsWith('video')">
                            <video class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500" muted>
                                <source :src="item.file_path" type="video/mp4">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/10 transition-colors">
                                <div class="bg-white/80 rounded-full p-3 backdrop-blur-sm">
                                    <svg class="h-8 w-8 text-primary-600" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            </div>
                        </template>

                        <!-- Caption Overlay on Hover -->
                        <div v-if="item.caption" class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-gray-900/80 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out">
                            <p class="text-white text-sm hindi-text line-clamp-2">{{ item.caption }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div v-if="lightboxOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 backdrop-blur-sm">
            <button @click="closeLightbox" class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors z-50 bg-black/20 p-2 rounded-full">
                <XMarkIcon class="h-8 w-8" />
            </button>
            
            <button @click="prevMedia" :disabled="currentMediaIndex === 0" class="absolute left-6 text-white/50 hover:text-white disabled:opacity-0 transition-all z-50 p-4">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>

            <div class="relative w-full max-w-5xl h-full flex flex-col justify-center p-4">
                <div class="flex-1 flex items-center justify-center min-h-0">
                    <template v-if="album.media[currentMediaIndex].file_type.startsWith('image')">
                        <img :src="album.media[currentMediaIndex].file_path" class="max-w-full max-h-[85vh] object-contain shadow-2xl rounded-sm">
                    </template>
                    <template v-else-if="album.media[currentMediaIndex].file_type.startsWith('video')">
                        <video controls autoplay class="max-w-full max-h-[85vh] object-contain shadow-2xl rounded-sm">
                            <source :src="album.media[currentMediaIndex].file_path" type="video/mp4">
                        </video>
                    </template>
                </div>
                
                <div class="text-center mt-4">
                    <p v-if="album.media[currentMediaIndex].caption" class="text-white text-lg hindi-text drop-shadow-md">
                        {{ album.media[currentMediaIndex].caption }}
                    </p>
                    <p class="text-white/50 text-sm mt-2 font-mono">
                        {{ currentMediaIndex + 1 }} / {{ album.media.length }}
                    </p>
                </div>
            </div>

            <button @click="nextMedia" :disabled="currentMediaIndex === album.media.length - 1" class="absolute right-6 text-white/50 hover:text-white disabled:opacity-0 transition-all z-50 p-4">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>

    </PublicLayout>
</template>
