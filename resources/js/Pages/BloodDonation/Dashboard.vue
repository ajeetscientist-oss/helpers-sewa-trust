<script setup>
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Switch } from '@headlessui/vue';
import { HeartIcon, ClockIcon, MapPinIcon } from '@heroicons/vue/24/outline';
import DigitalDonorCard from '@/Components/BloodDonation/DigitalDonorCard.vue';

const props = defineProps({
    donor: Object,
});

const toggleAvailability = (value) => {
    router.post(route('donor.availability'), { is_available: value }, {
        preserveScroll: true,
        preserveState: true,
    });
};
</script>

<template>
    <Head title="रक्तदाता डैशबोर्ड - Helper Seva Trust" />

    <DashboardLayout>
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight font-hindi">
                    रक्तदाता डैशबोर्ड
                </h2>
                <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
                    <div class="mt-2 flex items-center text-sm text-gray-500 font-hindi">
                        <HeartIcon class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" aria-hidden="true" />
                        रक्त समूह: <strong class="ml-1 text-red-600">{{ donor.data.blood_group_label }}</strong>
                    </div>
                    <div class="mt-2 flex items-center text-sm text-gray-500 font-hindi">
                        <MapPinIcon class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" aria-hidden="true" />
                        {{ donor.data.city }}, {{ donor.data.district }}
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Main Content Area -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Status Card -->
                <div class="overflow-hidden rounded-lg bg-white shadow border border-gray-100">
                    <div class="p-6">
                        <div class="sm:flex sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-base font-semibold leading-6 text-gray-900 font-hindi">आपकी उपलब्धता स्थिति (Availability Status)</h3>
                                <div class="mt-2 max-w-xl text-sm text-gray-500 font-hindi">
                                    <p v-if="donor.data.is_available">
                                        आप वर्तमान में <strong class="text-green-600">उपलब्ध</strong> हैं। जरूरत पड़ने पर लोग आपसे संपर्क कर सकते हैं।
                                    </p>
                                    <p v-else>
                                        आप वर्तमान में <strong class="text-gray-600">अनुपलब्ध</strong> हैं। आपका नाम खोज सूची में नहीं दिखेगा।
                                    </p>
                                </div>
                            </div>
                            <div class="mt-5 sm:ml-6 sm:mt-0 sm:flex-shrink-0">
                                <Switch
                                    :model-value="donor.data.is_available"
                                    @update:model-value="toggleAvailability"
                                    :class="[donor.data.is_available ? 'bg-orange-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2']"
                                >
                                    <span class="sr-only">उपलब्धता बदलें</span>
                                    <span aria-hidden="true" :class="[donor.data.is_available ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                </Switch>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Past Donations -->
                <div class="overflow-hidden rounded-lg bg-white shadow border border-gray-100">
                    <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 font-hindi">आपका रक्तदान इतिहास</h3>
                    </div>
                    <div class="p-6">
                        <div v-if="donor.data.total_donations > 0" class="text-center">
                            <HeartIcon class="mx-auto h-12 w-12 text-red-500" />
                            <h3 class="mt-2 text-2xl font-bold text-gray-900">{{ donor.data.total_donations }} बार</h3>
                            <p class="mt-1 text-sm text-gray-500 font-hindi">आपने रक्तदान किया है। आप एक सच्चे नायक हैं!</p>
                            
                            <p v-if="donor.data.last_donation_date" class="mt-4 text-sm text-gray-600 font-hindi flex items-center justify-center gap-1">
                                <ClockIcon class="w-4 h-4" /> 
                                अंतिम रक्तदान: {{ donor.data.last_donation_date }}
                            </p>
                        </div>
                        <div v-else class="text-center py-6">
                            <HeartIcon class="mx-auto h-12 w-12 text-gray-300" />
                            <h3 class="mt-2 text-sm font-semibold text-gray-900 font-hindi">कोई रक्तदान इतिहास नहीं</h3>
                            <p class="mt-1 text-sm text-gray-500 font-hindi">आपने Helper Seva Trust के माध्यम से अभी तक रक्तदान दर्ज नहीं किया है।</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Digital Donor Card -->
                <DigitalDonorCard :donor="donor.data" :badges="donor.data.badges || []" />
                
                <!-- Info Card -->
                <div class="overflow-hidden rounded-lg bg-orange-50 shadow-sm ring-1 ring-orange-200">
                    <div class="p-6">
                        <h3 class="text-sm font-medium text-orange-800 font-hindi">रक्तदान के नियम</h3>
                        <ul class="mt-4 space-y-3 text-sm text-orange-700 font-hindi list-disc pl-5">
                            <li>दो रक्तदान के बीच कम से कम 90 दिनों का अंतर होना चाहिए।</li>
                            <li>रक्तदान से पहले अच्छी नींद लें और पौष्टिक भोजन करें।</li>
                            <li>अस्वस्थ महसूस होने पर अपनी उपलब्धता को 'अनुपलब्ध' करें।</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
