<template>
    <AppLayout>
        <div class="mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white mb-2">Rapports</h1>
            <p class="text-sm sm:text-base text-gray-700 dark:text-gray-300">Analysez vos performances et statistiques par période</p>
        </div>

        <!-- Filtres de période -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 mb-6 sm:mb-8 transition-colors duration-200">
            <h2 class="text-lg sm:text-xl font-bold text-black dark:text-white mb-4">Période d'analyse</h2>
            <div class="flex flex-wrap gap-3 sm:gap-4 items-end">
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="period in periods"
                        :key="period.value"
                        @click="selectPeriod(period.value)"
                        :class="[
                            'px-3 sm:px-4 py-2 rounded-xl border-2 font-bold transition-all text-sm sm:text-base',
                            selectedPeriod === period.value
                                ? 'bg-yellow-400 dark:bg-yellow-500 border-black dark:border-yellow-300 text-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)]'
                                : 'bg-white dark:bg-gray-700 border-black dark:border-gray-600 text-black dark:text-white hover:bg-yellow-50 dark:hover:bg-gray-600'
                        ]"
                    >
                        {{ period.label }}
                    </button>
                </div>
                <div v-if="selectedPeriod === 'custom'" class="flex flex-wrap gap-3 sm:gap-4 items-end">
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-black dark:text-white mb-1 sm:mb-2">Du</label>
                        <input
                            v-model="dateFrom"
                            type="date"
                            class="px-3 sm:px-4 py-2 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white text-sm sm:text-base"
                        />
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-black dark:text-white mb-1 sm:mb-2">Au</label>
                        <input
                            v-model="dateTo"
                            type="date"
                            class="px-3 sm:px-4 py-2 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white text-sm sm:text-base"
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

        <!-- Skeleton loading -->
        <div v-if="loading" class="space-y-6 sm:space-y-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <div v-for="i in 4" :key="i" class="bg-white dark:bg-gray-800 rounded-xl p-6 border-2 border-black dark:border-gray-600 animate-pulse">
                    <div class="h-4 bg-gray-200 dark:bg-gray-600 rounded w-2/3 mb-3"></div>
                    <div class="h-8 bg-gray-200 dark:bg-gray-600 rounded w-3/4 mb-2"></div>
                    <div class="h-3 bg-gray-200 dark:bg-gray-600 rounded w-1/2"></div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border-2 border-black dark:border-gray-600 animate-pulse h-72">
                <div class="h-6 bg-gray-200 dark:bg-gray-600 rounded w-48 mb-6"></div>
                <div class="flex items-end gap-2 h-52">
                    <div v-for="i in 7" :key="i" class="flex-1 bg-gray-200 dark:bg-gray-600 rounded-t" :style="{ height: `${40 + (i * 8)}%` }"></div>
                </div>
            </div>
        </div>

        <div v-else>
            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-all duration-200 hover:shadow-xl hover:-translate-y-0.5">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium mb-1">Chiffre d'affaires</p>
                            <p class="text-xl sm:text-2xl font-bold text-black dark:text-white truncate">{{ formatPrice(totalRevenue) }} <span class="text-sm">FCFA</span></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ periodLabel }}</p>
                        </div>
                        <div class="bg-yellow-400 dark:bg-yellow-500 p-2 sm:p-3 rounded-lg border-2 border-black dark:border-yellow-300 flex-shrink-0 ml-2">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-all duration-200 hover:shadow-xl hover:-translate-y-0.5">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium mb-1">Nombre de ventes</p>
                            <p class="text-xl sm:text-2xl font-bold text-black dark:text-white">{{ filteredSales.length }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ periodLabel }}</p>
                        </div>
                        <div class="bg-yellow-400 dark:bg-yellow-500 p-2 sm:p-3 rounded-lg border-2 border-black dark:border-yellow-300 flex-shrink-0 ml-2">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-all duration-200 hover:shadow-xl hover:-translate-y-0.5">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium mb-1">Panier moyen</p>
                            <p class="text-xl sm:text-2xl font-bold text-black dark:text-white">{{ formatPrice(averageSale) }} <span class="text-sm">FCFA</span></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ periodLabel }}</p>
                        </div>
                        <div class="bg-yellow-400 dark:bg-yellow-500 p-2 sm:p-3 rounded-lg border-2 border-black dark:border-yellow-300 flex-shrink-0 ml-2">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-all duration-200 hover:shadow-xl hover:-translate-y-0.5">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium mb-1">Produits vendus</p>
                            <p class="text-xl sm:text-2xl font-bold text-black dark:text-white">{{ totalProductsSold }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ periodLabel }}</p>
                        </div>
                        <div class="bg-yellow-400 dark:bg-yellow-500 p-2 sm:p-3 rounded-lg border-2 border-black dark:border-yellow-300 flex-shrink-0 ml-2">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Points clés -->
            <div v-if="salesByDay.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 sm:mb-8">
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-900/20 dark:to-yellow-800/20 rounded-xl p-4 border-2 border-yellow-400 dark:border-yellow-500">
                    <p class="text-xs font-bold text-yellow-800 dark:text-yellow-300 uppercase tracking-wide mb-1">Meilleur jour (CA)</p>
                    <p v-if="bestDay" class="text-lg font-bold text-black dark:text-white">{{ formatDayLabel(bestDay.date) }} — {{ formatPrice(bestDay.total) }} FCFA</p>
                    <p v-else class="text-gray-500 dark:text-gray-400 text-sm">—</p>
                </div>
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800/50 dark:to-gray-700/30 rounded-xl p-4 border-2 border-gray-300 dark:border-gray-600">
                    <p class="text-xs font-bold text-gray-700 dark:text-gray-400 uppercase tracking-wide mb-1">Jour le plus actif (nb ventes)</p>
                    <p v-if="busiestDay" class="text-lg font-bold text-black dark:text-white">{{ formatDayLabel(busiestDay.date) }} — {{ busiestDay.count }} vente(s)</p>
                    <p v-else class="text-gray-500 dark:text-gray-400 text-sm">—</p>
                </div>
            </div>

            <!-- Graphique d'évolution des ventes -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 mb-6 sm:mb-8 transition-colors duration-200">
                <h2 class="text-lg sm:text-2xl font-bold text-black dark:text-white mb-4 sm:mb-6">Évolution des ventes</h2>
                <div v-if="salesByDay.length === 0" class="h-64 flex items-center justify-center text-gray-500 dark:text-gray-400 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600">
                    <p>Aucune donnée pour cette période</p>
                </div>
                <div v-else class="h-64 sm:h-72 flex items-end justify-between gap-1 sm:gap-2 overflow-x-auto pb-2">
                    <div
                        v-for="(day, index) in salesByDay"
                        :key="index"
                        class="flex-1 min-w-[28px] sm:min-w-0 flex flex-col items-center group relative"
                    >
                        <div
                            class="w-full bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-t-lg transition-all duration-200 hover:bg-yellow-500 dark:hover:bg-yellow-400 hover:ring-2 hover:ring-yellow-600 dark:hover:ring-yellow-400"
                            :style="{ height: `${Math.max((day.total / maxDailySale) * 100, 4)}%`, minHeight: '8px' }"
                        ></div>
                        <!-- Tooltip au survol -->
                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2 py-1.5 bg-gray-900 dark:bg-gray-700 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10 whitespace-nowrap shadow-lg">
                            {{ formatDayLabel(day.date) }}<br/>
                            <strong>{{ formatPrice(day.total) }} FCFA</strong> · {{ day.count }} vente(s)
                        </div>
                        <p class="text-[10px] sm:text-xs text-gray-600 dark:text-gray-400 mt-2 text-center truncate w-full">{{ formatDayLabel(day.date) }}</p>
                        <p class="text-[10px] sm:text-xs font-bold text-black dark:text-white mt-0.5 hidden sm:block">{{ formatPrice(day.total) }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">
                <!-- Top produits -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                    <h2 class="text-lg sm:text-2xl font-bold text-black dark:text-white mb-4 sm:mb-6">Top 10 produits vendus</h2>
                    <div v-if="topProducts.length > 0" class="space-y-3">
                        <div
                            v-for="(product, index) in topProducts"
                            :key="product.id"
                            class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-xl border-2 border-gray-200 dark:border-gray-600 hover:border-yellow-400 dark:hover:border-yellow-500 transition-colors"
                        >
                            <div class="w-8 h-8 flex-shrink-0 bg-yellow-400 dark:bg-yellow-500 rounded-full flex items-center justify-center border-2 border-black dark:border-yellow-300 font-bold text-black dark:text-gray-900 text-sm">
                                {{ index + 1 }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-black dark:text-white truncate">{{ product.name }}</p>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">{{ product.quantity }} unités · {{ product.sales }} vente(s)</p>
                                <div class="mt-1.5 h-1.5 bg-gray-200 dark:bg-gray-600 rounded-full overflow-hidden">
                                    <div
                                        class="h-full bg-yellow-400 dark:bg-yellow-500 rounded-full transition-all duration-500"
                                        :style="{ width: `${maxTopProductQty ? (product.quantity / maxTopProductQty * 100) : 0}%` }"
                                    ></div>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="font-bold text-black dark:text-white text-sm sm:text-base">{{ formatPrice(product.revenue) }} FCFA</p>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-10 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 dark:bg-gray-700 mb-3">
                            <svg class="w-6 h-6 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Aucune vente dans cette période</p>
                    </div>
                </div>

                <!-- Top clients -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                    <h2 class="text-lg sm:text-2xl font-bold text-black dark:text-white mb-4 sm:mb-6">Top 10 clients</h2>
                    <div v-if="topClients.length > 0" class="space-y-3">
                        <div
                            v-for="(client, index) in topClients"
                            :key="client.id"
                            class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-xl border-2 border-gray-200 dark:border-gray-600 hover:border-yellow-400 dark:hover:border-yellow-500 transition-colors"
                        >
                            <div class="w-8 h-8 flex-shrink-0 bg-yellow-400 dark:bg-yellow-500 rounded-full flex items-center justify-center border-2 border-black dark:border-yellow-300 font-bold text-black dark:text-gray-900 text-sm">
                                {{ index + 1 }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-black dark:text-white truncate">{{ client.name }}</p>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">{{ client.sales }} achat(s) · panier moy. {{ formatPrice(client.average) }} FCFA</p>
                                <div class="mt-1.5 h-1.5 bg-gray-200 dark:bg-gray-600 rounded-full overflow-hidden">
                                    <div
                                        class="h-full bg-yellow-400 dark:bg-yellow-500 rounded-full transition-all duration-500"
                                        :style="{ width: `${maxTopClientTotal ? (client.total / maxTopClientTotal * 100) : 0}%` }"
                                    ></div>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="font-bold text-black dark:text-white text-sm sm:text-base">{{ formatPrice(client.total) }} FCFA</p>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-10 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 dark:bg-gray-700 mb-3">
                            <svg class="w-6 h-6 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Aucune vente dans cette période</p>
                    </div>
                </div>
            </div>

            <!-- Rapports de stock (visible uniquement par le propriétaire de la boutique) -->
            <div v-if="canSeeStock" class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 mb-6 sm:mb-8 transition-colors duration-200">
                <h2 class="text-lg sm:text-2xl font-bold text-black dark:text-white mb-4 sm:mb-6">État du stock</h2>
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
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4 sm:mb-6">
                    <h2 class="text-lg sm:text-2xl font-bold text-black dark:text-white">Détails des ventes</h2>
                    <div class="flex gap-2">
                        <button
                            @click="exportReport('csv')"
                            class="px-3 sm:px-4 py-2 bg-white dark:bg-gray-700 hover:bg-yellow-400 dark:hover:bg-yellow-500 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 hover:border-yellow-400 dark:hover:border-yellow-500 transition-all text-sm"
                        >
                            CSV
                        </button>
                        <button
                            @click="exportReport('json')"
                            class="px-3 sm:px-4 py-2 bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all text-sm"
                        >
                            JSON
                        </button>
                    </div>
                </div>
                <div v-if="filteredSales.length === 0" class="text-center py-12 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 mb-4">
                        <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 font-medium">Aucune vente dans cette période</p>
                    <p class="text-sm text-gray-500 dark:text-gray-500 mt-1">Changez de période ou revenez plus tard.</p>
                </div>
                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600 border-2 border-black dark:border-gray-600 rounded-lg overflow-hidden">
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
                            <tr v-for="sale in paginatedSales" :key="sale.id" class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm text-gray-700 dark:text-gray-300">
                                    {{ formatDate(sale.created_at) }}
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm font-medium text-black dark:text-white">
                                    {{ sale.reference || 'N/A' }}
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm text-gray-700 dark:text-gray-300">
                                    {{ sale.client?.name || 'N/A' }}
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-700 dark:text-gray-300">
                                    <div class="max-w-[180px] sm:max-w-xs">
                                        <div v-for="item in sale.items" :key="item.id" class="truncate">
                                            {{ item.product?.name }} (x{{ item.quantity }})
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm font-bold text-black dark:text-white">
                                    {{ formatPrice(calculateSaleTotal(sale)) }} FCFA
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div v-if="filteredSales.length > salesPerPage" class="mt-4 flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ (salesPage - 1) * salesPerPage + 1 }}–{{ Math.min(salesPage * salesPerPage, filteredSales.length) }} sur {{ filteredSales.length }}
                    </p>
                    <div class="flex gap-2">
                        <button
                            :disabled="salesPage <= 1"
                            @click="salesPage = Math.max(1, salesPage - 1)"
                            class="px-3 py-1.5 rounded-lg border-2 border-black dark:border-gray-600 font-bold text-sm disabled:opacity-50 disabled:cursor-not-allowed hover:bg-yellow-100 dark:hover:bg-gray-600 transition-colors"
                        >
                            Précédent
                        </button>
                        <button
                            :disabled="salesPage >= totalSalesPages"
                            @click="salesPage = Math.min(totalSalesPages, salesPage + 1)"
                            class="px-3 py-1.5 rounded-lg border-2 border-black dark:border-gray-600 font-bold text-sm disabled:opacity-50 disabled:cursor-not-allowed hover:bg-yellow-100 dark:hover:bg-gray-600 transition-colors"
                        >
                            Suivant
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { useRole } from '../composables/useRole';
import { productService, saleService } from '../services/api';

const { canSeeStock } = useRole();
const loading = ref(false);
const sales = ref([]);
const products = ref([]);
const selectedPeriod = ref('month');
const dateFrom = ref('');
const dateTo = ref('');
const salesPage = ref(1);
const salesPerPage = 20;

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
        const saleTotal = calculateSaleTotal(sale);
        return total + (isNaN(saleTotal) ? 0 : saleTotal);
    }, 0);
});

