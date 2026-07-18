<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthLayout from '@/Layouts/AuthLayout.vue';
import { HeartIcon, MapPinIcon } from '@heroicons/vue/24/solid';

const form = useForm({
    blood_group: '',
    date_of_birth: '',
    weight: '',
    city: '',
    district: '',
    state: '',
    pincode: '',
    latitude: null,
    longitude: null,
});

const isLocating = ref(false);
const locationError = ref('');

const getLocation = async () => {
    isLocating.value = true;
    locationError.value = '';

    const tryGeocodingFallback = async () => {
        if (!form.city && !form.district) {
            locationError.value = 'ऑटोमैटिक लोकेशन ब्लॉक है (या सुरक्षित HTTPS कनेक्शन की आवश्यकता है)। कृपया शहर या जिला भरें ताकि हम उसे मैप कर सकें।';
            isLocating.value = false;
            return;
        }
        
        try {
            const query = encodeURIComponent(`${form.city}, ${form.district || ''}, ${form.state}, India`);
            const response = await fetch(`https://nominatim.openstreetmap.org/search?q=${query}&format=json&limit=1`);
            const data = await response.json();
            if (data && data.length > 0) {
                form.latitude = parseFloat(data[0].lat);
                form.longitude = parseFloat(data[0].lon);
                locationError.value = '';
            } else {
                locationError.value = 'आपके द्वारा दर्ज किए गए शहर/गाँव की लोकेशन नहीं मिल सकी।';
            }
        } catch (e) {
            locationError.value = 'लोकेशन सर्वर से संपर्क करने में त्रुटि हुई।';
        } finally {
            isLocating.value = false;
        }
    };

    if (!navigator.geolocation) {
        await tryGeocodingFallback();
        return;
    }

    navigator.geolocation.getCurrentPosition(
        (position) => {
            form.latitude = position.coords.latitude;
            form.longitude = position.coords.longitude;
            isLocating.value = false;
        },
        async (error) => {
            await tryGeocodingFallback();
        },
        { enableHighAccuracy: true, timeout: 5000 }
    );
};

const submit = () => {
    form.post(route('donor.store'));
};

const bloodGroups = [
    { value: 'A+', label: 'A+ (ए पॉजिटिव)' },
    { value: 'A-', label: 'A- (ए नेगेटिव)' },
    { value: 'B+', label: 'B+ (बी पॉजिटिव)' },
    { value: 'B-', label: 'B- (बी नेगेटिव)' },
    { value: 'O+', label: 'O+ (ओ पॉजिटिव)' },
    { value: 'O-', label: 'O- (ओ नेगेटिव)' },
    { value: 'AB+', label: 'AB+ (एबी पॉजिटिव)' },
    { value: 'AB-', label: 'AB- (एबी नेगेटिव)' },
];
</script>

