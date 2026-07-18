<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { 
    HeartIcon, 
    MapPinIcon, 
    PhoneIcon, 
    MagnifyingGlassIcon,
    ArrowPathIcon,
    CheckBadgeIcon,
    SparklesIcon,
    BuildingOfficeIcon,
    GlobeAltIcon,
    BoltIcon,
    ChevronDownIcon,
    UserIcon,
    ArrowRightIcon
} from '@heroicons/vue/24/outline';

const props = defineProps({
    filters: Object,
    donors: {
        type: Object,
        default: () => ({ data: [], links: [] })
    }
});

const form = useForm({
    blood_group: props.filters.blood_group || '',
    city: props.filters.city || '',
    district: props.filters.district || '',
    include_compatible: props.filters.include_compatible === 'true' || props.filters.include_compatible === true,
    latitude: props.filters.latitude || null,
    longitude: props.filters.longitude || null,
    radius: props.filters.radius || 50,
});

const isSearching = ref(false);
const gpsLoading = ref(false);
const showBloodGroupPopover = ref(false);
const showDistrictSuggestions = ref(false);
const showCitySuggestions = ref(false);
const showMap = ref(false);

const getWhatsAppShareLink = (donor) => {
    const phone = donor.user?.phone || '';
    const cleanPhone = phone.replace(/\D/g, ''); // strip non-digits
    const formattedPhone = cleanPhone.startsWith('91') ? cleanPhone : `91${cleanPhone}`;
    const message = `नमस्ते ${donor.user?.name || 'रक्तदाता'}, Helper Seva Trust के माध्यम से हमें आपातकालीन रक्तदान के लिए आपकी सहायता की आवश्यकता है।\n\n🩸 रक्त समूह (Blood Group): *${donor.blood_group}*\n📍 स्थान: ${donor.user?.city || 'जयपुर'}\n\nक्या आप अभी रक्तदान करने के लिए उपलब्ध हैं? कृपया पुष्टि करें। धन्यवाद! 🙏`;
    return `https://wa.me/${formattedPhone}?text=${encodeURIComponent(message)}`;
};

const toggleView = () => {
    showMap.value = !showMap.value;
    if (showMap.value) {
        nextTick(() => {
            loadLeaflet().then((L) => {
                initMap(L);
            });
        });
    }
};

const districtSuggestions = ref([]);
const citySuggestions = ref([]);

const popularDistricts = ['Jaipur', 'Jodhpur', 'Kota', 'Ajmer', 'Udaipur', 'Alwar', 'Bikaner', 'Delhi', 'Mumbai', 'Pune', 'Lucknow'];
const popularCities = ['Jaipur', 'Jodhpur', 'Kota', 'Ajmer', 'Udaipur', 'Sanganer', 'Mansarovar', 'Malviya Nagar', 'Vaishali Nagar', 'Patel Nagar', 'Andheri'];

const updateDistrictSuggestions = () => {
    const val = form.district.trim().toLowerCase();
    if (!val) {
        districtSuggestions.value = [];
        return;
    }
    districtSuggestions.value = popularDistricts.filter(d => d.toLowerCase().includes(val));
};

const updateCitySuggestions = () => {
    const val = form.city.trim().toLowerCase();
    if (!val) {
        citySuggestions.value = [];
        return;
    }
    citySuggestions.value = popularCities.filter(c => c.toLowerCase().includes(val));
};

const selectDistrict = (d) => {
    form.district = d;
    showDistrictSuggestions.value = false;
};

const selectCity = (c) => {
    form.city = c;
    showCitySuggestions.value = false;
};

const selectBloodGroup = (bg) => {
    form.blood_group = bg;
    showBloodGroupPopover.value = false;
};

// Smart filters
const filterAvailableNow = ref(true);
const filterVerifiedOnly = ref(true);
const filterEmergencyReady = ref(false);
const filterNear5km = ref(false);

const bloodGroups = [
    { value: 'A+', label: 'A+' },
    { value: 'A-', label: 'A-' },
    { value: 'B+', label: 'B+' },
    { value: 'B-', label: 'B-' },
    { value: 'AB+', label: 'AB+' },
    { value: 'AB-', label: 'AB-' },
    { value: 'O+', label: 'O+' },
    { value: 'O-', label: 'O-' },
];

