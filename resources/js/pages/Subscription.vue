<template>
    <AppLayout>
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Choisissez votre abonnement</h1>
            <p class="text-gray-700 dark:text-gray-300">Sélectionnez le plan qui correspond le mieux à vos besoins</p>
            <p class="mt-3 text-sm font-medium text-gray-600 dark:text-gray-400 max-w-xl mx-auto">
                Chaque plan inclut <strong class="text-black dark:text-white">3 jours d'essai gratuit</strong>. La facturation débutera à l'issue de cette période.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Beginner Plan -->
            <div class="bg-white border-2 border-black rounded-2xl p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-black text-black mb-2">Beginner</h3>
                    <div class="flex items-baseline justify-center gap-1">
                        <span class="text-5xl font-black text-black">15.000</span>
                        <span class="text-xl font-bold text-gray-600">FCFA</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-2 font-medium">par mois</p>
                </div>
                <div class="border-t-2 border-black pt-6 mb-6">
                    <h4 class="text-base font-black text-black mb-4 uppercase tracking-wide">Fonctionnalités incluses</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-base text-gray-700 font-medium">Gestion de base du stock</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-base text-gray-700 font-medium">Jusqu'à 25 produits</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-base text-gray-700 font-medium">1 utilisateur</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-base text-gray-700 font-medium">Support par email</span>
                        </li>
                    </ul>
                </div>
                <button
                    @click="openConfirmModal('beginner')"
                    :disabled="loading"
                    class="w-full px-6 py-4 bg-white text-black rounded-xl font-bold text-base border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ loading ? 'Enregistrement...' : 'Choisir ce plan' }}
                </button>
            </div>

            <!-- Standard Plan (Featured) -->
            <div class="bg-yellow-400 border-2 border-black rounded-2xl p-8 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 relative">
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span class="bg-black text-yellow-400 px-4 py-1 rounded-full text-xs font-black uppercase tracking-wide">Populaire</span>
                </div>
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-black text-black mb-2">Standard</h3>
                    <div class="flex items-baseline justify-center gap-1">
                        <span class="text-5xl font-black text-black">20.000</span>
                        <span class="text-xl font-bold text-gray-800">FCFA</span>
                    </div>
                    <p class="text-sm text-gray-800 mt-2 font-medium">par mois</p>
                </div>
                <div class="border-t-2 border-black pt-6 mb-6">
                    <h4 class="text-base font-black text-black mb-4 uppercase tracking-wide">Fonctionnalités incluses</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-black flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-900 font-medium">Gestion avancée du stock</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-black flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-900 font-medium">Jusqu'à 250 produits</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-black flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-900 font-medium">3 utilisateurs</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-black flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-900 font-medium">Rapports et analyses</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-black flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-900 font-medium">Support prioritaire</span>
                        </li>
                    </ul>
                </div>
                <button
                    @click="openConfirmModal('standard')"
                    :disabled="loading"
                    class="w-full px-6 py-4 bg-black text-yellow-400 rounded-xl font-bold text-base border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ loading ? 'Enregistrement...' : 'Choisir ce plan' }}
                </button>
            </div>

            <!-- Premium Plan -->
            <div class="bg-white border-2 border-black rounded-2xl p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-black text-black mb-2">Premium</h3>
                    <div class="flex items-baseline justify-center gap-1">
                        <span class="text-5xl font-black text-black">45.000</span>
                        <span class="text-xl font-bold text-gray-600">FCFA</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-2 font-medium">par mois</p>
                </div>
                <div class="border-t-2 border-black pt-6 mb-6">
                    <h4 class="text-base font-black text-black mb-4 uppercase tracking-wide">Fonctionnalités incluses</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700 font-medium">Gestion illimitée</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700 font-medium">Produits illimités</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700 font-medium">Utilisateurs illimités</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700 font-medium">Rapports avancés</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700 font-medium">Support 24/7</span>
                        </li>
                    </ul>
                </div>
                <button
                    @click="openConfirmModal('premium')"
                    :disabled="loading"
                    class="w-full px-6 py-4 bg-white text-black rounded-xl font-bold text-base border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ loading ? 'Enregistrement...' : 'Choisir ce plan' }}
                </button>
            </div>
        </div>

        <!-- Message d'information -->
        <div v-if="user?.subscription_plan" class="mt-8 max-w-6xl mx-auto">
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border-2 border-yellow-400 dark:border-yellow-500 rounded-xl p-4 text-center">
                <p class="text-sm text-gray-700 dark:text-gray-300">
                    <span class="font-bold">Abonnement actuel :</span>
                    {{ getPlanLabel(user.subscription_plan) }}
                </p>
            </div>
        </div>

        <!-- Fenêtre de confirmation d'abonnement -->
        <Teleport to="body">
            <div
                v-if="showConfirmModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
                @click.self="closeConfirmModal"
            >
                <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-2xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] max-w-md w-full p-6">
                    <div class="text-center mb-6">
                        <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-yellow-400 dark:bg-yellow-500 flex items-center justify-center">
                            <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-black text-black dark:text-white mb-2">Confirmer l'abonnement</h3>
                        <p class="text-gray-600 dark:text-white">
                            Vous êtes sur le point de souscrire au plan <strong class="text-black dark:text-white">{{ pendingPlan ? getPlanLabel(pendingPlan) : '' }}</strong>.
                        </p>
                        <p class="text-sm text-gray-500 dark:text-white mt-2">
                            Vous serez redirigé vers la page de paiement pour finaliser votre abonnement.
                        </p>
                        <p class="text-sm text-gray-500 dark:text-white mt-2">
                            Souhaitez-vous confirmer ?
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <button
                            type="button"
                            @click="closeConfirmModal"
                            class="flex-1 px-4 py-3 rounded-xl font-bold border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-white hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                        >
                            Annuler
                        </button>
                        <button
                            type="button"
                            @click="confirmSubscription"
                            :disabled="loading"
                            class="flex-1 px-4 py-3 rounded-xl font-bold bg-yellow-400 dark:bg-yellow-500 text-black border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ loading ? 'Enregistrement...' : 'Confirmer' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import AppLayout from '../components/AppLayout.vue';
