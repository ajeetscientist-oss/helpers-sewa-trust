<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { CalendarIcon, UserIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    news: Object,
    filters: Object,
});

const currentCategory = ref(props.filters.category || '');

const categories = [
    { value: '', label: 'सभी (All)' },
    { value: 'news', label: 'समाचार (News)' },
    { value: 'press', label: 'प्रेस विज्ञप्ति (Press Release)' },
    { value: 'blog', label: 'ब्लॉग (Blog)' },
];

watch(currentCategory, (newVal) => {
    router.get(route('news.index'), { category: newVal }, {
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
</script>

<template>
    <Head title="समाचार और अपडेट्स (News & Updates)" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="bg-primary-900 py-16 sm:py-24 relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute inset-0 bg-gradient-to-r from-primary-900 to-transparent mix-blend-multiply"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl hindi-text drop-shadow-md">समाचार और अपडेट्स</h2>
                <p class="mt-4 text-lg leading-8 text-primary-100 hindi-text max-w-2xl mx-auto">
                    हेल्पर सेवा ट्रस्ट की नवीनतम गतिविधियों, समाचारों और महत्वपूर्ण घोषणाओं से जुड़े रहें।
                </p>
            </div>
        </div>

        <div class="bg-gray-50 py-12 sm:py-16">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                
                <!-- Category Filter -->
                <div class="flex justify-center mb-12">
                    <nav class="flex space-x-2 bg-white p-1.5 rounded-xl shadow-sm border border-gray-200" aria-label="Tabs">
                        <button v-for="category in categories" :key="category.value" 
                            @click="currentCategory = category.value"
                            :class="[
                                currentCategory === category.value ? 'bg-primary-50 text-primary-700 font-semibold shadow-sm ring-1 ring-primary-200' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50',
                                'px-4 py-2 text-sm rounded-lg transition-all hindi-text'
                            ]">
                            {{ category.label }}
                        </button>
                    </nav>
                </div>

                <!-- News Grid -->
                <div v-if="news.data.length === 0" class="text-center py-16">
                    <p class="text-gray-500 hindi-text text-lg">अभी कोई समाचार उपलब्ध नहीं है।</p>
                </div>

                <div v-else class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    <article v-for="item in news.data" :key="item.id" class="flex flex-col items-start justify-between bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 group">
                        <div class="relative w-full aspect-[16/9] overflow-hidden bg-gray-100">
                            <img :src="item.featured_image || 'https://images.unsplash.com/photo-1495020689067-958852a7765e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" :alt="item.title" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-primary-700 backdrop-blur-sm shadow-sm uppercase tracking-wider">
                                    {{ item.category }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex flex-col flex-1 p-6 w-full">
                            <div class="flex items-center gap-x-4 text-xs mb-4 text-gray-500">
                                <time :datetime="item.published_at" class="flex items-center gap-1">
                                    <CalendarIcon class="h-4 w-4" />
                                    {{ formatDate(item.published_at) }}
                                </time>
                                <span class="flex items-center gap-1">
                                    <UserIcon class="h-4 w-4" />
                                    {{ item.author?.name || 'Admin' }}
                                </span>
                            </div>
                            
                            <h3 class="text-xl font-bold leading-7 text-gray-900 group-hover:text-primary-600 transition-colors hindi-text mb-3 line-clamp-2">
                                <Link :href="route('news.show', item.slug)">
                                    <span class="absolute inset-0"></span>
                                    {{ item.title }}
                                </Link>
                            </h3>
                            
                            <p class="text-sm leading-6 text-gray-600 line-clamp-3 hindi-text mb-6">
                                {{ item.excerpt || item.content.replace(/(<([^>]+)>)/gi, "").substring(0, 150) + '...' }}
                            </p>
                            
                            <div class="mt-auto pt-4 border-t border-gray-100 w-full">
                                <span class="text-sm font-semibold text-primary-600 group-hover:text-primary-700 flex items-center gap-1 hindi-text">
                                    और पढ़ें (Read More) <span aria-hidden="true">&rarr;</span>
                                </span>
                            </div>
                        </div>
                    </article>
                </div>
                
                <!-- Pagination -->
                <div class="mt-12 flex justify-center" v-if="news.links && news.links.length > 3">
                    <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                        <template v-for="(link, index) in news.links" :key="index">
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
