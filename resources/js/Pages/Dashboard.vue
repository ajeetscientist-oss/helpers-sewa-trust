<script setup>
import { computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import {
    HeartIcon,
    ClipboardDocumentListIcon,
    HandRaisedIcon,
    BanknotesIcon,
    ArrowUpRightIcon,
    ClockIcon,
} from '@heroicons/vue/24/outline';

const page = usePage();
const user = computed(() => page.props.auth.user);
const stats = computed(() => page.props.stats ?? {});
const activity = computed(() => page.props.activity ?? []);

const greeting = computed(() => {
    const h = new Date().getHours();
    if (h < 12) return 'सुप्रभात';
    if (h < 17) return 'नमस्ते';
    if (h < 21) return 'शुभ संध्या';
    return 'नमस्ते';
});

const inr = (n) => '₹' + new Intl.NumberFormat('en-IN').format(Math.round(n || 0));

const kpis = computed(() => [
    { label: 'कुल दान', value: inr(stats.value.total_donated), sub: `${stats.value.donation_count || 0} योगदान`, icon: BanknotesIcon, tone: 'green' },
    { label: 'रक्तदान', value: stats.value.blood_donations || 0, sub: 'बार दान किया', icon: HeartIcon, tone: 'red' },
    { label: 'खुले अनुरोध', value: stats.value.open_requests || 0, sub: 'रक्त अनुरोध', icon: ClipboardDocumentListIcon, tone: 'orange' },
    { label: 'सेवा कार्य', value: stats.value.volunteer_tasks || 0, sub: 'स्वयंसेवक कार्य', icon: HandRaisedIcon, tone: 'blue' },
]);

const toneRing = {
    green: 'text-secondary-600 bg-secondary-50 dark:bg-secondary-500/15 dark:text-secondary-400',
    red: 'text-red-600 bg-red-50 dark:bg-red-500/15 dark:text-red-400',
    orange: 'text-primary-600 bg-primary-50 dark:bg-primary-500/15 dark:text-primary-400',
    blue: 'text-blue-600 bg-blue-50 dark:bg-blue-500/15 dark:text-blue-400',
};

const actions = computed(() => [
    { title: 'रक्तदान करें', desc: 'रक्तदाता बनें या रक्त खोजें', href: route('blood-donation.index'), icon: HeartIcon, grad: 'from-rose-500 to-red-600' },
    { title: 'रक्त अनुरोध', desc: 'ज़रूरतमंद के लिए अनुरोध करें', href: route('blood-requests.create'), icon: ClipboardDocumentListIcon, grad: 'from-primary-500 to-primary-600' },
    { title: 'स्वयंसेवा', desc: 'कार्यों में भाग लें', href: route('volunteer.dashboard'), icon: HandRaisedIcon, grad: 'from-violet-500 to-indigo-600' },
    { title: 'दान करें', desc: 'आर्थिक सहयोग दें', href: route('donate.index'), icon: BanknotesIcon, grad: 'from-secondary-500 to-secondary-600' },
]);

const statusStyle = (s) => {
    const map = {
        success: 'bg-secondary-50 text-secondary-700 dark:bg-secondary-500/15 dark:text-secondary-300', fulfilled: 'bg-secondary-50 text-secondary-700 dark:bg-secondary-500/15 dark:text-secondary-300',
        pending: 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300', partially_fulfilled: 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
        failed: 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300', expired: 'bg-gray-100 text-gray-500 dark:bg-white/10 dark:text-gray-400', cancelled: 'bg-gray-100 text-gray-500 dark:bg-white/10 dark:text-gray-400',
    };
    return map[s] || 'bg-gray-100 text-gray-500 dark:bg-white/10 dark:text-gray-400';
};

const timeAgo = (iso) => {
    if (!iso) return '';
    const diff = (Date.now() - new Date(iso).getTime()) / 1000;
    if (diff < 60) return 'अभी';
    if (diff < 3600) return `${Math.floor(diff / 60)} मिनट पहले`;
    if (diff < 86400) return `${Math.floor(diff / 3600)} घंटे पहले`;
    return `${Math.floor(diff / 86400)} दिन पहले`;
};
</script>

<template>
    <DashboardLayout title="डैशबोर्ड">
        <!-- Hero greeting -->
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-500 via-primary-600 to-primary-700 p-6 sm:p-8 text-white shadow-xl shadow-primary-500/20">
            <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white/10 blur-2xl"></div>
            <div class="absolute -right-6 bottom-0 w-40 h-40 rounded-full bg-white/5 blur-xl"></div>
            <div class="relative">
                <p class="text-white/70 text-sm font-medium">{{ greeting }} 🙏</p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight">{{ user?.first_name }}</h2>
                <p class="mt-2 max-w-md text-[15px] text-white/80 leading-relaxed">
                    Helper Seva Trust में आपका स्वागत है। आज आप कैसे सेवा करना चाहेंगे?
                </p>
            </div>
        </section>

        <!-- KPI stat cards -->
        <section class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            <div v-for="k in kpis" :key="k.label"
                class="rounded-3xl bg-white dark:bg-zinc-900 p-4 sm:p-5 ring-1 ring-black/5 dark:ring-white/10 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="w-10 h-10 flex items-center justify-center rounded-2xl" :class="toneRing[k.tone]">
                        <component :is="k.icon" class="w-5 h-5" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold tracking-tight text-gray-900 dark:text-white tabular-nums">{{ k.value }}</p>
                <p class="text-[13px] font-medium text-gray-900 dark:text-gray-200">{{ k.label }}</p>
                <p class="text-[12px] text-gray-400 dark:text-gray-500">{{ k.sub }}</p>
            </div>
        </section>

        <!-- Quick actions -->
        <section class="mt-8">
            <h3 class="px-1 text-[15px] font-semibold tracking-tight text-gray-900 dark:text-gray-200">त्वरित क्रियाएँ</h3>
            <div class="mt-3 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                <Link v-for="a in actions" :key="a.title" :href="a.href"
                    class="group relative overflow-hidden rounded-3xl bg-white dark:bg-zinc-900 p-5 ring-1 ring-black/5 dark:ring-white/10 shadow-sm transition-all duration-300 hover:shadow-lg hover:-translate-y-0.5 active:scale-[0.98]">
                    <span class="inline-flex w-11 h-11 items-center justify-center rounded-2xl bg-gradient-to-br text-white shadow-md" :class="a.grad">
                        <component :is="a.icon" class="w-6 h-6" />
                    </span>
                    <h4 class="mt-4 text-[15px] font-semibold text-gray-900 dark:text-white">{{ a.title }}</h4>
                    <p class="mt-0.5 text-[12px] text-gray-500 dark:text-gray-400 leading-snug">{{ a.desc }}</p>
                    <ArrowUpRightIcon class="absolute top-5 right-5 w-4 h-4 text-gray-300 dark:text-gray-600 transition-all group-hover:text-gray-500 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                </Link>
            </div>
        </section>

        <!-- Recent activity -->
        <section class="mt-8 rounded-3xl bg-white dark:bg-zinc-900 ring-1 ring-black/5 dark:ring-white/10 shadow-sm">
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-black/5 dark:border-white/10">
                <h3 class="text-[15px] font-semibold tracking-tight text-gray-900 dark:text-gray-100">हाल की गतिविधियाँ</h3>
            </div>

            <ul v-if="activity.length" class="divide-y divide-black/5 dark:divide-white/5">
                <li v-for="(item, i) in activity" :key="i" class="flex items-center gap-3 px-5 sm:px-6 py-3.5">
                    <span class="w-9 h-9 shrink-0 flex items-center justify-center rounded-full"
                        :class="item.type === 'donation' ? 'bg-secondary-50 text-secondary-600 dark:bg-secondary-500/15 dark:text-secondary-400' : 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400'">
                        <BanknotesIcon v-if="item.type === 'donation'" class="w-[18px] h-[18px]" />
                        <HeartIcon v-else class="w-[18px] h-[18px]" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[14px] font-medium text-gray-900 dark:text-gray-100 truncate">{{ item.title }}</p>
                        <p class="text-[12px] text-gray-400 dark:text-gray-500 truncate">{{ item.meta }} · {{ timeAgo(item.at) }}</p>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-medium capitalize" :class="statusStyle(item.status)">
                        {{ item.status }}
                    </span>
                </li>
            </ul>

            <div v-else class="px-6 py-14 text-center">
                <div class="mx-auto w-14 h-14 rounded-2xl bg-gray-50 dark:bg-white/5 flex items-center justify-center">
                    <ClockIcon class="w-7 h-7 text-gray-300 dark:text-gray-600" />
                </div>
                <p class="mt-4 text-[14px] font-medium text-gray-700 dark:text-gray-300">अभी तक कोई गतिविधि नहीं</p>
                <p class="mt-1 text-[13px] text-gray-400 dark:text-gray-500">ऊपर दिए गए विकल्पों से अपनी सेवा यात्रा शुरू करें।</p>
            </div>
        </section>
    </DashboardLayout>
</template>
