/**
 * Composable pour lire/écrire la configuration du format d'impression (facture).
 * Persistance dans localStorage.
 */
import { ref, watch } from 'vue';
import { PRINT_FORMAT_STORAGE_KEY, defaultPrintFormat, marginSizes, fontSizes, TABLE_COLUMN_KEYS, SECTION_KEYS } from '../config/printFormat';

function normalizeColumnOrder(columnOrder) {
    if (!Array.isArray(columnOrder) || columnOrder.length === 0) return [...TABLE_COLUMN_KEYS];
    const set = new Set(columnOrder);
    const ordered = columnOrder.filter((k) => TABLE_COLUMN_KEYS.includes(k));
    TABLE_COLUMN_KEYS.forEach((k) => { if (!set.has(k)) ordered.push(k); });
    return ordered;
}

function normalizeSectionOrder(sectionOrder) {
    if (!Array.isArray(sectionOrder) || sectionOrder.length === 0) return [...SECTION_KEYS];
    const set = new Set(sectionOrder);
    const ordered = sectionOrder.filter((k) => SECTION_KEYS.includes(k));
    SECTION_KEYS.forEach((k) => { if (!set.has(k)) ordered.push(k); });
    return ordered;
}

function loadFromStorage() {
    try {
        const raw = localStorage.getItem(PRINT_FORMAT_STORAGE_KEY);
        if (!raw) return defaultPrintFormat();
        const parsed = JSON.parse(raw);
        const config = { ...defaultPrintFormat(), ...parsed };
        config.columnOrder = normalizeColumnOrder(config.columnOrder);
        config.sectionOrder = normalizeSectionOrder(config.sectionOrder);
        return config;
    } catch {
        return defaultPrintFormat();
    }
}

function saveToStorage(config) {
    try {
        localStorage.setItem(PRINT_FORMAT_STORAGE_KEY, JSON.stringify(config));
    } catch (e) {
        console.warn('Impossible d’enregistrer le format d’impression', e);
    }
}

export function usePrintFormat() {
    const config = ref(loadFromStorage());

    watch(config, (newVal) => {
        saveToStorage(newVal);
    }, { deep: true });

    const setConfig = (updates) => {
        config.value = { ...config.value, ...updates };
    };

    const resetToDefault = () => {
        config.value = defaultPrintFormat();
    };

    const getMarginMm = () => marginSizes[config.value.marginSize] || marginSizes.normal;
    const getBodyFontSize = () => fontSizes[config.value.fontSize] || fontSizes.normal;

    return {
        config,
        setConfig,
        resetToDefault,
        getMarginMm,
        getBodyFontSize,
        defaultPrintFormat: defaultPrintFormat(),
    };
}
