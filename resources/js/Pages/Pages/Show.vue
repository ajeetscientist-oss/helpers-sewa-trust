<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    page: Object,
});
</script>

<template>
    <Head>
        <title>{{ page.meta_title || page.title }}</title>
        <meta name="description" :content="page.meta_description" v-if="page.meta_description">
    </Head>

    <PublicLayout>
        <!-- Standard Template -->
        <template v-if="page.template === 'default'">
            <div class="bg-gray-50 py-16">
                <div class="mx-auto max-w-4xl px-6 lg:px-8 bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sm:p-16">
                    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-gray-900 mb-12 hindi-text text-center">
                        {{ page.title }}
                    </h1>
                    
                    <div class="prose prose-lg prose-primary max-w-none hindi-text" v-html="page.content"></div>
                </div>
            </div>
        </template>

        <!-- Full Width Template (e.g., for landing pages) -->
        <template v-else-if="page.template === 'full-width'">
            <div class="w-full">
                <div class="bg-primary-900 py-16 sm:py-24">
                    <div class="mx-auto max-w-7xl px-6 lg:px-8 text-center">
                        <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-white hindi-text">
                            {{ page.title }}
                        </h1>
                    </div>
                </div>
                <div class="prose prose-lg max-w-none hindi-text w-full" v-html="page.content"></div>
            </div>
        </template>
        
        <!-- Fallback to default -->
        <template v-else>
            <div class="bg-white py-16">
                <div class="mx-auto max-w-4xl px-6 lg:px-8">
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900 mb-8 hindi-text border-b pb-4">
                        {{ page.title }}
                    </h1>
                    <div class="prose max-w-none hindi-text" v-html="page.content"></div>
                </div>
            </div>
        </template>

    </PublicLayout>
</template>