const averageSale = computed(() => {
    if (filteredSales.value.length === 0) return 0;
    const avg = totalRevenue.value / filteredSales.value.length;
    return isNaN(avg) ? 0 : avg;
});

const totalProductsSold = computed(() => {
    return filteredSales.value.reduce((total, sale) => {
        return total + (sale.items?.reduce((sum, item) => {
            const qty = Number(item.quantity) || 0;
            return sum + (isNaN(qty) ? 0 : qty);
        }, 0) || 0);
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

        const dayTotal = daySales.reduce((sum, sale) => {
            const total = calculateSaleTotal(sale);
            return sum + (isNaN(total) ? 0 : total);
        }, 0);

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
    const totals = salesByDay.value.map(d => Number(d.total) || 0).filter(t => !isNaN(t));
    if (totals.length === 0) return 1;
    return Math.max(...totals, 1);
});

const bestDay = computed(() => {
    if (salesByDay.value.length === 0) return null;
    return salesByDay.value.reduce((best, day) => (day.total > best.total ? day : best), salesByDay.value[0]);
});

const busiestDay = computed(() => {
    if (salesByDay.value.length === 0) return null;
    return salesByDay.value.reduce((best, day) => (day.count > best.count ? day : best), salesByDay.value[0]);
});

const totalSalesPages = computed(() => Math.ceil(filteredSales.value.length / salesPerPage) || 1);

const paginatedSales = computed(() => {
    const start = (salesPage.value - 1) * salesPerPage;
    return filteredSales.value.slice(start, start + salesPerPage);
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

            const qty = Number(item.quantity) || 0;
            const subtotal = item.subtotal !== undefined && item.subtotal !== null ? Number(item.subtotal) : null;
            const unitPrice = Number(item.unit_price) || 0;
            const revenue = subtotal !== null && !isNaN(subtotal) ? subtotal : (unitPrice * qty);
            
            existing.quantity += isNaN(qty) ? 0 : qty;
            existing.revenue += isNaN(revenue) ? 0 : revenue;
            existing.sales += 1;

            productMap.set(productId, existing);
        });
    });

    return Array.from(productMap.values())
        .sort((a, b) => b.quantity - a.quantity)
        .slice(0, 10);
});