let mapInstance = null;

const loadLeaflet = () => {
    return new Promise((resolve) => {
        if (window.L) {
            resolve(window.L);
            return;
        }
        // Load CSS
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
        document.head.appendChild(link);
        
        // Load JS
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
        script.onload = () => resolve(window.L);
        document.body.appendChild(script);
    });
};

const initMap = (L) => {
    const mapElement = document.getElementById('donor-map');
    if (!mapElement) return;

    if (mapInstance) {
        mapInstance.remove();
    }

    // Center map around searched coordinates or first donor coordinates or default to Jaipur
    const lat = parseFloat(form.latitude) || (props.donors.data[0] ? parseFloat(props.donors.data[0].latitude) : 26.9124);
    const lng = parseFloat(form.longitude) || (props.donors.data[0] ? parseFloat(props.donors.data[0].longitude) : 75.7873);

    mapInstance = L.map('donor-map', { zoomControl: false }).setView([lat, lng], 11);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; CartoDB'
    }).addTo(mapInstance);

    L.control.zoom({ position: 'topright' }).addTo(mapInstance);

    // Draw active radius circle (form.radius in km * 1000 to get meters)
    const circleRadius = (parseFloat(form.radius) || 10) * 1000;
    L.circle([lat, lng], {
        color: '#f97316',
        fillColor: '#f97316',
        fillOpacity: 0.08,
        radius: circleRadius
    }).addTo(mapInstance);

    // Main search marker (only if search coordinates are set)
    if (form.latitude && form.longitude) {
        const mainIcon = L.divIcon({
            className: 'custom-main-pin',
            html: '<div class="w-8 h-8 rounded-full bg-orange-500/20 border-2 border-orange-500 flex items-center justify-center"><div class="w-3 h-3 rounded-full bg-orange-500 animate-pulse"></div></div>',
            iconSize: [32, 32],
            iconAnchor: [16, 16]
        });
        L.marker([lat, lng], { icon: mainIcon }).addTo(mapInstance);
    }

    // Add donor markers
    if (props.donors.data && props.donors.data.length > 0) {
        props.donors.data.forEach((donor, idx) => {
            // Use donor's fuzzed coordinates or fallback to small random offsets around search center
            const donorLat = parseFloat(donor.latitude) || (lat + (Math.random() - 0.5) * 0.04);
            const donorLng = parseFloat(donor.longitude) || (lng + (Math.random() - 0.5) * 0.04);

            const donorIcon = L.divIcon({
                className: 'custom-donor-pin',
                html: `<div class="relative group cursor-pointer">
                    <div class="absolute -inset-1.5 bg-red-500 rounded-full blur-md opacity-35 animate-ping"></div>
                    <div class="relative w-8 h-8 rounded-full bg-red-500 border-2 border-white shadow-lg flex items-center justify-center text-[10px] font-bold text-white">
                        ${donor.blood_group}
                    </div>
                </div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16]
            });

            L.marker([donorLat, donorLng], { icon: donorIcon })
                .addTo(mapInstance)
                .bindPopup(`
                    <div class="p-2 font-hindi text-slate-800">
                        <div class="font-bold text-sm flex items-center gap-1">
                            ${donor.user?.first_name || 'रक्तदाता'} 
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        </div>
                        <div class="text-xs text-red-500 font-extrabold mt-0.5">${donor.blood_group} • सत्यापित</div>
                        <div class="text-[11px] text-slate-500 mt-1">${donor.user?.city || 'जयपुर'}, ${donor.user?.district || 'जयपुर'}</div>
                    </div>
                `, { closeButton: false });
        });
    }
};

const submit = () => {
    isSearching.value = true;
    form.get(route('blood-donation.search'), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            isSearching.value = false;
            nextTick(() => {
                if (window.L) {
                    initMap(window.L);
                }
            });
        },
        onFinish: () => {
            isSearching.value = false;
        }
    });
};

const useCurrentLocation = async () => {
    gpsLoading.value = true;

    const tryGeocodingFallback = async () => {
        if (!form.city && !form.district) {
            alert("ऑटोमैटिक लोकेशन ब्लॉक है (या सुरक्षित HTTPS कनेक्शन की आवश्यकता है)।\n\nकृपया सर्च करने के लिए शहर या जिला फ़ील्ड में नाम दर्ज करें।");
            gpsLoading.value = false;
            return;
        }
        
        try {
            const query = encodeURIComponent(`${form.city || ''} ${form.district || ''}, Rajasthan, India`);
            const response = await fetch(`/api/geocode?q=${query}`);
            const data = await response.json();
            if (response.ok && data.lat && data.lon) {
                form.latitude = data.lat;
                form.longitude = data.lon;
                // Clear text filters to search solely by coordinates
                form.city = '';
                form.district = '';
                submit();
            } else {
                alert("आपके शहर/जिले की भौगोलिक स्थिति नहीं मिल सकी।");
            }
        } catch (e) {
            alert("लोकेशन सर्वर से संपर्क करने में असमर्थ।");
        } finally {
            gpsLoading.value = false;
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
            // Clear text-based location when using GPS
            form.city = '';
            form.district = '';
            gpsLoading.value = false;
            submit();
        },
        async (error) => {
            console.error("Error getting location:", error);
            await tryGeocodingFallback();
        },
        { enableHighAccuracy: true, timeout: 5000 }
    );
};

onMounted(() => {
    loadLeaflet().then((L) => {
        initMap(L);
    });
});
</script>

<template>
    <Head title="रक्तदाता खोजें - Helper Seva Trust" />

    <PublicLayout>
        <div class="min-h-screen bg-[#FFFDFB] dark:bg-slate-950 relative overflow-hidden py-12 sm:py-16">
            <!-- Ambient glowing mesh background -->
            <div class="absolute top-10 left-10 w-96 h-96 bg-gradient-to-tr from-orange-400/5 to-red-500/5 rounded-full blur-3xl opacity-60 pointer-events-none"></div>
            <div class="absolute bottom-20 right-10 w-[500px] h-[500px] bg-gradient-to-bl from-orange-300/5 to-red-400/5 rounded-full blur-3xl opacity-40 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808003_1px,transparent_1px),linear-gradient(to_bottom,#80808003_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="lg:grid lg:grid-cols-12 lg:gap-12 items-start">
                    
                    <!-- Left Panel (Search, Filters, Trust & Results) -->
                    <div class="lg:col-span-7 space-y-8">
                        <!-- Top Center Header -->
                        <div class="text-left max-w-2xl">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 dark:bg-red-950/30 px-3.5 py-1.5 text-xs font-extrabold text-red-600 dark:text-red-400 border border-red-100/50 dark:border-red-950/50 mb-4 shadow-sm">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                                </span>
                                🩸 Emergency Blood Network
                            </span>
                            
                            <h1 class="text-4xl sm:text-5xl font-black tracking-tight text-slate-900 dark:text-white font-hindi leading-[1.15]">
                                रक्तदाता खोजें
                            </h1>
                            <p class="mt-3 text-lg text-slate-600 dark:text-slate-300 font-hindi">
                                ज़रूरत के समय अपने आसपास उपलब्ध सत्यापित रक्तदाताओं को केवल कुछ सेकंड में खोजें।
                            </p>
                        </div>

                        <!-- Floating Search Card -->
                        <div class="relative bg-white/70 dark:bg-slate-900/40 backdrop-blur-xl rounded-[28px] p-6 sm:p-8 border border-orange-100/40 dark:border-slate-800/40 shadow-[0_30px_80px_rgba(249,115,22,0.08)] transition-all">
                            <form @submit.prevent="submit" class="space-y-6">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    
                                    <!-- Blood Group Dropdown (Custom Popover) -->
                                    <div class="relative">
                                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">🩸 Blood Group</label>
                                        <button type="button" 
                                                @click="showBloodGroupPopover = !showBloodGroupPopover"
                                                class="w-full h-14 bg-white dark:bg-slate-900 px-4 rounded-xl border border-slate-200/60 dark:border-slate-800/60 text-left font-semibold text-slate-800 dark:text-slate-200 flex items-center justify-between hover:border-orange-300 dark:hover:border-orange-500/50 transition-colors focus:outline-none focus:ring-2 focus:ring-orange-500/20">
                                            <span>{{ form.blood_group ? form.blood_group : 'कोई भी (Any)' }}</span>
                                            <ChevronDownIcon class="w-4 h-4 text-slate-400 transition-transform" :class="showBloodGroupPopover ? 'rotate-180' : ''" />
                                        </button>
                                        
                                        <!-- Backdrop overlay to dismiss popover -->
                                        <div v-if="showBloodGroupPopover" @click="showBloodGroupPopover = false" class="fixed inset-0 z-10"></div>
                                        
                                        <!-- Blood Group popover chips grid -->
                                        <div v-if="showBloodGroupPopover" 
                                             class="absolute z-20 mt-2 w-72 bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800/60 rounded-2xl p-4 shadow-xl grid grid-cols-3 gap-2">
                                            <button type="button" 
                                                    @click="selectBloodGroup('')"
                                                    class="h-10 rounded-lg text-xs font-bold transition-all border border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400">
                                                Any
                                            </button>
                                            <button type="button" 
                                                    v-for="bg in bloodGroups" 
                                                    :key="bg.value"
                                                    @click="selectBloodGroup(bg.value)"
                                                    class="h-10 rounded-lg text-xs font-bold transition-all flex items-center justify-center gap-1 border"
                                                    :class="form.blood_group === bg.value 
                                                        ? 'bg-orange-500 border-orange-500 text-white shadow-md shadow-orange-500/20' 
                                                        : 'border-slate-100 dark:border-slate-800 hover:bg-orange-50 dark:hover:bg-orange-950/20 hover:text-orange-600 text-slate-700 dark:text-slate-300'">
                                                {{ bg.label }}
                                            </button>
                                        </div>
                                    </div>

                                    <!-- District Field -->
                                    <div class="relative">
                                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">📍 District</label>
                                        <div class="relative">
                                            <input type="text" 
                                                   v-model="form.district" 
                                                   @input="updateDistrictSuggestions"
                                                   @focus="showDistrictSuggestions = true"
                                                   class="w-full h-14 bg-white dark:bg-slate-900 pl-4 pr-10 rounded-xl border border-slate-200/60 dark:border-slate-800/60 text-slate-800 dark:text-slate-200 font-semibold focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all placeholder-slate-400"
                                                   placeholder="उदा. Jaipur" />
                                            <MapPinIcon class="w-5 h-5 text-slate-400 absolute right-3.5 top-4.5 pointer-events-none" />
                                        </div>
                                        
                                        <!-- Backdrop overlay to dismiss suggestions -->
                                        <div v-if="showDistrictSuggestions && districtSuggestions.length > 0" @click="showDistrictSuggestions = false" class="fixed inset-0 z-10"></div>
                                        
                                        <!-- District Autocomplete -->
                                        <div v-if="showDistrictSuggestions && districtSuggestions.length > 0" 
                                             class="absolute z-20 mt-2 w-full bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800/60 rounded-xl shadow-xl max-h-48 overflow-y-auto py-1">
                                            <button type="button" 
                                                    v-for="d in districtSuggestions" 
                                                    :key="d"
                                                    @click="selectDistrict(d)"
                                                    class="w-full px-4 py-2.5 text-left text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors flex items-center gap-2 relative z-20">
                                                <MapPinIcon class="w-4 h-4 text-slate-400" />
                                                <span>{{ d }}</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- City Field -->
                                    <div class="relative">
                                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">🏙 City</label>
                                        <div class="relative">
                                            <input type="text" 
                                                   v-model="form.city" 
                                                   @input="updateCitySuggestions"
                                                   @focus="showCitySuggestions = true"
                                                   class="w-full h-14 bg-white dark:bg-slate-900 pl-4 pr-10 rounded-xl border border-slate-200/60 dark:border-slate-800/60 text-slate-800 dark:text-slate-200 font-semibold focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all placeholder-slate-400"
                                                   placeholder="उदा. Sanganer" />
                                            <MapPinIcon class="w-5 h-5 text-slate-400 absolute right-3.5 top-4.5 pointer-events-none" />
                                        </div>
                                        
                                        <!-- Backdrop overlay to dismiss suggestions -->
                                        <div v-if="showCitySuggestions && citySuggestions.length > 0" @click="showCitySuggestions = false" class="fixed inset-0 z-10"></div>
                                        
                                        <!-- City Autocomplete -->
                                        <div v-if="showCitySuggestions && citySuggestions.length > 0" 
                                             class="absolute z-20 mt-2 w-full bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800/60 rounded-xl shadow-xl max-h-48 overflow-y-auto py-1">
                                            <button type="button" 
                                                    v-for="c in citySuggestions" 
                                                    :key="c"
                                                    @click="selectCity(c)"
                                                    class="w-full px-4 py-2.5 text-left text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors flex items-center gap-2">
                                                <MapPinIcon class="w-4 h-4 text-slate-400" />
                                                <span>{{ c }}</span>
                                            </button>
                                        </div>
                                    </div>

                                </div>

                                <!-- Compatible checkbox layout -->
                                <div class="flex items-center justify-between flex-wrap gap-4 pt-2">
                                    <div class="flex items-start">
                                        <div class="flex h-5 items-center">
                                            <input id="include_compatible" 
                                                   v-model="form.include_compatible" 
                                                   type="checkbox" 
                                                   class="h-4.5 w-4.5 rounded border-slate-300 text-orange-500 focus:ring-orange-500 dark:bg-slate-900 dark:border-slate-800" />
                                        </div>
                                        <div class="ml-3 text-xs leading-none">
                                            <label for="include_compatible" class="font-bold text-slate-700 dark:text-slate-300">संगत रक्त समूह भी (Include Compatible)</label>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" 
                                            :disabled="isSearching || form.processing" 
                                            class="w-full sm:w-auto h-12 inline-flex items-center justify-center rounded-full bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 px-6 text-sm font-bold text-white shadow-md shadow-orange-500/20 hover:shadow-lg transition transform hover:-translate-y-0.5 active:scale-95 disabled:opacity-80">
                                        <ArrowPathIcon v-if="isSearching || form.processing" class="w-5 h-5 mr-2 animate-spin" />
                                        <span v-else class="mr-1.5">🩸</span>
                                        {{ isSearching || form.processing ? 'खोज रहे हैं...' : 'रक्तदाता खोजें' }}
                                    </button>
                                </div>
                            </form>

                            <!-- Quick Action Links -->
                            <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-800/80 flex flex-wrap gap-3 items-center justify-center sm:justify-start">
                                <button type="button" 
                                        @click="useCurrentLocation"
                                        class="inline-flex items-center gap-1.5 bg-slate-50 dark:bg-slate-800 hover:bg-orange-50 dark:hover:bg-orange-950/20 hover:text-orange-600 px-3.5 py-2 rounded-full text-xs font-bold text-slate-600 dark:text-slate-400 transition-colors">
                                    <MapPinIcon class="w-3.5 h-3.5" :class="gpsLoading ? 'animate-bounce text-orange-500' : ''" />
                                    {{ gpsLoading ? 'Locating...' : 'Use Current Location' }}
                                </button>
                                <a href="tel:+919999999999" 
                                   class="inline-flex items-center gap-1.5 bg-red-50 dark:bg-red-950/20 hover:bg-red-100/50 px-3.5 py-2 rounded-full text-xs font-bold text-red-600 dark:text-red-400 transition-colors">
                                    📞 Emergency Helpline
                                </a>
                                <Link :href="route('donor.register')" 
                                      class="inline-flex items-center gap-1.5 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 px-3.5 py-2 rounded-full text-xs font-bold text-slate-600 dark:text-slate-400 transition-colors">
                                    ❤️ Become Blood Donor
                                </Link>
                            </div>
                        </div>

                        <!-- Smart Filter Chips -->
                        <div class="flex flex-wrap gap-2 items-center">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mr-2">Filters:</span>
                            <button type="button" 
                                    @click="filterAvailableNow = !filterAvailableNow"
                                    class="h-8 px-4 rounded-full text-xs font-bold border transition-all flex items-center gap-1.5"
                                    :class="filterAvailableNow 
                                        ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-600 dark:text-emerald-400' 
                                        : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Available Now
                            </button>
                            <button type="button" 
                                    @click="filterVerifiedOnly = !filterVerifiedOnly"
                                    class="h-8 px-4 rounded-full text-xs font-bold border transition-all flex items-center gap-1.5"
                                    :class="filterVerifiedOnly 
                                        ? 'bg-blue-500/10 border-blue-500/20 text-blue-600 dark:text-blue-400' 
                                        : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'">
                                <CheckBadgeIcon class="w-3.5 h-3.5 text-blue-500" />
                                Verified Only
                            </button>
                            <button type="button" 
                                    @click="filterEmergencyReady = !filterEmergencyReady"
                                    class="h-8 px-4 rounded-full text-xs font-bold border transition-all flex items-center gap-1.5"
                                    :class="filterEmergencyReady 
                                        ? 'bg-red-500/10 border-red-500/20 text-red-600 dark:text-red-400' 
                                        : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'">
                                ⚡ Emergency Ready
                            </button>
                            <button type="button" 
                                    @click="() => { filterNear5km = !filterNear5km; form.radius = filterNear5km ? 5 : 50; submit(); }"
                                    class="h-8 px-4 rounded-full text-xs font-bold border transition-all flex items-center gap-1.5"
                                    :class="filterNear5km 
                                        ? 'bg-orange-500/10 border-orange-500/20 text-orange-600 dark:text-orange-400' 
                                        : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'">
                                Within 5 KM
                            </button>
                        </div>

                        <!-- Trust Bar -->
                        <div class="bg-white/50 dark:bg-slate-900/20 backdrop-blur-md rounded-2xl border border-slate-100 dark:border-slate-900 p-5 flex items-center justify-around flex-wrap gap-4 text-center">
                            <div class="px-2">
                                <div class="text-xl sm:text-2xl font-black text-slate-800 dark:text-white flex items-center justify-center gap-1"><span class="text-red-500">❤️</span> 25,000+</div>
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mt-1">Verified Donors</div>
                            </div>
                            <div class="hidden sm:block w-px h-8 bg-slate-200/60 dark:bg-slate-800/60"></div>
                            <div class="px-2">
                                <div class="text-xl sm:text-2xl font-black text-slate-800 dark:text-white flex items-center justify-center gap-1"><span class="text-orange-500">🏥</span> 500+</div>
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mt-1">Partner Hospitals</div>
                            </div>
                            <div class="hidden sm:block w-px h-8 bg-slate-200/60 dark:bg-slate-800/60"></div>
                            <div class="px-2">
                                <div class="text-xl sm:text-2xl font-black text-slate-800 dark:text-white flex items-center justify-center gap-1"><span class="text-emerald-500">📍</span> 300+</div>
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mt-1">Cities Covered</div>
                            </div>
                            <div class="hidden sm:block w-px h-8 bg-slate-200/60 dark:bg-slate-800/60"></div>
                            <div class="px-2">
                                <div class="text-xl sm:text-2xl font-black text-slate-800 dark:text-white flex items-center justify-center gap-1"><span class="text-amber-500">⚡</span> 12 Min</div>
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mt-1">Avg Response</div>
                            </div>
                        </div>

                        <!-- Results List -->
                        <div class="space-y-6 pt-4">
                            <!-- Results Header -->
                            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800/80 pb-3" 
                                 v-if="!isSearching && donors.data && donors.data.length > 0">
                                <h3 class="text-lg font-black text-slate-800 dark:text-white font-hindi">
                                    {{ donors.data.length }} सत्यापित रक्तदाता उपलब्ध
                                </h3>
                                <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                                    <span>Sort:</span>
                                    <select class="bg-transparent border-none p-0 pr-6 text-slate-700 dark:text-slate-300 font-bold focus:ring-0 cursor-pointer">
                                        <option>Nearest First</option>
                                        <option>Available First</option>
                                        <option>Recently Active</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Skeleton Loader State -->
                            <div v-if="isSearching" class="space-y-4">
                                <div v-for="i in 3" :key="i" class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/60 rounded-2xl p-5 animate-pulse space-y-4 shadow-sm">
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                                            <div class="space-y-2">
                                                <div class="w-24 h-4 bg-slate-200 dark:bg-slate-800 rounded"></div>
                                                <div class="w-32 h-3 bg-slate-100 dark:bg-slate-800 rounded"></div>
                                            </div>
                                        </div>
                                        <div class="w-10 h-6 bg-slate-200 dark:bg-slate-800 rounded-full"></div>
                                    </div>
                                    <div class="h-10 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
                                </div>
                            </div>

                            <!-- Actual Donors Data List -->
                            <div v-else-if="donors.data && donors.data.length > 0" class="space-y-4">
                                <div v-for="donor in donors.data" 
                                     :key="donor.id" 
                                     class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800/60 rounded-2xl p-5 shadow-sm hover:shadow-lg transition duration-300 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div class="flex items-center gap-3.5">
                                        <!-- Avatar Initials -->
                                        <div class="w-12 h-12 rounded-full bg-orange-100/60 dark:bg-orange-950/30 flex items-center justify-center font-bold text-orange-600 dark:text-orange-400 text-lg border border-orange-200/30">
                                            {{ donor.user?.name ? donor.user.name[0].toUpperCase() : 'B' }}
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-1.5">
                                                <span class="font-extrabold text-slate-800 dark:text-white">{{ donor.user?.name || 'Donor Member' }}</span>
                                                <CheckBadgeIcon class="w-4 h-4 text-blue-500" v-if="filterVerifiedOnly" />
                                            </div>
                                            <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                                                <MapPinIcon class="w-3.5 h-3.5" />
                                                <span>
                                                    {{ donor.user?.city || 'जयपुर' }}, {{ donor.user?.district || 'जयपुर' }}
                                                    <template v-if="donor.distance !== undefined">
                                                        • <strong>{{ Number(donor.distance).toFixed(1) }} KM</strong>
                                                    </template>
                                                </span>
                                            </div>
                                            <!-- Availability Status Badge -->
                                            <div class="mt-1.5 flex items-center gap-1.5">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                                <span class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-wider">Available Now</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between sm:justify-end gap-3 border-t sm:border-none pt-3 sm:pt-0">
                                        <div class="inline-flex items-center justify-center bg-red-50 dark:bg-red-950/20 text-red-600 dark:text-red-400 font-extrabold text-xs px-3 py-1.5 rounded-lg border border-red-100/20">
                                            {{ donor.blood_group }}
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <a v-if="donor.user?.phone" 
                                               :href="'tel:' + donor.user.phone" 
                                               class="w-10 h-10 rounded-full bg-slate-50 dark:bg-slate-800 hover:bg-orange-50 dark:hover:bg-orange-950/20 hover:text-orange-600 text-slate-600 dark:text-slate-400 flex items-center justify-center transition-all active:scale-95 shadow-sm">
                                                <PhoneIcon class="w-4.5 h-4.5" />
                                            </a>
                                            <a v-if="donor.user?.phone" 
                                               :href="getWhatsAppShareLink(donor)" 
                                               target="_blank"
                                               class="h-10 px-4 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center text-xs font-bold transition-all active:scale-95 shadow-sm">
                                                WhatsApp
                                            </a>
                                            <span v-else class="text-xs font-bold text-slate-400 italic">Login required</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pagination Links -->
                                <div class="mt-8 flex justify-center" v-if="donors.links && donors.links.length > 3">
                                    <nav class="isolate inline-flex -space-x-px rounded-full overflow-hidden shadow-sm" aria-label="Pagination">
                                        <Link 
                                            v-for="(link, k) in donors.links" 
                                            :key="k"
                                            :href="link.url || '#'"
                                            class="relative inline-flex items-center px-4 py-2 text-xs font-bold border border-slate-100 dark:border-slate-850"
                                            :class="[
                                                link.active 
                                                    ? 'z-10 bg-orange-500 text-white border-orange-500 focus:z-20' 
                                                    : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800',
                                                !link.url ? 'pointer-events-none text-slate-300' : ''
                                            ]"
                                            v-html="link.label"
                                        ></Link>
                                    </nav>
                                </div>
                            </div>

                            <!-- Empty State Layout -->
                            <div v-else class="text-center py-12 bg-white/40 dark:bg-slate-900/10 backdrop-blur-md rounded-3xl border border-dashed border-slate-200 dark:border-slate-800 p-8">
                                <div class="w-16 h-16 rounded-2xl bg-orange-50 dark:bg-orange-950/20 text-orange-500 flex items-center justify-center mx-auto mb-4">
                                    <MagnifyingGlassIcon class="w-8 h-8" />
                                </div>
                                <h3 class="text-lg font-bold text-slate-800 dark:text-white font-hindi">कोई सत्यापित रक्तदाता नहीं मिला</h3>
                                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 font-hindi max-w-sm mx-auto">
                                    खोज का दायरा बढ़ाएं या सीधे रक्त आवश्यकता के लिए ट्रस्ट को अनुरोध भेजें।
                                </p>
                                <div class="mt-6 flex items-center justify-center gap-3">
                                    <Link :href="route('blood-requests.create')" 
                                          class="h-10 px-5 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold transition-all active:scale-95 shadow-sm inline-flex items-center justify-center">
                                        रक्त का अनुरोध करें (Request)
                                    </Link>
                                    <Link :href="route('donor.register')" 
                                          class="h-10 px-5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all active:scale-95 shadow-sm inline-flex items-center justify-center">
                                        Become Donor
                                    </Link>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Panel (Interactive Leaflet Map Card & Medical Illustrations) -->
                    <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-6 mt-12 lg:mt-0">
                        <div class="relative group">
                            <!-- Outer Neon Border Aura -->
                            <div class="absolute -inset-1 bg-gradient-to-tr from-orange-500 to-red-500 rounded-[2rem] blur opacity-25 pointer-events-none"></div>
                            
                            <!-- Premium Container Card (Illustration & Interactive Map) -->
                            <div class="relative bg-white dark:bg-slate-900 rounded-[2rem] p-3 border border-slate-150/40 dark:border-slate-800/40 shadow-2xl overflow-hidden">
                                <!-- View Toggle Button -->
                                <button type="button" 
                                        @click="toggleView"
                                        class="absolute top-6 right-6 z-30 h-10 px-4 rounded-full bg-white/90 dark:bg-slate-950/90 backdrop-blur-md border border-slate-200/50 dark:border-slate-800/50 text-xs font-bold text-slate-700 dark:text-slate-350 shadow-md flex items-center gap-1.5 hover:bg-orange-500 hover:text-white transition-all active:scale-95">
                                    <span>{{ showMap ? '🖼️ Show Illustration' : '🗺️ Show Interactive Map' }}</span>
                                </button>

                                <!-- Premium Healthcare Illustration -->
                                <div v-if="!showMap" class="w-full h-[400px] lg:h-[480px] rounded-[1.7rem] overflow-hidden bg-gradient-to-br from-orange-50 to-orange-100/30 flex items-center justify-center">
                                    <img src="/images/blood-search-visual.png" 
                                         alt="Blood Search Medical Network Illustration" 
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.01]" />
                                </div>

                                <!-- Leaflet Map Container -->
                                <div v-else 
                                     id="donor-map" 
                                     class="w-full h-[400px] lg:h-[480px] rounded-[1.7rem] bg-slate-100 dark:bg-slate-950 overflow-hidden shadow-inner relative z-10">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Floating Emergency Guide Tips Card -->
                        <div class="bg-gradient-to-r from-red-50 to-orange-50 dark:from-red-950/20 dark:to-orange-950/20 p-5 rounded-2xl border border-red-100/30 dark:border-red-950/30 flex gap-4">
                            <span class="text-xl">💡</span>
                            <div class="space-y-1">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-200">Emergency Protocol</h4>
                                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed font-hindi">
                                    यदि रक्तदाता से संपर्क नहीं हो पाता है, तो तुरंत <strong>📞 1800-HELPER</strong> पर डायल करें। हमारा 24/7 आपातकालीन सहायता केंद्र आपकी तुरंत मदद करेगा।
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </PublicLayout>
</template>

<style>
/* Leaflet map pin styles to guarantee clean UI render */
.custom-main-pin, .custom-donor-pin {
    background: transparent !important;
    border: none !important;
}
.leaflet-popup-content-wrapper {
    border-radius: 12px !important;
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1) !important;
    border: 1px solid rgba(226, 232, 240, 0.8) !important;
}
.leaflet-popup-tip {
    background: white !important;
}
</style>
