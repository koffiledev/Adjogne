<template>
    <AppLayout>
        <nav class="mb-4">
            <router-link
                to="/dashboard"
                class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-yellow-600 dark:hover:text-yellow-400 transition-colors"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Tableau de bord
            </router-link>
        </nav>

        <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl sm:text-4xl font-bold text-black dark:text-white mb-2">Liste des ventes</h1>
                <p class="text-gray-700 dark:text-gray-300">Toutes les ventes enregistrées</p>
            </div>
            <router-link
                to="/product-movements/vente-client"
                class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 flex items-center gap-2"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nouvelle vente
            </router-link>
        </div>

        <div class="mb-6">
            <div class="relative">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Rechercher par client, référence..."
                    class="w-full px-4 py-3 text-lg border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-800 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400 pl-12"
                />
                <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="text-gray-700 dark:text-gray-300">Chargement des ventes...</div>
        </div>

        <div v-else-if="filteredSales.length > 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border-2 border-black dark:border-gray-600 overflow-hidden transition-colors duration-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600">
                    <thead class="bg-black dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Client</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Référence</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-yellow-400 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-yellow-400 uppercase tracking-wider w-24">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                        <tr
                            v-for="sale in filteredSales"
                            :key="sale.id"
                            class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors cursor-pointer"
                            @click="goToSaleDetails(sale.id)"
                        >
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">{{ sale.client?.name || '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300 font-mono">{{ sale.reference || '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black dark:text-white text-right">
                                {{ formatPrice(getSaleTotal(sale) || 0) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right" @click.stop>
                                <button
                                    type="button"
                                    @click="printSale(sale)"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-bold text-black dark:text-white bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 rounded-lg border-2 border-black dark:border-yellow-300 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-200"
                                    title="Imprimer la vente"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    Imprimer
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
            <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucune vente</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Aucune vente n'a été enregistrée pour le moment.</p>
            <router-link
                to="/product-movements/vente-client"
                class="inline-block px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
            >
                Créer une vente
            </router-link>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { useAuth } from '../composables/useAuth';
import { usePrintSale } from '../composables/usePrintSale';
import { saleService } from '../services/api';

const router = useRouter();
const { user } = useAuth();
const { printSale: printSaleFacture } = usePrintSale();

const loading = ref(false);
const sales = ref([]);
const searchQuery = ref('');

const filteredSales = computed(() => {
    if (!searchQuery.value.trim()) return sales.value;
    const search = searchQuery.value.toLowerCase();
    return sales.value.filter(sale => {
        const clientName = (sale.client?.name || '').toLowerCase();
        const reference = (sale.reference || '').toLowerCase();
        const productMatch = sale.items?.some(item =>
            item.product?.name?.toLowerCase().includes(search)
        );
        return clientName.includes(search) || reference.includes(search) || productMatch;
    });
});

const getSaleTotal = (sale) => {
    if (!sale?.items?.length) return 0;
    return sale.items.reduce((sum, item) => {
        const subtotal = item.subtotal ?? (Number(item.quantity) || 0) * (Number(item.unit_price) || 0);
        return sum + (Number(subtotal) || 0);
    }, 0);
};

const formatPrice = (price) => {
    const value = Number(price);
    if (value !== value) return '0 F CFA';
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'XOF',
        minimumFractionDigits: 0,
    }).format(value);
};

const goToSaleDetails = (saleId) => {
    if (saleId) router.push(`/sales/${saleId}`);
};

const printSale = (sale) => {
    if (!sale?.id) return;
    const ok = printSaleFacture(sale);
    if (!ok) {
        alert('Aucun article trouvé pour cette vente. Ouvrez le détail de la vente pour réessayer.');
    }
};

const loadSales = async () => {
    loading.value = true;
    try {
        const data = await saleService.getAll();
        sales.value = Array.isArray(data) ? data : [];
    } catch (error) {
        console.error('Erreur lors du chargement des ventes:', error);
        sales.value = [];
    } finally {
        loading.value = false;
    }
};

onMounted(async () => {
    if (!user.value) {
        router.push('/login');
        return;
    }
    await loadSales();
});
</script>
