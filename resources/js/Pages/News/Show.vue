<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { CalendarIcon, UserIcon, ArrowLeftIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    newsItem: Object,
    relatedNews: Array,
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
    <Head :title="newsItem.title" />

    <PublicLayout>
        <div class="bg-gray-50 py-12">
            <div class="mx-auto max-w-3xl px-6 lg:px-8">
                
                <Link :href="route('news.index')" class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-gray-900 mb-8 transition-colors">
                    <ArrowLeftIcon class="h-4 w-4" />
                    सभी समाचार देखें (Back to News)
                </Link>

                <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="relative w-full aspect-[2/1] sm:aspect-[21/9] bg-gray-100">
                        <img :src="newsItem.featured_image || 'https://images.unsplash.com/photo-1495020689067-958852a7765e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'" :alt="newsItem.title" class="object-cover w-full h-full">
                    </div>
                    
                    <div class="p-8 sm:p-12">
                        <div class="flex items-center gap-x-4 text-sm mb-6 text-gray-500">
                            <span class="inline-flex items-center rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700 uppercase tracking-wider">
                                {{ newsItem.category }}
                            </span>
                            <time :datetime="newsItem.published_at" class="flex items-center gap-1">
                                <CalendarIcon class="h-4 w-4" />
                                {{ formatDate(newsItem.published_at) }}
                            </time>
                            <span class="flex items-center gap-1">
                                <UserIcon class="h-4 w-4" />
                                {{ newsItem.author?.name || 'Admin' }}
                            </span>
                        </div>
                        
                        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 mb-8 hindi-text leading-tight">
                            {{ newsItem.title }}
                        </h1>
                        
                        <div class="prose prose-lg prose-primary max-w-none hindi-text" v-html="newsItem.content"></div>
                    </div>
                </article>

                <!-- Related News -->
                <div v-if="relatedNews && relatedNews.length > 0" class="mt-16 border-t border-gray-200 pt-16">
                    <h2 class="text-2xl font-bold text-gray-900 mb-8 hindi-text">संबंधित समाचार (Related News)</h2>
                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
                        <article v-for="related in relatedNews" :key="related.id" class="flex flex-col items-start justify-between bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow group">
                            <div class="flex items-center gap-x-4 text-xs mb-3 text-gray-500">
                                <time :datetime="related.published_at">{{ formatDate(related.published_at) }}</time>
                            </div>
                            <h3 class="text-lg font-semibold leading-6 text-gray-900 group-hover:text-primary-600 hindi-text mb-2">
                                <Link :href="route('news.show', related.slug)">
                                    <span class="absolute inset-0"></span>
                                    {{ related.title }}
                                </Link>
                            </h3>
                            <p class="text-sm leading-6 text-gray-600 line-clamp-2 hindi-text">
                                {{ related.excerpt || related.content.replace(/(<([^>]+)>)/gi, "").substring(0, 100) + '...' }}
                            </p>
                        </article>
                    </div>
                </div>

            </div>
        </div>
    </PublicLayout>
</template>
