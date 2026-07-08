<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        default: 'Auth'
    }
});
</script>

<template>
    <Head :title="title" />
    
    <div class="min-h-screen flex flex-col justify-center items-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8 selection:bg-primary-500 selection:text-white">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <Link href="/" class="flex justify-center items-center gap-3 mb-6 hover:opacity-90 transition-opacity">
                <div class="w-12 h-12 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold text-2xl shadow-lg">H</div>
                <div class="flex flex-col">
                    <span class="font-bold text-2xl text-gray-900 leading-tight">Helper Seva Trust</span>
                </div>
            </Link>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow-xl sm:rounded-2xl sm:px-10 border border-gray-100">
                <slot />
            </div>
            
            <div class="mt-6 text-center">
                <Link href="/" class="text-sm font-medium text-gray-500 hover:text-primary-600 transition-colors">
                    &larr; होम पेज पर वापस जाएं
                </Link>
            </div>
        </div>
    </div>
</template>
