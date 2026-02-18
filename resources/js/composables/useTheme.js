import { ref } from 'vue';

const STORAGE_KEY = 'theme';

export function useTheme() {
    const isDark = ref(
        typeof document !== 'undefined' && document.documentElement.classList.contains('dark')
    );

    const applyTheme = (dark) => {
        isDark.value = dark;
        if (dark) {
            document.documentElement.classList.add('dark');
            localStorage.setItem(STORAGE_KEY, 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem(STORAGE_KEY, 'light');
        }
    };

    const toggleTheme = () => {
        applyTheme(!isDark.value);
    };

    const setTheme = (theme) => {
        applyTheme(theme === 'dark');
    };

    return {
        isDark,
        toggleTheme,
        setTheme,
        applyTheme,
    };
}
