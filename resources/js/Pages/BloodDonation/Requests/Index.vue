<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { MapPinIcon, ClockIcon } from '@heroicons/vue/20/solid';

const props = defineProps({
    requests: Object,
});
</script>

<template>
    <Head title="सक्रिय रक्त अनुरोध - Helper Seva Trust" />

    <PublicLayout>
        <div class="bg-gray-50 py-12">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="md:flex md:items-center md:justify-between mb-8">
                    <div class="min-w-0 flex-1">
                        <h2 class="text-3xl font-bold leading-7 text-gray-900 sm:truncate sm:text-4xl sm:tracking-tight font-hindi">
                            सक्रिय रक्त अनुरोध
                        </h2>
                        <p class="mt-2 text-lg text-gray-600 font-hindi">जिन मरीजों को तत्काल रक्त की आवश्यकता है, उनकी सूची।</p>
                    </div>
                    <div class="mt-4 flex md:ml-4 md:mt-0">
                        <Link :href="route('blood-requests.create')" class="inline-flex items-center rounded-md bg-orange-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange-500">
                            नया अनुरोध दर्ज करें
                        </Link>
                    </div>
                </div>

                <div v-if="requests.data.length > 0" class="overflow-hidden bg-white shadow sm:rounded-md border border-gray-200">
                    <ul role="list" class="divide-y divide-gray-200">
                        <li v-for="request in requests.data" :key="request.id">
                            <Link :href="route('blood-requests.show', request.id)" class="block hover:bg-gray-50 transition-colors">
                                <div class="px-4 py-4 sm:px-6">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3 truncate">
                                            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700 font-bold">
                                                {{ request.blood_group }}
                                            </div>
                                            <p class="truncate text-lg font-medium text-gray-900">{{ request.patient_name }}</p>
                                        </div>
                                        <div class="ml-2 flex flex-shrink-0">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                                :class="{
                                                    'bg-red-100 text-red-800': request.urgency === 'critical',
                                                    'bg-orange-100 text-orange-800': request.urgency === 'urgent',
                                                    'bg-green-100 text-green-800': request.urgency === 'normal'
                                                }"
                                            >
                                                {{ request.urgency_label }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mt-2 sm:flex sm:justify-between">
                                        <div class="sm:flex sm:items-center text-sm text-gray-500 gap-4">
                                            <p class="flex items-center text-gray-600">
                                                <MapPinIcon class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                                {{ request.hospital_name }}, {{ request.city }}
                                            </p>
                                            <p class="mt-2 flex items-center text-gray-500 sm:mt-0 sm:ml-6">
                                                <strong>{{ request.units_required }}</strong>&nbsp;यूनिट चाहिए
                                            </p>
                                        </div>
                                        <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                            <ClockIcon class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                            <p>
                                                {{ request.time_ago }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </Link>
                        </li>
                    </ul>
                    
                    <!-- Pagination -->
                    <div class="border-t border-gray-200 bg-white px-4 py-3 sm:px-6 flex justify-center" v-if="requests.links && requests.links.length > 3">
                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                            <Link 
                                v-for="(link, k) in requests.links" 
                                :key="k"
                                :href="link.url || '#'"
                                class="relative inline-flex items-center px-4 py-2 text-sm font-semibold ring-1 ring-inset ring-gray-300 focus:z-20 focus:outline-offset-0"
                                :class="[
                                    link.active ? 'z-10 bg-orange-600 text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600' : 'text-gray-900 hover:bg-gray-50',
                                    !link.url ? 'pointer-events-none text-gray-400' : ''
                                ]"
                                v-html="link.label"
                            ></Link>
                        </nav>
                    </div>
                </div>
                
                <div v-else class="text-center py-16 bg-white rounded-lg shadow-sm border border-gray-200">
                    <h3 class="mt-2 text-sm font-semibold text-gray-900">कोई सक्रिय अनुरोध नहीं</h3>
                    <p class="mt-1 text-sm text-gray-500">वर्तमान में रक्त का कोई लंबित अनुरोध नहीं है।</p>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
