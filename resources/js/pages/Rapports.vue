<template>
    <AppLayout>
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Rapports</h1>
                <p class="text-gray-700 dark:text-gray-300">Analysez vos performances et statistiques</p>
            </div>
        </div>

        <!-- Filtres de période -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 mb-8 transition-colors duration-200">
            <h2 class="text-xl font-bold text-black dark:text-white mb-4">Période d'analyse</h2>
            <div class="flex flex-wrap gap-4 items-end">
                <div class="flex gap-2">
                    <button
                        v-for="period in periods"
                        :key="period.value"
                        @click="selectPeriod(period.value)"
                        :class="[
                            'px-4 py-2 rounded-xl border-2 font-bold transition-all',
                            selectedPeriod === period.value
                                ? 'bg-yellow-400 dark:bg-yellow-500 border-black dark:border-yellow-300 text-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)]'
                                : 'bg-white dark:bg-gray-700 border-black dark:border-gray-600 text-black dark:text-white hover:bg-yellow-50 dark:hover:bg-gray-600'
                        ]"
                    >
                        {{ period.label }}
                    </button>
                </div>
                <div v-if="selectedPeriod === 'custom'" class="flex gap-4">
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Du</label>
                        <input
                            v-model="dateFrom"
                            type="date"
                            class="px-4 py-2 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Au</label>
                        <input
                            v-model="dateTo"
                            type="date"
                            class="px-4 py-2 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                        />
                    </div>
                    <button
                        @click="applyCustomPeriod"
                        class="px-4 py-2 bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all"
                    >
                        Appliquer
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistiques principales -->
        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="text-gray-700 dark:text-gray-300">Chargement des rapports...</div>
        </div>

        <div v-else>
            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Chiffre d'affaires</p>
                            <p class="text-2xl font-bold text-black dark:text-white">{{ formatPrice(totalRevenue) }} FCFA</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ periodLabel }}</p>
                        </div>
                        <div class="bg-yellow-400 dark:bg-yellow-500 p-3 rounded-lg border-2 border-black dark:border-yellow-300">
                            <svg class="w-8 h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Nombre de ventes</p>
                            <p class="text-2xl font-bold text-black dark:text-white">{{ filteredSales.length }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ periodLabel }}</p>
                        </div>
                        <div class="bg-yellow-400 dark:bg-yellow-500 p-3 rounded-lg border-2 border-black dark:border-yellow-300">
                            <svg class="w-8 h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Panier moyen</p>
                            <p class="text-2xl font-bold text-black dark:text-white">{{ formatPrice(averageSale) }} FCFA</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ periodLabel }}</p>
                        </div>
                        <div class="bg-yellow-400 dark:bg-yellow-500 p-3 rounded-lg border-2 border-black dark:border-yellow-300">
                            <svg class="w-8 h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Produits vendus</p>
                            <p class="text-2xl font-bold text-black dark:text-white">{{ totalProductsSold }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ periodLabel }}</p>
                        </div>
                        <div class="bg-yellow-400 dark:bg-yellow-500 p-3 rounded-lg border-2 border-black dark:border-yellow-300">
                            <svg class="w-8 h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphique d'évolution des ventes -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 mb-8 transition-colors duration-200">
                <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Évolution des ventes</h2>
                <div class="h-64 flex items-end justify-between gap-2">
                    <div
                        v-for="(day, index) in salesByDay"
                        :key="index"
                        class="flex-1 flex flex-col items-center"
                    >
                        <div
                            class="w-full bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-t-lg transition-all hover:bg-yellow-500 dark:hover:bg-yellow-400"
                            :style="{ height: `${(day.total / maxDailySale) * 100}%` }"
                            :title="`${formatDate(day.date)}: ${formatPrice(day.total)} FCFA`"
                        ></div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-2 text-center">{{ formatDayLabel(day.date) }}</p>
                        <p class="text-xs font-bold text-black dark:text-white mt-1">{{ formatPrice(day.total) }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Top produits -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                    <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Top 10 produits vendus</h2>
                    <div v-if="topProducts.length > 0" class="space-y-3">
                        <div
                            v-for="(product, index) in topProducts"
                            :key="product.id"
                            class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border-2 border-gray-200 dark:border-gray-600"
                        >
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-yellow-400 dark:bg-yellow-500 rounded-full flex items-center justify-center border-2 border-black dark:border-yellow-300 font-bold text-black dark:text-gray-900">
                                    {{ index + 1 }}
                                </div>
                                <div>
                                    <p class="font-bold text-black dark:text-white">{{ product.name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">{{ product.quantity }} unités vendues</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-black dark:text-white">{{ formatPrice(product.revenue) }} FCFA</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ product.sales }} ventes</p>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
                        Aucune vente dans cette période
                    </div>
                </div>

                <!-- Top clients -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                    <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Top 10 clients</h2>
                    <div v-if="topClients.length > 0" class="space-y-3">
                        <div
                            v-for="(client, index) in topClients"
                            :key="client.id"
                            class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border-2 border-gray-200 dark:border-gray-600"
                        >
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-yellow-400 dark:bg-yellow-500 rounded-full flex items-center justify-center border-2 border-black dark:border-yellow-300 font-bold text-black dark:text-gray-900">
                                    {{ index + 1 }}
                                </div>
                                <div>
                                    <p class="font-bold text-black dark:text-white">{{ client.name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">{{ client.sales }} achat(s)</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-black dark:text-white">{{ formatPrice(client.total) }} FCFA</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Panier moyen: {{ formatPrice(client.average) }} FCFA</p>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
                        Aucune vente dans cette période
                    </div>
                </div>
            </div>

            <!-- Rapports de stock -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 mb-8 transition-colors duration-200">
                <h2 class="text-2xl font-bold text-black dark:text-white mb-6">État du stock</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-yellow-50 dark:bg-yellow-900/30 border-2 border-yellow-400 dark:border-yellow-500 rounded-lg p-4">
                        <p class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-1">Valeur totale du stock</p>
                        <p class="text-2xl font-bold text-black dark:text-white">{{ formatPrice(stockValue) }} FCFA</p>
                    </div>
                    <div class="bg-red-50 dark:bg-red-900/30 border-2 border-red-400 dark:border-red-500 rounded-lg p-4">
                        <p class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-1">Produits en rupture</p>
                        <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ lowStockProducts.length }}</p>
                    </div>
                    <div class="bg-green-50 dark:bg-green-900/30 border-2 border-green-400 dark:border-green-500 rounded-lg p-4">
                        <p class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-1">Produits en stock</p>
                        <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ productsInStock }}</p>
                    </div>
                </div>

                <div v-if="lowStockProducts.length > 0" class="mt-6">
                    <h3 class="text-lg font-bold text-black dark:text-white mb-4">Produits en rupture de stock</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600 border-2 border-black dark:border-gray-600">
                            <thead class="bg-black dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Produit</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Stock actuel</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Prix moyen</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Valeur</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                                <tr v-for="product in lowStockProducts" :key="product.id" class="hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">
                                        {{ product.name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 dark:text-red-400 font-bold">
                                        {{ product.stock }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                        {{ formatPrice(averagePrice(product)) }} FCFA
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                        {{ formatPrice(averagePrice(product) * product.stock) }} FCFA
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Détails des ventes -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black dark:text-white">Détails des ventes</h2>
                    <button
                        @click="exportReport"
                        class="px-4 py-2 bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all"
                    >
                        📄 Exporter
                    </button>
                </div>
                <div v-if="filteredSales.length > 0" class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600 border-2 border-black dark:border-gray-600">
                        <thead class="bg-black dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Référence</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Client</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Produits</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                            <tr v-for="sale in filteredSales" :key="sale.id" class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ formatDate(sale.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">
                                    {{ sale.reference || 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ sale.client?.name || 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    <div class="max-w-xs">
                                        <div v-for="item in sale.items" :key="item.id" class="truncate">
                                            {{ item.product?.name }} (x{{ item.quantity }})
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black dark:text-white">
                                    {{ formatPrice(calculateSaleTotal(sale)) }} FCFA
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
                    Aucune vente dans cette période
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { productService, saleService } from '../services/api';

const loading = ref(false);
const sales = ref([]);
const products = ref([]);
const selectedPeriod = ref('month');
const dateFrom = ref('');
const dateTo = ref('');

const periods = [
    { label: 'Aujourd\'hui', value: 'today' },
    { label: 'Cette semaine', value: 'week' },
    { label: 'Ce mois', value: 'month' },
    { label: 'Cette année', value: 'year' },
    { label: 'Personnalisé', value: 'custom' },
];

const getPeriodDates = (period) => {
    const now = new Date();
    const start = new Date();
    const end = new Date();

    switch (period) {
        case 'today':
            start.setHours(0, 0, 0, 0);
            end.setHours(23, 59, 59, 999);
            break;
        case 'week':
            start.setDate(now.getDate() - now.getDay());
            start.setHours(0, 0, 0, 0);
            end.setHours(23, 59, 59, 999);
            break;
        case 'month':
            start.setDate(1);
            start.setHours(0, 0, 0, 0);
            end.setMonth(now.getMonth() + 1);
            end.setDate(0);
            end.setHours(23, 59, 59, 999);
            break;
        case 'year':
            start.setMonth(0, 1);
            start.setHours(0, 0, 0, 0);
            end.setMonth(11, 31);
            end.setHours(23, 59, 59, 999);
            break;
        case 'custom':
            if (dateFrom.value && dateTo.value) {
                start.setTime(new Date(dateFrom.value).getTime());
                start.setHours(0, 0, 0, 0);
                end.setTime(new Date(dateTo.value).getTime());
                end.setHours(23, 59, 59, 999);
            } else {
                return { start: null, end: null };
            }
            break;
        default:
            start.setDate(1);
            start.setHours(0, 0, 0, 0);
            end.setHours(23, 59, 59, 999);
    }

    return { start, end };
};

const filteredSales = computed(() => {
    if (!sales.value.length) return [];
    const { start, end } = getPeriodDates(selectedPeriod.value);
    if (!start || !end) return sales.value;

    return sales.value.filter(sale => {
        const saleDate = new Date(sale.created_at);
        return saleDate >= start && saleDate <= end;
    });
});

const periodLabel = computed(() => {
    const period = periods.find(p => p.value === selectedPeriod.value);
    return period ? period.label : 'Période';
});

const totalRevenue = computed(() => {
    return filteredSales.value.reduce((total, sale) => {
        return total + calculateSaleTotal(sale);
    }, 0);
});

const averageSale = computed(() => {
    if (filteredSales.value.length === 0) return 0;
    return totalRevenue.value / filteredSales.value.length;
});

const totalProductsSold = computed(() => {
    return filteredSales.value.reduce((total, sale) => {
        return total + (sale.items?.reduce((sum, item) => sum + item.quantity, 0) || 0);
    }, 0);
});

const salesByDay = computed(() => {
    const { start, end } = getPeriodDates(selectedPeriod.value);
    if (!start || !end) return [];

    const days = [];
    const current = new Date(start);

    while (current <= end) {
        const daySales = filteredSales.value.filter(sale => {
            const saleDate = new Date(sale.created_at);
            return saleDate.toDateString() === current.toDateString();
        });

        const dayTotal = daySales.reduce((sum, sale) => sum + calculateSaleTotal(sale), 0);

        days.push({
            date: new Date(current),
            total: dayTotal,
            count: daySales.length
        });

        current.setDate(current.getDate() + 1);
    }

    return days;
});

const maxDailySale = computed(() => {
    if (salesByDay.value.length === 0) return 1;
    return Math.max(...salesByDay.value.map(d => d.total), 1);
});

const topProducts = computed(() => {
    const productMap = new Map();

    filteredSales.value.forEach(sale => {
        sale.items?.forEach(item => {
            const productId = item.product?.id;
            if (!productId) return;

            const existing = productMap.get(productId) || {
                id: productId,
                name: item.product?.name || 'N/A',
                quantity: 0,
                revenue: 0,
                sales: 0
            };

            existing.quantity += item.quantity;
            existing.revenue += item.subtotal || (item.unit_price * item.quantity);
            existing.sales += 1;

            productMap.set(productId, existing);
        });
    });

    return Array.from(productMap.values())
        .sort((a, b) => b.quantity - a.quantity)
        .slice(0, 10);
});

const topClients = computed(() => {
    const clientMap = new Map();

    filteredSales.value.forEach(sale => {
        if (!sale.client) return;

        const clientId = sale.client.id;
        const existing = clientMap.get(clientId) || {
            id: clientId,
            name: sale.client.name,
            total: 0,
            sales: 0
        };

        existing.total += calculateSaleTotal(sale);
        existing.sales += 1;

        clientMap.set(clientId, existing);
    });

    return Array.from(clientMap.values())
        .map(client => ({
            ...client,
            average: client.sales > 0 ? client.total / client.sales : 0
        }))
        .sort((a, b) => b.total - a.total)
        .slice(0, 10);
});

const lowStockProducts = computed(() => {
    return products.value.filter(p => p.stock <= 5);
});

const productsInStock = computed(() => {
    return products.value.filter(p => p.stock > 0).length;
});

const stockValue = computed(() => {
    return products.value.reduce((total, product) => {
        const avgPrice = averagePrice(product);
        return total + (avgPrice * product.stock);
    }, 0);
});

const calculateSaleTotal = (sale) => {
    if (!sale.items || sale.items.length === 0) return 0;
    return sale.items.reduce((total, item) => {
        return total + (item.subtotal || (item.unit_price * item.quantity));
    }, 0);
};

const averagePrice = (product) => {
    if (product.price_min && product.price_max) {
        return (product.price_min + product.price_max) / 2;
    }
    return product.price_min || product.price_max || 0;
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
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatDayLabel = (date) => {
    return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' });
};

const selectPeriod = (period) => {
    selectedPeriod.value = period;
    if (period !== 'custom') {
        dateFrom.value = '';
        dateTo.value = '';
    }
};

const applyCustomPeriod = () => {
    if (dateFrom.value && dateTo.value) {
        // Les dates sont déjà appliquées via le computed filteredSales
    }
};

const loadSales = async () => {
    try {
        const response = await saleService.getAll();
        sales.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des ventes:', error);
    }
};

const loadProducts = async () => {
    try {
        const response = await productService.getAll();
        products.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des produits:', error);
    }
};

const exportReport = () => {
    const reportData = {
        period: periodLabel.value,
        totalRevenue: totalRevenue.value,
        totalSales: filteredSales.value.length,
        averageSale: averageSale.value,
        totalProductsSold: totalProductsSold.value,
        topProducts: topProducts.value,
        topClients: topClients.value,
        sales: filteredSales.value.map(sale => ({
            date: formatDate(sale.created_at),
            reference: sale.reference,
            client: sale.client?.name,
            total: calculateSaleTotal(sale),
            items: sale.items?.map(item => ({
                product: item.product?.name,
                quantity: item.quantity,
                unitPrice: item.unit_price,
                subtotal: item.subtotal
            }))
        }))
    };

    const dataStr = JSON.stringify(reportData, null, 2);
    const dataBlob = new Blob([dataStr], { type: 'application/json' });
    const url = URL.createObjectURL(dataBlob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `rapport-${selectedPeriod.value}-${new Date().toISOString().split('T')[0]}.json`;
    link.click();
    URL.revokeObjectURL(url);
};

onMounted(async () => {
    loading.value = true;
    try {
        await Promise.all([loadSales(), loadProducts()]);
    } catch (error) {
        console.error('Erreur lors du chargement des données:', error);
    } finally {
        loading.value = false;
    }
});
</script>
