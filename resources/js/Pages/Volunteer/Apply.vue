<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({
    availabilities: Array,
    skills: Array,
});

const form = useForm({
    skills: [],
    availability: '',
    bio: '',
});

const submit = () => {
    form.post(route('volunteer.store'));
};
</script>

<template>
    <Head title="स्वयंसेवक आवेदन (Volunteer Application)" />

    <DashboardLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 hindi-text">
                स्वयंसेवक के रूप में आवेदन करें
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div v-if="$page.props.flash.info" class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50" role="alert">
                            {{ $page.props.flash.info }}
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            
                            <!-- Skills -->
                            <div>
                                <label class="block text-sm font-medium leading-6 text-gray-900 hindi-text">आपकी कुशलताएं (Skills)</label>
                                <p class="text-sm text-gray-500 hindi-text">वे सभी कौशल चुनें जिनमें आप मदद कर सकते हैं।</p>
                                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                    <div v-for="skill in skills" :key="skill" class="flex items-center">
                                        <input :id="`skill-${skill}`" type="checkbox" :value="skill" v-model="form.skills" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-600">
                                        <label :for="`skill-${skill}`" class="ml-3 text-sm text-gray-700">{{ skill }}</label>
                                    </div>
                                </div>
                                <p v-if="form.errors.skills" class="mt-2 text-sm text-red-600">{{ form.errors.skills }}</p>
                            </div>

                            <!-- Availability -->
                            <div>
                                <label for="availability" class="block text-sm font-medium leading-6 text-gray-900 hindi-text">उपलब्धता (Availability)</label>
                                <div class="mt-2">
                                    <select id="availability" v-model="form.availability" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:max-w-xs sm:text-sm sm:leading-6 hindi-text">
                                        <option value="" disabled>चुनें...</option>
                                        <option v-for="avail in availabilities" :key="avail.value" :value="avail.value">
                                            {{ avail.label }}
                                        </option>
                                    </select>
                                </div>
                                <p v-if="form.errors.availability" class="mt-2 text-sm text-red-600">{{ form.errors.availability }}</p>
                            </div>

                            <!-- Bio -->
                            <div>
                                <label for="bio" class="block text-sm font-medium leading-6 text-gray-900 hindi-text">अपने बारे में बताएँ (Bio)</label>
                                <p class="text-sm text-gray-500 hindi-text">आप समाज सेवा क्यों करना चाहते हैं? (वैकल्पिक)</p>
                                <div class="mt-2">
                                    <textarea id="bio" v-model="form.bio" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6"></textarea>
                                </div>
                                <p v-if="form.errors.bio" class="mt-2 text-sm text-red-600">{{ form.errors.bio }}</p>
                            </div>

                            <div class="flex justify-end gap-x-3">
                                <button type="submit" :disabled="form.processing" class="inline-flex justify-center px-3 py-2 text-sm font-semibold text-white rounded-md shadow-sm bg-primary-600 hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 disabled:opacity-50 hindi-text">
                                    आवेदन सबमिट करें (Submit Application)
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
