<script setup>
import { ref, computed } from 'vue';
import { Link, usePage, router, Head } from '@inertiajs/vue3';
import { Popover, PopoverButton, PopoverPanel } from '@headlessui/vue';
import {
    Squares2X2Icon,
    HeartIcon,
    BanknotesIcon,
    ClipboardDocumentListIcon,
    HandRaisedIcon,
    UserCircleIcon,
    BellIcon,
    Bars3Icon,
    XMarkIcon,
    ArrowRightOnRectangleIcon,
    SunIcon,
    MoonIcon,
    CheckIcon,
} from '@heroicons/vue/24/outline';
import { useDarkMode } from '@/composables/useDarkMode';

defineProps({
    title: {
        type: String,
        default: 'Dashboard',
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const sidebarOpen = ref(false);
const { isDark, toggle: toggleDark } = useDarkMode();

const notifications = computed(() => page.props.notifications ?? []);
const unreadCount = computed(() => page.props.unreadCount ?? 0);

const navigation = computed(() => [
    { name: 'डैशबोर्ड', href: '/dashboard', icon: Squares2X2Icon, current: page.url.startsWith('/dashboard') },
    { name: 'रक्तदाता प्रोफ़ाइल', href: route('donor.dashboard'), icon: HeartIcon, current: page.url.startsWith('/donor/dashboard') },
    { name: 'मेरा दान इतिहास', href: route('donor.donations'), icon: BanknotesIcon, current: page.url.startsWith('/donor/donations') },
    { name: 'मेरे रक्त अनुरोध', href: route('blood-requests.my-requests'), icon: ClipboardDocumentListIcon, current: page.url.startsWith('/blood-requests') },
    { name: 'स्वयंसेवक', href: route('volunteer.dashboard'), icon: HandRaisedIcon, current: page.url.startsWith('/volunteer') },
    { name: 'मेरी प्रोफ़ाइल', href: '/profile', icon: UserCircleIcon, current: page.url.startsWith('/profile') },
]);

const mobileNav = computed(() => navigation.value.filter((_, i) => [0, 1, 2, 4, 5].includes(i)));

const initials = computed(() => {
    const f = user.value?.first_name?.charAt(0) || '';
    const l = user.value?.last_name?.charAt(0) || '';
    return (f + l).toUpperCase() || 'U';
});

const logout = () => router.post('/logout');

const openNotification = (n) => {
    router.post(route('notifications.read', n.id), {}, {
        preserveScroll: true,
        onFinish: () => { if (n.url) router.visit(n.url); },
    });
};

const markAllRead = () => router.post(route('notifications.read-all'), {}, { preserveScroll: true });

const timeAgo = (iso) => {
    if (!iso) return '';
    const diff = (Date.now() - new Date(iso).getTime()) / 1000;
    if (diff < 60) return 'अभी';
    if (diff < 3600) return `${Math.floor(diff / 60)}म पहले`;
    if (diff < 86400) return `${Math.floor(diff / 3600)}घं पहले`;
    return `${Math.floor(diff / 86400)}दिन पहले`;
};

const dotColor = (c) => ({
    donation: 'bg-secondary-500',
    blood_request: 'bg-red-500',
    volunteer_task: 'bg-violet-500',
}[c] || 'bg-primary-500');
</script>

<template>
    <Head :title="title" />

    <div class="min-h-screen bg-[#f5f5f7] dark:bg-black text-gray-900 dark:text-gray-100 antialiased transition-colors">
        <!-- ── Mobile slide-over drawer ─────────────────────────── -->
        <Transition
            enter-active-class="transition-opacity duration-300"
            enter-from-class="opacity-0" enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-200"
            leave-from-class="opacity-100" leave-to-class="opacity-0">
            <div v-show="sidebarOpen" class="fixed inset-0 z-50 md:hidden">
                <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="sidebarOpen = false"></div>
                <Transition
                    enter-active-class="transition-transform duration-300 ease-out"
                    enter-from-class="-translate-x-full" enter-to-class="translate-x-0"
                    leave-active-class="transition-transform duration-200 ease-in"
                    leave-from-class="translate-x-0" leave-to-class="-translate-x-full">
                    <aside v-show="sidebarOpen" class="absolute inset-y-0 left-0 flex w-[82%] max-w-xs flex-col bg-white/90 dark:bg-zinc-900/90 backdrop-blur-xl shadow-2xl">
                        <div class="flex items-center justify-between px-5 pt-[max(1.25rem,env(safe-area-inset-top))] pb-4">
                            <Link href="/" class="flex items-center gap-2.5">
                                <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center text-white font-bold shadow-lg shadow-primary-500/30">H</div>
                                <span class="font-semibold text-[15px] tracking-tight">Helper Seva Trust</span>
                            </Link>
                            <button @click="sidebarOpen = false" class="w-9 h-9 -mr-1 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 dark:hover:bg-white/10 active:scale-95 transition">
                                <XMarkIcon class="w-6 h-6" />
                            </button>
                        </div>
                        <nav class="flex-1 overflow-y-auto px-3 space-y-1">
                            <Link v-for="item in navigation" :key="item.name" :href="item.href" @click="sidebarOpen = false"
                                :class="[item.current ? 'bg-primary-50 dark:bg-primary-500/15 text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 active:bg-gray-100 dark:active:bg-white/5', 'flex items-center gap-3 rounded-2xl px-4 py-3 text-[15px] font-medium transition']">
                                <component :is="item.icon" class="w-[22px] h-[22px] shrink-0" :class="item.current ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400'" />
                                {{ item.name }}
                            </Link>
                        </nav>
                        <button @click="logout" class="mx-3 mb-[max(1rem,env(safe-area-inset-bottom))] mt-2 flex items-center gap-3 rounded-2xl px-4 py-3 text-[15px] font-medium text-red-600 dark:text-red-400 active:bg-red-50 dark:active:bg-red-500/10 transition">
                            <ArrowRightOnRectangleIcon class="w-[22px] h-[22px]" /> लॉग आउट
                        </button>
                    </aside>
                </Transition>
            </div>
        </Transition>

        <!-- ── Desktop sidebar ──────────────────────────────────── -->
        <div class="hidden md:fixed md:inset-y-0 md:flex md:w-64 md:flex-col">
            <div class="flex flex-grow flex-col overflow-y-auto border-r border-black/5 dark:border-white/10 bg-white/70 dark:bg-zinc-900/60 backdrop-blur-xl px-3 pt-6">
                <Link href="/" class="flex items-center gap-2.5 px-3 mb-8">
                    <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center text-white font-bold shadow-lg shadow-primary-500/30">H</div>
                    <div class="flex flex-col leading-tight">
                        <span class="font-semibold text-[15px] tracking-tight">Helper Seva Trust</span>
                        <span class="text-[11px] text-gray-400 dark:text-gray-500">सेवा पोर्टल</span>
                    </div>
                </Link>
                <nav class="flex-1 space-y-1">
                    <Link v-for="item in navigation" :key="item.name" :href="item.href"
                        :class="[item.current ? 'bg-primary-50 dark:bg-primary-500/15 text-primary-700 dark:text-primary-300 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-black/[0.04] dark:hover:bg-white/5 hover:text-gray-900 dark:hover:text-gray-100', 'group flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-[14px] font-medium transition-all']">
                        <component :is="item.icon" class="w-[20px] h-[20px] shrink-0" :class="item.current ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300'" />
                        {{ item.name }}
                    </Link>
                </nav>
                <div class="mt-4 mb-4 border-t border-black/5 dark:border-white/10 pt-4">
                    <div class="flex items-center gap-3 rounded-2xl p-2">
                        <div class="w-9 h-9 shrink-0 bg-gradient-to-br from-secondary-500 to-secondary-600 rounded-full flex items-center justify-center text-white font-semibold text-sm shadow">
                            {{ initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-semibold text-gray-800 dark:text-gray-100 truncate">{{ user?.first_name }} {{ user?.last_name }}</p>
                            <p class="text-[11px] text-gray-400 dark:text-gray-500 truncate">{{ user?.email }}</p>
                        </div>
                        <button @click="logout" class="w-8 h-8 shrink-0 flex items-center justify-center rounded-full text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition" title="लॉग आउट">
                            <ArrowRightOnRectangleIcon class="w-5 h-5" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Main column ──────────────────────────────────────── -->
        <div class="flex min-h-screen flex-col md:pl-64">
            <!-- Frosted top bar -->
            <header class="sticky top-0 z-30 border-b border-black/5 dark:border-white/10 bg-[#f5f5f7]/80 dark:bg-black/70 backdrop-blur-xl">
                <div class="flex h-16 items-center gap-2 px-4 sm:px-6 lg:px-8 pt-[env(safe-area-inset-top)]">
                    <button @click="sidebarOpen = true" class="md:hidden w-9 h-9 -ml-1 flex items-center justify-center rounded-full text-gray-600 dark:text-gray-300 hover:bg-black/5 dark:hover:bg-white/10 active:scale-95 transition">
                        <Bars3Icon class="w-6 h-6" />
                    </button>
                    <h1 class="flex-1 text-[19px] font-semibold tracking-tight truncate">{{ title }}</h1>

                    <!-- Dark mode toggle -->
                    <button @click="toggleDark" class="w-9 h-9 flex items-center justify-center rounded-full text-gray-500 dark:text-gray-300 hover:bg-black/5 dark:hover:bg-white/10 active:scale-95 transition" :title="isDark ? 'लाइट मोड' : 'डार्क मोड'">
                        <MoonIcon v-if="!isDark" class="w-[21px] h-[21px]" />
                        <SunIcon v-else class="w-[21px] h-[21px]" />
                    </button>

                    <!-- Notifications -->
                    <Popover class="relative">
                        <PopoverButton class="relative w-9 h-9 flex items-center justify-center rounded-full text-gray-500 dark:text-gray-300 hover:bg-black/5 dark:hover:bg-white/10 active:scale-95 transition focus:outline-none">
                            <BellIcon class="w-[22px] h-[22px]" />
                            <span v-if="unreadCount > 0" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 flex items-center justify-center rounded-full bg-primary-500 text-white text-[10px] font-bold ring-2 ring-[#f5f5f7] dark:ring-black tabular-nums">
                                {{ unreadCount > 9 ? '9+' : unreadCount }}
                            </span>
                        </PopoverButton>
                        <Transition
                            enter-active-class="transition duration-150 ease-out"
                            enter-from-class="opacity-0 -translate-y-1" enter-to-class="opacity-100 translate-y-0"
                            leave-active-class="transition duration-100 ease-in"
                            leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-1">
                            <PopoverPanel v-slot="{ close }" class="absolute right-0 mt-2 w-[calc(100vw-2rem)] max-w-sm origin-top-right rounded-3xl bg-white dark:bg-zinc-900 ring-1 ring-black/5 dark:ring-white/10 shadow-2xl overflow-hidden z-50">
                                <div class="flex items-center justify-between px-5 py-3.5 border-b border-black/5 dark:border-white/10">
                                    <p class="text-[15px] font-semibold tracking-tight">सूचनाएँ</p>
                                    <button v-if="unreadCount > 0" @click="markAllRead" class="flex items-center gap-1 text-[12px] font-medium text-primary-600 dark:text-primary-400 hover:opacity-80">
                                        <CheckIcon class="w-4 h-4" /> सभी पढ़ें
                                    </button>
                                </div>
                                <div class="max-h-[60vh] overflow-y-auto">
                                    <ul v-if="notifications.length" class="divide-y divide-black/5 dark:divide-white/5">
                                        <li v-for="n in notifications" :key="n.id">
                                            <button @click="close(); openNotification(n)"
                                                class="w-full flex gap-3 px-5 py-3.5 text-left hover:bg-black/[0.03] dark:hover:bg-white/5 transition"
                                                :class="!n.read && 'bg-primary-50/50 dark:bg-primary-500/10'">
                                                <span class="mt-1.5 w-2 h-2 shrink-0 rounded-full" :class="n.read ? 'bg-transparent' : dotColor(n.category)"></span>
                                                <span class="min-w-0 flex-1">
                                                    <span class="block text-[13.5px] font-semibold truncate" :class="n.read ? 'text-gray-600 dark:text-gray-300' : 'text-gray-900 dark:text-white'">{{ n.title }}</span>
                                                    <span class="block text-[12.5px] text-gray-500 dark:text-gray-400 line-clamp-2">{{ n.message }}</span>
                                                    <span class="block mt-0.5 text-[11px] text-gray-400 dark:text-gray-500">{{ timeAgo(n.at) }}</span>
                                                </span>
                                            </button>
                                        </li>
                                    </ul>
                                    <div v-else class="px-6 py-12 text-center">
                                        <div class="mx-auto w-12 h-12 rounded-2xl bg-gray-50 dark:bg-white/5 flex items-center justify-center">
                                            <BellIcon class="w-6 h-6 text-gray-300 dark:text-gray-600" />
                                        </div>
                                        <p class="mt-3 text-[13px] text-gray-400 dark:text-gray-500">कोई नई सूचना नहीं</p>
                                    </div>
                                </div>
                            </PopoverPanel>
                        </Transition>
                    </Popover>

                    <div class="md:hidden w-9 h-9 bg-gradient-to-br from-secondary-500 to-secondary-600 rounded-full flex items-center justify-center text-white font-semibold text-[13px]">
                        {{ initials }}
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 pb-[calc(5.5rem+env(safe-area-inset-bottom))] md:pb-10 pt-5">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <slot />
                </div>
            </main>
        </div>

        <!-- ── Mobile bottom tab bar ────────────────────────────── -->
        <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 border-t border-black/5 dark:border-white/10 bg-white/85 dark:bg-zinc-900/85 backdrop-blur-xl pb-[env(safe-area-inset-bottom)]">
            <div class="grid grid-cols-5">
                <Link v-for="item in mobileNav" :key="item.name" :href="item.href"
                    class="flex flex-col items-center justify-center gap-1 py-2 active:scale-95 transition"
                    :class="item.current ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 dark:text-gray-500'">
                    <component :is="item.icon" class="w-[24px] h-[24px]" :stroke-width="item.current ? 2.2 : 1.7" />
                    <span class="text-[10px] font-medium leading-none truncate max-w-[64px]">{{ item.name }}</span>
                </Link>
            </div>
        </nav>
    </div>
</template>