<template>
    <Head title="रक्तदाता पंजीकरण - Helper Seva Trust" />

    <AuthLayout>
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="flex justify-center">
                <div class="rounded-full bg-red-100 p-3">
                    <HeartIcon class="w-8 h-8 text-red-600" />
                </div>
            </div>
            <h2 class="mt-4 text-center text-2xl font-bold leading-9 tracking-tight text-gray-900 font-hindi">
                रक्तदाता पंजीकरण
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600 font-hindi">
                रक्तदान कर किसी का जीवन बचाएं। यह फॉर्म भरकर समुदाय से जुड़ें।
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-xl">
            <div class="bg-white px-6 py-8 shadow sm:rounded-lg sm:px-12 border border-gray-100">
                <form class="space-y-6" @submit.prevent="submit">
                    
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Blood Group -->
                        <div class="sm:col-span-2">
                            <label for="blood_group" class="block text-sm font-medium leading-6 text-gray-900">रक्त समूह (Blood Group) <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <select id="blood_group" v-model="form.blood_group" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6">
                                    <option value="" disabled>चुनें (Select)</option>
                                    <option v-for="bg in bloodGroups" :key="bg.value" :value="bg.value">{{ bg.label }}</option>
                                </select>
                            </div>
                            <p v-if="form.errors.blood_group" class="mt-2 text-sm text-red-600">{{ form.errors.blood_group }}</p>
                        </div>

                        <!-- Date of Birth -->
                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium leading-6 text-gray-900">जन्म तिथि <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <input id="date_of_birth" v-model="form.date_of_birth" type="date" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.date_of_birth" class="mt-2 text-sm text-red-600">{{ form.errors.date_of_birth }}</p>
                            <p class="mt-1 text-xs text-gray-500">आयु 18 वर्ष से अधिक होनी चाहिए</p>
                        </div>

                        <!-- Weight -->
                        <div>
                            <label for="weight" class="block text-sm font-medium leading-6 text-gray-900">वजन (Weight in kg)</label>
                            <div class="mt-2">
                                <input id="weight" v-model="form.weight" type="number" step="0.1" min="45" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.weight" class="mt-2 text-sm text-red-600">{{ form.errors.weight }}</p>
                            <p class="mt-1 text-xs text-gray-500">कम से कम 45 kg</p>
                        </div>

                        <!-- State -->
                        <div>
                            <label for="state" class="block text-sm font-medium leading-6 text-gray-900">राज्य (State) <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <input id="state" v-model="form.state" type="text" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.state" class="mt-2 text-sm text-red-600">{{ form.errors.state }}</p>
                        </div>

                        <!-- District -->
                        <div>
                            <label for="district" class="block text-sm font-medium leading-6 text-gray-900">जिला (District) <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <input id="district" v-model="form.district" type="text" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.district" class="mt-2 text-sm text-red-600">{{ form.errors.district }}</p>
                        </div>

                        <!-- City -->
                        <div>
                            <label for="city" class="block text-sm font-medium leading-6 text-gray-900">शहर / गाँव (City) <span class="text-red-500">*</span></label>
                            <div class="mt-2">
                                <input id="city" v-model="form.city" type="text" required class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.city" class="mt-2 text-sm text-red-600">{{ form.errors.city }}</p>
                        </div>

                        <!-- Pincode -->
                        <div>
                            <label for="pincode" class="block text-sm font-medium leading-6 text-gray-900">पिनकोड (Pincode)</label>
                            <div class="mt-2">
                                <input id="pincode" v-model="form.pincode" type="text" maxlength="6" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6" />
                            </div>
                            <p v-if="form.errors.pincode" class="mt-2 text-sm text-red-600">{{ form.errors.pincode }}</p>
                        </div>
                        
                        <!-- Location/GPS -->
                        <div class="sm:col-span-2 bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <label class="block text-sm font-medium leading-6 text-gray-900 mb-2">सटीक लोकेशन (Optional for better matching)</label>
                            <p class="text-xs text-gray-500 mb-4">आस-पास के मरीजों को आपकी लोकेशन के आधार पर सूचना दी जाएगी (आपकी प्राइवेसी सुरक्षित रहेगी)।</p>
                            
                            <div class="flex items-center gap-4">
                                <button type="button" @click="getLocation" :disabled="isLocating" class="inline-flex items-center gap-2 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 disabled:opacity-50 transition-colors">
                                    <MapPinIcon class="w-5 h-5" :class="isLocating ? 'animate-pulse text-gray-400' : 'text-orange-500'" />
                                    {{ isLocating ? 'खोज रहा है...' : 'लाइव लोकेशन लें (Get Location)' }}
                                </button>
                                <div v-if="form.latitude && form.longitude" class="text-sm text-green-600 font-medium flex items-center gap-1">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    लोकेशन सुरक्षित कर ली गई है
                                </div>
                            </div>
                            <p v-if="locationError" class="mt-2 text-sm text-red-600">{{ locationError }}</p>
                            <p v-if="form.errors.latitude" class="mt-2 text-sm text-red-600">{{ form.errors.latitude }}</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <button type="submit" :disabled="form.processing" class="flex w-full justify-center rounded-md bg-red-600 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 transition-colors">
                            {{ form.processing ? 'पंजीकरण हो रहा है...' : 'पंजीकरण करें (Register as Donor)' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthLayout>
</template>
