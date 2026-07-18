<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    donation: Object,
    order_id: String,
    razorpay_key: String,
});

const isScriptLoaded = ref(false);
const scriptLoadError = ref(false);
const isModalOpened = ref(false);
const paymentFailed = ref(false);
const paymentErrorMessage = ref('');

// Dynamically load the Razorpay SDK script
const loadRazorpayScript = () => {
    return new Promise((resolve, reject) => {
        if (window.Razorpay) {
            resolve(true);
            return;
        }
        const script = document.createElement('script');
        script.src = 'https://checkout.razorpay.com/v1/checkout.js';
        script.onload = () => resolve(true);
        script.onerror = () => reject(new Error('Razorpay SDK failed to load.'));
        document.body.appendChild(script);
    });
};

// Initialize and open Razorpay modal
const payWithRazorpay = async () => {
    paymentFailed.value = false;
    isModalOpened.value = true;
    
    try {
        await loadRazorpayScript();
        isScriptLoaded.value = true;
        
        const options = {
            key: props.razorpay_key,
            amount: Math.round(props.donation.amount * 100), // in paise
            currency: props.donation.currency || 'INR',
            name: 'Helper Sewa Trust',
            description: props.donation.campaign 
                ? `Contribution for ${props.donation.campaign.title}` 
                : 'General Donation',
            image: '/images/logo.png', // Fallback to public path
            order_id: props.order_id,
            handler: function (response) {
                // Payment was successful, send response back to controller
                router.post(route('donate.callback', props.donation.uuid), {
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_signature: response.razorpay_signature,
                });
            },
            prefill: {
                name: props.donation.donor_name,
                email: props.donation.donor_email || '',
                contact: props.donation.donor_phone || '',
            },
            theme: {
                color: '#F97316', // Warm Orange/Saffron theme
            },
            modal: {
                ondismiss: function () {
                    isModalOpened.value = false;
                    paymentFailed.value = true;
                    paymentErrorMessage.value = 'भुगतान रद्द कर दिया गया था। (Payment was cancelled.)';
                }
            }
        };
        
        const rzp = new window.Razorpay(options);
        rzp.on('payment.failed', function (response) {
            paymentFailed.value = true;
            paymentErrorMessage.value = response.error.description || 'भुगतान विफल रहा। कृपया पुनः प्रयास करें।';
            isModalOpened.value = false;
        });
        
        rzp.open();
        
    } catch (error) {
        scriptLoadError.value = true;
        isModalOpened.value = false;
        console.error(error);
    }
};

onMounted(() => {
    // Automatically trigger payment modal on mount
    payWithRazorpay();
});
</script>

<template>
    <Head title="सुरक्षित भुगतान (Secure Payment)" />

    <PublicLayout>
        <div class="bg-gray-50 min-h-[65vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full bg-white p-8 sm:p-10 rounded-2xl shadow-xl border border-gray-100 text-center">
                
                <!-- Script Load Error State -->
                <div v-if="scriptLoadError" class="space-y-6">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-100 mb-4">
                        <svg class="h-10 w-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 hindi-text">सर्वर से कनेक्ट करने में विफलता</h2>
                    <p class="text-sm text-gray-500 hindi-text">
                        भुगतान गेटवे लोड नहीं किया जा सका। कृपया अपने इंटरनेट कनेक्शन की जांच करें और पुनः प्रयास करें।
                    </p>
                    <button @click="payWithRazorpay" class="w-full inline-flex justify-center rounded-xl bg-primary-600 px-4 py-3 text-base font-medium text-white shadow-md hover:bg-primary-500 hindi-text">
                        पुनः प्रयास करें (Try Again)
                    </button>
                </div>

                <!-- Payment Failed / Dismissed State -->
                <div v-else-if="paymentFailed" class="space-y-6">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-100 mb-4">
                        <svg class="h-10 w-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 hindi-text">भुगतान अधूरा रहा</h2>
                    <p class="text-sm text-gray-600 bg-red-50 p-4 rounded-lg border border-red-100 font-medium">
                        {{ paymentErrorMessage }}
                    </p>
                    
                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 text-left text-sm space-y-2">
                        <p class="font-medium text-gray-900">Donation Details:</p>
                        <p class="text-gray-500">Amount: ₹{{ donation.amount }}</p>
                        <p class="text-gray-500">Donor Name: {{ donation.donor_name }}</p>
                    </div>

                    <div class="flex flex-col gap-3 pt-2">
                        <button @click="payWithRazorpay" class="w-full inline-flex justify-center rounded-xl bg-primary-600 px-4 py-3 text-base font-medium text-white shadow-md hover:bg-primary-500 hindi-text">
                            भुगतान फिर से शुरू करें (Retry Payment)
                        </button>
                        <a href="/donate/checkout" class="w-full inline-flex justify-center rounded-xl border border-gray-300 bg-white px-4 py-3 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 hindi-text">
                            विवरण संपादित करें (Edit Details)
                        </a>
                    </div>
                </div>

                <!-- Loading / Redirecting state -->
                <div v-else class="space-y-6 py-6">
                    <div class="flex items-center justify-center">
                        <svg class="animate-spin h-12 w-12 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    
                    <h2 class="text-2xl font-bold text-gray-900 hindi-text">सुरक्षित भुगतान लोड हो रहा है...</h2>
                    <p class="text-sm text-gray-500 hindi-text">
                        कृपया प्रतीक्षा करें, हम आपको Razorpay भुगतान गेटवे से जोड़ रहे हैं।
                    </p>
                    
                    <div class="mt-4 p-5 bg-gray-50 rounded-xl border border-gray-200 text-left text-sm space-y-3">
                        <div class="flex justify-between border-b border-gray-200 pb-2">
                            <span class="text-gray-500">दान राशि (Amount):</span>
                            <span class="font-bold text-gray-900">₹{{ donation.amount }}</span>
                        </div>
                        <div class="flex justify-between pb-1">
                            <span class="text-gray-500">नाम (Name):</span>
                            <span class="font-medium text-gray-900">{{ donation.donor_name }}</span>
                        </div>
                        <div class="flex justify-between" v-if="donation.campaign">
                            <span class="text-gray-500">अभियान (Campaign):</span>
                            <span class="font-medium text-primary-600 truncate max-w-[200px]">{{ donation.campaign.title }}</span>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-center gap-2 text-xs text-gray-500">
                        <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        100% सुरक्षित 256-बिट एन्क्रिप्शन
                    </div>
                </div>

            </div>
        </div>
    </PublicLayout>
</template>
