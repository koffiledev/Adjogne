<template>
    <AppLayout>
        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="text-gray-700">Chargement...</div>
        </div>

        <div v-else-if="sale" class="space-y-6">
            <!-- En-tête avec boutons d'action -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-black text-black mb-2">Vente #{{ sale.reference }}</h1>
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full border-2 border-yellow-600">
                            {{ formatDate(sale.created_at) }}
                        </span>
                        <span v-if="sale.client" class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full border-2 border-blue-600">
                            {{ sale.client.name }}
                        </span>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button
                        @click="goBack"
                        class="px-4 py-2 bg-white hover:bg-gray-50 text-black font-bold rounded-lg border-2 border-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                    >
                        Retour
                    </button>
                </div>
            </div>

            <!-- Informations principales -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Carte Informations générales -->
                <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] p-6">
                    <h2 class="text-xl font-black text-black mb-4 border-b-2 border-black pb-2">Informations générales</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Référence</label>
                            <p class="text-lg font-medium text-black mt-1 font-mono">{{ sale.reference }}</p>
                        </div>
                        <div v-if="sale.client">
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Client</label>
                            <p class="text-lg font-medium text-black mt-1">{{ sale.client.name }}</p>
                        </div>
                        <div v-else>
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Client</label>
                            <p class="text-lg font-medium text-gray-500 mt-1">Client anonyme</p>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Date de vente</label>
                            <p class="text-lg font-medium text-black mt-1">{{ formatDate(sale.created_at) }}</p>
                        </div>
                        <div v-if="sale.notes">
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Notes</label>
                            <p class="text-base text-gray-700 mt-1 whitespace-pre-wrap">{{ sale.notes }}</p>
                        </div>
                    </div>
                </div>

                <!-- Carte Total -->
                <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] p-6">
                    <h2 class="text-xl font-black text-black mb-4 border-b-2 border-black pb-2">Montant total</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Total de la vente</label>
                            <p class="text-4xl font-black text-yellow-500 mt-1">
                                {{ formatPrice(calculateTotal()) }} FCFA
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Nombre d'articles</label>
                            <p class="text-2xl font-black text-black mt-1">
                                {{ sale.items ? sale.items.length : 0 }} article(s)
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Quantité totale</label>
                            <p class="text-2xl font-black text-black mt-1">
                                {{ calculateTotalQuantity() }} unité(s)
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des produits -->
            <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] p-6">
                <h2 class="text-xl font-black text-black mb-4 border-b-2 border-black pb-2">Articles vendus</h2>
                <div v-if="sale.items && sale.items.length > 0" class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-300 border-2 border-black">
                        <thead class="bg-black">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                    Produit
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                    Prix unitaire
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                    Quantité
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                    Sous-total
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-300">
                            <tr v-for="item in sale.items" :key="item.id" class="hover:bg-yellow-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black">
                                    {{ item.product ? item.product.name : 'Produit supprimé' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ formatPrice(item.unit_price) }} FCFA
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ item.quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black">
                                    {{ formatPrice(item.subtotal || (item.unit_price * item.quantity)) }} FCFA
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gray-100">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-bold text-black">
                                    TOTAL
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-yellow-500">
                                    {{ formatPrice(calculateTotal()) }} FCFA
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div v-else class="text-center py-8 text-gray-700">
                    <p>Aucun article dans cette vente</p>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] p-6">
                <h2 class="text-xl font-black text-black mb-4 border-b-2 border-black pb-2">Informations supplémentaires</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Date de création</label>
                        <p class="text-base font-medium text-black mt-1">{{ formatDate(sale.created_at) }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Dernière modification</label>
                        <p class="text-base font-medium text-black mt-1">{{ formatDate(sale.updated_at) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-12">
            <p class="text-gray-700 text-lg">Vente introuvable</p>
            <button
                @click="goBack"
                class="mt-4 px-6 py-3 bg-yellow-400 hover:bg-yellow-500 text-black font-bold rounded-lg border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
            >
                Retour au tableau de bord
            </button>
        </div>
    </AppLayout>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { saleService } from '../services/api';

const route = useRoute();
const router = useRouter();

const loading = ref(false);
const sale = ref(null);

const loadSale = async () => {
    loading.value = true;
    try {
        const saleId = route.params.id;
        const response = await saleService.getById(saleId);
        sale.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement de la vente:', error);
        sale.value = null;
    } finally {
        loading.value = false;
    }
};

const calculateTotal = () => {
    if (!sale.value || !sale.value.items || sale.value.items.length === 0) return 0;
    return sale.value.items.reduce((total, item) => {
        return total + (item.subtotal || (item.unit_price * item.quantity));
    }, 0);
};

const calculateTotalQuantity = () => {
    if (!sale.value || !sale.value.items || sale.value.items.length === 0) return 0;
    return sale.value.items.reduce((total, item) => {
        return total + item.quantity;
    }, 0);
};

const formatPrice = (price) => {
    if (!price) return '0';
    return new Intl.NumberFormat('fr-FR').format(price);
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
    router.push('/dashboard');
};

onMounted(async () => {
    await loadSale();
});
</script>
