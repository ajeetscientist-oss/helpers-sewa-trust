<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { 
    NewspaperIcon, 
    CalendarIcon, 
    PhotoIcon, 
    ChevronDownIcon, 
    ArrowRightOnRectangleIcon, 
    UserIcon,
    GlobeAltIcon,
    HeartIcon
} from '@heroicons/vue/24/outline';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const isOpen = ref(false);
const isProfileOpen = ref(false);
const isActivitiesOpen = ref(false);

const toggleMenu = () => {
    isOpen.value = !isOpen.value;
};

const toggleProfile = (e) => {
    e.stopPropagation();
    isProfileOpen.value = !isProfileOpen.value;
};

const closeDropdowns = (e) => {
    if (!e.target.closest('#user-profile-dropdown')) {
        isProfileOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', closeDropdowns);
});

onUnmounted(() => {
    document.removeEventListener('click', closeDropdowns);
});

// Locale Management (HI / EN)
const locale = ref(localStorage.getItem('locale') || 'hi');

const setLocale = (lang) => {
    locale.value = lang;
    localStorage.setItem('locale', lang);
    // Dispatch a global event so other pages/components can listen and translate if needed
    window.dispatchEvent(new CustomEvent('locale-changed', { detail: lang }));
};

const getInitials = (userObj) => {
    if (!userObj) return 'U';
    const first = userObj.first_name ? userObj.first_name[0] : '';
    const last = userObj.last_name ? userObj.last_name[0] : '';
    return (first + last).toUpperCase() || 'U';
};

// Translation dictionary
const t = {
    hi: {
        brand: 'हेल्पर सेवा ट्रस्ट',
        tagline: 'सेवा • सहभागिता • सहयोग • विश्वास',
        home: 'होम',
        blood: 'रक्तदान',
        volunteer: 'स्वयंसेवक',
        projects: 'परियोजनाएं',
        activities: 'गतिविधियाँ',
        news: 'समाचार',
        news_desc: 'ट्रस्ट के सामाजिक कार्यों और घोषणाओं की जानकारी।',
        events: 'कार्यक्रम',
        events_desc: 'आगामी समाज सेवा कार्यक्रमों का विवरण और पंजीकरण।',
        gallery: 'गैलरी',
        gallery_desc: 'विभिन्न सेवा कार्यों की तस्वीरें और वीडियो एल्बम।',
        contact: 'संपर्क',
        leaderboard: 'लीडरबोर्ड',
        login: 'लॉगिन',
        dashboard: 'डैशबोर्ड',
        logout: 'लॉगआउट',
        donate: 'दान करें',
        profile: 'प्रोफ़ाइल',
        admin_panel: 'एडमिन पैनल',
    },
    en: {
        brand: 'Helper Seva Trust',
        tagline: 'Service • Engagement • Support • Trust',
        home: 'Home',
        blood: 'Blood Donation',
        volunteer: 'Volunteer',
        projects: 'Projects',
        activities: 'Activities',
        news: 'News',
        news_desc: 'Updates on social activities and announcements.',
        events: 'Events',
        events_desc: 'View upcoming welfare events and register.',
        gallery: 'Gallery',
        gallery_desc: 'Media albums from various social activities.',
        contact: 'Contact',
        leaderboard: 'Leaderboard',
        login: 'Login',
        dashboard: 'Dashboard',
        logout: 'Logout',
        donate: 'Donate',
        profile: 'Profile',
        admin_panel: 'Admin Panel',
    }
};
</script>

