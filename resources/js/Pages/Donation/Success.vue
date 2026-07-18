<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { CheckCircleIcon } from '@heroicons/vue/24/solid';

defineProps({
    donation: Object,
});
</script>

<template>
    <Head title="दान के लिए धन्यवाद (Thank You)" />

    <PublicLayout>
        <div class="bg-gray-50 min-h-[70vh] flex items-center justify-center py-16 px-4 sm:px-6 lg:px-8">
            <div class="max-w-lg w-full bg-white p-8 sm:p-12 rounded-3xl shadow-xl text-center border border-gray-100">
                
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-green-100 mb-6">
                    <CheckCircleIcon class="h-12 w-12 text-green-500" aria-hidden="true" />
                </div>
                
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight hindi-text mb-2">दान के लिए धन्यवाद!</h1>
                <p class="text-lg text-gray-600 hindi-text">
                    {{ donation.is_anonymous ? 'गुमनाम दानकर्ता' : donation.donor_name }}, आपके ₹{{ donation.amount }} के बहुमूल्य योगदान के लिए हम आभारी हैं।
                </p>

                <div class="mt-8 bg-gray-50 rounded-xl p-6 border border-gray-100 text-left">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-4">रसीद विवरण (Receipt Details)</h3>
                    
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">रसीद संख्या (Receipt No):</dt>
                            <dd class="font-medium text-gray-900">{{ donation.receipt_number }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">दिनांक (Date):</dt>
                            <dd class="font-medium text-gray-900">{{ new Date(donation.donated_at).toLocaleDateString('hi-IN') }}</dd>
                        </div>
                        <div class="flex justify-between" v-if="donation.campaign">
                            <dt class="text-gray-500">अभियान (Campaign):</dt>
                            <dd class="font-medium text-primary-600">{{ donation.campaign.title }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-gray-200 pt-3 mt-3">
                            <dt class="font-bold text-gray-900">कुल राशि (Total Amount):</dt>
                            <dd class="font-bold text-gray-900 text-lg">₹{{ donation.amount }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                    <a :href="route('donate.receipt', donation.uuid)" target="_blank" class="inline-flex justify-center items-center rounded-xl bg-white px-6 py-3 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hindi-text">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        रसीद डाउनलोड करें
                    </a>
                    <Link href="/" class="inline-flex justify-center items-center rounded-xl bg-primary-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 hindi-text">
                        होम पेज पर जाएँ
                    </Link>
                </div>
                
                <p class="mt-8 text-xs text-gray-500 hindi-text">
                    आपके ईमेल पर दान की रसीद भेज दी गई है। (A receipt has been sent to your email.)
                </p>
            </div>
        </div>
    </PublicLayout>
</template>
