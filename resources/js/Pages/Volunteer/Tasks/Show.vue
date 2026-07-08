<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({
    task: Object,
});

const form = useForm({
    status: props.task.data.status.value,
    hours_logged: props.task.data.hours_logged || 0,
    feedback: props.task.data.feedback || '',
});

const submit = () => {
    form.post(route('volunteer.tasks.update-status', props.task.data.id));
};
</script>

<template>
    <Head :title="task.data.title" />

    <DashboardLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 hindi-text">
                    {{ task.data.title }}
                </h2>
                <span :class="[`bg-${task.data.status.color}-100 text-${task.data.status.color}-800`, 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium hindi-text']">
                    {{ task.data.status.label }}
                </span>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                
                <div v-if="$page.props.flash.success" class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
                    {{ $page.props.flash.success }}
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    
                    <!-- Task Details -->
                    <div class="md:col-span-2">
                        <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:p-6">
                                <h3 class="text-lg font-medium leading-6 text-gray-900 hindi-text">कार्य विवरण (Task Details)</h3>
                                
                                <div class="mt-4 prose text-gray-600 max-w-none hindi-text">
                                    {{ task.data.description || 'कोई विवरण उपलब्ध नहीं है। (No description available.)' }}
                                </div>
                                
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 mt-6">
                                    <div class="sm:col-span-1">
                                        <dt class="text-sm font-medium text-gray-500">प्रोजेक्ट / इवेंट (Project/Event)</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ task.data.project?.title || task.data.event?.title || 'N/A' }}</dd>
                                    </div>
                                    <div class="sm:col-span-1">
                                        <dt class="text-sm font-medium text-gray-500">अवधि (Duration)</dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            {{ task.data.start_date }} 
                                            <span v-if="task.data.end_date"> - {{ task.data.end_date }}</span>
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>

                    <!-- Action/Status Panel -->
                    <div class="md:col-span-1">
                        <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:p-6">
                                <h3 class="text-lg font-medium leading-6 text-gray-900 hindi-text">स्थिति अपडेट करें (Update Status)</h3>
                                
                                <form @submit.prevent="submit" class="mt-5 space-y-4">
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 hindi-text">स्थिति (Status)</label>
                                        <select v-model="form.status" :disabled="task.data.status.value === 'completed'" class="block w-full py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md focus:border-primary-500 focus:outline-none focus:ring-primary-500 sm:text-sm">
                                            <option value="assigned">नियुक्त (Assigned)</option>
                                            <option value="in_progress">प्रगति पर (In Progress)</option>
                                            <option value="completed">पूर्ण (Completed)</option>
                                        </select>
                                    </div>

                                    <div v-if="form.status === 'completed'">
                                        <label class="block text-sm font-medium text-gray-700 hindi-text">लॉग किए गए घंटे (Hours Logged)</label>
                                        <input type="number" step="0.1" v-model="form.hours_logged" :disabled="task.data.status.value === 'completed'" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                        <p v-if="form.errors.hours_logged" class="mt-1 text-sm text-red-600">{{ form.errors.hours_logged }}</p>
                                    </div>

                                    <div v-if="form.status === 'completed'">
                                        <label class="block text-sm font-medium text-gray-700 hindi-text">टिप्पणी / फीडबैक (Feedback)</label>
                                        <textarea v-model="form.feedback" rows="3" :disabled="task.data.status.value === 'completed'" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"></textarea>
                                        <p v-if="form.errors.feedback" class="mt-1 text-sm text-red-600">{{ form.errors.feedback }}</p>
                                    </div>

                                    <div v-if="task.data.status.value !== 'completed'">
                                        <button type="submit" :disabled="form.processing" class="flex justify-center w-full px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md shadow-sm bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 hindi-text">
                                            सेव करें (Save)
                                        </button>
                                    </div>
                                    <div v-else class="p-3 text-sm text-green-700 bg-green-100 rounded-md hindi-text">
                                        यह कार्य पूर्ण हो चुका है। (This task is completed.)
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