<template>
    <nav class="bg-white/95 dark:bg-slate-950/95 backdrop-blur-md shadow-sm sticky top-0 z-50 transition-colors border-b border-slate-100 dark:border-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                
                <!-- Brand / Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <Link href="/" class="flex items-center gap-3 group">
                        <div class="w-11 h-11 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-primary-500/20 group-hover:scale-105 transition-transform">
                            H
                        </div>
                        <div class="flex flex-col">
                            <span class="font-extrabold text-xl text-slate-900 dark:text-white leading-tight group-hover:text-primary-600 transition-colors">
                                {{ t[locale].brand }}
                            </span>
                            <span class="text-[10px] text-primary-600 dark:text-primary-400 font-semibold tracking-wider uppercase">
                                {{ t[locale].tagline }}
                            </span>
                        </div>
                    </Link>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex md:items-center md:space-x-6">
                    
                    <!-- Main Links -->
                    <Link href="/" 
                          class="text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 font-semibold text-sm transition-colors py-2 px-1 relative"
                          :class="{ 'text-primary-600 dark:text-primary-400': $page.url === '/' }">
                        {{ t[locale].home }}
                        <span v-if="$page.url === '/'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-primary-600 rounded-full"></span>
                    </Link>
                    
                    <Link :href="route('blood-donation.index')" 
                          class="text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 font-semibold text-sm transition-colors py-2 px-1 relative"
                          :class="{ 'text-primary-600 dark:text-primary-400': $page.url.startsWith('/blood-donation') }">
                        {{ t[locale].blood }}
                        <span v-if="$page.url.startsWith('/blood-donation')" class="absolute bottom-0 left-0 right-0 h-0.5 bg-primary-600 rounded-full"></span>
                    </Link>

                    <Link :href="route('volunteer.index')" 
                          class="text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 font-semibold text-sm transition-colors py-2 px-1 relative"
                          :class="{ 'text-primary-600 dark:text-primary-400': $page.url.startsWith('/volunteer') }">
                        {{ t[locale].volunteer }}
                        <span v-if="$page.url.startsWith('/volunteer')" class="absolute bottom-0 left-0 right-0 h-0.5 bg-primary-600 rounded-full"></span>
                    </Link>

                    <Link :href="route('projects.index')" 
                          class="text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 font-semibold text-sm transition-colors py-2 px-1 relative"
                          :class="{ 'text-primary-600 dark:text-primary-400': $page.url.startsWith('/projects') }">
                        {{ t[locale].projects }}
                        <span v-if="$page.url.startsWith('/projects')" class="absolute bottom-0 left-0 right-0 h-0.5 bg-primary-600 rounded-full"></span>
                    </Link>

                    <Link :href="route('leaderboard.index')" 
                          class="text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 font-semibold text-sm transition-colors py-2 px-1 relative"
                          :class="{ 'text-primary-600 dark:text-primary-400': $page.url.startsWith('/leaderboard') }">
                        {{ t[locale].leaderboard }}
                        <span v-if="$page.url.startsWith('/leaderboard')" class="absolute bottom-0 left-0 right-0 h-0.5 bg-primary-600 rounded-full"></span>
                    </Link>
                    
                    <!-- Premium Visual Dropdown (Activities) -->
                    <div class="relative group" 
                         @mouseenter="isActivitiesOpen = true" 
                         @mouseleave="isActivitiesOpen = false">
                        <button class="text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 font-semibold text-sm transition-colors py-2 px-1 flex items-center gap-1 focus:outline-none"
                                :class="{ 'text-primary-600 dark:text-primary-400': ['/news', '/events', '/gallery'].some(p => $page.url.startsWith(p)) }">
                            {{ t[locale].activities }}
                            <ChevronDownIcon class="w-4 h-4 transition-transform duration-200 group-hover:rotate-180" />
                        </button>
                        
                        <div class="absolute left-1/2 -translate-x-1/2 mt-2 w-80 rounded-2xl shadow-xl bg-white dark:bg-slate-950 border border-slate-100 dark:border-slate-800 p-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="space-y-1">
                                <!-- News -->
                                <Link :href="route('news.index')" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-900 transition-colors">
                                    <div class="p-2 bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 rounded-lg">
                                        <NewspaperIcon class="w-5 h-5" />
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ t[locale].news }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 leading-normal">{{ t[locale].news_desc }}</p>
                                    </div>
                                </Link>

                                <!-- Events -->
                                <Link :href="route('events.index')" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-900 transition-colors">
                                    <div class="p-2 bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 rounded-lg">
                                        <CalendarIcon class="w-5 h-5" />
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ t[locale].events }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 leading-normal">{{ t[locale].events_desc }}</p>
                                    </div>
                                </Link>

                                <!-- Gallery -->
                                <Link :href="route('gallery.index')" class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-900 transition-colors">
                                    <div class="p-2 bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 rounded-lg">
                                        <PhotoIcon class="w-5 h-5" />
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ t[locale].gallery }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 leading-normal">{{ t[locale].gallery_desc }}</p>
                                    </div>
                                </Link>
                            </div>
                        </div>
                    </div>

                    <Link :href="route('contact.show')" 
                          class="text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 font-semibold text-sm transition-colors py-2 px-1 relative"
                          :class="{ 'text-primary-600 dark:text-primary-400': $page.url === '/contact' }">
                        {{ t[locale].contact }}
                        <span v-if="$page.url === '/contact'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-primary-600 rounded-full"></span>
                    </Link>

                    <!-- Language Switcher Capsule Toggle -->
                    <div class="inline-flex bg-slate-100 dark:bg-slate-900 rounded-full p-1 border border-slate-200 dark:border-slate-800 ml-2">
                        <button @click="setLocale('hi')" 
                                class="px-3 py-1 text-[11px] font-bold rounded-full transition-all duration-200"
                                :class="locale === 'hi' ? 'bg-white dark:bg-slate-950 text-primary-600 dark:text-primary-400 shadow-sm' : 'text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200'">
                            हिन्दी
                        </button>
                        <button @click="setLocale('en')" 
                                class="px-3 py-1 text-[11px] font-bold rounded-full transition-all duration-200"
                                :class="locale === 'en' ? 'bg-white dark:bg-slate-950 text-primary-600 dark:text-primary-400 shadow-sm' : 'text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200'">
                            EN
                        </button>
                    </div>

                    <!-- Auth State & CTA -->
                    <div class="flex items-center gap-4 border-l border-slate-100 dark:border-slate-900 pl-4">
                        
                        <!-- Guest State -->
                        <template v-if="!user">
                            <Link href="/login" class="text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white font-semibold text-sm">
                                {{ t[locale].login }}
                            </Link>
                        </template>

                        <!-- Logged-in State (Profile Dropdown) -->
                        <template v-else>
                            <div class="relative" id="user-profile-dropdown">
                                <button @click="toggleProfile" 
                                        class="w-10 h-10 bg-primary-50 dark:bg-primary-950/30 border border-primary-100 dark:border-primary-900/60 rounded-full flex items-center justify-center text-primary-700 dark:text-primary-400 font-extrabold text-sm shadow-sm hover:scale-105 transition-transform focus:outline-none">
                                    {{ getInitials(user) }}
                                </button>
                                
                                <div v-if="isProfileOpen" 
                                     class="absolute right-0 mt-2.5 w-52 rounded-2xl shadow-xl bg-white dark:bg-slate-950 border border-slate-100 dark:border-slate-800 p-2 z-50">
                                    <div class="px-3 py-2 border-b border-slate-50 dark:border-slate-900/60 mb-1">
                                        <p class="text-xs text-slate-400 font-medium">Signed in as</p>
                                        <p class="text-sm font-bold text-slate-800 dark:text-white truncate">{{ user.first_name }} {{ user.last_name }}</p>
                                    </div>
                                    <Link :href="route('dashboard')" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900 transition-colors">
                                        <UserIcon class="w-4 h-4 text-slate-400" />
                                        {{ t[locale].dashboard }}
                                    </Link>
                                    <Link href="/logout" method="post" as="button" class="w-full flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-950/20 text-left transition-colors">
                                        <ArrowRightOnRectangleIcon class="w-4 h-4" />
                                        {{ t[locale].logout }}
                                    </Link>
                                </div>
                            </div>
                        </template>

                        <!-- Donate CTA -->
                        <Link :href="route('donate.index')" 
                              class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-full font-bold text-sm transition shadow-lg shadow-primary-500/20 hover:shadow-xl hover:shadow-primary-500/30 transform hover:-translate-y-0.5 flex items-center gap-1.5">
                            <HeartIcon class="w-4 h-4 fill-white" />
                            {{ t[locale].donate }}
                        </Link>
                    </div>

                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden gap-3">
                    <!-- Mobile Language Switcher -->
                    <div class="inline-flex bg-slate-100 dark:bg-slate-900 rounded-full p-1 border border-slate-200 dark:border-slate-800">
                        <button @click="setLocale('hi')" 
                                class="px-2 py-0.5 text-[10px] font-bold rounded-full transition-all duration-200"
                                :class="locale === 'hi' ? 'bg-white dark:bg-slate-950 text-primary-600 dark:text-primary-400' : 'text-slate-500'">
                            हिन्दी
                        </button>
                        <button @click="setLocale('en')" 
                                class="px-2 py-0.5 text-[10px] font-bold rounded-full transition-all duration-200"
                                :class="locale === 'en' ? 'bg-white dark:bg-slate-950 text-primary-600 dark:text-primary-400' : 'text-slate-500'">
                            EN
                        </button>
                    </div>

                    <button @click="toggleMenu" class="text-slate-600 dark:text-slate-300 hover:text-slate-900 focus:outline-none p-2 rounded-xl bg-slate-50 dark:bg-slate-900">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path v-if="!isOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div v-show="isOpen" class="md:hidden bg-white dark:bg-slate-950 border-t border-slate-100 dark:border-slate-900/60 shadow-lg transition-all duration-300">
            <div class="px-4 pt-2 pb-4 space-y-1">
                <Link href="/" class="block px-3 py-2 rounded-xl text-base font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900" :class="{ 'text-primary-600': $page.url === '/' }">
                    {{ t[locale].home }}
                </Link>
                <Link :href="route('blood-donation.index')" class="block px-3 py-2 rounded-xl text-base font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900" :class="{ 'text-primary-600': $page.url.startsWith('/blood-donation') }">
                    {{ t[locale].blood }}
                </Link>
                <Link :href="route('volunteer.index')" class="block px-3 py-2 rounded-xl text-base font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900" :class="{ 'text-primary-600': $page.url.startsWith('/volunteer') }">
                    {{ t[locale].volunteer }}
                </Link>
                <Link :href="route('projects.index')" class="block px-3 py-2 rounded-xl text-base font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900" :class="{ 'text-primary-600': $page.url.startsWith('/projects') }">
                    {{ t[locale].projects }}
                </Link>
                <Link :href="route('leaderboard.index')" class="block px-3 py-2 rounded-xl text-base font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900" :class="{ 'text-primary-600': $page.url.startsWith('/leaderboard') }">
                    {{ t[locale].leaderboard }}
                </Link>
                
                <!-- Mobile Activities expanded -->
                <div class="py-2 pl-3 border-l-2 border-slate-100 dark:border-slate-900 space-y-1">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider pl-3 mb-1">{{ t[locale].activities }}</p>
                    <Link :href="route('news.index')" class="block px-3 py-1.5 rounded-lg text-sm font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900">
                        {{ t[locale].news }}
                    </Link>
                    <Link :href="route('events.index')" class="block px-3 py-1.5 rounded-lg text-sm font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900">
                        {{ t[locale].events }}
                    </Link>
                    <Link :href="route('gallery.index')" class="block px-3 py-1.5 rounded-lg text-sm font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900">
                        {{ t[locale].gallery }}
                    </Link>
                </div>

                <Link :href="route('contact.show')" class="block px-3 py-2 rounded-xl text-base font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900" :class="{ 'text-primary-600': $page.url === '/contact' }">
                    {{ t[locale].contact }}
                </Link>
            </div>
            
            <!-- Mobile Auth Actions & Donate -->
            <div class="p-4 border-t border-slate-100 dark:border-slate-900">
                <template v-if="!user">
                    <div class="grid grid-cols-2 gap-3">
                        <Link href="/login" class="w-full text-center px-4 py-3 border border-slate-200 dark:border-slate-800 rounded-full text-sm font-bold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-950">
                            {{ t[locale].login }}
                        </Link>
                        <Link :href="route('donate.index')" class="w-full text-center px-4 py-3 rounded-full text-sm font-bold text-white bg-primary-600 hover:bg-primary-700">
                            {{ t[locale].donate }}
                        </Link>
                    </div>
                </template>
                <template v-else>
                    <div class="bg-slate-50 dark:bg-slate-900 p-3 rounded-2xl flex items-center justify-between gap-3 mb-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 bg-primary-100 text-primary-700 dark:bg-primary-950/30 dark:text-primary-400 rounded-full flex items-center justify-center font-extrabold text-xs">
                                {{ getInitials(user) }}
                            </div>
                            <div class="truncate max-w-[150px]">
                                <p class="text-xs text-slate-400 font-medium">Logged in</p>
                                <p class="text-sm font-bold text-slate-800 dark:text-white truncate">{{ user.first_name }} {{ user.last_name }}</p>
                            </div>
                        </div>
                        <Link href="/logout" method="post" as="button" class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-950/20 rounded-xl transition-colors">
                            <ArrowRightOnRectangleIcon class="w-5 h-5" />
                        </Link>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <Link :href="route('dashboard')" class="w-full text-center px-4 py-3 border border-slate-200 dark:border-slate-800 rounded-full text-sm font-bold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-950">
                            {{ t[locale].dashboard }}
                        </Link>
                        <Link :href="route('donate.index')" class="w-full text-center px-4 py-3 rounded-full text-sm font-bold text-white bg-primary-600 hover:bg-primary-700">
                            {{ t[locale].donate }}
                        </Link>
                    </div>
                </template>
            </div>
        </div>
    </nav>
</template>
