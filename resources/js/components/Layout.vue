<template>
    <div class="min-h-screen bg-white dark:bg-gray-900 transition-colors duration-200 overflow-x-hidden w-full">
        <nav v-if="showHeader" class="bg-white dark:bg-gray-800 shadow-md border-b-2 border-black dark:border-gray-700 fixed top-0 left-0 right-0 z-50 transition-colors duration-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <router-link to="/" class="flex items-center" @click="closeMobileMenu">
                            <h1 class="text-xl sm:text-2xl font-black"><span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span></h1>
                        </router-link>
                    </div>
                    
                    <!-- Menu Desktop (visible sur md et plus) -->
                    <div class="hidden md:flex items-center space-x-4 lg:space-x-6">
                        <router-link
                            v-for="link in publicLinks"
                            :key="link.path"
                            :to="link.path"
                            class="text-black dark:text-gray-200 hover:text-yellow-500 dark:hover:text-yellow-400 px-3 py-2 text-sm font-bold transition-colors uppercase tracking-wide"
                        >
                            {{ link.name }}
                        </router-link>
                        <template v-if="isAuthenticated">
                            <router-link
                                to="/dashboard"
                                class="text-black dark:text-gray-200 hover:text-yellow-500 dark:hover:text-yellow-400 px-3 py-2 text-sm font-bold transition-colors uppercase tracking-wide"
                            >
                                Dashboard
                            </router-link>
                            <div class="flex items-center space-x-3">
                                <span class="text-sm text-gray-700 dark:text-gray-300 font-semibold hidden lg:inline">{{ user?.name }}</span>
                                <button
                                    @click="handleLogout"
                                    class="bg-black hover:bg-gray-900 text-yellow-400 px-4 lg:px-5 py-2 rounded-lg text-sm font-bold transition-all border-2 border-black shadow-[2px_2px_0px_0px_rgba(234,179,8,1)] hover:shadow-[3px_3px_0px_0px_rgba(234,179,8,1)] hover:translate-x-[-1px] hover:translate-y-[-1px]"
                                >
                                    Déconnexion
                                </button>
                            </div>
                        </template>
                        <template v-else>
                            <router-link
                                to="/login"
                                class="text-black dark:text-gray-200 hover:text-yellow-500 dark:hover:text-yellow-400 px-3 py-2 text-sm font-bold transition-colors uppercase tracking-wide"
                            >
                                Connexion
                            </router-link>
                            <router-link
                                to="/register"
                                class="bg-yellow-400 hover:bg-yellow-500 text-black px-4 lg:px-5 py-2 rounded-lg text-sm font-bold transition-all border-2 border-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px]"
                            >
                                Inscription
                            </router-link>
                        </template>
                        <!-- Bouton mode clair / nuit -->
                        <button
                            type="button"
                            @click="toggleTheme"
                            class="p-2 rounded-lg border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-yellow-400 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                            :aria-label="isDark ? 'Passer en mode clair' : 'Passer en mode nuit'"
                        >
                            <svg v-if="isDark" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                            </svg>
                            <svg v-else class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                            </svg>
                        </button>
                    </div>

                    <!-- Bouton Hamburger Mobile (visible sur mobile uniquement) -->
                    <div class="md:hidden flex items-center space-x-2">
                        <button
                            type="button"
                            @click="toggleTheme"
                            class="p-2 rounded-lg border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-yellow-400 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                            :aria-label="isDark ? 'Passer en mode clair' : 'Passer en mode nuit'"
                        >
                            <svg v-if="isDark" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                            </svg>
                            <svg v-else class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                            </svg>
                        </button>
                        <button
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="p-2 rounded-lg border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-yellow-400 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                            :aria-label="mobileMenuOpen ? 'Fermer le menu' : 'Ouvrir le menu'"
                        >
                            <svg v-if="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Menu Mobile (visible sur mobile uniquement) -->
                <div
                    v-if="mobileMenuOpen"
                    class="md:hidden border-t-2 border-black dark:border-gray-700 py-4 space-y-3"
                >
                    <router-link
                        v-for="link in publicLinks"
                        :key="link.path"
                        :to="link.path"
                        @click="closeMobileMenu"
                        class="block text-black dark:text-gray-200 hover:text-yellow-500 dark:hover:text-yellow-400 px-3 py-2 text-sm font-bold transition-colors uppercase tracking-wide"
                    >
                        {{ link.name }}
                    </router-link>
                    
                    <template v-if="isAuthenticated">
                        <router-link
                            to="/dashboard"
                            @click="closeMobileMenu"
                            class="block text-black dark:text-gray-200 hover:text-yellow-500 dark:hover:text-yellow-400 px-3 py-2 text-sm font-bold transition-colors uppercase tracking-wide"
                        >
                            Dashboard
                        </router-link>
                        <div class="px-3 py-2 border-t-2 border-gray-200 dark:border-gray-700 pt-4 mt-2">
                            <div class="mb-3">
                                <span class="text-sm text-gray-700 dark:text-gray-300 font-semibold">{{ user?.name }}</span>
                            </div>
                            <button
                                @click="handleLogout"
                                class="w-full bg-black hover:bg-gray-900 text-yellow-400 px-5 py-2.5 rounded-lg text-sm font-bold transition-all border-2 border-black shadow-[2px_2px_0px_0px_rgba(234,179,8,1)] hover:shadow-[3px_3px_0px_0px_rgba(234,179,8,1)] hover:translate-x-[-1px] hover:translate-y-[-1px]"
                            >
                                Déconnexion
                            </button>
                        </div>
                    </template>
                    <template v-else>
                        <router-link
                            to="/login"
                            @click="closeMobileMenu"
                            class="block text-black dark:text-gray-200 hover:text-yellow-500 dark:hover:text-yellow-400 px-3 py-2 text-sm font-bold transition-colors uppercase tracking-wide"
                        >
                            Connexion
                        </router-link>
                        <router-link
                            to="/register"
                            @click="closeMobileMenu"
                            class="block bg-yellow-400 hover:bg-yellow-500 text-black px-5 py-2.5 rounded-lg text-sm font-bold transition-all border-2 border-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] text-center"
                        >
                            Inscription
                        </router-link>
                    </template>
                </div>
            </div>
        </nav>
        <main class="pt-16 w-full overflow-x-hidden">
            <router-view />
        </main>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { useTheme } from '../composables/useTheme';

const router = useRouter();
const route = useRoute();
const { user, isAuthenticated, logout } = useAuth();
const { isDark, toggleTheme } = useTheme();

const mobileMenuOpen = ref(false);

const publicLinks = [
    { path: '/', name: 'Accueil' },
    { path: '/about', name: 'À propos' },
    { path: '/faq', name: 'FAQ' },
];

// Masquer le header sur la page d'inscription
const showHeader = computed(() => {
    return route.name !== 'register';
});

const closeMobileMenu = () => {
    mobileMenuOpen.value = false;
};

const handleLogout = async () => {
    await logout();
    mobileMenuOpen.value = false;
    router.push('/');
};
</script>
