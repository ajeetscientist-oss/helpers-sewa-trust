<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { 
    HeartIcon, 
    UsersIcon, 
    BriefcaseIcon, 
    CalendarIcon, 
    DocumentTextIcon, 
    ArrowRightIcon, 
    ChevronRightIcon, 
    MagnifyingGlassIcon, 
    UserPlusIcon, 
    AcademicCapIcon, 
    CurrencyRupeeIcon, 
    MapPinIcon, 
    InformationCircleIcon 
} from '@heroicons/vue/24/outline';
import { ref, onMounted, onUnmounted } from 'vue';

const locale = ref(localStorage.getItem('locale') || 'hi');

const handleLocaleChange = (e) => {
    if (e.detail) {
        locale.value = e.detail;
    }
};

onMounted(() => {
    window.addEventListener('locale-changed', handleLocaleChange);
});

onUnmounted(() => {
    window.removeEventListener('locale-changed', handleLocaleChange);
});

const t = {
    hi: {
        badge: '✨ नया शिविर: 12 जुलाई को दिल्ली में रक्तदान शिविर का आयोजन',
        heading1: 'मानवता की सेवा ही',
        heading2: ' सच्चा धर्म है',
        desc: 'Helper Seva Trust के साथ जुड़ें और समाज में सकारात्मक बदलाव लाएं। चाहे आप रक्तदान करना चाहें, स्वयंसेवा करना चाहें या आर्थिक रूप से सहयोग देना चाहें, आपका हर कदम किसी की जिंदगी बदल सकता है।',
        btnVolunteer: 'स्वयंसेवक बनें (Volunteer)',
        btnDonate: 'सहयोग करें (Donate)'
    },
    en: {
        badge: '✨ New Camp: Blood Donation Camp in Delhi on 12th July',
        heading1: 'Service to Humanity is',
        heading2: ' the True Religion',
        desc: 'Join Helper Seva Trust and bring positive changes to society. Whether you want to donate blood, volunteer, or support financially, your every step can transform someone\'s life.',
        btnVolunteer: 'Become a Volunteer',
        btnDonate: 'Support & Donate'
    }
};

const props = defineProps({
    stats: {
        type: Object,
        required: true
    },
    emergencyRequest: {
        type: Object,
        default: null
    },
    featuredProjects: {
        type: Array,
        default: () => []
    },
    camps: {
        type: Array,
        default: () => []
    },
    news: {
        type: Array,
        default: () => []
    }
});

