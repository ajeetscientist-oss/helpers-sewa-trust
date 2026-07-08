<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { ExclamationTriangleIcon } from '@heroicons/vue/24/outline';

const form = useForm({
    patient_name: '',
    blood_group: '',
    units_required: 1,
    urgency: 'normal',
    hospital_name: '',
    hospital_address: '',
    city: '',
    district: '',
    state: '',
    contact_name: '',
    contact_phone: '',
    notes: '',
    required_by: '',
});

const submit = () => {
    form.post(route('blood-requests.store'));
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

const urgencies = [
    { value: 'normal', label: 'सामान्य (Normal)' },
    { value: 'urgent', label: 'ज़रूरी (Urgent - 24 hours)' },
    { value: 'critical', label: 'अत्यावश्यक (Critical - Immediate)' },
];
</script>

<template>
    <Head title="रक्त का अनुरोध - Helper Seva Trust" />

    <PublicLayout>
        <div class="bg-gray-50 py-12">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center mb-10">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl font-hindi">रक्त का अनुरोध करें</h2>
                    <p class="mt-4 text-lg leading-8 text-gray-600 font-hindi">कृपया आपात स्थिति में ही रक्त का अनुरोध करें। जानकारी सही-सही भरें।</p>
                </div>

                <!-- Warning Banner -->
                <div class="mx-auto max-w-3xl rounded-md bg-yellow-50 p-4 mb-8">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <ExclamationTriangleIcon class="h-5 w-5 text-yellow-400" aria-hidden="true" />
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800 font-hindi">महत्वपूर्ण सूचना</h3>
                            <div class="mt-2 text-sm text-yellow-700 font-hindi">
                                <p>फर्जी या गलत अनुरोध दर्ज करने पर आपके खाते को निलंबित किया जा सकता है। कृपया केवल वास्तविक आवश्यकता होने पर ही अनुरोध दर्ज करें।</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Request Form -->
                <div class="mx-auto max-w-3xl bg-white px-6 py-8 shadow sm:rounded-lg sm:px-12 border border-gray-100">
                    <form @submit.prevent="submit" class="space-y-8">
                        
                        <!-- Patient Info Section -->
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900 border-b pb-2 font-hindi">मरीज़ की जानकारी</h3>
                            <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                <div class="sm:col-span-3">
                                    <label for="patient_name" class="block text-sm font-medium leading-6 text-gray-900">मरीज़ का नाम (Patient Name) <span class="text-red-500">*</span></label>
                                    <div class="mt-2">
                                        <input type="text" id="patient_name" v-model="form.patient_name" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                                    </div>
                                    <p v-if="form.errors.patient_name" class="mt-2 text-sm text-red-600">{{ form.errors.patient_name }}</p>
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="blood_group" class="block text-sm font-medium leading-6 text-gray-900">आवश्यक रक्त समूह (Blood Group) <span class="text-red-500">*</span></label>
                                    <div class="mt-2">
                                        <select id="blood_group" v-model="form.blood_group" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6">
                                            <option value="" disabled>चुनें (Select)</option>
                                            <option v-for="bg in bloodGroups" :key="bg.value" :value="bg.value">{{ bg.label }}</option>
                                        </select>
                                    </div>
                                    <p v-if="form.errors.blood_group" class="mt-2 text-sm text-red-600">{{ form.errors.blood_group }}</p>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="units_required" class="block text-sm font-medium leading-6 text-gray-900">यूनिट (Units) <span class="text-red-500">*</span></label>
                                    <div class="mt-2">
                                        <input type="number" id="units_required" v-model="form.units_required" min="1" max="10" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                                    </div>
                                    <p v-if="form.errors.units_required" class="mt-2 text-sm text-red-600">{{ form.errors.units_required }}</p>
                                </div>

                                <div class="sm:col-span-4">
                                    <label for="urgency" class="block text-sm font-medium leading-6 text-gray-900">तत्काल आवश्यकता (Urgency) <span class="text-red-500">*</span></label>
                                    <div class="mt-2">
                                        <select id="urgency" v-model="form.urgency" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6">
                                            <option v-for="u in urgencies" :key="u.value" :value="u.value">{{ u.label }}</option>
                                        </select>
                                    </div>
                                    <p v-if="form.errors.urgency" class="mt-2 text-sm text-red-600">{{ form.errors.urgency }}</p>
                                </div>
                                
                                <div class="sm:col-span-6">
                                    <label for="required_by" class="block text-sm font-medium leading-6 text-gray-900">कब तक चाहिए (Required By)</label>
                                    <div class="mt-2">
                                        <input type="date" id="required_by" v-model="form.required_by" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                                    </div>
                                    <p v-if="form.errors.required_by" class="mt-2 text-sm text-red-600">{{ form.errors.required_by }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Hospital Info Section -->
                        <div class="pt-6">
                            <h3 class="text-lg font-medium leading-6 text-gray-900 border-b pb-2 font-hindi">अस्पताल की जानकारी</h3>
                            <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                <div class="sm:col-span-6">
                                    <label for="hospital_name" class="block text-sm font-medium leading-6 text-gray-900">अस्पताल का नाम (Hospital Name) <span class="text-red-500">*</span></label>
                                    <div class="mt-2">
                                        <input type="text" id="hospital_name" v-model="form.hospital_name" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                                    </div>
                                    <p v-if="form.errors.hospital_name" class="mt-2 text-sm text-red-600">{{ form.errors.hospital_name }}</p>
                                </div>

                                <div class="sm:col-span-6">
                                    <label for="hospital_address" class="block text-sm font-medium leading-6 text-gray-900">पूरा पता (Full Address)</label>
                                    <div class="mt-2">
                                        <textarea id="hospital_address" v-model="form.hospital_address" rows="2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6"></textarea>
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="city" class="block text-sm font-medium leading-6 text-gray-900">शहर (City) <span class="text-red-500">*</span></label>
                                    <div class="mt-2">
                                        <input type="text" id="city" v-model="form.city" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                                    </div>
                                    <p v-if="form.errors.city" class="mt-2 text-sm text-red-600">{{ form.errors.city }}</p>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="district" class="block text-sm font-medium leading-6 text-gray-900">जिला (District)</label>
                                    <div class="mt-2">
                                        <input type="text" id="district" v-model="form.district" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="state" class="block text-sm font-medium leading-6 text-gray-900">राज्य (State)</label>
                                    <div class="mt-2">
                                        <input type="text" id="state" v-model="form.state" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Info Section -->
                        <div class="pt-6">
                            <h3 class="text-lg font-medium leading-6 text-gray-900 border-b pb-2 font-hindi">संपर्क जानकारी</h3>
                            <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                <div class="sm:col-span-3">
                                    <label for="contact_name" class="block text-sm font-medium leading-6 text-gray-900">संपर्क व्यक्ति का नाम (Contact Name) <span class="text-red-500">*</span></label>
                                    <div class="mt-2">
                                        <input type="text" id="contact_name" v-model="form.contact_name" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                                    </div>
                                    <p v-if="form.errors.contact_name" class="mt-2 text-sm text-red-600">{{ form.errors.contact_name }}</p>
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="contact_phone" class="block text-sm font-medium leading-6 text-gray-900">फ़ोन नंबर (Phone Number) <span class="text-red-500">*</span></label>
                                    <div class="mt-2">
                                        <input type="tel" id="contact_phone" v-model="form.contact_phone" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                                    </div>
                                    <p v-if="form.errors.contact_phone" class="mt-2 text-sm text-red-600">{{ form.errors.contact_phone }}</p>
                                </div>

                                <div class="sm:col-span-6">
                                    <label for="notes" class="block text-sm font-medium leading-6 text-gray-900">अन्य जानकारी (Additional Notes)</label>
                                    <div class="mt-2">
                                        <textarea id="notes" v-model="form.notes" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" placeholder="जैसे - प्लेटलेट्स चाहिए, कोई विशेष स्थिति आदि।"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-5 border-t border-gray-200">
                            <div class="flex justify-end">
                                <button type="submit" :disabled="form.processing" class="ml-3 inline-flex justify-center rounded-md bg-orange-600 py-3 px-6 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition-colors">
                                    {{ form.processing ? 'अनुरोध दर्ज हो रहा है...' : 'अनुरोध सबमिट करें (Submit Request)' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
