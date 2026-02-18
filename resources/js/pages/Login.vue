<template>
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-12 sm:py-16 relative overflow-hidden">
        <!-- Fond décoratif (cohérent avec Home / About) -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 right-0 w-[280px] h-[280px] sm:w-[380px] sm:h-[380px] bg-yellow-100 dark:bg-yellow-900/25 rounded-full blur-[100px] sm:blur-[120px] opacity-60 dark:opacity-40"></div>
            <div class="absolute bottom-1/4 left-0 w-[220px] h-[220px] sm:w-[320px] sm:h-[320px] bg-yellow-200 dark:bg-yellow-800/20 rounded-full blur-[80px] sm:blur-[100px] opacity-50 dark:opacity-30"></div>
        </div>

        <div class="relative z-10 w-full max-w-md">
            <!-- Carte principale -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl sm:rounded-3xl p-8 sm:p-10 border-2 border-black dark:border-gray-600 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.12)] hover:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[8px_8px_0px_0px_rgba(255,255,255,0.15)] transition-all duration-200">
                <!-- En-tête avec logo -->
                <div class="text-center mb-8">
                    <router-link to="/" class="inline-block mb-6">
                        <h1 class="text-3xl sm:text-4xl font-black text-black dark:text-white tracking-tight">
                            <span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span>
                        </h1>
                    </router-link>
                    <h2 class="text-xl sm:text-2xl font-black text-black dark:text-white mb-2">Connexion</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Accédez à votre tableau de bord</p>
                </div>

                <form @submit.prevent="handleLogin" class="space-y-5">
                    <!-- Message d'erreur -->
                    <div
                        v-if="error"
                        class="flex items-start gap-3 bg-red-50 dark:bg-red-900/30 border-2 border-red-500 dark:border-red-400 rounded-xl px-4 py-3"
                    >
                        <svg class="w-5 h-5 text-red-500 dark:text-red-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <p class="text-sm font-medium text-red-700 dark:text-red-300">{{ error }}</p>
                    </div>

                    <!-- Téléphone -->
                    <div>
                        <label for="phone" class="block text-sm font-bold text-black dark:text-white mb-2 uppercase tracking-wide">
                            Numéro de téléphone
                        </label>
                        <input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            required
                            class="w-full px-4 py-3.5 border-2 border-black dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-yellow-400 dark:focus:ring-yellow-500 focus:border-yellow-500 dark:focus:border-yellow-400 outline-none transition-all"
                            placeholder="+33 6 12 34 56 78 ou +228 70 34 29 00"
                            @input="formatPhone"
                        />
                        <p v-if="phoneCountry" class="mt-1.5 text-sm font-medium text-yellow-600 dark:text-yellow-400">Pays reconnu : {{ phoneCountry }}</p>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Indicatif pays + numéro (ex: +33, +228, +237…)</p>
                    </div>

                    <!-- Mot de passe -->
                    <div>
                        <label for="password" class="block text-sm font-bold text-black dark:text-white mb-2 uppercase tracking-wide">
                            Mot de passe
                        </label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            class="w-full px-4 py-3.5 border-2 border-black dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-yellow-400 dark:focus:ring-yellow-500 focus:border-yellow-500 dark:focus:border-yellow-400 outline-none transition-all"
                            placeholder="••••••••"
                        />
                    </div>

                    <!-- Bouton de connexion -->
                    <button
                        type="submit"
                        :disabled="loading"
                        class="w-full py-4 px-6 bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 text-black font-bold text-base rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(0,0,0,0.3)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-0 disabled:hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]"
                    >
                        <span v-if="loading" class="inline-flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Connexion en cours...
                        </span>
                        <span v-else class="inline-flex items-center justify-center gap-2">
                            Se connecter
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </span>
                    </button>
                </form>

                <!-- Lien inscription -->
                <div class="mt-8 pt-6 border-t-2 border-gray-200 dark:border-gray-600 text-center">
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Pas encore de compte ?
                        <router-link
                            to="/register"
                            class="text-yellow-600 dark:text-yellow-400 hover:text-yellow-700 dark:hover:text-yellow-300 font-bold underline underline-offset-2 transition-colors"
                        >
                            S'inscrire gratuitement
                        </router-link>
                    </p>
                </div>
            </div>

            <!-- Retour accueil -->
            <p class="mt-6 text-center">
                <router-link
                    to="/"
                    class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors inline-flex items-center gap-1.5"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Retour à l'accueil
                </router-link>
            </p>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { usePhoneFormat, getCountryFromPhone } from '../composables/usePhoneFormat';

const router = useRouter();
const { login, loading, error } = useAuth();

const form = ref({
    phone: '',
    password: '',
});

const { formatPhone } = usePhoneFormat(form, 'phone');
const phoneCountry = computed(() => getCountryFromPhone(form.value.phone));

const handleLogin = async () => {
    try {
        await login(form.value);
        router.push('/dashboard');
    } catch (err) {
        // L'erreur est déjà gérée par le composable
    }
};
</script>
