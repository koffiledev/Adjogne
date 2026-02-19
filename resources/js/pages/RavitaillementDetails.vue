<template>
    <AppLayout>
        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="text-gray-700 dark:text-gray-300">Chargement...</div>
        </div>

        <div v-else-if="movement" class="space-y-6">
            <!-- En-tête avec boutons d'action -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-black text-black dark:text-white mb-2">
                        Ravitaillement {{ movement.reference ? `#${movement.reference}` : '' }}
                    </h1>
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold rounded-full border-2 border-green-600 dark:border-green-500">
                            {{ formatDate(movement.created_at) }}
                        </span>
                        <span v-if="movement.product" class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 text-xs font-bold rounded-full border-2 border-blue-600 dark:border-blue-500">
                            {{ movement.product.name }}
                        </span>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button
                        @click="goBack"
                        class="px-4 py-2 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-black dark:text-white font-bold rounded-lg border-2 border-black dark:border-gray-600 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] dark:shadow-[3px_3px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                    >
                        Retour
                    </button>
                </div>
            </div>

            <!-- Informations principales -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Carte Informations générales -->
                <div class="bg-white dark:bg-gray-800 rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] p-6 transition-colors duration-200">
                    <h2 class="text-xl font-black text-black dark:text-white mb-4 border-b-2 border-black dark:border-gray-600 pb-2">
                        Informations générales
                    </h2>
                    <div class="space-y-4">
                        <div v-if="movement.reference">
                            <label class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Référence</label>
                            <p class="text-lg font-medium text-black dark:text-white mt-1 font-mono">{{ movement.reference }}</p>
                        </div>
                        <div v-if="movement.product">
                            <label class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Produit</label>
                            <p class="text-lg font-medium text-black dark:text-white mt-1">{{ movement.product.name }}</p>
                            <p v-if="movement.product.sku" class="text-sm text-gray-500 dark:text-gray-400 mt-1 font-mono">
                                Réf: {{ movement.product.sku }}
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Date de ravitaillement</label>
                            <p class="text-lg font-medium text-black dark:text-white mt-1">{{ formatDate(movement.created_at) }}</p>
                        </div>
                        <div v-if="movement.notes">
                            <label class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Notes</label>
                            <p class="text-base text-gray-700 dark:text-gray-300 mt-1 whitespace-pre-wrap">{{ movement.notes }}</p>
                        </div>
                    </div>
                </div>

                <!-- Carte Stock et Quantité -->
                <div class="bg-white dark:bg-gray-800 rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] p-6 transition-colors duration-200">
                    <h2 class="text-xl font-black text-black dark:text-white mb-4 border-b-2 border-black dark:border-gray-600 pb-2">
                        Stock et Quantité
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Quantité ajoutée</label>
                            <p class="text-4xl font-black text-green-600 dark:text-green-400 mt-1">
                                +{{ movement.quantity }}
                            </p>
                        </div>
                        <div v-if="canSeeStock">
                            <label class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Stock avant</label>
                            <p class="text-2xl font-black text-black dark:text-white mt-1">
                                {{ movement.stock_before }} unité(s)
                            </p>
                        </div>
                        <div v-if="canSeeStock">
                            <label class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Stock après</label>
                            <p class="text-2xl font-black text-green-600 dark:text-green-400 mt-1">
                                {{ movement.stock_after }} unité(s)
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="bg-white dark:bg-gray-800 rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] p-6 transition-colors duration-200">
                <h2 class="text-xl font-black text-black dark:text-white mb-4 border-b-2 border-black dark:border-gray-600 pb-2">
                    Informations supplémentaires
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Date de création</label>
                        <p class="text-base font-medium text-black dark:text-white mt-1">{{ formatDate(movement.created_at) }}</p>
                    </div>
                    <div v-if="movement.updated_at && movement.updated_at !== movement.created_at">
                        <label class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Dernière modification</label>
                        <p class="text-base font-medium text-black dark:text-white mt-1">{{ formatDate(movement.updated_at) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-12">
            <p class="text-gray-700 dark:text-gray-300 text-lg">Ravitaillement introuvable</p>
            <button
                @click="goBack"
                class="mt-4 px-6 py-3 bg-yellow-400 hover:bg-yellow-500 text-black font-bold rounded-lg border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
            >
                Retour à la liste des ravitaillements
            </button>
        </div>
    </AppLayout>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { useRole } from '../composables/useRole';
import { productMovementService } from '../services/api';

const route = useRoute();
const router = useRouter();
const { canSeeStock } = useRole();

const loading = ref(false);
const movement = ref(null);

const loadMovement = async () => {
    loading.value = true;
    try {
        const movementId = route.params.id;
        const response = await productMovementService.getById(movementId);
        movement.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement du ravitaillement:', error);
        movement.value = null;
    } finally {
        loading.value = false;
    }
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const goBack = () => {
    router.push('/product-movements/entree');
};

onMounted(async () => {
    await loadMovement();
});
</script>