const formatDate = (dateStr) => {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleDateString('hi-IN', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};

const formatNumber = (num) => {
    if (!num) return '0';
    return new Intl.NumberFormat('en-IN').format(num);
};

const getProgressPercent = (project) => {
    const budget = parseFloat(project.budget);
    const spent = parseFloat(project.spent);
    if (!budget || budget <= 0) return 0;
    return Math.min(100, Math.round((spent / budget) * 100));
};
</script>

<template>
    <PublicLayout title="Home | Helper Seva Trust">
        
        <!-- Emergency Blood Request Banner (Dynamic Ticker) -->
        <div class="overflow-hidden shadow-inner transition-colors duration-500"
             :class="emergencyRequest ? 'bg-red-600 text-white' : 'bg-orange-600 text-white'">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <div class="flex items-center">
                        <span class="flex h-3 w-3 relative mr-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75"
                                  :class="emergencyRequest ? 'bg-red-400' : 'bg-orange-300'"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3"
                                  :class="emergencyRequest ? 'bg-red-100' : 'bg-orange-100'"></span>
                        </span>
                        <p class="font-medium truncate text-sm sm:text-base">
                            <template v-if="emergencyRequest">
                                <span class="font-bold">तात्कालिक रक्त आवश्यकता (Emergency):</span> 
                                {{ emergencyRequest.blood_group }} रक्त की आवश्यकता है, रोगी: {{ emergencyRequest.patient_name }} ({{ emergencyRequest.units_required }} यूनिट) - {{ emergencyRequest.hospital_name }}, {{ emergencyRequest.city }}
                            </template>
                            <template v-else>
                                <span class="font-bold">रक्तदान महादान:</span> आपके द्वारा किया गया रक्तदान किसी की जान बचा सकता है। आज ही पंजीकरण करें!
                            </template>
                        </p>
                    </div>
                    <Link :href="emergencyRequest ? route('blood-donation.search') : route('donor.register')" 
                          class="inline-flex items-center justify-center px-4 py-1.5 border border-transparent rounded-full text-sm font-medium transition-colors whitespace-nowrap shadow-sm hover:scale-105 transform duration-150"
                          :class="emergencyRequest ? 'text-red-600 bg-white hover:bg-red-50' : 'text-orange-600 bg-white hover:bg-orange-50'">
                        {{ emergencyRequest ? 'मदद करें (Help Now)' : 'पंजीकरण करें (Register)' }}
                    </Link>
                </div>
            </div>
        </div>

        <!-- Premium Hero Section (Apple-Grade Redesign) -->
        <div class="relative bg-slate-50/50 dark:bg-slate-950 overflow-hidden border-b border-gray-100 dark:border-slate-900 py-12 sm:py-20 lg:py-24">
            <!-- Background mesh glowing auras & dot grid -->
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-gradient-to-tr from-orange-400/10 to-red-400/10 dark:from-orange-500/5 dark:to-red-600/5 rounded-full blur-3xl opacity-60 pointer-events-none"></div>
            <div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] bg-gradient-to-bl from-green-300/10 to-emerald-400/10 dark:from-green-500/5 dark:to-emerald-600/5 rounded-full blur-3xl opacity-40 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808005_1px,transparent_1px),linear-gradient(to_bottom,#80808005_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
                    
                    <!-- Left Column -->
                    <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-7 lg:text-left">
                        <!-- Glassmorphic Trending Micro-Badge -->
                        <div class="inline-flex items-center gap-1.5 bg-primary-500/10 dark:bg-primary-500/15 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-primary-200/20 dark:border-primary-500/20 text-xs font-bold text-primary-700 dark:text-primary-400 mb-6 transition-all shadow-sm hover:bg-primary-500/20">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-500"></span>
                            </span>
                            {{ t[locale].badge }}
                        </div>
                        
                        <h1 class="text-4xl tracking-tight font-black text-slate-900 dark:text-white sm:text-5xl md:text-6xl text-balance leading-[1.1] font-hindi">
                            <span>{{ t[locale].heading1 }}</span>
                            <span class="block lg:inline text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-orange-500 dark:from-primary-500 dark:to-orange-400">
                                {{ t[locale].heading2 }}
                            </span>
                        </h1>
                        
                        <p class="mt-6 text-lg leading-relaxed text-slate-600 dark:text-slate-300 font-hindi">
                            {{ t[locale].desc }}
                        </p>
                        
                        <!-- Apple-style Button Suite -->
                        <div class="mt-8 sm:flex sm:justify-center lg:justify-start gap-4">
                            <Link :href="route('volunteer.apply')" 
                                  class="inline-flex items-center justify-center px-8 py-3.5 text-base font-bold rounded-full text-white bg-slate-900 hover:bg-slate-800 dark:bg-white dark:text-slate-950 dark:hover:bg-slate-100 shadow-md shadow-slate-900/10 dark:shadow-none transition duration-150 transform hover:-translate-y-0.5 hover:scale-[1.01] active:scale-[0.98]">
                                {{ t[locale].btnVolunteer }}
                                <ArrowRightIcon class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-0.5" />
                            </Link>
                            <Link :href="route('donate.index')" 
                                  class="mt-3 sm:mt-0 inline-flex items-center justify-center px-8 py-3.5 text-base font-bold rounded-full text-slate-700 bg-slate-100 hover:bg-slate-200 dark:text-slate-200 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200/40 dark:border-slate-800/40 transition duration-150 transform hover:-translate-y-0.5 hover:scale-[1.01] active:scale-[0.98]">
                                {{ t[locale].btnDonate }}
                            </Link>
                        </div>
                    </div>
                    
                    <!-- Right Column (World-Class 3D Glass Heart Visual) -->
                    <div class="mt-12 sm:mt-16 lg:mt-0 lg:col-span-5 flex justify-center items-center">
                        <div class="relative w-full max-w-md lg:max-w-lg group">
                            <!-- Premium Background Neon Aura -->
                            <div class="absolute -inset-4 bg-gradient-to-tr from-primary-500 via-orange-500 to-emerald-500 rounded-[2.5rem] blur-3xl opacity-25 group-hover:opacity-35 transition duration-500 pointer-events-none"></div>
                            
                            <!-- Apple-style Floating Card Frame -->
                            <div class="relative bg-white/10 dark:bg-slate-900/10 backdrop-blur-md rounded-[2.5rem] p-3 border border-white/15 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.15)] dark:shadow-[0_25px_60px_-15px_rgba(0,0,0,0.5)] overflow-hidden transform group-hover:scale-[1.02] transition-all duration-700 ease-out">
                                <!-- Volumetric Glow backdrop behind image -->
                                <div class="absolute inset-0 bg-radial-gradient from-white/10 to-transparent opacity-60"></div>
                                
                                <img src="/images/ngo-hero-visual.png" 
                                     alt="Helper Seva Trust - Seva & Support" 
                                     class="w-full h-auto rounded-[2rem] object-cover mix-blend-normal transform transition duration-700 ease-out group-hover:scale-[1.01]" />
                                
                                <!-- Sleek Light reflection overlay -->
                                <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/5 to-transparent pointer-events-none"></div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Quick Action Services Grid -->
        <div class="py-12 bg-slate-50 dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <!-- Quick Search Donors -->
                    <Link :href="route('blood-donation.search')" 
                          class="group bg-white dark:bg-slate-950 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full">
                        <div class="p-3 bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 rounded-xl w-fit group-hover:scale-110 transition-transform">
                            <MagnifyingGlassIcon class="w-6 h-6" />
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">रक्तदाता खोजें (Search Donors)</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 flex-grow">अपने आस-पास आपातकालीन रक्तदाता तुरंत खोजें और सीधे संपर्क करें।</p>
                        <span class="mt-4 text-xs font-semibold text-red-600 dark:text-red-400 inline-flex items-center group-hover:translate-x-1 transition-transform">
                            खोज शुरू करें <ChevronRightIcon class="w-4 h-4 ml-1" />
                        </span>
                    </Link>

                    <!-- Become Donor -->
                    <Link :href="route('donor.register')" 
                          class="group bg-white dark:bg-slate-950 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full">
                        <div class="p-3 bg-orange-50 dark:bg-orange-950/30 text-orange-600 dark:text-orange-400 rounded-xl w-fit group-hover:scale-110 transition-transform">
                            <UserPlusIcon class="w-6 h-6" />
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">रक्तदाता बनें (Become Donor)</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 flex-grow">रक्तदाता के रूप में सुरक्षित पंजीकरण करें और जरूरत के समय मदद के लिए तैयार रहें।</p>
                        <span class="mt-4 text-xs font-semibold text-orange-600 dark:text-orange-400 inline-flex items-center group-hover:translate-x-1 transition-transform">
                            पंजीकरण करें <ChevronRightIcon class="w-4 h-4 ml-1" />
                        </span>
                    </Link>

                    <!-- Become Volunteer -->
                    <Link :href="route('volunteer.apply')" 
                          class="group bg-white dark:bg-slate-950 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full">
                        <div class="p-3 bg-green-50 dark:bg-green-950/30 text-green-600 dark:text-green-400 rounded-xl w-fit group-hover:scale-110 transition-transform">
                            <AcademicCapIcon class="w-6 h-6" />
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">स्वयंसेवक बनें (Volunteer)</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 flex-grow">ट्रस्ट की सामाजिक गतिविधियों, शिविरों और परियोजनाओं में अपना अमूल्य समय दें।</p>
                        <span class="mt-4 text-xs font-semibold text-green-600 dark:text-green-400 inline-flex items-center group-hover:translate-x-1 transition-transform">
                            आवेदन करें <ChevronRightIcon class="w-4 h-4 ml-1" />
                        </span>
                    </Link>

                    <!-- Donate Now -->
                    <Link :href="route('donate.index')" 
                          class="group bg-white dark:bg-slate-950 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full">
                        <div class="p-3 bg-primary-50 dark:bg-primary-950/30 text-primary-600 dark:text-primary-400 rounded-xl w-fit group-hover:scale-110 transition-transform">
                            <CurrencyRupeeIcon class="w-6 h-6" />
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">सहयोग दें (Donate Now)</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 flex-grow">ट्रस्ट की परियोजनाओं को गति देने के लिए पारदर्शी तरीके से दान दें और 80G टैक्स छूट पाएं।</p>
                        <span class="mt-4 text-xs font-semibold text-primary-600 dark:text-primary-400 inline-flex items-center group-hover:translate-x-1 transition-transform">
                            दान दें <ChevronRightIcon class="w-4 h-4 ml-1" />
                        </span>
                    </Link>

                </div>
            </div>
        </div>

        <!-- 4 Pillars Section -->
        <div class="bg-white dark:bg-slate-950 py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-base text-primary-600 font-semibold tracking-wide uppercase">हमारे कार्यक्षेत्र (Pillars)</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl text-balance">
                        चार मुख्य स्तंभ जिन पर हमारा ट्रस्ट आधारित है
                    </p>
                </div>

                <div class="mt-16">
                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                        
                        <!-- Pillar 1: Seva -->
                        <div class="pt-6">
                            <div class="flow-root bg-slate-50 dark:bg-slate-900 rounded-2xl px-6 pb-8 shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 dark:border-slate-800/60 h-full">
                                <div class="-mt-6">
                                    <span class="inline-flex items-center justify-center p-3.5 bg-red-500 text-white rounded-2xl shadow-lg shadow-red-500/20">
                                        <HeartIcon class="w-6 h-6" />
                                    </span>
                                    <h3 class="mt-8 text-lg font-bold text-slate-900 dark:text-white tracking-tight">सेवा (Services)</h3>
                                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                        रक्तदान शिविर, चिकित्सा सहायता, और आपातकालीन आपदा राहत के माध्यम से निस्वार्थ मानव सेवा।
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Pillar 2: Engagement -->
                        <div class="pt-6">
                            <div class="flow-root bg-slate-50 dark:bg-slate-900 rounded-2xl px-6 pb-8 shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 dark:border-slate-800/60 h-full">
                                <div class="-mt-6">
                                    <span class="inline-flex items-center justify-center p-3.5 bg-primary-500 text-white rounded-2xl shadow-lg shadow-primary-500/20">
                                        <UsersIcon class="w-6 h-6" />
                                    </span>
                                    <h3 class="mt-8 text-lg font-bold text-slate-900 dark:text-white tracking-tight">सहभागिता (Engagement)</h3>
                                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                        स्वयंसेवकों का एक बड़ा नेटवर्क जो सामाजिक कार्यों, कार्यक्रमों और सामाजिक कार्यों में सक्रिय भाग लेता है।
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Pillar 3: Support -->
                        <div class="pt-6">
                            <div class="flow-root bg-slate-50 dark:bg-slate-900 rounded-2xl px-6 pb-8 shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 dark:border-slate-800/60 h-full">
                                <div class="-mt-6">
                                    <span class="inline-flex items-center justify-center p-3.5 bg-green-50 text-white rounded-2xl shadow-lg shadow-green-500/20">
                                        <CurrencyRupeeIcon class="w-6 h-6" />
                                    </span>
                                    <h3 class="mt-8 text-lg font-bold text-slate-900 dark:text-white tracking-tight">सहयोग (Support)</h3>
                                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                        पारदर्शी तरीके से धन संचय करके जरूरतमंदों की मदद और विभिन्न कल्याणकारी सामाजिक परियोजनाओं का संचालन।
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Pillar 4: Trust -->
                        <div class="pt-6">
                            <div class="flow-root bg-slate-50 dark:bg-slate-900 rounded-2xl px-6 pb-8 shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 dark:border-slate-800/60 h-full">
                                <div class="-mt-6">
                                    <span class="inline-flex items-center justify-center p-3.5 bg-blue-500 text-white rounded-2xl shadow-lg shadow-blue-500/20">
                                        <BriefcaseIcon class="w-6 h-6" />
                                    </span>
                                    <h3 class="mt-8 text-lg font-bold text-slate-900 dark:text-white tracking-tight">विश्वास (Trust)</h3>
                                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                        हर दान और गतिविधि में पूर्ण पारदर्शिता, नियमित प्रभाव रिपोर्ट (Impact) और समर्थकों का अटूट भरोसा।
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Live Impact Stats Section -->
        <div class="bg-gradient-to-r from-primary-600 to-amber-500 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl mx-auto text-center">
                    <h2 class="text-3xl font-extrabold text-white sm:text-4xl text-balance">
                        हमारा अब तक का लाइव प्रभाव (Real-time Impact)
                    </h2>
                    <p class="mt-3 text-lg text-primary-100">
                        डेटाबेस से सीधे सत्यापित आंकड़े, जो आपके द्वारा लाए गए बदलाव को दर्शाते हैं।
                    </p>
                </div>
                <dl class="mt-10 text-center sm:max-w-3xl sm:mx-auto sm:grid sm:grid-cols-3 sm:gap-8">
                    
                    <div class="flex flex-col bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/10 shadow-lg">
                        <dt class="order-2 mt-2 text-base font-semibold text-primary-100">रक्तदाता (Registered Donors)</dt>
                        <dd class="order-1 text-4xl font-extrabold text-white">{{ formatNumber(stats.total_donors) }}+</dd>
                    </div>

                    <div class="flex flex-col mt-6 sm:mt-0 bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/10 shadow-lg">
                        <dt class="order-2 mt-2 text-base font-semibold text-primary-100">स्वयंसेवक (Active Volunteers)</dt>
                        <dd class="order-1 text-4xl font-extrabold text-white">{{ formatNumber(stats.total_volunteers) }}+</dd>
                    </div>

                    <div class="flex flex-col mt-6 sm:mt-0 bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/10 shadow-lg">
                        <dt class="order-2 mt-2 text-base font-semibold text-primary-100">सामाजिक परियोजनाएं (Projects)</dt>
                        <dd class="order-1 text-4xl font-extrabold text-white">{{ formatNumber(stats.total_projects) }}</dd>
                    </div>

                </dl>
            </div>
        </div>

        <!-- Featured Projects Section -->
        <div class="py-16 bg-slate-50 dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="md:flex md:items-center md:justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white">फीचर्ड परियोजनाएं (Social Projects)</h2>
                        <p class="mt-2 text-slate-500 dark:text-slate-400">समाज कल्याण और विकास के लिए संचालित हमारी प्रमुख परियोजनाएं।</p>
                    </div>
                    <Link :href="route('projects.index')" 
                          class="hidden md:inline-flex items-center text-sm font-semibold text-primary-600 dark:text-primary-400 hover:text-primary-700 transition-colors">
                        सभी प्रोजेक्ट्स देखें <ArrowRightIcon class="w-4 h-4 ml-1" />
                    </Link>
                </div>

                <div v-if="featuredProjects.length > 0" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="project in featuredProjects" :key="project.id" 
                         class="bg-white dark:bg-slate-950 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden hover:shadow-xl transition duration-300 flex flex-col h-full">
                        <div class="relative h-48 bg-slate-100 dark:bg-slate-900 flex items-center justify-center">
                            <img v-if="project.featured_image" 
                                 :src="project.featured_image.startsWith('http') 
                                     ? project.featured_image 
                                     : (project.featured_image.startsWith('images/') ? '/' + project.featured_image : '/storage/' + project.featured_image)" 
                                 class="w-full h-full object-cover" alt="Project Image" />
                            <div v-else class="w-full h-full bg-gradient-to-br from-primary-100 to-amber-100 dark:from-primary-950/20 dark:to-slate-900 flex items-center justify-center text-primary-500">
                                <BriefcaseIcon class="w-12 h-12" />
                            </div>
                            <span class="absolute top-4 left-4 bg-primary-600 text-white text-xs font-semibold px-2.5 py-1 rounded-full uppercase">
                                {{ project.category }}
                            </span>
                        </div>
                        <div class="p-6 flex-grow flex flex-col">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white line-clamp-1">{{ project.title }}</h3>
                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 line-clamp-3 flex-grow">{{ project.description }}</p>
                            
                            <!-- Financial Progress Bar -->
                            <div class="mt-6">
                                <div class="flex justify-between text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">
                                    <span>बजट व्यय प्रोग्रेस (Budget Progress)</span>
                                    <span>{{ getProgressPercent(project) }}%</span>
                                </div>
                                <div class="w-full bg-slate-200 dark:bg-slate-800 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full transition-all duration-500" 
                                         :style="{ width: getProgressPercent(project) + '%' }"></div>
                                </div>
                                <div class="flex justify-between text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                                    <span>कुल बजट: ₹{{ formatNumber(project.budget) }}</span>
                                    <span>खर्च: ₹{{ formatNumber(project.spent) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 border-t border-slate-50 dark:border-slate-900/60">
                            <Link :href="route('projects.show', project.slug)" 
                                  class="w-full inline-flex items-center justify-center px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-full text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900 transition-colors">
                                विवरण देखें (View Details)
                            </Link>
                        </div>
                    </div>
                </div>
                
                <!-- Empty State Fallback -->
                <div v-else class="bg-white dark:bg-slate-950 border border-dashed border-slate-200 dark:border-slate-800 rounded-2xl p-12 text-center">
                    <div class="inline-flex p-3 bg-slate-50 dark:bg-slate-900 rounded-xl text-slate-400 mb-4">
                        <BriefcaseIcon class="w-8 h-8" />
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">जल्द ही सामाजिक परियोजनाएं जोड़ी जाएंगी</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">ट्रस्ट नई परियोजनाओं के नियोजन (Planning) पर काम कर रहा है।</p>
                </div>
            </div>
        </div>

        <!-- Camps Section (Camps & Registrations) -->
        <div class="py-16 bg-white dark:bg-slate-950 border-b border-gray-100 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="md:flex md:items-center md:justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white">रक्तदान शिविर (Blood Camps)</h2>
                        <p class="mt-2 text-slate-500 dark:text-slate-400">आगामी और हाल ही में आयोजित रक्तदान शिविरों का विवरण।</p>
                    </div>
                    <Link :href="route('blood-donation.camps')" 
                          class="hidden md:inline-flex items-center text-sm font-semibold text-primary-600 dark:text-primary-400 hover:text-primary-700 transition-colors">
                        सभी शिविर देखें <ArrowRightIcon class="w-4 h-4 ml-1" />
                    </Link>
                </div>

                <div v-if="camps.length > 0" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="camp in camps" :key="camp.id" 
                         class="bg-slate-50 dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 overflow-hidden flex flex-col h-full shadow-sm hover:shadow-md transition-shadow">
                        <div class="p-6 flex-grow">
                            <!-- Calendar date badge -->
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 p-2.5 rounded-xl flex flex-col items-center justify-center w-12 h-12">
                                    <CalendarIcon class="w-6 h-6" />
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-slate-400 uppercase">शिविर तिथि</span>
                                    <p class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ formatDate(camp.date) }}</p>
                                </div>
                            </div>
                            
                            <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white line-clamp-1">{{ camp.title }}</h3>
                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 line-clamp-2">{{ camp.description }}</p>

                            <div class="mt-6 space-y-2 text-sm text-slate-600 dark:text-slate-400">
                                <div class="flex items-start gap-2">
                                    <MapPinIcon class="w-4 h-4 text-slate-400 mt-0.5" />
                                    <span>स्थान: {{ camp.venue }}, {{ camp.city }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <InformationCircleIcon class="w-4 h-4 text-slate-400" />
                                    <span class="capitalize">स्थिति: {{ camp.status }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 border-t border-slate-100 dark:border-slate-800/60 bg-slate-100/50 dark:bg-slate-900/40">
                            <Link :href="route('blood-donation.camps')" 
                                  class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent bg-red-600 hover:bg-red-700 rounded-full text-sm font-semibold text-white transition-colors">
                                शिविर विवरण देखें
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Empty State Fallback -->
                <div v-else class="bg-slate-50 dark:bg-slate-900 border border-dashed border-slate-200 dark:border-slate-800 rounded-2xl p-12 text-center">
                    <div class="inline-flex p-3 bg-white dark:bg-slate-950 rounded-xl text-slate-400 mb-4">
                        <CalendarIcon class="w-8 h-8" />
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">वर्तमान में कोई शिविर शेड्यूल नहीं है</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">नया कैंप आयोजित करने के लिए कृपया ट्रस्ट कोऑर्डिनेटर से संपर्क करें।</p>
                </div>
            </div>
        </div>

        <!-- Latest News & Blog Feed Section -->
        <div class="py-16 bg-slate-50 dark:bg-slate-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="md:flex md:items-center md:justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white">नवीनतम समाचार और गतिविधियाँ (News)</h2>
                        <p class="mt-2 text-slate-500 dark:text-slate-400">ट्रस्ट द्वारा की गई गतिविधियाँ और आवश्यक घोषणाएं।</p>
                    </div>
                </div>

                <div v-if="news.length > 0" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="item in news" :key="item.id" 
                         class="bg-white dark:bg-slate-950 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden flex flex-col h-full hover:shadow-lg transition duration-300">
                        <div class="p-6 flex-grow flex flex-col">
                            <span class="text-xs font-semibold text-primary-600 uppercase tracking-wider mb-2">
                                {{ item.category }}
                            </span>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white line-clamp-2 leading-tight">
                                {{ item.title }}
                            </h3>
                            <p class="mt-3 text-sm text-slate-500 dark:text-slate-400 line-clamp-3 flex-grow leading-relaxed">
                                {{ item.excerpt || item.content }}
                            </p>
                            <div class="mt-6 flex items-center text-xs text-slate-400">
                                <DocumentTextIcon class="w-4 h-4 mr-1.5" />
                                <span>प्रकाशित: {{ formatDate(item.published_at || item.created_at) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State Fallback -->
                <div v-else class="bg-white dark:bg-slate-950 border border-dashed border-slate-200 dark:border-slate-800 rounded-2xl p-12 text-center">
                    <div class="inline-flex p-3 bg-slate-50 dark:bg-slate-900 rounded-xl text-slate-400 mb-4">
                        <DocumentTextIcon class="w-8 h-8" />
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">कोई समाचार उपलब्ध नहीं है</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">हाल ही में कोई गतिविधि या घोषणा पोस्ट नहीं की गई है।</p>
                </div>
            </div>
        </div>

    </PublicLayout>
</template>
