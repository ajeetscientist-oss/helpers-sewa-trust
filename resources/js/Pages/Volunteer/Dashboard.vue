<script setup>
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { ClockIcon, ClipboardDocumentCheckIcon, StarIcon } from '@heroicons/vue/24/outline';

defineProps({
    volunteer: Object,
    recent_tasks: Array,
    stats: Object,
});
</script>

<template>
    <Head title="स्वयंसेवक डैशबोर्ड (Volunteer Dashboard)" />

    <DashboardLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 hindi-text">
                स्वयंसेवक डैशबोर्ड
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                
                <!-- Status Banner -->
                <div v-if="volunteer.data.status.value === 'pending'" class="p-4 mb-6 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
                    <span class="font-medium hindi-text">आपका आवेदन प्रतीक्षारत है (Pending):</span> व्यवस्थापक जल्द ही आपके आवेदन की समीक्षा करेंगे।
                </div>

                <!-- Stats Overview -->
                <div class="grid grid-cols-1 gap-5 mt-2 sm:grid-cols-3">
                    <div class="overflow-hidden bg-white rounded-lg shadow">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <ClockIcon class="w-6 h-6 text-gray-400" aria-hidden="true" />
                                </div>
                                <div class="flex-1 w-0 ml-5">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate hindi-text">कुल घंटे (Total Hours)</dt>
                                        <dd>
                                            <div class="text-lg font-medium text-gray-900">{{ stats.total_hours }}</div>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white rounded-lg shadow">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <ClipboardDocumentCheckIcon class="w-6 h-6 text-gray-400" aria-hidden="true" />
                                </div>
                                <div class="flex-1 w-0 ml-5">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate hindi-text">पूर्ण किए गए कार्य (Completed Tasks)</dt>
                                        <dd>
                                            <div class="text-lg font-medium text-gray-900">{{ stats.completed_tasks }} / {{ stats.total_tasks }}</div>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="overflow-hidden bg-white rounded-lg shadow">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <StarIcon class="w-6 h-6 text-gray-400" aria-hidden="true" />
                                </div>
                                <div class="flex-1 w-0 ml-5">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate hindi-text">बैज स्तर (Badge Level)</dt>
                                        <dd>
                                            <div class="text-lg font-medium text-primary-600 hindi-text">
                                                {{ stats.total_hours >= 50 ? 'Bronze' : 'Beginner' }}
                                            </div>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Tasks -->
                <div class="mt-8">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium leading-6 text-gray-900 hindi-text">सक्रिय कार्य (Active Tasks)</h3>
                        <Link :href="route('volunteer.tasks.index')" class="text-sm font-medium text-primary-600 hover:text-primary-500 hindi-text">सभी देखें &rarr;</Link>
                    </div>
                    
                    <div class="overflow-hidden bg-white shadow sm:rounded-md mt-4">
                        <ul v-if="recent_tasks.data.length > 0" role="list" class="divide-y divide-gray-200">
                            <li v-for="task in recent_tasks.data" :key="task.id">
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
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </Link>
                            </li>
                        </ul>
                        <div v-else class="px-4 py-8 text-center sm:px-6">
                            <p class="text-sm text-gray-500 hindi-text">फिलहाल कोई सक्रिय कार्य नहीं है। (No active tasks right now.)</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </DashboardLayout>
</template>
