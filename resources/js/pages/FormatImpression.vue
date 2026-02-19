<template>
    <AppLayout>
        <nav class="mb-6">
            <router-link
                to="/parametres"
                class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-yellow-600 dark:hover:text-yellow-400 transition-colors group"
            >
                <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Retour aux paramètres
            </router-link>
        </nav>

        <div class="mb-8">
            <div class="flex items-start gap-4 mb-3">
                <div class="p-3 bg-yellow-100 dark:bg-yellow-900/30 rounded-xl">
                    <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold text-black dark:text-white mb-2">Format de facturation</h1>
                    <p class="text-gray-700 dark:text-gray-300">Personnalisez l'apparence des factures à l'impression. Les réglages sont enregistrés automatiquement.</p>
                </div>
            </div>
            
            <!-- Notification de sauvegarde -->
            <transition name="fade">
                <div v-if="showSavedNotification" class="mt-4 p-3 bg-green-100 dark:bg-green-900/30 border-2 border-green-500 dark:border-green-600 rounded-lg flex items-center gap-2 text-green-700 dark:text-green-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm font-medium">Modifications enregistrées</span>
                </div>
            </transition>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 sm:p-8 border-2 border-black dark:border-gray-600 transition-colors duration-200">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                <!-- Formulaire -->
                <div class="space-y-6">
                    <!-- Section Informations générales -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-gray-200 dark:border-gray-700">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h2 class="text-lg font-bold text-black dark:text-white">Informations générales</h2>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Nom ou titre (en-tête)
                            </label>
                            <input
                                v-model="printFormat.companyName"
                                type="text"
                                placeholder="Ex: Ma Boutique"
                                class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-500 bg-white dark:bg-gray-700 text-black dark:text-white transition-all"
                            />
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Titre du document
                            </label>
                            <input
                                v-model="printFormat.headerTitle"
                                type="text"
                                placeholder="FACTURE"
                                class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-500 bg-white dark:bg-gray-700 text-black dark:text-white transition-all"
                            />
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Texte du pied de page
                            </label>
                            <textarea
                                v-model="printFormat.footerText"
                                rows="3"
                                placeholder="Merci pour votre achat !"
                                class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-500 bg-white dark:bg-gray-700 text-black dark:text-white transition-all resize-none"
                            />
                        </div>
                        
                        <div class="flex items-start gap-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                            <input
                                v-model="printFormat.showGeneratedDate"
                                type="checkbox"
                                id="showGeneratedDate"
                                class="mt-1 rounded border-2 border-black dark:border-gray-500 text-yellow-500 focus:ring-yellow-400 w-5 h-5 cursor-pointer"
                            />
                            <label for="showGeneratedDate" class="text-sm font-medium text-black dark:text-white cursor-pointer flex-1">
                                Afficher la date de génération dans le pied de page
                                <span class="block text-xs text-gray-500 dark:text-gray-400 mt-1 font-normal">La date et l'heure de création du document seront affichées</span>
                            </label>
                        </div>
                    </div>

                    <!-- Section Couleurs -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-gray-200 dark:border-gray-700">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                            </svg>
                            <h2 class="text-lg font-bold text-black dark:text-white">Couleurs</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <label class="block text-sm font-bold text-black dark:text-white mb-3">Couleur du total</label>
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <input
                                            :value="'#' + normalizedAccentColor"
                                            type="color"
                                            class="h-12 w-16 rounded-lg border-2 border-black dark:border-gray-600 cursor-pointer bg-white shadow-sm hover:shadow-md transition-shadow"
                                            @input="updateAccentColor($event.target.value)"
                                        />
                                        <div 
                                            class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full border-2 border-white dark:border-gray-800 shadow-sm"
                                            :style="{ backgroundColor: '#' + normalizedAccentColor }"
                                        ></div>
                                    </div>
                                    <div class="flex-1">
                                        <input
                                            v-model="printFormat.accentColor"
                                            type="text"
                                            placeholder="10b981"
                                            pattern="[0-9a-fA-F]{6}"
                                            class="w-full px-3 py-2 border-2 border-black dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white font-mono text-sm focus:ring-2 focus:ring-yellow-400"
                                            @blur="validateColor('accentColor')"
                                        />
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Code hexadécimal</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <label class="block text-sm font-bold text-black dark:text-white mb-3">Couleur en-tête tableau</label>
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <input
                                            :value="'#' + normalizedAccentTextColor"
                                            type="color"
                                            class="h-12 w-16 rounded-lg border-2 border-black dark:border-gray-600 cursor-pointer bg-white shadow-sm hover:shadow-md transition-shadow"
                                            @input="updateAccentTextColor($event.target.value)"
                                        />
                                        <div 
                                            class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full border-2 border-white dark:border-gray-800 shadow-sm"
                                            :style="{ backgroundColor: '#' + normalizedAccentTextColor }"
                                        ></div>
                                    </div>
                                    <div class="flex-1">
                                        <input
                                            v-model="printFormat.accentTextColor"
                                            type="text"
                                            placeholder="fbbf24"
                                            pattern="[0-9a-fA-F]{6}"
                                            class="w-full px-3 py-2 border-2 border-black dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white font-mono text-sm focus:ring-2 focus:ring-yellow-400"
                                            @blur="validateColor('accentTextColor')"
                                        />
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Code hexadécimal</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section Affichage client -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-gray-200 dark:border-gray-700">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <h2 class="text-lg font-bold text-black dark:text-white">Informations client</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex items-start gap-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                <input
                                    v-model="printFormat.showClientPhone"
                                    type="checkbox"
                                    id="showClientPhone"
                                    class="mt-1 rounded border-2 border-black dark:border-gray-500 text-yellow-500 focus:ring-yellow-400 w-5 h-5 cursor-pointer"
                                />
                                <label for="showClientPhone" class="text-sm font-medium text-black dark:text-white cursor-pointer flex-1">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        Afficher téléphone client
                                    </span>
                                </label>
                            </div>
                            
                            <div class="flex items-start gap-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                <input
                                    v-model="printFormat.showClientNumber"
                                    type="checkbox"
                                    id="showClientNumber"
                                    class="mt-1 rounded border-2 border-black dark:border-gray-500 text-yellow-500 focus:ring-yellow-400 w-5 h-5 cursor-pointer"
                                />
                                <label for="showClientNumber" class="text-sm font-medium text-black dark:text-white cursor-pointer flex-1">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                                        </svg>
                                        Afficher N° client
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Section Ordre des colonnes du tableau -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-gray-200 dark:border-gray-700">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                            <h2 class="text-lg font-bold text-black dark:text-white">Ordre des colonnes du tableau</h2>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Déplacez les colonnes pour changer leur ordre sur la facture.</p>
                        <ul class="space-y-2">
                            <li
                                v-for="(colKey, index) in columnOrderList"
                                :key="colKey"
                                class="flex items-center justify-between gap-2 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600"
                            >
                                <span class="font-medium text-black dark:text-white">{{ columnLabel(colKey) }}</span>
                                <div class="flex items-center gap-1 shrink-0">
                                    <button
                                        type="button"
                                        :disabled="index === 0"
                                        :class="index === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-yellow-100 dark:hover:bg-yellow-900/40'"
                                        class="p-2 rounded-lg border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-white transition-colors"
                                        title="Déplacer avant"
                                        @click="moveColumn(colKey, -1)"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                        </svg>
                                    </button>
                                    <button
                                        type="button"
                                        :disabled="index === columnOrderList.length - 1"
                                        :class="index === columnOrderList.length - 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-yellow-100 dark:hover:bg-yellow-900/40'"
                                        class="p-2 rounded-lg border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-white transition-colors"
                                        title="Déplacer après"
                                        @click="moveColumn(colKey, 1)"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Section Ordre des blocs sur la facture -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-gray-200 dark:border-gray-700">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            <h2 class="text-lg font-bold text-black dark:text-white">Ordre des blocs sur la facture</h2>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Choisissez où placer chaque bloc (en-tête, client, tableau, total, pied de page).</p>
                        <ul class="space-y-2">
                            <li
                                v-for="(sectionKey, index) in sectionOrderList"
                                :key="sectionKey"
                                class="flex items-center justify-between gap-2 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600"
                            >
                                <span class="font-medium text-black dark:text-white">{{ sectionLabel(sectionKey) }}</span>
                                <div class="flex items-center gap-1 shrink-0">
                                    <button
                                        type="button"
                                        :disabled="index === 0"
                                        :class="index === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-yellow-100 dark:hover:bg-yellow-900/40'"
                                        class="p-2 rounded-lg border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-white transition-colors"
                                        title="Déplacer avant"
                                        @click="moveSection(sectionKey, -1)"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                        </svg>
                                    </button>
                                    <button
                                        type="button"
                                        :disabled="index === sectionOrderList.length - 1"
                                        :class="index === sectionOrderList.length - 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-yellow-100 dark:hover:bg-yellow-900/40'"
                                        class="p-2 rounded-lg border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-white transition-colors"
                                        title="Déplacer après"
                                        @click="moveSection(sectionKey, 1)"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Section Format -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-gray-200 dark:border-gray-700">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                            <h2 class="text-lg font-bold text-black dark:text-white">Format d'impression</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-black dark:text-white mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                    Taille du texte
                                </label>
                                <select
                                    v-model="printFormat.fontSize"
                                    class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-500 bg-white dark:bg-gray-700 text-black dark:text-white transition-all cursor-pointer"
                                >
                                    <option value="small">Petite (13px)</option>
                                    <option value="normal">Normale (14px)</option>
                                    <option value="large">Grande (16px)</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-black dark:text-white mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Marges à l'impression
                                </label>
                                <select
                                    v-model="printFormat.marginSize"
                                    class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-500 bg-white dark:bg-gray-700 text-black dark:text-white transition-all cursor-pointer"
                                >
                                    <option value="narrow">Étroites (12mm)</option>
                                    <option value="normal">Normales (20mm)</option>
                                    <option value="wide">Larges (28mm)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton réinitialiser -->
                    <div class="pt-4 border-t-2 border-gray-200 dark:border-gray-700">
                        <button
                            type="button"
                            @click="handleReset"
                            class="w-full sm:w-auto px-6 py-3 bg-gray-200 dark:bg-gray-600 text-black dark:text-white font-bold rounded-lg border-2 border-gray-400 dark:border-gray-500 hover:bg-gray-300 dark:hover:bg-gray-500 transition-all flex items-center justify-center gap-2 shadow-sm hover:shadow-md"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Réinitialiser le format par défaut
                        </button>
                    </div>
                </div>

                <!-- Aperçu facture -->
                <div class="lg:sticky lg:top-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-black dark:text-white flex items-center gap-2">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Aperçu de la facture
                        </h2>
                        <button
                            @click="printPreview"
                            class="px-4 py-2 bg-yellow-400 dark:bg-yellow-500 text-black dark:text-gray-900 font-bold rounded-lg border-2 border-black dark:border-gray-600 hover:bg-yellow-500 dark:hover:bg-yellow-400 transition-all flex items-center gap-2 shadow-sm hover:shadow-md text-sm"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Tester l'impression
                        </button>
                    </div>
                    
                    <div
                        class="bg-white border-2 border-gray-300 dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-inner overflow-auto max-h-[600px] print-preview"
                        :style="{ 
                            fontFamily: 'Arial, sans-serif', 
                            fontSize: fontSizes[printFormat.fontSize] || fontSizes.normal 
                        }"
                    >
                        <template v-for="sectionKey in sectionOrderList" :key="sectionKey">
                            <!-- En-tête -->
                            <div v-if="sectionKey === 'header'" class="text-center border-b-2 border-black pb-3 mb-4">
                                <p v-if="printFormat.companyName" class="text-base font-semibold text-gray-800 mb-2">{{ printFormat.companyName }}</p>
                                <p class="text-2xl font-bold m-0 text-black">{{ printFormat.headerTitle || 'FACTURE' }}</p>
                                <p class="text-xs text-gray-600 mt-2">Référence: VTE-2024-001</p>
                            </div>
                            <!-- Bloc Client & Vente -->
                            <div v-else-if="sectionKey === 'client_sale_info'" class="flex flex-col sm:flex-row justify-between text-xs mb-4 gap-4">
                                <div class="flex-1">
                                    <p class="font-bold text-gray-700 uppercase mb-2 text-xs">Client</p>
                                    <div class="space-y-1">
                                        <p class="m-0 text-gray-800"><strong>Nom:</strong> Jean Dupont</p>
                                        <p v-if="printFormat.showClientPhone" class="m-0 text-gray-700">Téléphone: +228 90 12 34 56</p>
                                        <p v-if="printFormat.showClientNumber" class="m-0 text-gray-700">N° Client: CL-042</p>
                                    </div>
                                </div>
                                <div class="text-right flex-1">
                                    <p class="font-bold text-gray-700 uppercase mb-2 text-xs">Vente</p>
                                    <div class="space-y-1">
                                        <p class="m-0 text-gray-800"><strong>Date:</strong> 19 févr. 2025</p>
                                        <p class="m-0 text-gray-800"><strong>Référence:</strong> VTE-2024-001</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Tableau -->
                            <table v-else-if="sectionKey === 'table'" class="w-full border-collapse text-xs mb-4">
                                <thead>
                                    <tr>
                                        <th
                                            v-for="colKey in columnOrderList"
                                            :key="colKey"
                                            class="p-3 border-2 border-black font-bold uppercase"
                                            :class="colKey === 'product' ? 'text-left' : colKey === 'quantity' ? 'text-center' : 'text-right'"
                                            :style="{ backgroundColor: '#000', color: '#' + normalizedAccentTextColor }"
                                        >
                                            {{ columnLabel(colKey) }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(row, rowIndex) in previewRows"
                                        :key="rowIndex"
                                        :class="rowIndex % 2 === 0 ? 'bg-gray-50 dark:bg-gray-100' : ''"
                                    >
                                        <td
                                            v-for="colKey in columnOrderList"
                                            :key="colKey"
                                            class="p-3 border border-gray-300 text-gray-800"
                                            :class="colKey === 'product' ? 'text-left' : colKey === 'quantity' ? 'text-center' : 'text-right'"
                                        >
                                            {{ row[colKey] }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <!-- Total -->
                            <div v-else-if="sectionKey === 'total'" class="text-right mt-4 mb-4 pb-4 border-b-2 border-gray-200">
                                <span class="font-bold text-base mr-3 text-gray-800">TOTAL:</span>
                                <span class="font-bold text-xl" :style="{ color: '#' + normalizedAccentColor }">8 000 F CFA</span>
                            </div>
                            <!-- Pied de page -->
                            <div v-else-if="sectionKey === 'footer'" class="text-center text-gray-600 text-xs pt-4 mt-4 border-t-2 border-gray-200">
                                <p class="m-0 mb-2">{{ printFormat.footerText || 'Merci pour votre achat !' }}</p>
                                <p v-if="printFormat.showGeneratedDate" class="m-0 text-gray-500 italic">Document généré le 19 février 2025, 14:30</p>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { usePrintFormat } from '../composables/usePrintFormat';
import { fontSizes, TABLE_COLUMN_LABELS, SECTION_LABELS } from '../config/printFormat';

const { config: printFormat, resetToDefault: resetPrintFormat } = usePrintFormat();
const showSavedNotification = ref(false);
let saveTimeout = null;

const columnOrderList = computed(() => printFormat.value.columnOrder || []);
const sectionOrderList = computed(() => printFormat.value.sectionOrder || []);

const columnLabel = (key) => TABLE_COLUMN_LABELS[key] || key;
const sectionLabel = (key) => SECTION_LABELS[key] || key;

function moveColumn(colKey, delta) {
    const order = [...(printFormat.value.columnOrder || [])];
    const i = order.indexOf(colKey);
    if (i === -1) return;
    const j = i + delta;
    if (j < 0 || j >= order.length) return;
    [order[i], order[j]] = [order[j], order[i]];
    printFormat.value.columnOrder = order;
    showSaveNotification();
}

function moveSection(sectionKey, delta) {
    const order = [...(printFormat.value.sectionOrder || [])];
    const i = order.indexOf(sectionKey);
    if (i === -1) return;
    const j = i + delta;
    if (j < 0 || j >= order.length) return;
    [order[i], order[j]] = [order[j], order[i]];
    printFormat.value.sectionOrder = order;
    showSaveNotification();
}

const previewRows = [
    { product: 'Article A', quantity: 2, unit_price: '1 500 F', subtotal: '3 000 F' },
    { product: 'Article B', quantity: 1, unit_price: '5 000 F', subtotal: '5 000 F' },
];

// Normaliser les couleurs (s'assurer qu'elles sont en format hex sans #)
const normalizedAccentColor = computed(() => {
    const color = (printFormat.value.accentColor || '10b981').replace(/^#/, '');
    return color.length === 6 ? color : '10b981';
});

const normalizedAccentTextColor = computed(() => {
    const color = (printFormat.value.accentTextColor || 'fbbf24').replace(/^#/, '');
    return color.length === 6 ? color : 'fbbf24';
});

// Mettre à jour les couleurs depuis le sélecteur de couleur
const updateAccentColor = (value) => {
    printFormat.value.accentColor = value.replace(/^#/, '');
    showSaveNotification();
};

const updateAccentTextColor = (value) => {
    printFormat.value.accentTextColor = value.replace(/^#/, '');
    showSaveNotification();
};

// Valider le format de couleur hexadécimal
const validateColor = (field) => {
    const value = printFormat.value[field];
    if (value && !/^[0-9a-fA-F]{6}$/.test(value.replace(/^#/, ''))) {
        // Réinitialiser à la valeur par défaut si invalide
        if (field === 'accentColor') {
            printFormat.value.accentColor = '10b981';
        } else if (field === 'accentTextColor') {
            printFormat.value.accentTextColor = 'fbbf24';
        }
    } else {
        printFormat.value[field] = value.replace(/^#/, '');
    }
    showSaveNotification();
};

// Afficher la notification de sauvegarde
const showSaveNotification = () => {
    if (saveTimeout) clearTimeout(saveTimeout);
    showSavedNotification.value = true;
    saveTimeout = setTimeout(() => {
        showSavedNotification.value = false;
    }, 2000);
};

// Réinitialiser avec confirmation visuelle
const handleReset = () => {
    resetPrintFormat();
    showSaveNotification();
};

// Tester l'impression
const printPreview = () => {
    const previewWindow = window.open('', '_blank');
    const previewContent = document.querySelector('.print-preview').innerHTML;
    previewWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Aperçu impression</title>
            <style>
                @media print {
                    @page {
                        margin: ${printFormat.value.marginSize === 'narrow' ? '12mm' : printFormat.value.marginSize === 'wide' ? '28mm' : '20mm'};
                    }
                }
                body {
                    font-family: Arial, sans-serif;
                    font-size: ${fontSizes[printFormat.value.fontSize] || fontSizes.normal};
                    padding: 20px;
                }
            </style>
        </head>
        <body>
            ${previewContent}
        </body>
        </html>
    `);
    previewWindow.document.close();
    setTimeout(() => {
        previewWindow.print();
    }, 250);
};

// Surveiller les changements pour afficher la notification
watch(() => printFormat.value, () => {
    showSaveNotification();
}, { deep: true });
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

@media print {
    .print-preview {
        max-height: none !important;
        overflow: visible !important;
    }
}
</style>