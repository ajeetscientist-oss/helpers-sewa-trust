<script setup>
import { Head } from '@inertiajs/vue3';
import Navbar from '@/Components/Common/Navbar.vue';
import Footer from '@/Components/Common/Footer.vue';

defineProps({
    title: {
        type: String,
        default: 'Helper Seva Trust'
    }
});
</script>

<template>
    <Head :title="title" />
    
    <div class="min-h-screen flex flex-col bg-gray-50 text-gray-900 font-sans selection:bg-primary-500 selection:text-white">
        <Navbar />
        
        <main class="flex-grow">
            <slot />
        </main>
        
        <Footer />
    </div>
</template>
