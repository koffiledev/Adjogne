<template>
    <div class="flex min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200 overflow-x-hidden w-full">
        <!-- Overlay pour mobile -->
        <div
            v-if="sidebarOpen"
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden transition-opacity duration-200"
        ></div>

        <Sidebar :is-open="sidebarOpen" :collapsed="sidebarCollapsed" @close="sidebarOpen = false" @update:collapsed="sidebarCollapsed = $event" />

        <!-- Contenu principal -->
        <div
            class="flex-1 p-3 sm:p-4 md:p-6 lg:p-8 transition-all duration-300 min-w-0 w-full overflow-x-hidden"
            :class="sidebarCollapsed ? 'lg:ml-[5.5rem]' : 'lg:ml-72'"
        >
            <!-- Bouton pour ouvrir la sidebar sur mobile (quand elle est fermée) -->
            <button
                v-if="!sidebarOpen"
                @click="sidebarOpen = true"
                class="lg:hidden fixed bottom-4 left-4 z-50 p-3 rounded-lg border-2 border-black dark:border-gray-500 bg-yellow-400 dark:bg-yellow-500 text-black dark:text-gray-900 hover:bg-yellow-500 dark:hover:bg-yellow-400 transition-colors shadow-lg"
                aria-label="Ouvrir le menu"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="max-w-7xl mx-auto w-full">
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import Sidebar from './Sidebar.vue';

const sidebarOpen = ref(false);
const sidebarCollapsed = ref(false);
const route = useRoute();

// Fermer la sidebar lors du changement de route sur mobile
watch(() => route.path, () => {
    if (window.innerWidth < 1024) {
        sidebarOpen.value = false;
    }
});

// Fermer la sidebar si on redimensionne vers desktop
const handleResize = () => {
    if (window.innerWidth >= 1024) {
        sidebarOpen.value = false;
    }
};

onMounted(() => {
    window.addEventListener('resize', handleResize);
});

onUnmounted(() => {
    window.removeEventListener('resize', handleResize);
});
</script>