const maxTopProductQty = computed(() => {
    if (topProducts.value.length === 0) return 0;
    const quantities = topProducts.value.map(p => Number(p.quantity) || 0).filter(q => !isNaN(q));
    if (quantities.length === 0) return 1;
    return Math.max(...quantities, 1);
});

const maxTopClientTotal = computed(() => {
    if (topClients.value.length === 0) return 0;
    const totals = topClients.value.map(c => Number(c.total) || 0).filter(t => !isNaN(t));
    if (totals.length === 0) return 1;
    return Math.max(...totals, 1);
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

        const saleTotal = calculateSaleTotal(sale);
        existing.total += isNaN(saleTotal) ? 0 : saleTotal;
        existing.sales += 1;

        clientMap.set(clientId, existing);
    });

    return Array.from(clientMap.values())
        .map(client => ({
            ...client,
            average: client.sales > 0 ? (isNaN(client.total / client.sales) ? 0 : client.total / client.sales) : 0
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
        const stock = Number(product.stock) || 0;
        const value = avgPrice * stock;
        return total + (isNaN(value) ? 0 : value);
    }, 0);
});

const calculateSaleTotal = (sale) => {
    if (!sale.items || sale.items.length === 0) return 0;
    return sale.items.reduce((total, item) => {
        const subtotal = item.subtotal;
        if (subtotal !== undefined && subtotal !== null && !isNaN(subtotal)) {
            return total + Number(subtotal);
        }
        const unitPrice = Number(item.unit_price) || 0;
        const quantity = Number(item.quantity) || 0;
        return total + (unitPrice * quantity);
    }, 0);
};

