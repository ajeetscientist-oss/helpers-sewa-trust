<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    donation: Object,
});

const isProcessing = ref(true);

const form = useForm({
    status: 'success',
});

// Simulate some processing time
onMounted(() => {
    setTimeout(() => {
        isProcessing.value = false;
    }, 1500);
});

const completePayment = (status) => {
    form.status = status;
    form.post(route('donate.callback', props.donation.uuid));
};
</script>

<template>
    <Head title="भुगतान सिम्युलेटर (Payment Simulator)" />

    <PublicLayout>
        <div class="bg-gray-100 min-h-[60vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg border border-gray-200">
                
                <div v-if="isProcessing" class="text-center">
                    <svg class="animate-spin h-12 w-12 text-primary-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <h2 class="mt-6 text-xl font-bold text-gray-900 hindi-text">भुगतान गेटवे लोड हो रहा है...</h2>
                    <p class="mt-2 text-sm text-gray-500">Connecting to secure gateway...</p>
                </div>

                <div v-else class="text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 mb-6">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 hindi-text">डेवलपर भुगतान सिम्युलेटर</h2>
                    <p class="mt-2 text-sm text-gray-500 hindi-text">
                        यह पेज केवल लोकल टेस्टिंग के लिए है। असली वेबसाइट पर यहाँ Razorpay या Cashfree खुलेगा।
                    </p>
                    
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200 text-left">
                        <p class="text-sm font-medium text-gray-900">Amount: ₹{{ donation.amount }}</p>
                        <p class="text-sm text-gray-500">Order ID: {{ donation.receipt_number }}</p>
                    </div>

                    <div class="mt-8 flex flex-col gap-3">
                        <button @click="completePayment('success')" :disabled="form.processing" class="w-full inline-flex justify-center rounded-md border border-transparent bg-green-600 px-4 py-3 text-base font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 hindi-text">
                            भुगतान सफल (Simulate Success)
                        </button>
                        <button @click="completePayment('failed')" :disabled="form.processing" class="w-full inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-3 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 hindi-text">
                            भुगतान विफल (Simulate Failure)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
