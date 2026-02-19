<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto">
            <div class="mb-6 sm:mb-8">
                <h1 class="text-3xl sm:text-4xl font-bold text-black dark:text-white mb-2">Facturations</h1>
                <p class="text-gray-600 dark:text-gray-400">
                    Consultez l'historique de vos paiements et facturations
                </p>
            </div>

            <!-- Message si aucune facturation -->
            <div v-if="!loading && invoices.length === 0" class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-2xl p-8 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.1)] text-center">
                <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucune facturation</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    Vous n'avez pas encore effectué de paiement.
                </p>
                <router-link
                    to="/subscription"
                    class="inline-flex items-center px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] transition-all"
                >
                    Choisir un abonnement
                </router-link>
            </div>

            <!-- Liste des facturations -->
            <div v-else class="space-y-4">
                <div
                    v-for="invoice in invoices"
                    :key="invoice.id"
                    class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)]"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0">
                                    <div
                                        :class="[
                                            'w-12 h-12 rounded-lg flex items-center justify-center',
                                            invoice.status === 'completed' ? 'bg-green-100 dark:bg-green-900/30' :
                                            invoice.status === 'submitted' ? 'bg-amber-100 dark:bg-amber-900/30' :
                                            'bg-gray-100 dark:bg-gray-700'
                                        ]"
                                    >
                                        <svg
                                            v-if="invoice.status === 'completed'"
                                            class="w-6 h-6 text-green-600 dark:text-green-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <svg
                                            v-else-if="invoice.status === 'submitted'"
                                            class="w-6 h-6 text-amber-600 dark:text-amber-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <svg
                                            v-else
                                            class="w-6 h-6 text-gray-600 dark:text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <h3 class="text-lg font-bold text-black dark:text-white">
                                            {{ getPlanLabel(invoice.plan) }}
                                        </h3>
                                        <span
                                            :class="[
                                                'px-2 py-1 rounded text-xs font-bold',
                                                invoice.status === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' :
                                                invoice.status === 'submitted' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300' :
                                                'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'
                                            ]"
                                        >
                                            {{ getStatusLabel(invoice.status) }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                        <strong>Référence :</strong> {{ invoice.transaction_id }}
                                    </p>
                                    <p v-if="invoice.mobile_money_reference" class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                        <strong>Réf. Mobile Money :</strong> {{ invoice.mobile_money_reference }}
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        <strong>Date :</strong> {{ formatDate(invoice.created_at) }}
                                    </p>
                                    <p v-if="invoice.paid_at" class="text-sm text-gray-600 dark:text-gray-400">
                                        <strong>Payé le :</strong> {{ formatDate(invoice.paid_at) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="flex-shrink-0 text-right">
                            <div class="mb-2">
                                <p class="text-2xl font-black text-black dark:text-white">
                                    {{ formatAmount(invoice.amount_cfa) }} FCFA
                                </p>
                            </div>
                            <a
                                v-if="invoice.payment_screenshot"
                                :href="getScreenshotUrl(invoice.payment_screenshot)"
                                target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-bold text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 transition-colors"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Voir capture
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-yellow-400 border-t-transparent"></div>
                <p class="mt-4 text-gray-600 dark:text-gray-400">Chargement des facturations...</p>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { paymentService } from '../services/api';

const invoices = ref([]);
const loading = ref(true);

const planLabels = {
    'beginner': 'Beginner',
    'standard': 'Standard',
    'premium': 'Premium'
};

const statusLabels = {
    'pending': 'En attente',
    'submitted': 'Soumis',
    'completed': 'Confirmé',
    'failed': 'Échoué',
    'cancelled': 'Annulé'
};

function getPlanLabel(plan) {
    return planLabels[plan] || plan || 'N/A';
}

function getStatusLabel(status) {
    return statusLabels[status] || status || 'N/A';
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function formatAmount(amount) {
    return new Intl.NumberFormat('fr-FR').format(amount);
}

function getScreenshotUrl(path) {
    if (!path) return '#';
    // Le chemin est stocké comme 'payment_screenshots/filename.jpg'
    // On doit construire l'URL complète
    return `/storage/${path}`;
}

async function fetchInvoices() {
    loading.value = true;
    try {
        const response = await paymentService.getAll();
        invoices.value = response.invoices || [];
    } catch (error) {
        console.error('Erreur lors du chargement des facturations:', error);
    } finally {
        loading.value = false;
    }
}

onMounted(() => {
    fetchInvoices();
});
</script>