const averagePrice = (product) => {
    const priceMin = Number(product.price_min) || 0;
    const priceMax = Number(product.price_max) || 0;
    if (priceMin > 0 && priceMax > 0) {
        const avg = (priceMin + priceMax) / 2;
        return isNaN(avg) ? 0 : avg;
    }
    return priceMin || priceMax || 0;
};

const formatPrice = (price) => {
    const numPrice = Number(price);
    if (isNaN(numPrice) || numPrice === null || numPrice === undefined) return '0';
    return new Intl.NumberFormat('fr-FR').format(numPrice);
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

const exportReport = (format = 'json') => {
    const filename = `rapport-${selectedPeriod.value}-${new Date().toISOString().split('T')[0]}`;

    if (format === 'csv') {
        const headers = ['Date', 'Référence', 'Client', 'Total (FCFA)', 'Détail produits'];
        const rows = filteredSales.value.map(sale => [
            formatDate(sale.created_at),
            sale.reference || '',
            sale.client?.name || '',
            calculateSaleTotal(sale),
            (sale.items || []).map(item => `${item.product?.name || ''} x${item.quantity}`).join(' ; ')
        ]);
        const csvContent = [
            headers.join(','),
            ...rows.map(row => row.map(cell => `"${String(cell).replace(/"/g, '""')}"`).join(','))
        ].join('\n');
        const BOM = '\uFEFF';
        const blob = new Blob([BOM + csvContent], { type: 'text/csv;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `${filename}.csv`;
        link.click();
        URL.revokeObjectURL(url);
        return;
    }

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
    link.download = `${filename}.json`;
    link.click();
    URL.revokeObjectURL(url);
};

watch(
    () => filteredSales.value.length,
    () => { salesPage.value = 1; }
);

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
