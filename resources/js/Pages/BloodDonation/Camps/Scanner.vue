<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { QrCodeIcon, UserIcon, ArrowPathIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    camp: Object
});

const form = useForm({
    donor_uuid: ''
});

const isScanning = ref(false);
const scanError = ref('');
let html5QrcodeScanner = null;

const onScanSuccess = (decodedText, decodedResult) => {
    // Expected format from Donor Card:
    // Helper Seva Trust - Blood Donor
    // Name: John Doe
    // Blood Group: O+
    // Donor ID: 1234-5678-uuid-here
    
    try {
        const idMatch = decodedText.match(/Donor ID:\s*([a-f0-9\-]+)/i);
        if (idMatch && idMatch[1]) {
            form.donor_uuid = idMatch[1];
            submitCheckIn();
        } else {
            scanError.value = "Invalid QR Code format. Please scan a valid Helper Seva Trust donor card.";
        }
    } catch (e) {
        scanError.value = "Failed to parse QR code.";
    }
};

const onScanFailure = (error) => {
    // Ignore frequent scan errors as it keeps trying
};

const initScanner = () => {
    if (typeof Html5QrcodeScanner === 'undefined') {
        scanError.value = "Scanner library not loaded. Please use manual entry.";
        return;
    }
    
    isScanning.value = true;
    html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { fps: 10, qrbox: {width: 250, height: 250} },
        /* verbose= */ false
    );
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
};

const stopScanner = () => {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear();
        html5QrcodeScanner = null;
    }
    isScanning.value = false;
};

const submitCheckIn = () => {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.pause();
    }
    
    form.post(route('blood-camps.check-in', props.camp.id), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            if (html5QrcodeScanner) {
                setTimeout(() => {
                    html5QrcodeScanner.resume();
                }, 2000);
            }
        },
        onError: () => {
            if (html5QrcodeScanner) html5QrcodeScanner.resume();
        }
    });
};

onMounted(() => {
    // Load script dynamically
    if (!document.getElementById('html5-qrcode-script')) {
        const script = document.createElement('script');
        script.id = 'html5-qrcode-script';
        script.src = 'https://unpkg.com/html5-qrcode';
        document.head.appendChild(script);
    }
});

onUnmounted(() => {
    stopScanner();
});
</script>

<template>
    <Head :title="`Scanner - ${camp.name}`" />

    <DashboardLayout>
        <div class="max-w-3xl mx-auto space-y-6">
            
            <div class="bg-white px-4 py-5 shadow sm:rounded-lg sm:px-6">
                <h2 class="text-xl font-bold font-hindi flex items-center gap-2">
                    <QrCodeIcon class="w-6 h-6 text-red-600" />
                    Rapid Check-In: {{ camp.name }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 font-hindi">
                    रक्तदाताओं को चेक-इन करने के लिए उनका डिजिटल डोनर कार्ड स्कैन करें या उनकी डोनर ID मैन्युअली दर्ज करें।
                </p>
            </div>

            <!-- Flash Messages -->
            <div v-if="$page.props.flash.success" class="rounded-md bg-green-50 p-4 border border-green-200">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
                    </div>
                </div>
            </div>
            
            <div v-if="$page.props.flash.error" class="rounded-md bg-red-50 p-4 border border-red-200">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">{{ $page.props.flash.error }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Scanner Section -->
                <div class="bg-white p-6 shadow sm:rounded-lg border border-gray-100 flex flex-col items-center">
                    <h3 class="text-lg font-bold mb-4">QR Code Scanner</h3>
                    
                    <div v-if="scanError" class="text-red-500 text-sm mb-4 bg-red-50 p-2 rounded w-full text-center">
                        {{ scanError }}
                    </div>

                    <div id="reader" class="w-full max-w-sm rounded-xl overflow-hidden border-2 border-dashed border-gray-300"></div>

                    <button v-if="!isScanning" @click="initScanner" class="mt-6 inline-flex items-center gap-2 px-4 py-2 bg-gray-900 text-white rounded-lg font-bold hover:bg-gray-800">
                        <QrCodeIcon class="w-5 h-5" /> Start Camera
                    </button>
                    <button v-else @click="stopScanner" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-red-100 text-red-700 rounded-lg font-bold hover:bg-red-200">
                        Stop Camera
                    </button>
                </div>

                <!-- Manual Entry Section -->
                <div class="bg-white p-6 shadow sm:rounded-lg border border-gray-100">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <UserIcon class="w-5 h-5 text-gray-500" />
                        Manual Entry
                    </h3>
                    
                    <form @submit.prevent="submitCheckIn" class="space-y-4">
                        <div>
                            <label for="donor_id" class="block text-sm font-medium leading-6 text-gray-900">Donor ID (UUID)</label>
                            <div class="mt-2">
                                <input type="text" v-model="form.donor_uuid" id="donor_id" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-red-600 sm:text-sm sm:leading-6" placeholder="e.g. 123e4567-e89b-12d3-a456-426614174000">
                            </div>
                            <p class="mt-1 text-sm text-red-600" v-if="form.errors.donor_uuid">{{ form.errors.donor_uuid }}</p>
                        </div>

                        <button type="submit" :disabled="form.processing" class="flex w-full justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 disabled:opacity-50">
                            <span v-if="form.processing" class="flex items-center gap-2">
                                <ArrowPathIcon class="w-4 h-4 animate-spin" /> Processing...
                            </span>
                            <span v-else>Check In Donor</span>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Camp Stats Widget -->
            <div class="bg-gradient-to-r from-red-600 to-red-800 rounded-xl shadow-lg p-6 text-white grid grid-cols-3 divide-x divide-white/20 text-center">
                <div>
                    <p class="text-xs uppercase font-bold text-red-200 tracking-wider">Target</p>
                    <p class="text-3xl font-black mt-1">{{ camp.target_donors }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase font-bold text-red-200 tracking-wider">Checked In</p>
                    <p class="text-3xl font-black mt-1">{{ camp.actual_donors }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase font-bold text-red-200 tracking-wider">Units Collected</p>
                    <p class="text-3xl font-black mt-1">{{ camp.units_collected }}</p>
                </div>
            </div>
            
        </div>
    </DashboardLayout>
</template>

<style>
/* Override default styles from html5-qrcode to make it look nicer */
#reader__dashboard_section_csr span {
    color: red !important;
}
#reader {
    border: none !important;
}
</style>