import { userService } from '../services/api';
import { TRIAL_DAYS } from '../config/trial';

const router = useRouter();
const { user, fetchUser } = useAuth();
const loading = ref(false);
const showConfirmModal = ref(false);
const pendingPlan = ref(null);

const planLabels = {
    'beginner': 'Beginner',
    'standard': 'Standard',
    'premium': 'Premium'
};

const getPlanLabel = (value) => planLabels[value] || value;

/** True si l'utilisateur est encore dans la période d'essai gratuit (trial_ends_at ou créé + TRIAL_DAYS). */
const isInTrial = computed(() => {
    if (!user.value) return false;
    const endDate = user.value.trial_ends_at
        ? new Date(user.value.trial_ends_at)
        : (() => {
            if (!user.value.created_at) return null;
            const createdDate = new Date(user.value.created_at);
            const end = new Date(createdDate);
            end.setDate(createdDate.getDate() + TRIAL_DAYS);
            return end;
        })();
    return endDate ? new Date() < endDate : false;
});

const openConfirmModal = (planKey) => {
    pendingPlan.value = planKey;
    showConfirmModal.value = true;
};

const closeConfirmModal = () => {
    if (!loading.value) {
        showConfirmModal.value = false;
        pendingPlan.value = null;
    }
};

const confirmSubscription = async () => {
    if (!pendingPlan.value) return;
    await selectPlan(pendingPlan.value);
};

const selectPlan = async (planKey) => {
    if (!user.value) {
        alert('Erreur : utilisateur non connecté');
        return;
    }

    loading.value = true;
    try {
        await userService.update(user.value.id, { subscription_plan: planKey });
        await fetchUser();
        closeConfirmModal();
        // Toujours rediriger vers la page de paiement après confirmation du plan
        router.push({ name: 'paiement', query: { plan: planKey } });
    } catch (error) {
        console.error('Erreur lors de la sélection du plan:', error);
        alert(error.response?.data?.message || 'Erreur lors de la sélection du plan');
    } finally {
        loading.value = false;
    }
};
</script>
