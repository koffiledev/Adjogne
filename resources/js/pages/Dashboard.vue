<template>
    <AppLayout>
        <!-- Notification : inscription depuis la page Tarifs -->
        <div v-if="signupFromPricing" class="mb-4 sm:mb-6 flex items-start gap-2 sm:gap-3 p-3 sm:p-4 bg-yellow-100 dark:bg-yellow-900/30 border-2 border-yellow-400 dark:border-yellow-500 rounded-lg sm:rounded-xl">
            <div class="flex-shrink-0 w-8 h-8 sm:w-10 sm:h-10 bg-yellow-400 dark:bg-yellow-500 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-black dark:text-gray-900" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm sm:text-base font-bold text-black dark:text-white">
                    Vous vous êtes inscrit depuis notre page Tarifs.
                </p>
                <p v-if="signupPlanLabel" class="text-xs sm:text-sm text-gray-700 dark:text-gray-300 mt-1">
                    Offre sélectionnée : <span class="font-semibold">{{ signupPlanLabel }}</span>
                </p>
            </div>
            <button
                type="button"
                @click="dismissSignupFromPricing"
                class="flex-shrink-0 p-1 rounded-lg hover:bg-yellow-200 dark:hover:bg-gray-600 transition-colors"
                aria-label="Fermer"
            >
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <!-- Bannière offre gratuite avec compte à rebours -->
        <div v-if="trialTimeRemaining.total > 0" class="mb-4 sm:mb-6 bg-gradient-to-r from-yellow-400 to-yellow-500 dark:from-yellow-500 dark:to-yellow-600 border-2 border-black dark:border-yellow-300 rounded-lg sm:rounded-xl p-3 sm:p-4 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] transition-colors duration-200">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div class="flex items-start sm:items-center gap-2 sm:gap-3 flex-1">
                    <div class="bg-black dark:bg-gray-900 rounded-full p-1.5 sm:p-2 flex-shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-base sm:text-lg font-black text-black dark:text-gray-900 mb-1">
                            🎉 Essai gratuit
                        </p>
                        <div class="flex items-baseline gap-1 sm:gap-2 flex-wrap">
                            <span class="text-xl sm:text-2xl font-black text-black dark:text-gray-900">{{ trialTimeRemaining.days }}</span>
                            <span class="text-sm sm:text-base dark:text-gray-800">{{ trialTimeRemaining.days === 1 ? 'jour' : 'jours' }}</span>
                            <span class="text-lg sm:text-xl font-black text-black dark:text-gray-900">:</span>
                            <span class="text-xl sm:text-2xl font-black text-black dark:text-gray-900">{{ String(trialTimeRemaining.hours).padStart(2, '0') }}</span>
                            <span class="text-sm sm:text-base dark:text-gray-800">h</span>
                            <span class="text-lg sm:text-xl font-black text-black dark:text-gray-900">:</span>
                            <span class="text-xl sm:text-2xl font-black text-black dark:text-gray-900">{{ String(trialTimeRemaining.minutes).padStart(2, '0') }}</span>
                            <span class="text-sm sm:text-base dark:text-gray-800">min</span>
                            <span class="text-lg sm:text-xl font-black text-black dark:text-gray-900">:</span>
                            <span class="text-xl sm:text-2xl font-black text-black dark:text-gray-900">{{ String(trialTimeRemaining.seconds).padStart(2, '0') }}</span>
                            <span class="text-sm sm:text-base dark:text-gray-800">s</span>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-800 dark:text-gray-700 font-medium mt-1">
                            {{ clock.day }} — <span class="tabular-nums font-bold">{{ clock.hours }}:{{ clock.minutes }}:{{ clock.seconds }}</span>
                        </p>
                        <p class="text-xs sm:text-sm text-gray-800 dark:text-gray-700 font-medium mt-0.5 hidden sm:block">Profitez de toutes les fonctionnalités sans engagement</p>
                    </div>
                </div>
                <router-link
                    to="/subscription"
                    class="w-full sm:w-auto inline-flex justify-center items-center bg-black dark:bg-gray-900 hover:bg-gray-800 dark:hover:bg-gray-800 text-yellow-400 font-bold px-3 sm:px-4 py-2 rounded-lg border-2 border-black dark:border-gray-700 transition-colors text-xs sm:text-sm"
                >
                    En savoir plus
                </router-link>
            </div>
        </div>

        <div class="mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white mb-2">Tableau de bord</h1>
            <p class="text-sm sm:text-base text-gray-700 dark:text-gray-300">Bienvenue, <span class="font-semibold text-yellow-500 dark:text-yellow-400">{{ user?.name }}</span> !</p>
        </div>

        <!-- Statistiques rapides -->
        <div v-if="loading" class="flex justify-center items-center py-8 sm:py-12">
            <div class="text-sm sm:text-base text-gray-700 dark:text-gray-300">Chargement...</div>
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8 w-full overflow-x-hidden">
            <!-- Carte Total Produits -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <div class="flex items-center justify-between">
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium mb-1">Total Produits</p>
                        <p class="text-2xl sm:text-3xl font-bold text-black dark:text-white truncate">{{ totalProducts }}</p>
                    </div>
                    <div class="bg-yellow-400 dark:bg-yellow-500 p-2 sm:p-3 rounded-lg border-2 border-black dark:border-yellow-300 flex-shrink-0 ml-2">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Carte Total Ventes -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <div class="flex items-center justify-between">
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium mb-1">Total Ventes</p>
                        <p class="text-2xl sm:text-3xl font-bold text-black dark:text-white truncate">{{ totalSales }}</p>
                    </div>
                    <div class="bg-yellow-400 dark:bg-yellow-500 p-2 sm:p-3 rounded-lg border-2 border-black dark:border-yellow-300 flex-shrink-0 ml-2">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Carte Chiffre d'affaires -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200 sm:col-span-2 lg:col-span-1">
                <div class="flex items-center justify-between">
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium mb-1">Chiffre d'affaires</p>
                        <p class="text-xl sm:text-2xl md:text-3xl font-bold text-black dark:text-white break-words">{{ formatPrice(totalRevenue) }} <span class="text-sm sm:text-base">FCFA</span></p>
                    </div>
                    <div class="bg-yellow-400 dark:bg-yellow-500 p-2 sm:p-3 rounded-lg border-2 border-black dark:border-yellow-300 flex-shrink-0 ml-2">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Produits -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 mb-6 sm:mb-8 transition-colors duration-200 w-full overflow-x-hidden">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-0 mb-4 sm:mb-6">
                <h2 class="text-xl sm:text-2xl font-semibold text-black dark:text-white">Produits</h2>
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 w-full sm:w-auto">
                    <button
                        @click="loadProducts"
                        :disabled="loadingProducts"
                        class="bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 text-black font-medium py-2 px-3 sm:px-4 rounded-md transition-colors disabled:opacity-50 border-2 border-black dark:border-yellow-300 text-sm sm:text-base w-full sm:w-auto"
                    >
                        {{ loadingProducts ? 'Chargement...' : 'Actualiser' }}
                    </button>
                    <router-link
                        to="/products/create"
                        class="bg-black dark:bg-gray-800 hover:bg-gray-800 dark:hover:bg-gray-700 text-yellow-400 font-medium py-2 px-3 sm:px-4 rounded-md transition-colors border-2 border-black dark:border-gray-600 text-sm sm:text-base text-center w-full sm:w-auto"
                    >
                        Nouveau produit
                    </router-link>
                </div>
            </div>

            <div v-if="loadingProducts" class="text-center py-6 sm:py-8">
                <div class="text-sm sm:text-base text-gray-700 dark:text-gray-300">Chargement des produits...</div>
            </div>

            <!-- Vue mobile : cartes -->
            <div v-else-if="recentProducts.length > 0" class="block md:hidden space-y-3">
                <div
                    v-for="product in recentProducts"
                    :key="product.id"
                    @click="viewProduct(product.id)"
                    class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 border-2 border-gray-200 dark:border-gray-600 hover:border-yellow-400 dark:hover:border-yellow-500 transition-colors cursor-pointer"
                >
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-base font-bold text-black dark:text-white flex-1">{{ product.name }}</h3>
                        <span v-if="canSeeStock" :class="product.stock <= 5 ? 'text-red-600 dark:text-red-400 font-bold' : 'text-gray-700 dark:text-gray-300'">
                            Stock: {{ product.stock }}
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-sm mb-2">
                        <div>
                            <span class="text-gray-600 dark:text-gray-400">Prix Min:</span>
                            <span class="ml-1 font-medium text-black dark:text-white">{{ product.price_min ? formatPrice(product.price_min) + ' FCFA' : 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 dark:text-gray-400">Prix Max:</span>
                            <span class="ml-1 font-medium text-black dark:text-white">{{ product.price_max ? formatPrice(product.price_max) + ' FCFA' : 'N/A' }}</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ formatDate(product.created_at) }}</p>
                </div>
                <div v-if="products.length > 5" class="mt-4 text-center">
                    <router-link
                        to="/products"
                        class="text-yellow-500 dark:text-yellow-400 hover:text-yellow-600 dark:hover:text-yellow-300 font-medium underline text-sm"
                    >
                        Voir tous les produits ({{ products.length }})
                    </router-link>
                </div>
            </div>

            <!-- Vue desktop : tableau -->
            <div v-else-if="recentProducts.length > 0" class="hidden md:block overflow-x-auto w-full">
                <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600 border-2 border-black dark:border-gray-600 w-full">
                    <thead class="bg-black dark:bg-gray-700">
                        <tr>
                            <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Nom
                            </th>
                            <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Prix Min
                            </th>
                            <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Prix Max
                            </th>
                            <th v-if="canSeeStock" class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Stock
                            </th>
                            <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Date de création
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                        <tr v-for="product in recentProducts" :key="product.id" @click="viewProduct(product.id)" class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors cursor-pointer">
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">
                                {{ product.name }}
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ product.price_min ? formatPrice(product.price_min) + ' FCFA' : 'N/A' }}
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ product.price_max ? formatPrice(product.price_max) + ' FCFA' : 'N/A' }}
                            </td>
                            <td v-if="canSeeStock" class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm">
                                <span :class="product.stock <= 5 ? 'text-red-600 dark:text-red-400 font-bold' : 'text-gray-700 dark:text-gray-300'">
                                    {{ product.stock }}
                                </span>
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ formatDate(product.created_at) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div v-if="products.length > 5" class="mt-4 text-center">
                    <router-link
                        to="/products"
                        class="text-yellow-500 dark:text-yellow-400 hover:text-yellow-600 dark:hover:text-yellow-300 font-medium underline"
                    >
                        Voir tous les produits ({{ products.length }})
                    </router-link>
                </div>
            </div>

            <div v-else class="text-center py-6 sm:py-8 text-gray-700 dark:text-gray-300">
                <svg class="w-12 h-12 sm:w-16 sm:h-16 mx-auto text-gray-400 dark:text-gray-500 mb-3 sm:mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <p class="text-base sm:text-lg font-medium mb-2">Aucun produit</p>
                <p class="text-xs sm:text-sm mb-4">Commencez par créer votre premier produit</p>
                <router-link
                    to="/products/create"
                    class="inline-block bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 text-black font-medium py-2 px-3 sm:px-4 rounded-md transition-colors border-2 border-black dark:border-yellow-300 text-sm sm:text-base"
                >
                    Créer un produit
                </router-link>
            </div>
        </div>

        <!-- Section Ventes Récentes -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 sm:p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200 w-full overflow-x-hidden">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-black dark:text-white">Ventes Récentes</h2>
                <div class="flex gap-3">
                    <button
                        @click="loadSales"
                        :disabled="loadingSales"
                        class="bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 text-black font-medium py-2 px-4 rounded-md transition-colors disabled:opacity-50 border-2 border-black dark:border-yellow-300"
                    >
                        {{ loadingSales ? 'Chargement...' : 'Actualiser' }}
                    </button>
                    <router-link
                        to="/vente-client"
                        class="bg-black dark:bg-gray-800 hover:bg-gray-800 dark:hover:bg-gray-700 text-yellow-400 font-medium py-2 px-4 rounded-md transition-colors border-2 border-black dark:border-gray-600"
                    >
                        Nouvelle vente
                    </router-link>
                </div>
            </div>

            <div v-if="loadingSales" class="text-center py-6 sm:py-8">
                <div class="text-sm sm:text-base text-gray-700 dark:text-gray-300">Chargement des ventes...</div>
            </div>

            <!-- Vue mobile : cartes -->
            <div v-else-if="recentSales.length > 0" class="block md:hidden space-y-3">
                <div
                    v-for="sale in recentSales"
                    :key="sale.id"
                    class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 border-2 border-gray-200 dark:border-gray-600 hover:border-yellow-400 dark:hover:border-yellow-500 transition-colors"
                >
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-bold text-black dark:text-white">Réf: {{ sale.reference }}</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                Client: {{ sale.client ? sale.client.name : 'N/A' }}
                            </p>
                        </div>
                        <div class="text-right ml-2">
                            <p class="text-lg font-bold text-black dark:text-white">{{ formatPrice(calculateSaleTotal(sale)) }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">FCFA</p>
                        </div>
                    </div>
                    <div class="mb-2">
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Produits:</p>
                        <div class="space-y-1">
                            <div v-for="(item, index) in sale.items" :key="item.id" class="text-sm text-gray-700 dark:text-gray-300">
                                • {{ item.product?.name }} (x{{ item.quantity }})
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ formatDate(sale.created_at) }}</p>
                </div>
                <div v-if="sales.length > 5" class="mt-4 text-center">
                    <router-link
                        to="/vente-client"
                        class="text-yellow-500 dark:text-yellow-400 hover:text-yellow-600 dark:hover:text-yellow-300 font-medium underline text-sm"
                    >
                        Voir toutes les ventes ({{ sales.length }})
                    </router-link>
                </div>
            </div>

            <!-- Vue desktop : tableau -->
            <div v-else-if="recentSales.length > 0" class="hidden md:block overflow-x-auto w-full">
                <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600 border-2 border-black dark:border-gray-600 w-full">
                    <thead class="bg-black dark:bg-gray-700">
                        <tr>
                            <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Référence
                            </th>
                            <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Client
                            </th>
                            <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Produits
                            </th>
                            <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Total
                            </th>
                            <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                Date
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                        <tr v-for="sale in recentSales" :key="sale.id" class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors">
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">
                                {{ sale.reference }}
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ sale.client ? sale.client.name : 'N/A' }}
                            </td>
                            <td class="px-4 lg:px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                <div class="max-w-xs">
                                    <div v-for="(item, index) in sale.items" :key="item.id" class="truncate">
                                        {{ item.product?.name }} (x{{ item.quantity }})
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm font-bold text-black dark:text-white">
                                {{ formatPrice(calculateSaleTotal(sale)) }} FCFA
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ formatDate(sale.created_at) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div v-if="sales.length > 5" class="mt-4 text-center">
                    <router-link
                        to="/vente-client"
                        class="text-yellow-500 dark:text-yellow-400 hover:text-yellow-600 dark:hover:text-yellow-300 font-medium underline"
                    >
                        Voir toutes les ventes ({{ sales.length }})
                    </router-link>
                </div>
            </div>

            <div v-else class="text-center py-6 sm:py-8 text-gray-700 dark:text-gray-300">
                <svg class="w-12 h-12 sm:w-16 sm:h-16 mx-auto text-gray-400 dark:text-gray-500 mb-3 sm:mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <p class="text-base sm:text-lg font-medium mb-2">Aucune vente</p>
                <p class="text-xs sm:text-sm mb-4">Commencez par effectuer votre première vente</p>
                <router-link
                    to="/vente-client"
                    class="inline-block bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 text-black font-medium py-2 px-3 sm:px-4 rounded-md transition-colors border-2 border-black dark:border-yellow-300 text-sm sm:text-base"
                >
                    Effectuer une vente
                </router-link>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { useAuth } from '../composables/useAuth';
