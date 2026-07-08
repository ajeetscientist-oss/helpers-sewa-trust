<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { computed } from 'vue';

const props = defineProps({
    campaign: Object,
    amount: [Number, String],
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const form = useForm({
    amount: props.amount || 1000,
    campaign_id: props.campaign ? props.campaign.id : null,
    is_anonymous: false,
    donor_name: user.value ? `${user.value.first_name} ${user.value.last_name}` : '',
    donor_email: user.value ? user.value.email : '',
    donor_phone: user.value ? user.value.phone_number : '',
    donor_pan: '',
    notes: '',
});

const submit = () => {
    form.post(route('donate.process'));
};
</script>

<template>
    <Head title="सुरक्षित चेकआउट (Secure Checkout)" />

    <PublicLayout>
        <div class="bg-gray-50 py-12 sm:py-20">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                
                <div class="bg-white shadow-xl sm:rounded-2xl overflow-hidden border border-gray-100">
                    <div class="px-4 py-6 sm:px-8 sm:py-8 border-b border-gray-100 bg-gray-50">
                        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight hindi-text">
                            सुरक्षित दान (Secure Donation)
                        </h2>
                        <p v-if="campaign" class="mt-2 text-sm text-gray-500 hindi-text">
                            आप <strong class="text-primary-600 font-semibold">{{ campaign.title }}</strong> अभियान के लिए दान कर रहे हैं।
                        </p>
                        <p v-else class="mt-2 text-sm text-gray-500 hindi-text">
                            आप ट्रस्ट के सामान्य कोष (General Fund) में दान कर रहे हैं।
                        </p>
                    </div>

                    <div class="px-4 py-6 sm:p-8">
                        <form @submit.prevent="submit" class="space-y-8">
                            
                            <!-- Amount Section -->
                            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                                <label for="amount" class="block text-lg font-semibold leading-6 text-gray-900 hindi-text">दान राशि (Donation Amount)</label>
                                <div class="relative mt-4 rounded-md shadow-sm max-w-md">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                        <span class="text-gray-500 text-lg font-semibold">₹</span>
                                    </div>
                                    <input type="number" id="amount" v-model="form.amount" class="block w-full rounded-lg border-0 py-3 pl-10 pr-12 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-lg sm:leading-6 font-bold" placeholder="0.00">
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4">
                                        <span class="text-gray-500 sm:text-sm font-medium">INR</span>
                                    </div>
                                </div>
                                <p v-if="form.errors.amount" class="mt-2 text-sm text-red-600">{{ form.errors.amount }}</p>
                                
                                <div class="mt-4 flex flex-wrap gap-3">
                                    <button type="button" @click="form.amount = 500" :class="[form.amount === 500 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50', 'rounded-full border px-4 py-2 text-sm font-medium transition-colors']">₹500</button>
                                    <button type="button" @click="form.amount = 1000" :class="[form.amount === 1000 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50', 'rounded-full border px-4 py-2 text-sm font-medium transition-colors']">₹1,000</button>
                                    <button type="button" @click="form.amount = 5000" :class="[form.amount === 5000 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50', 'rounded-full border px-4 py-2 text-sm font-medium transition-colors']">₹5,000</button>
                                    <button type="button" @click="form.amount = 10000" :class="[form.amount === 10000 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50', 'rounded-full border px-4 py-2 text-sm font-medium transition-colors']">₹10,000</button>
                                </div>
                            </div>

                            <!-- Donor Details Section -->
                            <div class="pt-2">
                                <h3 class="text-lg font-semibold leading-6 text-gray-900 mb-4 hindi-text">आपकी जानकारी (Your Details)</h3>
                                
                                <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <div class="flex items-center">
                                            <input id="is_anonymous" v-model="form.is_anonymous" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600">
                                            <label for="is_anonymous" class="ml-2 block text-sm text-gray-900 hindi-text">अपना दान गुप्त रखें (Donate Anonymously)</label>
                                        </div>
                                    </div>

                                    <div class="sm:col-span-2" v-if="!form.is_anonymous">
                                        <label for="donor_name" class="block text-sm font-medium leading-6 text-gray-900 hindi-text">पूरा नाम (Full Name)</label>
                                        <div class="mt-2">
                                            <input type="text" id="donor_name" v-model="form.donor_name" class="block w-full rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                        </div>
                                        <p v-if="form.errors.donor_name" class="mt-2 text-sm text-red-600">{{ form.errors.donor_name }}</p>
                                    </div>

                                    <div class="sm:col-span-1">
                                        <label for="donor_email" class="block text-sm font-medium leading-6 text-gray-900 hindi-text">ईमेल (Email)</label>
                                        <div class="mt-2">
                                            <input type="email" id="donor_email" v-model="form.donor_email" class="block w-full rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                        </div>
                                        <p v-if="form.errors.donor_email" class="mt-2 text-sm text-red-600">{{ form.errors.donor_email }}</p>
                                    </div>

                                    <div class="sm:col-span-1">
                                        <label for="donor_phone" class="block text-sm font-medium leading-6 text-gray-900 hindi-text">फ़ोन नंबर (Phone Number)</label>
                                        <div class="mt-2">
                                            <input type="text" id="donor_phone" v-model="form.donor_phone" class="block w-full rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                        </div>
                                        <p v-if="form.errors.donor_phone" class="mt-2 text-sm text-red-600">{{ form.errors.donor_phone }}</p>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="donor_pan" class="block text-sm font-medium leading-6 text-gray-900 hindi-text">पैन कार्ड नंबर (PAN Card Number) <span class="text-gray-500 font-normal">- 80G रसीद के लिए आवश्यक (Required for 80G receipt)</span></label>
                                        <div class="mt-2">
                                            <input type="text" id="donor_pan" v-model="form.donor_pan" placeholder="ABCDE1234F" class="block w-full uppercase rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                        </div>
                                        <p v-if="form.errors.donor_pan" class="mt-2 text-sm text-red-600">{{ form.errors.donor_pan }}</p>
                                    </div>
                                    
                                    <div class="sm:col-span-2">
                                        <label for="notes" class="block text-sm font-medium leading-6 text-gray-900 hindi-text">कोई विशेष टिप्पणी (Any notes?)</label>
                                        <div class="mt-2">
                                            <textarea id="notes" v-model="form.notes" rows="2" class="block w-full rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6"></textarea>
                                        </div>
                                        <p v-if="form.errors.notes" class="mt-2 text-sm text-red-600">{{ form.errors.notes }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-200">
                                <button type="submit" :disabled="form.processing" class="flex w-full justify-center rounded-xl bg-primary-600 px-3 py-4 text-lg font-bold text-white shadow-lg hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 disabled:opacity-50 transition-transform transform hover:scale-[1.01] hindi-text">
                                    ₹{{ form.amount }} का भुगतान करें (Proceed to Pay)
                                </button>
                                <p class="mt-4 text-center text-xs text-gray-500 hindi-text flex items-center justify-center gap-2">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    यह एक सुरक्षित 256-बिट एन्क्रिप्टेड भुगतान है।
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
