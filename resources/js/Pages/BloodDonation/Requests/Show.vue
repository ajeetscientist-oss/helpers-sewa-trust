<script setup>
import { computed } from 'vue';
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

const whatsappShareUrl = computed(() => {
    const req = props.bloodRequest.data;
    const shareText = `🚨 *आपातकालीन रक्त आवश्यकता (Emergency Blood Request)* 🚨\n\n*मरीज का नाम:* ${req.patient_name}\n*रक्त समूह (Blood Group):* *${req.blood_group}*\n*यूनिट की आवश्यकता:* ${req.units_required} यूनिट\n*अस्पताल:* ${req.hospital_name}\n*शहर:* ${req.city}\n*संपर्क व्यक्ति:* ${req.contact_name} (${req.contact_phone})\n\nअधिक जानकारी और रक्तदान दर्ज करने के लिए यहाँ जाएँ:\n${window.location.href}\n\nकृपया इसे अपने ग्रुप में शेयर करें और किसी की जान बचाने में मदद करें! 🙏`;
    return `https://api.whatsapp.com/send?text=${encodeURIComponent(shareText)}`;
});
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
                            <div class="ml-4 mt-2 flex flex-shrink-0 gap-2">
                                <button type="button" @click="copyLink" class="relative inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                    <ShareIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                                    लिंक कॉपी
                                </button>
                                <a :href="whatsappShareUrl" target="_blank" class="relative inline-flex items-center rounded-md bg-emerald-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 transition-all">
                                    <svg class="-ml-0.5 mr-1.5 h-5 w-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    WhatsApp शेयर
                                </a>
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
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                            <a :href="'tel:' + bloodRequest.data.contact_phone" class="inline-flex items-center justify-center rounded-md bg-red-600 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-red-500 w-full sm:w-auto">
                                <PhoneIcon class="-ml-0.5 mr-2 h-5 w-5" aria-hidden="true" />
                                कॉल करें (Call Now)
                            </a>
                            <a :href="'https://wa.me/91' + bloodRequest.data.contact_phone + '?text=नमस्कार, मुझे पता चला कि ' + bloodRequest.data.hospital_name + ' में ' + bloodRequest.data.blood_group + ' रक्त की आवश्यकता है। मैं रक्तदान करना चाहता हूँ।'" 
                               target="_blank"
                               class="inline-flex items-center justify-center rounded-md bg-green-600 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-green-500 w-full sm:w-auto">
                                <svg class="-ml-0.5 mr-2 h-5 w-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                WhatsApp
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </PublicLayout>
</template>