import { useRole } from '../composables/useRole';
import { productService, saleService } from '../services/api';
import { TRIAL_DAYS } from '../config/trial';

const router = useRouter();
const { user, fetchUser } = useAuth();
const { canSeeStock } = useRole();
const loading = ref(false);
const loadingProducts = ref(false);
const loadingSales = ref(false);
const products = ref([]);
const sales = ref([]);
const currentDate = ref(new Date());
const signupFromPricing = ref(false);
const signupPlan = ref('');
let trialIntervalId = null;
let clockIntervalId = null;

const DAYS_FR = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
const MONTHS_FR = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

const clock = ref({
    day: '',
    hours: '00',
    minutes: '00',
    seconds: '00'
});

const updateClock = () => {
    const now = new Date();
    currentDate.value = now;
    const d = now.getDay();
    const date = now.getDate();
    const month = MONTHS_FR[now.getMonth()];
    const year = now.getFullYear();
    clock.value = {
        day: `${DAYS_FR[d]} ${date} ${month} ${year}`,
        hours: String(now.getHours()).padStart(2, '0'),
        minutes: String(now.getMinutes()).padStart(2, '0'),
        seconds: String(now.getSeconds()).padStart(2, '0')
    };
};

const signupPlanLabel = computed(() => {
    const labels = { beginner: 'Beginner', standard: 'Standard', premium: 'Premium' };
    return signupPlan.value ? (labels[signupPlan.value] || signupPlan.value) : '';
});

