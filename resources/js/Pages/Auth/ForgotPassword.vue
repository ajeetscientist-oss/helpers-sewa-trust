<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const form = useForm({
    email: '',
});

const submit = () => {
    form.post('/forgot-password');
};
</script>

<template>
    <AuthLayout title="पासवर्ड रीसेट">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">पासवर्ड भूल गए?</h2>
            <p class="mt-2 text-sm text-gray-500">
                चिंता न करें! अपना ईमेल डालें, हम आपको पासवर्ड रीसेट लिंक भेजेंगे।
            </p>
        </div>

        <!-- Status message -->
        <div v-if="$page.props.flash?.success" class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
            <p class="text-sm text-green-700">{{ $page.props.flash.success }}</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <label for="forgot_email" class="block text-sm font-medium text-gray-700">
                    ईमेल (Email)
                </label>
                <input
                    id="forgot_email"
                    v-model="form.email"
                    type="email"
                    required
                    class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-colors"
                    placeholder="आपका पंजीकृत ईमेल"
                />
                <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
            </div>

            <div>
                <button
                    type="submit"
                    :disabled="form.processing"
                    :class="{'opacity-50 cursor-not-allowed': form.processing}"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all hover:-translate-y-0.5"
                >
                    {{ form.processing ? 'भेज रहे हैं...' : 'रीसेट लिंक भेजें' }}
                </button>
            </div>
        </form>

        <div class="mt-6 text-center">
            <Link href="/login" class="text-sm font-medium text-primary-600 hover:text-primary-500 transition-colors">
                &larr; लॉगिन पर वापस जाएं
            </Link>
        </div>
    </AuthLayout>
</template>
