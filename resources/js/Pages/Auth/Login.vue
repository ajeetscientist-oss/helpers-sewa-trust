<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AuthLayout title="लॉगिन करें">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">लॉगिन करें</h2>
            <p class="mt-2 text-sm text-gray-500">अपने खाते में साइन इन करें</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                    ईमेल (Email) / फ़ोन (Phone)
                </label>
                <div class="mt-1">
                    <input
                        id="email"
                        v-model="form.email"
                        type="text"
                        autocomplete="email"
                        required
                        class="appearance-none block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-colors"
                        placeholder="आपका ईमेल या फ़ोन नंबर"
                    />
                </div>
                <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    पासवर्ड (Password)
                </label>
                <div class="mt-1">
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="appearance-none block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-colors"
                        placeholder="••••••••"
                    />
                </div>
                <p v-if="form.errors.password" class="mt-2 text-sm text-red-600">{{ form.errors.password }}</p>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input
                        id="remember"
                        v-model="form.remember"
                        type="checkbox"
                        class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded"
                    />
                    <label for="remember" class="ml-2 block text-sm text-gray-700">
                        मुझे याद रखें
                    </label>
                </div>

                <div class="text-sm">
                    <Link href="/forgot-password" class="font-medium text-primary-600 hover:text-primary-500 transition-colors">
                        पासवर्ड भूल गए?
                    </Link>
                </div>
            </div>

            <div>
                <button
                    type="submit"
                    :disabled="form.processing"
                    :class="{'opacity-50 cursor-not-allowed': form.processing}"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all hover:-translate-y-0.5"
                >
                    <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ form.processing ? 'प्रतीक्षा करें...' : 'लॉगिन करें' }}
                </button>
            </div>
        </form>

        <div class="mt-6">
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">या</span>
                </div>
            </div>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    अभी तक खाता नहीं है?
                    <Link href="/register" class="font-medium text-primary-600 hover:text-primary-500 transition-colors">
                        पंजीकरण करें (Register)
                    </Link>
                </p>
            </div>
        </div>
    </AuthLayout>
</template>
