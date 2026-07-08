<script setup>
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { PlusIcon } from '@heroicons/vue/20/solid';

const props = defineProps({
    requests: Object,
});
</script>

<template>
    <Head title="मेरे रक्त अनुरोध - Helper Seva Trust" />

    <DashboardLayout>
        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <div class="sm:flex-auto">
                <h1 class="text-2xl font-semibold leading-6 text-gray-900 font-hindi">मेरे रक्त अनुरोध</h1>
                <p class="mt-2 text-sm text-gray-700 font-hindi">आपके द्वारा दर्ज किए गए सभी रक्त अनुरोधों की सूची।</p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <Link :href="route('blood-requests.create')" class="block rounded-md bg-orange-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600">
                    नया अनुरोध करें
                </Link>
            </div>
        </div>

        <div class="mt-8 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6 font-hindi">मरीज़ / अस्पताल</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 font-hindi">रक्त समूह</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 font-hindi">आवश्यक यूनिट</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 font-hindi">स्थिति</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 font-hindi">दर्ज किया</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">देखें</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr v-for="request in requests.data" :key="request.id">
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                        <div class="font-medium text-gray-900">{{ request.patient_name }}</div>
                                        <div class="text-gray-500">{{ request.hospital_name }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-bold text-red-800">
                                            {{ request.blood_group }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ request.units_fulfilled }} / {{ request.units_required }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                            :class="{
                                                'bg-yellow-100 text-yellow-800': request.status === 'pending',
                                                'bg-blue-100 text-blue-800': request.status === 'partially_fulfilled',
                                                'bg-green-100 text-green-800': request.status === 'fulfilled'
                                            }"
                                        >
                                            {{ request.status_label }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ request.created_at }}
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <Link :href="route('blood-requests.show', request.id)" class="text-orange-600 hover:text-orange-900 font-hindi">देखें<span class="sr-only">, {{ request.patient_name }}</span></Link>
                                    </td>
                                </tr>
                                <tr v-if="requests.data.length === 0">
                                    <td colspan="6" class="px-3 py-8 text-center text-sm text-gray-500 font-hindi">
                                        आपने अभी तक कोई रक्त अनुरोध दर्ज नहीं किया है।
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="mt-4 flex justify-end" v-if="requests.links && requests.links.length > 3">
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
    </DashboardLayout>
</template>
