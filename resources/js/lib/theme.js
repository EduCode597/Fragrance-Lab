import { ref } from 'vue';

const STORAGE_KEY = 'flph-theme';
const theme = ref('light');
let initialized = false;

function applyTheme(val) {
    theme.value = val;
    if (typeof document !== 'undefined') {
        document.documentElement.dataset.theme = val;
    }
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(val));
    } catch {
        // Ignore storage errors in restricted contexts
    }
}

export function initTheme() {
    if (initialized) return;
    initialized = true;
    let initial = 'light';
    try {
        const stored = JSON.parse(localStorage.getItem(STORAGE_KEY));
        if (stored === 'dark' || stored === 'light') {
            initial = stored;
        } else if (typeof window !== 'undefined' && window.matchMedia?.('(prefers-color-scheme: dark)').matches) {
            initial = 'dark';
        }
    } catch {
        // Fallback to light
    }
    applyTheme(initial);
}

export function useTheme() {
    initTheme();
    const toggleTheme = () => applyTheme(theme.value === 'dark' ? 'light' : 'dark');
    return { theme, toggleTheme };
}
