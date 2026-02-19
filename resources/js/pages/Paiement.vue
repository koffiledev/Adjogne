<template>
    <AppLayout>
        <div class="max-w-2xl mx-auto">
            <div class="mb-8 text-center">
                <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Paiement de votre abonnement</h1>
                <p class="text-gray-700 dark:text-gray-300">
                    Finalisez le paiement par <strong class="text-black dark:text-white">Mobile Money</strong> pour activer votre plan
                    <strong v-if="planLabel" class="text-black dark:text-white"> {{ planLabel }}</strong>.
                </p>
            </div>

            <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-2xl p-8 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.1)]">
                <div v-if="planLabel && planPrice" class="text-center mb-6 pb-6 border-b-2 border-black dark:border-gray-600">
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Plan sélectionné</p>
                    <h2 class="text-2xl font-black text-black dark:text-white">{{ planLabel }}</h2>
                    <p class="text-xl font-bold text-gray-700 dark:text-gray-300 mt-2">
                        {{ planPrice }} <span class="text-base font-medium">FCFA / mois</span>
                    </p>
                </div>

                <!-- Message retour après paiement -->
                <div v-if="returnDone" class="rounded-xl bg-green-50 dark:bg-green-900/20 border-2 border-green-500 dark:border-green-600 p-4 mb-6">
                    <p v-if="returnStatus === 'completed'" class="text-sm font-medium text-green-800 dark:text-green-200">
                        Paiement confirmé. Votre abonnement est activé.
                    </p>
                    <p v-else class="text-sm font-medium text-green-800 dark:text-green-200">
                        Vous avez été redirigé après le paiement. Si vous avez validé sur votre Mobile Money (Flooz / T-Money), votre abonnement sera activé sous peu.
                    </p>
                </div>

                <!-- Paiement Mobile Money -->
                <div v-else class="mb-6">
                    <div class="rounded-xl bg-amber-50 dark:bg-amber-900/20 border-2 border-amber-400 dark:border-amber-500 p-4 mb-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            Paiement <strong>Mobile Money</strong> (Flooz, T-Money, etc.). Vous serez redirigé vers le guichet sécurisé PayGate pour saisir votre numéro et valider le paiement.
                        </p>
                    </div>
                    <p v-if="error" class="text-sm text-red-600 dark:text-red-400 mb-3">{{ error }}</p>
                    <button
                        type="button"
                        :disabled="loading || !planKey"
                        @click="payWithMobileMoney"
                        class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-xl font-bold bg-yellow-400 dark:bg-yellow-500 text-black border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] disabled:opacity-50 disabled:cursor-not-allowed transition-all"
                    >
                        <span v-if="loading">Redirection en cours...</span>
                        <span v-else>Payer par Mobile Money</span>
                    </button>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <router-link
                        to="/dashboard"
                        class="inline-flex items-center justify-center px-6 py-3 rounded-xl font-bold bg-white dark:bg-gray-700 text-black dark:text-white border-2 border-black dark:border-gray-500 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                    >
                        Retour au tableau de bord
                    </router-link>
                    <router-link
                        to="/subscription"
                        class="inline-flex items-center justify-center px-6 py-3 rounded-xl font-bold border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-white hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                    >
                        Modifier mon plan
                    </router-link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { paymentService } from '../services/api';

const route = useRoute();
const planKey = computed(() => route.query.plan || '');
const returnDone = ref(false);
const returnStatus = ref('');
const loading = ref(false);
const error = ref('');

const planLabels = {
    'beginner': 'Beginner',
    'standard': 'Standard',
    'premium': 'Premium'
};

const planPrices = {
    'beginner': '15.000',
    'standard': '20.000',
    'premium': '45.000'
};

const planLabel = computed(() => planLabels[planKey.value] || planKey.value || null);
const planPrice = computed(() => planPrices[planKey.value] || null);

onMounted(async () => {
    if (route.query.return === 'done') {
        returnDone.value = true;
        const tid = route.query.transaction_id;
        if (tid) {
            try {
                const res = await paymentService.check(tid);
                returnStatus.value = res.data?.status || '';
            } catch {
                returnStatus.value = '';
            }
        }
    }
});

async function payWithMobileMoney() {
    if (!planKey.value) return;
    loading.value = true;
    error.value = '';
    try {
        const data = await paymentService.init(planKey.value);
        if (data.payment_url) {
            window.location.href = data.payment_url;
            return;
        }
        error.value = data.message || 'Impossible de créer le paiement.';
    } catch (e) {
        error.value = e.response?.data?.message || 'Erreur lors de l\'initialisation du paiement.';
    } finally {
        loading.value = false;
    }
}
</script>
