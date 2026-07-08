<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { 
    ExclamationCircleIcon,
    ClockIcon,
    MapPinIcon,
    UserIcon,
    BuildingOfficeIcon,
    PhoneIcon,
    ShareIcon
} from '@heroicons/vue/20/solid';

const props = defineProps({
    bloodRequest: Object,
});

const copyLink = () => {
    navigator.clipboard.writeText(window.location.href);
    alert('लिंक कॉपी हो गया (Link copied to clipboard)');
};
</script>

<template>
    <Head :title="`रक्त का अनुरोध - ${bloodRequest.data.patient_name} - Helper Seva Trust`" />

    <PublicLayout>
        <div class="bg-gray-50 py-12">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                
                <div class="mb-6 flex items-center justify-between">
                    <Link :href="route('blood-requests.index')" class="text-sm font-medium text-orange-600 hover:text-orange-500 font-hindi">
                        &larr; सभी अनुरोध देखें (Back to all requests)
                    </Link>
                </div>

                <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 border border-gray-200">
                    <!-- Header -->
                    <div class="border-b border-gray-200 bg-white px-4 py-5 sm:px-6">
                        <div class="flex flex-wrap items-center justify-between sm:flex-nowrap">
                            <div class="ml-4 mt-2">
                                <h3 class="text-xl font-bold leading-6 text-gray-900 font-hindi">
                                    रक्त का अनुरोध (Blood Request)
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    दर्ज किया गया: {{ bloodRequest.data.created_at }} ({{ bloodRequest.data.time_ago }})
                                </p>
                            </div>
                            <div class="ml-4 mt-2 flex flex-shrink-0">
                                <button type="button" @click="copyLink" class="relative inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                    <ShareIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                                    शेयर करें
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="px-4 py-5 sm:p-0">
                        <dl class="sm:divide-y sm:divide-gray-200">
                            
                            <!-- Key Info (Blood & Urgency) -->
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 bg-orange-50/50">
                                <dt class="text-sm font-medium text-gray-500 flex items-center gap-2">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-red-100">
                                        <span class="text-lg font-bold text-red-700">{{ bloodRequest.data.blood_group }}</span>
                                    </div>
                                    रक्त समूह / यूनिट
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0 flex items-center text-lg font-semibold">
                                    {{ bloodRequest.data.blood_group_label }} — {{ bloodRequest.data.units_required }} यूनिट चाहिए
                                </dd>
                            </div>

                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500 font-hindi">स्थिति / तत्कालता (Urgency)</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0 flex gap-2">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                        :class="{
                                            'bg-yellow-100 text-yellow-800': bloodRequest.data.status === 'pending',
                                            'bg-blue-100 text-blue-800': bloodRequest.data.status === 'partially_fulfilled',
                                            'bg-green-100 text-green-800': bloodRequest.data.status === 'fulfilled'
                                        }"
                                    >
                                        {{ bloodRequest.data.status_label }}
                                    </span>
                                    <span class="font-bold">{{ bloodRequest.data.urgency_label }}</span>
                                </dd>
                            </div>

                            <!-- Patient Info -->
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500 flex items-center gap-2 font-hindi">
                                    <UserIcon class="w-4 h-4 text-gray-400" /> मरीज़ का नाम
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0 font-medium">
                                    {{ bloodRequest.data.patient_name }}
                                </dd>
                            </div>

                            <!-- Hospital Info -->
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500 flex items-center gap-2 font-hindi">
                                    <BuildingOfficeIcon class="w-4 h-4 text-gray-400" /> अस्पताल
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                    <strong>{{ bloodRequest.data.hospital_name }}</strong><br>
                                    <span class="text-gray-600" v-if="bloodRequest.data.hospital_address">{{ bloodRequest.data.hospital_address }}<br></span>
                                    {{ bloodRequest.data.city }}, {{ bloodRequest.data.district }}
                                </dd>
                            </div>

                            <!-- Contact Info -->
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 bg-green-50/30">
                                <dt class="text-sm font-medium text-gray-500 flex items-center gap-2 font-hindi">
                                    <PhoneIcon class="w-4 h-4 text-green-600" /> संपर्क व्यक्ति
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                    <strong>{{ bloodRequest.data.contact_name }}</strong><br>
                                    <a :href="'tel:' + bloodRequest.data.contact_phone" class="text-orange-600 font-bold hover:underline text-lg">
                                        {{ bloodRequest.data.contact_phone }}
                                    </a>
                                </dd>
                            </div>

                            <!-- Notes -->
                            <div v-if="bloodRequest.data.notes" class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500 font-hindi">अन्य जानकारी</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0 bg-gray-50 p-3 rounded border border-gray-100">
                                    {{ bloodRequest.data.notes }}
                                </dd>
                            </div>

                        </dl>
                    </div>

                    <!-- Call to Action -->
                    <div class="bg-gray-50 px-4 py-6 sm:px-6 border-t border-gray-200 text-center">
                        <p class="text-gray-600 mb-4 font-hindi">यदि आप यह रक्त समूह देने में सक्षम हैं, तो कृपया तुरंत ऊपर दिए गए नंबर पर संपर्क करें।</p>
                        <a :href="'tel:' + bloodRequest.data.contact_phone" class="inline-flex items-center justify-center rounded-md bg-red-600 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-red-500">
                            <PhoneIcon class="-ml-0.5 mr-2 h-5 w-5" aria-hidden="true" />
                            कॉल करें (Call Now)
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </PublicLayout>
</template>
