<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { BuildingOffice2Icon, EnvelopeIcon, PhoneIcon } from '@heroicons/vue/24/outline';

const form = useForm({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
});

const successMessage = ref(null);

const submit = () => {
    form.post(route('contact.store'), {
        preserveScroll: true,
        onSuccess: (page) => {
            form.reset();
            successMessage.value = page.props.flash?.success || 'आपका संदेश सफलतापूर्वक भेज दिया गया है। (Your message has been sent successfully.)';
            setTimeout(() => { successMessage.value = null; }, 5000);
        },
    });
};
</script>

<template>
    <Head title="संपर्क करें (Contact Us)" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="bg-primary-900 py-16 sm:py-24 relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute inset-0 bg-gradient-to-r from-primary-900 to-transparent mix-blend-multiply"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl hindi-text drop-shadow-md">संपर्क करें (Contact Us)</h2>
                <p class="mt-4 text-lg leading-8 text-primary-100 hindi-text max-w-2xl mx-auto">
                    आपके सुझाव, सवाल या किसी भी प्रकार की सहायता के लिए हम हमेशा उपलब्ध हैं।
                </p>
            </div>
        </div>

        <div class="bg-gray-50 py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                
                <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 lg:max-w-none lg:grid-cols-2">
                    
                    <!-- Contact Info -->
                    <div class="bg-white rounded-3xl p-10 shadow-sm border border-gray-100 h-fit lg:sticky lg:top-24">
                        <h3 class="text-2xl font-bold tracking-tight text-gray-900 hindi-text mb-8">हमसे जुड़ें</h3>
                        <p class="text-base leading-7 text-gray-600 hindi-text mb-8">
                            हेल्पर सेवा ट्रस्ट के कार्यों में सहयोग देने, रक्तदान के लिए, या किसी भी अन्य जानकारी के लिए आप नीचे दिए गए माध्यमों से संपर्क कर सकते हैं।
                        </p>
                        <dl class="space-y-8 text-base leading-7 text-gray-600">
                            <div class="flex gap-x-4">
                                <dt class="flex-none">
                                    <span class="sr-only">Address</span>
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-50">
                                        <BuildingOffice2Icon class="h-6 w-6 text-primary-600" aria-hidden="true" />
                                    </div>
                                </dt>
                                <dd class="hindi-text flex flex-col justify-center">
                                    <span class="font-semibold text-gray-900 mb-1">कार्यालय का पता</span>
                                    <span>हेल्पर सेवा ट्रस्ट, मुख्य कार्यालय</span><br>
                                    <span>जयपुर, राजस्थान, भारत</span>
                                </dd>
                            </div>
                            <div class="flex gap-x-4">
                                <dt class="flex-none">
                                    <span class="sr-only">Telephone</span>
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-50">
                                        <PhoneIcon class="h-6 w-6 text-primary-600" aria-hidden="true" />
                                    </div>
                                </dt>
                                <dd class="hindi-text flex flex-col justify-center">
                                    <span class="font-semibold text-gray-900 mb-1">फ़ोन / WhatsApp</span>
                                    <a class="hover:text-gray-900" href="tel:+919876543210">+91 98765 43210</a>
                                </dd>
                            </div>
                            <div class="flex gap-x-4">
                                <dt class="flex-none">
                                    <span class="sr-only">Email</span>
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-50">
                                        <EnvelopeIcon class="h-6 w-6 text-primary-600" aria-hidden="true" />
                                    </div>
                                </dt>
                                <dd class="hindi-text flex flex-col justify-center">
                                    <span class="font-semibold text-gray-900 mb-1">ईमेल</span>
                                    <a class="hover:text-gray-900" href="mailto:contact@helpersewatrust.org">contact@helpersewatrust.org</a>
                                </dd>
                            </div>
                        </dl>
                        
                        <!-- Embedded Map -->
                        <div class="mt-10 pt-10 border-t border-gray-100">
                            <div class="w-full h-48 bg-gray-200 rounded-xl overflow-hidden relative">
                                <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400">
                                    <MapPinIcon class="h-8 w-8 mb-2" />
                                    <span class="text-sm font-medium hindi-text">नक्शा यहाँ प्रदर्शित होगा</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="bg-white rounded-3xl p-10 shadow-xl shadow-primary-900/5 ring-1 ring-gray-200">
                        <h3 class="text-2xl font-bold tracking-tight text-gray-900 hindi-text mb-2">संदेश भेजें</h3>
                        <p class="text-sm text-gray-500 hindi-text mb-8">अपने सवाल या सुझाव हमें भेजें, हम जल्द ही आपसे संपर्क करेंगे।</p>

                        <!-- Success Alert -->
                        <div v-if="successMessage" class="mb-8 rounded-xl bg-green-50 p-4 border border-green-200">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800 hindi-text">{{ successMessage }}</p>
                                </div>
                            </div>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold leading-6 text-gray-900 hindi-text">पूरा नाम <span class="text-red-500">*</span></label>
                                <div class="mt-2.5">
                                    <input v-model="form.name" type="text" id="name" autocomplete="name" required class="block w-full rounded-xl border-0 px-3.5 py-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 bg-gray-50/50">
                                    <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                                <div>
                                    <label for="email" class="block text-sm font-semibold leading-6 text-gray-900 hindi-text">ईमेल (Email)</label>
                                    <div class="mt-2.5">
                                        <input v-model="form.email" type="email" id="email" autocomplete="email" class="block w-full rounded-xl border-0 px-3.5 py-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 bg-gray-50/50">
                                        <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
                                    </div>
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-semibold leading-6 text-gray-900 hindi-text">फ़ोन नंबर (Phone)</label>
                                    <div class="mt-2.5">
                                        <input v-model="form.phone" type="tel" id="phone" autocomplete="tel" class="block w-full rounded-xl border-0 px-3.5 py-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 bg-gray-50/50">
                                        <p v-if="form.errors.phone" class="mt-2 text-sm text-red-600">{{ form.errors.phone }}</p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-semibold leading-6 text-gray-900 hindi-text">विषय (Subject) <span class="text-red-500">*</span></label>
                                <div class="mt-2.5">
                                    <input v-model="form.subject" type="text" id="subject" required class="block w-full rounded-xl border-0 px-3.5 py-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 bg-gray-50/50">
                                    <p v-if="form.errors.subject" class="mt-2 text-sm text-red-600">{{ form.errors.subject }}</p>
                                </div>
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-semibold leading-6 text-gray-900 hindi-text">संदेश (Message) <span class="text-red-500">*</span></label>
                                <div class="mt-2.5">
                                    <textarea v-model="form.message" id="message" rows="5" required class="block w-full rounded-xl border-0 px-3.5 py-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6 bg-gray-50/50"></textarea>
                                    <p v-if="form.errors.message" class="mt-2 text-sm text-red-600">{{ form.errors.message }}</p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-100">
                                <button type="submit" :disabled="form.processing" class="block w-full rounded-xl bg-primary-600 px-3.5 py-4 text-center text-sm font-bold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 transition-colors disabled:opacity-70 hindi-text tracking-wide">
                                    <span v-if="form.processing">भेजा जा रहा है...</span>
                                    <span v-else>संदेश भेजें (Send Message)</span>
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </PublicLayout>
</template>
