<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { UserCircleIcon, CheckCircleIcon } from '@heroicons/vue/24/outline';

const user = usePage().props.auth.user;
const status = usePage().props.status;

const form = useForm({
    first_name: user.first_name,
    last_name: user.last_name,
    email: user.email,
    phone: user.phone,
    city: user.city || '',
    district: user.district || '',
    state: user.state || '',
    pincode: user.pincode || '',
});

const submit = () => {
    form.patch(route('profile.update'));
};
</script>

<template>
    <DashboardLayout title="मेरी प्रोफ़ाइल">
        <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-zinc-900 shadow sm:rounded-lg overflow-hidden border border-gray-100 dark:border-zinc-800">
                <div class="p-6 sm:p-8 bg-gradient-to-r from-primary-50 to-white dark:from-primary-900/20 dark:to-zinc-900 border-b border-gray-100 dark:border-zinc-800">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-primary-100 dark:bg-primary-900/50 rounded-full flex items-center justify-center text-primary-600 dark:text-primary-400">
                            <UserCircleIcon class="w-10 h-10" />
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">प्रोफ़ाइल जानकारी</h2>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                अपने खाते की प्रोफ़ाइल जानकारी और ईमेल पता अपडेट करें।
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div v-if="status || $page.props.flash?.success" class="mb-6 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-xl p-4 flex items-start gap-3">
                        <CheckCircleIcon class="w-5 h-5 text-green-600 dark:text-green-400 mt-0.5 shrink-0" />
                        <div class="text-sm font-medium text-green-800 dark:text-green-300">
                            {{ status || $page.props.flash?.success }}
                        </div>
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- First Name -->
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">पहला नाम</label>
                                <input id="first_name" type="text" v-model="form.first_name" required
                                    class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm" />
                                <div v-if="form.errors.first_name" class="mt-1 text-sm text-red-600">{{ form.errors.first_name }}</div>
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">अंतिम नाम</label>
                                <input id="last_name" type="text" v-model="form.last_name" required
                                    class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm" />
                                <div v-if="form.errors.last_name" class="mt-1 text-sm text-red-600">{{ form.errors.last_name }}</div>
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">ईमेल</label>
                                <input id="email" type="email" v-model="form.email" required
                                    class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm" />
                                <div v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</div>
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">फ़ोन नंबर</label>
                                <input id="phone" type="text" v-model="form.phone" required
                                    class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm" />
                                <div v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</div>
                            </div>

                            <!-- City -->
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300">शहर</label>
                                <input id="city" type="text" v-model="form.city"
                                    class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm" />
                                <div v-if="form.errors.city" class="mt-1 text-sm text-red-600">{{ form.errors.city }}</div>
                            </div>

                            <!-- District -->
                            <div>
                                <label for="district" class="block text-sm font-medium text-gray-700 dark:text-gray-300">ज़िला</label>
                                <input id="district" type="text" v-model="form.district"
                                    class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm" />
                                <div v-if="form.errors.district" class="mt-1 text-sm text-red-600">{{ form.errors.district }}</div>
                            </div>

                            <!-- State -->
                            <div>
                                <label for="state" class="block text-sm font-medium text-gray-700 dark:text-gray-300">राज्य</label>
                                <input id="state" type="text" v-model="form.state"
                                    class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm" />
                                <div v-if="form.errors.state" class="mt-1 text-sm text-red-600">{{ form.errors.state }}</div>
                            </div>

                            <!-- Pincode -->
                            <div>
                                <label for="pincode" class="block text-sm font-medium text-gray-700 dark:text-gray-300">पिन कोड</label>
                                <input id="pincode" type="text" v-model="form.pincode"
                                    class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm" />
                                <div v-if="form.errors.pincode" class="mt-1 text-sm text-red-600">{{ form.errors.pincode }}</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 border-t border-gray-100 dark:border-zinc-800 pt-6">
                            <button type="submit" :disabled="form.processing"
                                class="inline-flex items-center justify-center rounded-xl bg-primary-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 transition disabled:opacity-50">
                                सहेजें (Save)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
