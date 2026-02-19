<template>
    <!-- Menu déroulant Mouvements -->
    <div class="relative">
        <button
            @click="movementsMenuOpen = !movementsMenuOpen"
            :class="[
                'w-full flex items-center justify-between px-4 py-3 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200',
                route.path.startsWith('/product-movements') ? 'bg-yellow-400 dark:bg-yellow-500 dark:text-black' : 'bg-white dark:bg-gray-700'
            ]"
        >
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
                Mouvements
            </div>
            <svg
                :class="['w-4 h-4 transition-transform', movementsMenuOpen ? 'rotate-180' : '']"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <!-- Sous-menu -->
        <div
            v-show="movementsMenuOpen"
            class="mt-2 ml-4 space-y-1 border-l-2 border-black dark:border-gray-600 pl-2"
        >
            <router-link
                to="/product-movements/vente-client"
                @click="movementsMenuOpen = false"
                class="flex items-center px-3 py-2 text-sm font-semibold text-black dark:text-white rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-yellow-100 dark:hover:bg-gray-600 hover:border-black dark:hover:border-yellow-400 transition-all mb-1"
                active-class="bg-yellow-200 dark:bg-yellow-500/30 border-black dark:border-yellow-400"
            >
                <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                Vente client
            </router-link>
            <router-link
                to="/product-movements/entree"
                @click="movementsMenuOpen = false"
                class="flex items-center px-3 py-2 text-sm font-semibold text-black dark:text-white rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-yellow-100 dark:hover:bg-gray-600 hover:border-black dark:hover:border-yellow-400 transition-all mb-1"
                active-class="bg-yellow-200 dark:bg-yellow-500/30 border-black dark:border-yellow-400"
            >
                <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                Ravitaillement
            </router-link>
            <router-link
                to="/product-movements/inventaire"
                @click="movementsMenuOpen = false"
                class="flex items-center px-3 py-2 text-sm font-semibold text-black dark:text-white rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-yellow-100 dark:hover:bg-gray-600 hover:border-black dark:hover:border-yellow-400 transition-all"
                active-class="bg-yellow-200 dark:bg-yellow-500/30 border-black dark:border-yellow-400"
            >
                <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                Inventaire
            </router-link>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const movementsMenuOpen = ref(false);
</script>