const dismissSignupFromPricing = () => {
    signupFromPricing.value = false;
    signupPlan.value = '';
    localStorage.removeItem('signup_from_pricing');
    localStorage.removeItem('signup_plan');
};

const totalProducts = computed(() => products.value.length);
const totalSales = computed(() => sales.value.length);
const totalRevenue = computed(() => {
    return sales.value.reduce((total, sale) => {
        return total + calculateSaleTotal(sale);
    }, 0);
});

const recentProducts = computed(() => {
    return products.value
        .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
        .slice(0, 5);
});

const recentSales = computed(() => {
    return sales.value
        .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
        .slice(0, 5);
});

const trialTimeRemaining = computed(() => {
    if (!user.value) {
        return { days: 0, hours: 0, minutes: 0, seconds: 0, total: 0 };
    }
    const now = currentDate.value;
    const endDate = user.value.trial_ends_at
        ? new Date(user.value.trial_ends_at)
        : (user.value.created_at
            ? (() => {
                const createdDate = new Date(user.value.created_at);
                const end = new Date(createdDate);
                end.setDate(createdDate.getDate() + TRIAL_DAYS);
                return end;
            })()
            : null);
    if (!endDate || isNaN(endDate.getTime())) {
        return { days: 0, hours: 0, minutes: 0, seconds: 0, total: 0 };
    }

    const diffTime = endDate.getTime() - now.getTime();

    if (diffTime <= 0) {
        return { days: 0, hours: 0, minutes: 0, seconds: 0, total: 0 };
    }

    const days = Math.floor(diffTime / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diffTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((diffTime % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((diffTime % (1000 * 60)) / 1000);

    return {
        days: Math.max(0, days),
        hours: Math.max(0, hours),
        minutes: Math.max(0, minutes),
        seconds: Math.max(0, seconds),
        total: diffTime
    };
});

const loadProducts = async () => {
    loadingProducts.value = true;
    try {
        const response = await productService.getAll();
        products.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des produits:', error);
    } finally {
        loadingProducts.value = false;
    }
};

const loadSales = async () => {
    loadingSales.value = true;
    try {
        const response = await saleService.getAll();
        sales.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des ventes:', error);
    } finally {
        loadingSales.value = false;
    }
};

const calculateSaleTotal = (sale) => {
    if (!sale.items || sale.items.length === 0) return 0;
    return sale.items.reduce((total, item) => {
        return total + (item.subtotal || (item.unit_price * item.quantity));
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
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const viewProduct = (productId) => {
    router.push(`/products/${productId}`);
};

const viewSale = (saleId) => {
    router.push(`/sales/${saleId}`);
};

const refreshData = async () => {
    loading.value = true;
    try {
        await fetchUser();
        await loadProducts();
        await loadSales();
    } catch (error) {
        console.error('Erreur lors de l\'actualisation:', error);
    } finally {
        loading.value = false;
    }
};

onMounted(async () => {
    // Vérifier si l'utilisateur vient de s'inscrire depuis la page Tarifs
    if (localStorage.getItem('signup_from_pricing')) {
        signupFromPricing.value = true;
        signupPlan.value = localStorage.getItem('signup_plan') || '';
    }

    loading.value = true;
    try {
        await fetchUser();
        await loadProducts();
        await loadSales();

        // Horloge : mise à jour chaque seconde
        updateClock();
        clockIntervalId = setInterval(updateClock, 1000);
        // Compte à rebours essai : mise à jour toutes les minutes
        trialIntervalId = setInterval(() => {
            currentDate.value = new Date();
        }, 60000);
    } catch (error) {
        console.error('Erreur lors du chargement des données:', error);
    } finally {
        loading.value = false;
    }
});

onUnmounted(() => {
    if (trialIntervalId) clearInterval(trialIntervalId);
    if (clockIntervalId) clearInterval(clockIntervalId);
});
</script>
