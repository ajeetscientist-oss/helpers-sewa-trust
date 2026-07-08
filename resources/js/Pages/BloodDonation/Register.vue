<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';
import { HeartIcon } from '@heroicons/vue/24/solid';

const form = useForm({
    blood_group: '',
    date_of_birth: '',
    weight: '',
    city: '',
    district: '',
    state: '',
    pincode: '',
});

const submit = () => {
    form.post(route('donor.store'));
};

const bloodGroups = [
    { value: 'A+', label: 'A+ (ए पॉजिटिव)' },
    { value: 'A-', label: 'A- (ए नेगेटिव)' },
    { value: 'B+', label: 'B+ (बी पॉजिटिव)' },
    { value: 'B-', label: 'B- (बी नेगेटिव)' },
    { value: 'O+', label: 'O+ (ओ पॉजिटिव)' },
    { value: 'O-', label: 'O- (ओ नेगेटिव)' },
    { value: 'AB+', label: 'AB+ (एबी पॉजिटिव)' },
    { value: 'AB-', label: 'AB- (एबी नेगेटिव)' },
];
</script>

<template>
    <Head title="रक्तदाता पंजीकरण - Helper Seva Trust" />

    <AuthLayout>
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="flex justify-center">
                <div class="rounded-full bg-red-100 p-3">
                    <HeartIcon class="w-8 h-8 text-red-600" />
                </div>
            </div>
            <h2 class="mt-4 text-center text-2xl font-bold leading-9 tracking-tight text-gray-900 font-hindi">
                रक्तदाता पंजीकरण
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600 font-hindi">
                रक्तदान कर किसी का जीवन बचाएं। यह फॉर्म भरकर समुदाय से जुड़ें।
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-xl">
            <div class="bg-white px-6 py-8 shadow sm:rounded-lg sm:px-12 border border-gray-100">
                <form class="space-y-6" @submit.prevent="submit">
                    
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Blood Group -->
                        <div class="sm:col-span-2">
                            <label for="blood_group" class="block text-sm font-medium leading-6 text-gray-900">रक्त समूह (Blood Group) <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <select id="blood_group" v-model="form.blood_group" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6">
                                    <option value="" disabled>चुनें (Select)</option>
                                    <option v-for="bg in bloodGroups" :key="bg.value" :value="bg.value">{{ bg.label }}</option>
                                </select>
                            </div>
                            <p v-if="form.errors.blood_group" class="mt-2 text-sm text-red-600">{{ form.errors.blood_group }}</p>
                        </div>

                        <!-- Date of Birth -->
                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium leading-6 text-gray-900">जन्म तिथि <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <input id="date_of_birth" v-model="form.date_of_birth" type="date" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.date_of_birth" class="mt-2 text-sm text-red-600">{{ form.errors.date_of_birth }}</p>
                            <p class="mt-1 text-xs text-gray-500">आयु 18 वर्ष से अधिक होनी चाहिए</p>
                        </div>

                        <!-- Weight -->
                        <div>
                            <label for="weight" class="block text-sm font-medium leading-6 text-gray-900">वजन (Weight in kg)</label>
                            <div class="mt-2">
                                <input id="weight" v-model="form.weight" type="number" step="0.1" min="45" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.weight" class="mt-2 text-sm text-red-600">{{ form.errors.weight }}</p>
                            <p class="mt-1 text-xs text-gray-500">कम से कम 45 kg</p>
                        </div>

                        <!-- State -->
                        <div>
                            <label for="state" class="block text-sm font-medium leading-6 text-gray-900">राज्य (State) <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <input id="state" v-model="form.state" type="text" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.state" class="mt-2 text-sm text-red-600">{{ form.errors.state }}</p>
                        </div>

                        <!-- District -->
                        <div>
                            <label for="district" class="block text-sm font-medium leading-6 text-gray-900">जिला (District) <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <input id="district" v-model="form.district" type="text" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.district" class="mt-2 text-sm text-red-600">{{ form.errors.district }}</p>
                        </div>

                        <!-- City -->
                        <div>
                            <label for="city" class="block text-sm font-medium leading-6 text-gray-900">शहर / गाँव (City) <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <input id="city" v-model="form.city" type="text" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.city" class="mt-2 text-sm text-red-600">{{ form.errors.city }}</p>
                        </div>

                        <!-- Pincode -->
                        <div>
                            <label for="pincode" class="block text-sm font-medium leading-6 text-gray-900">पिनकोड (Pincode)</label>
                            <div class="mt-2">
                                <input id="pincode" v-model="form.pincode" type="text" maxlength="6" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.pincode" class="mt-2 text-sm text-red-600">{{ form.errors.pincode }}</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <button type="submit" :disabled="form.processing" class="flex w-full justify-center rounded-md bg-red-600 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 transition-colors">
                            {{ form.processing ? 'पंजीकरण हो रहा है...' : 'पंजीकरण करें (Register as Donor)' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthLayout>
</template>
