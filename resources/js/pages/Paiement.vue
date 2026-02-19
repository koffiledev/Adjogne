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
                <!-- Affichage de l'abonnement sélectionné -->
                <div v-if="planLabel && planPrice" class="text-center mb-6 pb-6 border-b-2 border-black dark:border-gray-600">
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Plan sélectionné</p>
                    <h2 class="text-2xl font-black text-black dark:text-white">{{ planLabel }}</h2>
                    <p class="text-xl font-bold text-gray-700 dark:text-gray-300 mt-2">
                        {{ planPrice }} <span class="text-base font-medium">FCFA / mois</span>
                    </p>
                </div>

                <!-- Message de confirmation après soumission -->
                <div v-if="paymentSubmitted" class="space-y-4">
                    <!-- Message de succès -->
                    <div class="rounded-xl bg-green-50 dark:bg-green-900/20 border-2 border-green-500 dark:border-green-600 p-6">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <h3 class="text-lg font-bold text-green-800 dark:text-green-200 mb-2">Paiement soumis avec succès !</h3>
                                <p class="text-sm text-green-700 dark:text-green-300 mb-2">
                                    Votre abonnement <strong>{{ planLabel }}</strong> est maintenant <strong>activé</strong> et vous avez accès à toutes ses fonctionnalités.
                                </p>
                                <p class="text-sm text-green-700 dark:text-green-300 font-semibold">
                                    ⏱️ Durée de l'abonnement : <strong>30 jours</strong>. Après cette période, vous devrez réactiver votre abonnement.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message d'avertissement pour confirmation admin -->
                    <div class="rounded-xl bg-amber-50 dark:bg-amber-900/20 border-2 border-amber-400 dark:border-amber-500 p-6">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-amber-600 dark:text-amber-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <div>
                                <h3 class="text-lg font-bold text-amber-800 dark:text-amber-200 mb-2">Confirmation en attente</h3>
                                <p class="text-sm text-amber-700 dark:text-amber-300">
                                    Votre paiement est en attente de confirmation par l'équipe administrative du site. 
                                    Vous pouvez utiliser toutes les fonctionnalités de votre abonnement dès maintenant, 
                                    mais la confirmation finale est nécessaire pour finaliser le processus.
                                </p>
                                <p class="text-xs text-amber-600 dark:text-amber-400 mt-3">
                                    Vous recevrez une notification une fois le paiement confirmé par l'admin.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire de paiement -->
                <div v-else class="space-y-6">
                    <!-- Instructions de paiement -->
                    <div class="rounded-xl bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-400 dark:border-blue-500 p-4">
                        <h3 class="font-bold text-black dark:text-white mb-3">Instructions de paiement</h3>
                        <ol class="list-decimal list-inside space-y-2 text-sm text-gray-700 dark:text-gray-300 mb-3">
                            <li>Effectuez le paiement sur l'un des numéros ci-dessous</li>
                            <li>Notez la référence de transaction que le Mobile Money vous enverra</li>
                            <li>Prenez une capture d'écran de la confirmation de paiement</li>
                            <li>Remplissez le formulaire ci-dessous et soumettez</li>
                        </ol>
                        <div class="mt-3 pt-3 border-t-2 border-blue-300 dark:border-blue-600">
                            <p class="text-sm font-semibold text-blue-800 dark:text-blue-200">
                                ⏱️ <strong>Durée de l'abonnement :</strong> Votre abonnement est valable pour <strong>30 jours</strong>. 
                                Après cette période, vous devrez réactiver votre abonnement pour continuer à utiliser les fonctionnalités.
                            </p>
                        </div>
                    </div>

                    <!-- Numéros de paiement -->
                    <div class="rounded-xl bg-amber-50 dark:bg-amber-900/20 border-2 border-amber-400 dark:border-amber-500 p-4">
                        <h3 class="font-bold text-black dark:text-white mb-3">Numéros de paiement</h3>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between p-3 bg-white dark:bg-gray-700 rounded-lg">
                                <div>
                                    <p class="font-semibold text-black dark:text-white">T-Money</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Effectuez votre paiement sur ce numéro</p>
                                </div>
                                <p class="text-xl font-black text-black dark:text-white">70342937</p>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-white dark:bg-gray-700 rounded-lg">
                                <div>
                                    <p class="font-semibold text-black dark:text-white">Moov Money</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Effectuez votre paiement sur ce numéro</p>
                                </div>
                                <p class="text-xl font-black text-black dark:text-white">98939495</p>
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire -->
                    <form @submit.prevent="submitPayment" class="space-y-4">
                        <!-- Champ référence Mobile Money -->
                        <div>
                            <label for="reference" class="block text-sm font-bold text-black dark:text-white mb-2">
                                Référence Mobile Money <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="reference"
                                v-model="formData.reference"
                                type="text"
                                placeholder="Ex: 4345455"
                                required
                                class="w-full px-4 py-3 rounded-xl border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent"
                            />
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                Entrez la référence que le Mobile Money vous a envoyée après le paiement
                            </p>
                        </div>

                        <!-- Upload capture de paiement -->
                        <div>
                            <label for="screenshot" class="block text-sm font-bold text-black dark:text-white mb-2">
                                Capture d'écran du paiement <span class="text-red-500">*</span>
                            </label>
                            <div class="mt-2">
                                <input
                                    id="screenshot"
                                    type="file"
                                    accept="image/*"
                                    @change="handleFileChange"
                                    required
                                    class="hidden"
                                />
                                <label
                                    for="screenshot"
                                    class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-black dark:border-gray-500 rounded-xl cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                                >
                                    <div v-if="!formData.screenshot" class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                            <span class="font-semibold">Cliquez pour téléverser</span> ou glissez-déposez
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, WEBP (MAX. 5MB)</p>
                                    </div>
                                    <div v-else class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="text-sm font-semibold text-green-600 dark:text-green-400">{{ formData.screenshot.name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Cliquez pour changer</p>
                                    </div>
                                </label>
                            </div>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                Téléversez une capture d'écran de la confirmation de paiement reçue sur votre Mobile Money
                            </p>
                        </div>

                        <!-- Message d'erreur -->
                        <p v-if="error" class="text-sm text-red-600 dark:text-red-400">{{ error }}</p>

                        <!-- Bouton de soumission -->
                        <button
                            type="submit"
                            :disabled="loading || !formData.reference || !formData.screenshot"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-xl font-bold bg-yellow-400 dark:bg-yellow-500 text-black border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] disabled:opacity-50 disabled:cursor-not-allowed transition-all"
                        >
                            <span v-if="loading">Soumission en cours...</span>
                            <span v-else>Finaliser le paiement</span>
                        </button>
                    </form>
                </div>

                <!-- Boutons de navigation -->
                <div class="flex flex-col sm:flex-row gap-3 justify-center mt-6">
                    <router-link
                        to="/dashboard"
                        class="inline-flex items-center justify-center px-6 py-3 rounded-xl font-bold bg-white dark:bg-gray-700 text-black dark:text-white border-2 border-black dark:border-gray-500 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                    >
                        Retour au tableau de bord
                    </router-link>
                    <router-link
                        v-if="!paymentSubmitted"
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
const loading = ref(false);
const error = ref('');
const paymentSubmitted = ref(false);
const formData = ref({
    reference: '',
    screenshot: null
});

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

function handleFileChange(event) {
    const file = event.target.files[0];
    if (file) {
        // Vérifier la taille du fichier (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
            error.value = 'Le fichier est trop volumineux. Taille maximale : 5MB';
            event.target.value = '';
            formData.value.screenshot = null;
            return;
        }
        formData.value.screenshot = file;
        error.value = '';
    }
}

async function submitPayment() {
    if (!planKey.value || !formData.value.reference || !formData.value.screenshot) {
        error.value = 'Veuillez remplir tous les champs requis';
        return;
    }

    loading.value = true;
    error.value = '';

    try {
        const formDataToSend = new FormData();
        formDataToSend.append('plan', planKey.value);
        formDataToSend.append('mobile_money_reference', formData.value.reference);
        formDataToSend.append('payment_screenshot', formData.value.screenshot);

        await paymentService.submit(formDataToSend);
        paymentSubmitted.value = true;
    } catch (e) {
        error.value = e.response?.data?.message || 'Erreur lors de la soumission du paiement. Veuillez réessayer.';
    } finally {
        loading.value = false;
    }
}
</script>
