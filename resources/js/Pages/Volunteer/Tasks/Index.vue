<script setup>
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({
    tasks: Object,
    filters: Object,
});
</script>

<template>
    <Head title="मेरे कार्य (My Tasks)" />

    <DashboardLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 hindi-text">
                मेरे स्वयंसेवक कार्य
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                
                <div class="overflow-hidden bg-white shadow sm:rounded-md">
                    <ul v-if="tasks.data.length > 0" role="list" class="divide-y divide-gray-200">
                        <li v-for="task in tasks.data" :key="task.id">
                            <Link :href="route('volunteer.tasks.show', task.id)" class="block hover:bg-gray-50">
                                <div class="px-4 py-4 sm:px-6">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-primary-600 truncate hindi-text">{{ task.title }}</p>
                                        <div class="flex flex-shrink-0 ml-2">
                                            <p :class="[`bg-${task.status.color}-100 text-${task.status.color}-800`, 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium hindi-text']">
                                                {{ task.status.label }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="mt-2 sm:flex sm:justify-between">
                                        <div class="sm:flex">
                                            <p class="flex items-center text-sm text-gray-500">
                                                {{ task.project?.title || task.event?.title || 'General Task' }}
                                            </p>
                                        </div>
                                        <div class="flex items-center mt-2 text-sm text-gray-500 sm:mt-0">
                                            <p>
                                                Start: {{ task.start_date }}
                                                <span v-if="task.end_date"> - End: {{ task.end_date }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </Link>
                        </li>
                    </ul>
                    <div v-else class="px-4 py-8 text-center sm:px-6">
                        <p class="text-sm text-gray-500 hindi-text">कोई कार्य नहीं मिला। (No tasks found.)</p>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-4 flex justify-between" v-if="tasks.meta && tasks.meta.last_page > 1">
                    <Link 
                        v-if="tasks.links.prev" 
                        :href="tasks.links.prev" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Previous
                    </Link>
                    <div v-else></div>
                    
                    <Link 
                        v-if="tasks.links.next" 
                        :href="tasks.links.next" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
                    >
                        Next
                    </Link>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
