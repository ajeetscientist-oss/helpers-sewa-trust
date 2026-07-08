<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    projects: Object, // Paginated projects
    filters: Object,
    pillars: Array,
    categories: Array,
});

const currentFilter = ref({
    pillar: props.filters.pillar || '',
    category: props.filters.category || '',
});

// Watch for filter changes and reload page
watch(currentFilter, (newFilters) => {
    router.get(route('projects.index'), newFilters, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
}, { deep: true });

const setPillar = (pillarValue) => {
    currentFilter.value.pillar = pillarValue;
    currentFilter.value.category = ''; // Reset category when pillar changes
};

const setCategory = (categoryValue) => {
    currentFilter.value.category = categoryValue;
};
</script>

<template>
    <Head title="परियोजनाएं (Projects)" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="bg-white py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl hindi-text">हमारी परियोजनाएं (Our Projects)</h2>
                    <p class="mt-4 text-lg leading-8 text-gray-600 hindi-text">
                        हेल्पर सेवा ट्रस्ट द्वारा चलाए जा रहे विभिन्न सामाजिक कल्याण कार्यक्रमों और परियोजनाओं के बारे में जानें।
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 py-12 sm:py-16">
            <div class="mx-auto max-w-7xl px-6 lg:px-8 flex flex-col md:flex-row gap-8">
                
                <!-- Filters Sidebar -->
                <div class="w-full md:w-64 flex-shrink-0">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 hindi-text">फ़िल्टर (Filters)</h3>
                        
                        <!-- Pillar Filter -->
                        <div class="mb-6">
                            <h4 class="text-sm font-semibold text-gray-900 mb-3 hindi-text">स्तंभ (Pillars)</h4>
                            <ul class="space-y-2">
                                <li>
                                    <button @click="setPillar('')" :class="[currentFilter.pillar === '' ? 'text-primary-600 font-medium' : 'text-gray-600 hover:text-gray-900', 'text-sm w-full text-left hindi-text']">
                                        सभी (All)
                                    </button>
                                </li>
                                <li v-for="pillar in pillars" :key="pillar.value">
                                    <button @click="setPillar(pillar.value)" :class="[currentFilter.pillar === pillar.value ? 'text-primary-600 font-medium' : 'text-gray-600 hover:text-gray-900', 'text-sm w-full text-left hindi-text']">
                                        {{ pillar.label }}
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <!-- Category Filter -->
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 mb-3 hindi-text">श्रेणी (Category)</h4>
                            <ul class="space-y-2">
                                <li>
                                    <button @click="setCategory('')" :class="[currentFilter.category === '' ? 'text-primary-600 font-medium' : 'text-gray-600 hover:text-gray-900', 'text-sm w-full text-left hindi-text']">
                                        सभी श्रेणियां (All Categories)
                                    </button>
                                </li>
                                <li v-for="category in categories.filter(c => currentFilter.pillar === '' || c.pillar === currentFilter.pillar)" :key="category.value">
                                    <button @click="setCategory(category.value)" :class="[currentFilter.category === category.value ? 'text-primary-600 font-medium' : 'text-gray-600 hover:text-gray-900', 'text-sm w-full text-left hindi-text']">
                                        {{ category.label }}
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Projects Grid -->
                <div class="flex-1">
                    <div v-if="projects.data.length === 0" class="text-center py-16 bg-white rounded-xl border border-gray-200">
                        <MagnifyingGlassIcon class="mx-auto h-12 w-12 text-gray-400" aria-hidden="true" />
                        <h3 class="mt-2 text-sm font-semibold text-gray-900 hindi-text">कोई परियोजना नहीं मिली</h3>
                        <p class="mt-1 text-sm text-gray-500 hindi-text">कृपया अपने फ़िल्टर बदलें या बाद में दोबारा जांचें।</p>
                        <div class="mt-6">
                            <button @click="currentFilter.pillar = ''; currentFilter.category = ''" class="text-primary-600 hover:text-primary-900 font-medium hindi-text">फ़िल्टर रीसेट करें (Reset Filters)</button>
                        </div>
                    </div>

                    <div v-else class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
                        <article v-for="project in projects.data" :key="project.id" class="group relative flex flex-col items-start justify-between bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <div class="relative w-full aspect-[4/3]">
                                <img :src="project.featured_image || 'https://images.unsplash.com/photo-1593113563332-e147ce367df0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" :alt="project.title" class="object-cover w-full h-full">
                                <div class="absolute top-4 right-4">
                                    <span class="inline-flex items-center rounded-full bg-white/90 px-2.5 py-0.5 text-xs font-medium text-gray-900 backdrop-blur-sm shadow-sm hindi-text">
                                        {{ project.category_label }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex flex-col flex-1 p-6 w-full">
                                <div class="flex items-center gap-x-4 text-xs mb-4">
                                    <span v-if="project.status === 'active'" class="relative z-10 rounded-full bg-green-50 px-3 py-1.5 font-medium text-green-700 hindi-text">सक्रिय (Active)</span>
                                    <span v-else-if="project.status === 'planned'" class="relative z-10 rounded-full bg-blue-50 px-3 py-1.5 font-medium text-blue-700 hindi-text">योजनाबद्ध (Planned)</span>
                                    <span v-else class="relative z-10 rounded-full bg-gray-100 px-3 py-1.5 font-medium text-gray-700 hindi-text">पूर्ण (Completed)</span>
                                </div>
                                
                                <h3 class="text-xl font-bold leading-6 text-gray-900 group-hover:text-primary-600 transition-colors hindi-text line-clamp-2">
                                    <Link :href="route('projects.show', project.slug)">
                                        <span class="absolute inset-0"></span>
                                        {{ project.title }}
                                    </Link>
                                </h3>
                                
                                <p class="mt-3 text-sm leading-6 text-gray-600 line-clamp-3 hindi-text mb-6">
                                    {{ project.description }}
                                </p>
                                
                                <div class="mt-auto pt-4 border-t border-gray-100 w-full">
                                    <div class="flex justify-between text-sm text-gray-500 mb-2">
                                        <span class="hindi-text">लाभार्थी: <strong class="text-gray-900">{{ project.beneficiaries_count }}</strong></span>
                                        <span v-if="project.budget > 0" class="font-medium text-primary-600">{{ project.progress_percent }}% पूर्ण</span>
                                    </div>
                                    <div v-if="project.budget > 0" class="w-full bg-gray-200 rounded-full h-1.5">
                                        <div class="bg-primary-600 h-1.5 rounded-full" :style="`width: ${project.progress_percent}%`"></div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                    
                    <!-- Pagination (if multiple pages) -->
                    <div class="mt-12 flex justify-center" v-if="projects.links && projects.links.length > 3">
                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                            <template v-for="(link, index) in projects.links" :key="index">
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
        </div>
    </PublicLayout>
</template>
