import { ref } from 'vue';

// Shared reactive dark-mode state (module-level singleton)
const isDark = ref(
    typeof document !== 'undefined' && document.documentElement.classList.contains('dark')
);

function apply(value) {
    isDark.value = value;
    const root = document.documentElement;
    root.classList.toggle('dark', value);
    try {
        localStorage.setItem('theme', value ? 'dark' : 'light');
    } catch (e) { /* ignore */ }
}

export function useDarkMode() {
    const toggle = () => apply(!isDark.value);
    return { isDark, toggle };
}
