<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    register_as: 'member',
});

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AuthLayout title="पंजीकरण करें">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">पंजीकरण करें</h2>
            <p class="mt-2 text-sm text-gray-500">समाज सेवा में अपना योगदान दें</p>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <!-- Register As -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">मैं बनना चाहता/चाहती हूँ</label>
                <div class="grid grid-cols-3 gap-3">
                    <label
                        v-for="option in [
                            { value: 'member', label: 'सदस्य', icon: '👤' },
                            { value: 'blood_donor', label: 'रक्तदाता', icon: '🩸' },
                            { value: 'volunteer', label: 'स्वयंसेवक', icon: '🤝' },
                        ]"
                        :key="option.value"
                        :class="[
                            form.register_as === option.value
                                ? 'border-primary-500 bg-primary-50 text-primary-700 ring-2 ring-primary-500'
                                : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300',
                            'flex flex-col items-center justify-center p-3 border rounded-xl cursor-pointer transition-all text-center'
                        ]"
                    >
                        <input type="radio" v-model="form.register_as" :value="option.value" class="sr-only" />
                        <span class="text-2xl">{{ option.icon }}</span>
                        <span class="text-xs font-medium mt-1">{{ option.label }}</span>
                    </label>
                </div>
            </div>

            <!-- Name -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-gray-700">पहला नाम</label>
                    <input
                        id="first_name"
                        v-model="form.first_name"
                        type="text"
                        required
                        class="mt-1 block w-full px-3 py-2.5 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-colors"
                        placeholder="प्रथम नाम"
                    />
                    <p v-if="form.errors.first_name" class="mt-1 text-sm text-red-600">{{ form.errors.first_name }}</p>
                </div>
                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700">अंतिम नाम</label>
                    <input
                        id="last_name"
                        v-model="form.last_name"
                        type="text"
                        required
                        class="mt-1 block w-full px-3 py-2.5 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-colors"
                        placeholder="उपनाम"
                    />
                    <p v-if="form.errors.last_name" class="mt-1 text-sm text-red-600">{{ form.errors.last_name }}</p>
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="reg_email" class="block text-sm font-medium text-gray-700">ईमेल (Email)</label>
                <input
                    id="reg_email"
                    v-model="form.email"
                    type="email"
                    required
                    class="mt-1 block w-full px-3 py-2.5 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-colors"
                    placeholder="you@example.com"
                />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">फ़ोन नंबर</label>
                <input
                    id="phone"
                    v-model="form.phone"
                    type="tel"
                    class="mt-1 block w-full px-3 py-2.5 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-colors"
                    placeholder="+91 XXXXX XXXXX"
                />
                <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
            </div>

            <!-- Password -->
            <div>
                <label for="reg_password" class="block text-sm font-medium text-gray-700">पासवर्ड</label>
                <input
                    id="reg_password"
                    v-model="form.password"
                    type="password"
                    required
                    class="mt-1 block w-full px-3 py-2.5 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-colors"
                    placeholder="कम से कम 8 अक्षर"
                />
                <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">पासवर्ड की पुष्टि करें</label>
                <input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    required
                    class="mt-1 block w-full px-3 py-2.5 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition-colors"
                    placeholder="वही पासवर्ड दोबारा"
                />
            </div>

            <div>
                <button
                    type="submit"
                    :disabled="form.processing"
                    :class="{'opacity-50 cursor-not-allowed': form.processing}"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all hover:-translate-y-0.5"
                >
                    <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ form.processing ? 'प्रतीक्षा करें...' : 'पंजीकरण करें (Register)' }}
                </button>
            </div>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                पहले से खाता है?
                <Link href="/login" class="font-medium text-primary-600 hover:text-primary-500 transition-colors">
                    लॉगिन करें (Login)
                </Link>
            </p>
        </div>
    </AuthLayout>
</template>
