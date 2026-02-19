<template>
    <AppLayout>
                <!-- Lien retour -->
                <nav class="mb-4">
                    <router-link
                        to="/products"
                        class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-yellow-600 dark:hover:text-yellow-400 transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Retour aux produits
                    </router-link>
                </nav>

                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Créer un produit</h1>
                    <p class="text-gray-700 dark:text-gray-300">Ajoutez un nouveau produit à votre inventaire</p>
                </div>

                <!-- État succès : message + actions -->
                <div v-if="createSuccess" class="bg-green-100 dark:bg-green-900/30 border-2 border-green-500 dark:border-green-600 rounded-2xl p-8 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 bg-green-500 dark:bg-green-600 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-black dark:text-white mb-2">Produit créé avec succès</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-6">Souhaitez-vous créer un autre produit ?</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <button
                            type="button"
                            @click="$router.push('/products')"
                            class="px-6 py-3 bg-white dark:bg-gray-800 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                        >
                            Voir mes produits
                        </button>
                        <button
                            type="button"
                            @click="resetFormAndCreateAnother"
                            class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                        >
                            Créer un autre produit
                        </button>
                    </div>
                </div>

                <div v-else-if="loading" class="flex flex-col justify-center items-center py-12 gap-4">
                    <svg class="animate-spin h-10 w-10 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                    </svg>
                    <span class="text-gray-700 dark:text-gray-300 font-medium">Enregistrement...</span>
                </div>

                <form v-else @submit.prevent="handleSubmit" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                    <div class="space-y-6">
                        <!-- Nom du produit -->
                        <div>
                            <label for="name" class="block text-sm font-bold text-black dark:text-white mb-2">
                                Nom du produit <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="name"
                                v-model="form.name"
                                type="text"
                                required
                                :class="[
                                    'w-full px-4 py-3 text-lg border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                    errors.name ? 'border-red-500' : 'border-black dark:border-gray-600'
                                ]"
                                placeholder="Ex: T-shirt coton"
                                @input="errors.name = ''; generateSKU();"
                            />
                            <p v-if="errors.name" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                                {{ errors.name }}
                            </p>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-bold text-black dark:text-white mb-2">
                                Description
                            </label>
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="4"
                                :class="[
                                    'w-full px-4 py-3 text-lg border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all resize-none bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                    errors.description ? 'border-red-500' : 'border-black dark:border-gray-600'
                                ]"
                                placeholder="Décrivez votre produit..."
                                @input="errors.description = ''"
                            ></textarea>
                            <p v-if="errors.description" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                                {{ errors.description }}
                            </p>
                        </div>

                        <!-- Image du produit (optionnelle) - zone drag & drop -->
                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2">
                                Image du produit (optionnelle)
                            </label>
                            <div class="flex items-start gap-4 flex-wrap">
                                <div
                                    class="flex-1 min-w-[200px] border-2 border-dashed rounded-xl p-6 transition-colors cursor-pointer"
                                    :class="[
                                        errors.image ? 'border-red-500 bg-red-50 dark:bg-red-900/10' : 'border-black dark:border-gray-600 hover:border-yellow-400 dark:hover:border-yellow-500 hover:bg-yellow-50/50 dark:hover:bg-gray-700',
                                        isDragging ? 'border-yellow-400 dark:border-yellow-500 bg-yellow-50 dark:bg-yellow-900/20' : ''
                                    ]"
                                    @click="fileInput?.click()"
                                    @dragover.prevent="isDragging = true"
                                    @dragleave.prevent="isDragging = false"
                                    @drop.prevent="handleImageDrop"
                                >
                                    <input
                                        ref="fileInput"
                                        id="image"
                                        type="file"
                                        accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                        class="sr-only"
                                        @change="handleImageChange"
                                    />
                                    <div class="text-center pointer-events-none">
                                        <svg class="w-10 h-10 mx-auto text-gray-400 dark:text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                            Glissez une image ici ou <span class="text-yellow-600 dark:text-yellow-400 underline">cliquez pour parcourir</span>
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">
                                            JPEG, PNG, GIF, WebP (max 2 Mo)
                                        </p>
                                    </div>
                                </div>
                                <!-- Prévisualisation de l'image -->
                                <div v-if="imagePreview" class="relative w-24 h-24 flex-shrink-0">
                                    <img
                                        :src="imagePreview"
                                        alt="Aperçu"
                                        class="w-full h-full object-cover rounded-xl border-2 border-black dark:border-gray-600"
                                    />
                                    <button
                                        type="button"
                                        @click="removeImage"
                                        class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full border-2 border-black dark:border-gray-600 hover:bg-red-600 transition-colors flex items-center justify-center"
                                        title="Supprimer l'image"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <p v-if="errors.image" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                                {{ errors.image }}
                            </p>
                        </div>

                        <!-- Bloc Produit périssable -->
                        <div
                            class="rounded-xl border-2 transition-all duration-200"
                            :class="form.is_perishable
                                ? 'border-amber-400 dark:border-amber-500 bg-amber-50/80 dark:bg-amber-900/20 p-5'
                                : 'border-gray-200 dark:border-gray-600 bg-gray-50/50 dark:bg-gray-800/50 p-5'"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-3 min-w-0">
                                    <div
                                        class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-colors"
                                        :class="form.is_perishable
                                            ? 'bg-amber-400 dark:bg-amber-500 text-black'
                                            : 'bg-gray-200 dark:bg-gray-600 text-gray-500 dark:text-gray-400'"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-black dark:text-white">
                                            Produit périssable
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                            Ce produit a une date de péremption
                                        </p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    role="switch"
                                    :aria-checked="form.is_perishable"
                                    @click="form.is_perishable = !form.is_perishable"
                                    class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 transition-colors focus:outline-none focus:ring-2 focus:ring-amber-400 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                                    :class="form.is_perishable
                                        ? 'border-amber-500 bg-amber-400 dark:border-amber-400 dark:bg-amber-500'
                                        : 'border-gray-300 dark:border-gray-600 bg-gray-200 dark:bg-gray-600'"
                                >
                                    <span
                                        class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200"
                                        :class="form.is_perishable ? 'translate-x-5' : 'translate-x-0.5'"
                                    />
                                </button>
                            </div>

                            <!-- Date de péremption (affichée si périssable) -->
                            <Transition
                                enter-active-class="transition ease-out duration-200"
                                enter-from-class="opacity-0 -translate-y-2"
                                enter-to-class="opacity-100 translate-y-0"
                                leave-active-class="transition ease-in duration-150"
                                leave-from-class="opacity-100 translate-y-0"
                                leave-to-class="opacity-0 -translate-y-2"
                            >
                                <div v-if="form.is_perishable" class="mt-4 pt-4 border-t border-amber-200 dark:border-amber-800">
                                    <label for="expiry_date" class="block text-xs font-semibold text-amber-800 dark:text-amber-300 uppercase tracking-wide mb-2">
                                        Date de péremption <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="expiry_date"
                                        v-model="form.expiry_date"
                                        type="date"
                                        :min="getTodayDate()"
                                        :class="[
                                            'w-full px-4 py-2.5 text-base rounded-lg border-2 focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition-all bg-white dark:bg-gray-700 text-black dark:text-white',
                                            errors.expiry_date ? 'border-red-500' : 'border-amber-300 dark:border-amber-700'
                                        ]"
                                        placeholder="JJ/MM/AAAA"
                                        @input="errors.expiry_date = ''"
                                    />
                                    <p v-if="errors.expiry_date" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                                        {{ errors.expiry_date }}
                                    </p>
                                </div>
                            </Transition>
                        </div>

                        <!-- Stock (visible uniquement par le propriétaire de la boutique) -->
                        <div v-if="canSeeStock">
                            <label for="stock" class="block text-sm font-bold text-black dark:text-white mb-2">
                                Stock disponible <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="stock"
                                v-model.number="form.stock"
                                type="number"
                                min="0"
                                required
                                :class="[
                                    'w-full px-4 py-3 text-lg border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                    errors.stock ? 'border-red-500' : 'border-black dark:border-gray-600'
                                ]"
                                placeholder="0"
                                @input="errors.stock = ''"
                            />
                            <p v-if="errors.stock" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                                {{ errors.stock }}
                            </p>
                        </div>

                        <!-- Prix min et Prix max -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Prix min -->
                            <div>
                                <label for="price_min" class="block text-sm font-bold text-black dark:text-white mb-2">
                                    Prix minimum (FCFA)
                                </label>
                                <input
                                    id="price_min"
                                    v-model.number="form.price_min"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    :class="[
                                        'w-full px-4 py-3 text-lg border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                        errors.price_min ? 'border-red-500' : 'border-black dark:border-gray-600'
                                    ]"
                                    placeholder="0.00"
                                    @input="errors.price_min = ''"
                                />
                                <p v-if="errors.price_min" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                                    {{ errors.price_min }}
                                </p>
                            </div>

                            <!-- Prix max -->
                            <div>
                                <label for="price_max" class="block text-sm font-bold text-black dark:text-white mb-2">
                                    Prix maximum (FCFA)
                                </label>
                                <input
                                    id="price_max"
                                    v-model.number="form.price_max"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    :class="[
                                        'w-full px-4 py-3 text-lg border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                        errors.price_max ? 'border-red-500' : 'border-black dark:border-gray-600'
                                    ]"
                                    placeholder="0.00"
                                    @input="errors.price_max = ''"
                                />
                                <p v-if="errors.price_max" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                                    {{ errors.price_max }}
                                </p>
                            </div>
                        </div>

                        <!-- Catégorie et SKU -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Catégorie -->
                            <div>
                                <label for="category_search" class="block text-sm font-bold text-black dark:text-white mb-2">
                                    Catégorie
                                </label>
                                <div class="flex gap-2">
                                    <div class="relative flex-1">
                                        <input
                                            id="category_search"
                                            v-model="categorySearchQuery"
                                            type="text"
                                            :class="[
                                                'w-full px-4 py-3 text-lg font-medium border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all bg-white dark:bg-gray-700',
                                                errors.category_id ? 'border-red-500' : 'border-black dark:border-gray-600',
                                                form.category_id ? 'text-black dark:text-white' : 'text-gray-500 dark:text-gray-400'
                                            ]"
                                            placeholder="Rechercher une catégorie..."
                                            autocomplete="off"
                                            @input="handleCategorySearch"
                                            @focus="showCategoryResults = true"
                                            @blur="handleCategoryBlur"
                                            @keydown.enter.prevent="selectFirstCategory"
                                            @keydown.escape="showCategoryResults = false"
                                        />
                                        <!-- Icône de recherche -->
                                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none z-10">
                                            <svg
                                                class="w-5 h-5 text-black dark:text-gray-400 transition-all duration-200"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                                stroke-width="2"
                                            >
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>

                                        <!-- Liste déroulante des résultats -->
                                        <div
                                            v-if="showCategoryResults && filteredCategories.length > 0"
                                            class="absolute z-50 w-full mt-2 bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl shadow-lg max-h-60 overflow-y-auto"
                                        >
                                            <div
                                                v-for="category in filteredCategories"
                                                :key="category.id"
                                                @mousedown.prevent="selectCategory(category)"
                                                class="px-4 py-3 cursor-pointer hover:bg-yellow-400 dark:hover:bg-yellow-600/30 transition-colors border-b-2 border-black dark:border-gray-600 last:border-b-0"
                                                :class="{ 'bg-yellow-400 dark:bg-yellow-600/40': form.category_id === category.id }"
                                            >
                                                <div class="font-bold text-black dark:text-white">{{ category.name }}</div>
                                                <div v-if="category.description" class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                    {{ category.description }}
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Message si aucun résultat -->
                                        <div
                                            v-if="showCategoryResults && categorySearchQuery && filteredCategories.length === 0"
                                            class="absolute z-50 w-full mt-2 bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl shadow-lg p-4"
                                        >
                                            <p class="text-gray-600 dark:text-gray-400 text-center">Aucune catégorie trouvée</p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        @click="showCategoryModal = true"
                                        class="px-4 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 whitespace-nowrap"
                                        title="Créer une nouvelle catégorie"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                                <p v-if="errors.category_id" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                                    {{ errors.category_id }}
                                </p>
                            </div>

                            <!-- SKU -->
                            <div>
                                <label for="sku" class="block text-sm font-bold text-black dark:text-white mb-2">
                                    Référence (SKU)
                                </label>
                                <input
                                    id="sku"
                                    v-model="form.sku"
                                    type="text"
                                    :class="[
                                        'w-full px-4 py-3 text-lg border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                        errors.sku ? 'border-red-500' : 'border-black dark:border-gray-600',
                                        skuAutoGenerated ? 'bg-yellow-50 dark:bg-yellow-900/20' : ''
                                    ]"
                                    placeholder="Généré automatiquement"
                                    @input="errors.sku = ''; skuAutoGenerated = false;"
                                />
                                <p v-if="skuAutoGenerated" class="mt-1 text-xs text-gray-500 dark:text-gray-400 italic">
                                    SKU généré automatiquement
                                </p>
                                <p v-if="errors.sku" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                                    {{ errors.sku }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex gap-4 mt-8 pt-6 border-t-2 border-black dark:border-gray-600">
                        <button
                            type="button"
                            @click="$router.push('/products')"
                            class="flex-1 px-6 py-4 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                        >
                            Annuler
                        </button>
                        <button
                            type="submit"
                            :disabled="loading"
                            class="flex-1 px-6 py-4 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ loading ? 'Enregistrement...' : 'Créer le produit' }}
                        </button>
                    </div>
                </form>

        <!-- Modal de création de catégorie -->
        <transition name="modal">
            <div
                v-if="showCategoryModal"
                class="fixed inset-0 bg-black/40 dark:bg-black/60 backdrop-blur-md flex items-center justify-center z-50 p-4"
                @click.self="showCategoryModal = false"
            >
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 border-2 border-black dark:border-gray-600 max-w-md w-full relative z-10">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-black dark:text-white">Créer une catégorie</h2>
                    <button
                        @click="showCategoryModal = false"
                        class="text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="handleCreateCategory" class="space-y-4">
                    <div>
                        <label for="category_name" class="block text-sm font-bold text-black dark:text-white mb-2">
                            Nom de la catégorie <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="category_name"
                            v-model="categoryForm.name"
                            type="text"
                            required
                            :class="[
                                'w-full px-4 py-3 text-lg border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                categoryErrors.name ? 'border-red-500' : 'border-black dark:border-gray-600'
                            ]"
                            placeholder="Ex: Vêtements"
                            @input="categoryErrors.name = ''"
                        />
                        <p v-if="categoryErrors.name" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                            {{ categoryErrors.name }}
                        </p>
                    </div>

                    <div>
                        <label for="category_description" class="block text-sm font-bold text-black dark:text-white mb-2">
                            Description
                        </label>
                        <textarea
                            id="category_description"
                            v-model="categoryForm.description"
                            rows="3"
                            :class="[
                                'w-full px-4 py-3 text-lg border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all resize-none bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                categoryErrors.description ? 'border-red-500' : 'border-black dark:border-gray-600'
                            ]"
                            placeholder="Description de la catégorie..."
                            @input="categoryErrors.description = ''"
                        ></textarea>
                        <p v-if="categoryErrors.description" class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium">
                            {{ categoryErrors.description }}
                        </p>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button
                            type="button"
                            @click="showCategoryModal = false"
                            class="flex-1 px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                        >
                            Annuler
                        </button>
                        <button
                            type="submit"
                            :disabled="loadingCategory"
                            class="flex-1 px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ loadingCategory ? 'Création...' : 'Créer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
        </transition>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { useRole } from '../composables/useRole';
import { categoryService, productService } from '../services/api';

const router = useRouter();
const { user } = useAuth();
const { canSeeStock } = useRole();
const loading = ref(false);
const loadingCategory = ref(false);
const loadingProducts = ref(false);
const showCategoryModal = ref(false);
const categories = ref([]);
const categorySearchQuery = ref('');
const showCategoryResults = ref(false);
const products = ref([]);
const skuAutoGenerated = ref(false);
const imagePreview = ref(null);
const createSuccess = ref(false);
const isDragging = ref(false);
const fileInput = ref(null);

const form = reactive({
    name: '',
    description: '',
    image: null,
    price_min: null,
    price_max: null,
    stock: 0,
    category_id: '',
    sku: '',
    is_perishable: false,
    expiry_date: null,
});

const errors = reactive({
    name: '',
    description: '',
    image: '',
    price_min: '',
    price_max: '',
    stock: '',
    category_id: '',
    sku: '',
    expiry_date: '',
});

const categoryForm = reactive({
    name: '',
    description: '',
});

const categoryErrors = reactive({
    name: '',
    description: '',
});

// Filtrer les catégories en fonction de la recherche
const filteredCategories = computed(() => {
    if (!categorySearchQuery.value.trim()) {
        return categories.value;
    }
    const query = categorySearchQuery.value.toLowerCase().trim();
    return categories.value.filter(category =>
        category.name.toLowerCase().includes(query) ||
        (category.description && category.description.toLowerCase().includes(query))
    );
});

// Générer un SKU automatiquement à partir du nom et de la catégorie
const generateSKU = async () => {
    // Si le nom ou la catégorie est vide, réinitialiser le SKU s'il était auto-généré
    if (!form.name || !form.category_id) {
        if (skuAutoGenerated.value) {
            form.sku = '';
            skuAutoGenerated.value = false;
        }
        return;
    }

    // Obtenir la catégorie sélectionnée
    const category = categories.value.find(cat => cat.id === form.category_id);
    if (!category) {
        return;
    }

    // Nettoyer et extraire les premières lettres du nom du produit
    const productName = form.name
        .toUpperCase()
        .replace(/[^A-Z0-9\s]/g, '') // Supprimer les caractères spéciaux
        .trim()
        .split(/\s+/)
        .map(word => word.substring(0, 3))
        .join('')
        .substring(0, 4)
        .padEnd(4, 'X'); // Compléter à 4 caractères si nécessaire

    // Nettoyer et extraire les premières lettres de la catégorie
    const categoryName = category.name
        .toUpperCase()
        .replace(/[^A-Z0-9\s]/g, '') // Supprimer les caractères spéciaux
        .trim()
        .split(/\s+/)
        .map(word => word.substring(0, 2))
        .join('')
        .substring(0, 3)
        .padEnd(3, 'X'); // Compléter à 3 caractères si nécessaire

    // Générer un numéro unique basé sur le timestamp (garantit l'unicité absolue)
    const now = new Date();
    const timestamp = now.getTime(); // Timestamp en millisecondes (unique à chaque milliseconde)
    const datePart = now.toISOString().slice(0, 10).replace(/-/g, ''); // YYYYMMDD
    const timePart = now.toTimeString().slice(0, 8).replace(/:/g, ''); // HHMMSS
    const milliseconds = now.getMilliseconds().toString().padStart(3, '0'); // Millisecondes pour garantir l'unicité

    // Créer un numéro unique combinant date, heure et millisecondes
    // Format : YYYYMMDDHHMMSSMMM (date + heure + millisecondes)
    const uniqueNumber = `${datePart}${timePart}${milliseconds}`;

    // Format final : CAT-PROD-YYYYMMDDHHMMSSMMM
    // Exemple : VET-TSHI-20260120143045123
    let sku = `${categoryName}-${productName}-${uniqueNumber}`;

    // Vérifier l'unicité absolue (double vérification pour sécurité maximale)
    let counter = 1;
    let attempts = 0;
    while (products.value.some(p => p.sku && p.sku.toUpperCase() === sku.toUpperCase())) {
        // Si par hasard le SKU existe déjà (très improbable), ajouter un suffixe
        const suffix = counter.toString().padStart(3, '0');
        sku = `${categoryName}-${productName}-${uniqueNumber}-${suffix}`;
        counter++;
        attempts++;

        // Sécurité : éviter une boucle infinie
        if (attempts > 100) {
            // En dernier recours, utiliser un timestamp complet avec millisecondes + random
            const random = Math.floor(Math.random() * 10000).toString().padStart(4, '0');
            sku = `${categoryName}-${productName}-${timestamp}${random}`;
            break;
        }
    }

    form.sku = sku;
    skuAutoGenerated.value = true;
};

const loadCategories = async () => {
    try {
        const response = await categoryService.getAll();
        categories.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des catégories:', error);
    }
};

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

const handleCreateCategory = async () => {
    // Réinitialiser les erreurs
    categoryErrors.name = '';
    categoryErrors.description = '';

    loadingCategory.value = true;

    try {
        const response = await categoryService.create(categoryForm);

        // Recharger toutes les catégories pour s'assurer de la cohérence
        await loadCategories();

        // Sélectionner automatiquement la nouvelle catégorie
        form.category_id = response.category.id;
        categorySearchQuery.value = response.category.name;
        showCategoryModal.value = false;
        showCategoryResults.value = false;

        // Générer le SKU automatiquement
        await generateSKU();

        // Réinitialiser le formulaire
        categoryForm.name = '';
        categoryForm.description = '';
    } catch (error) {
        if (error.response?.status === 422 && error.response?.data?.errors) {
            const validationErrors = error.response.data.errors;
            if (validationErrors.name) {
                categoryErrors.name = validationErrors.name[0];
            }
            if (validationErrors.description) {
                categoryErrors.description = validationErrors.description[0];
            }
        } else {
            console.error('Erreur lors de la création de la catégorie:', error);
            alert(error.response?.data?.message || 'Erreur lors de la création de la catégorie');
        }
    } finally {
        loadingCategory.value = false;
    }
};

// Validation côté client avant envoi
const validateForm = () => {
    if (form.is_perishable && !form.expiry_date) {
        errors.expiry_date = 'La date de péremption est requise pour un produit périssable.';
        return false;
    }
    const priceMin = form.price_min != null && form.price_min !== '' ? Number(form.price_min) : null;
    const priceMax = form.price_max != null && form.price_max !== '' ? Number(form.price_max) : null;
    if (priceMin != null && priceMax != null && priceMax < priceMin) {
        errors.price_max = 'Le prix maximum doit être supérieur ou égal au prix minimum.';
        return false;
    }
    return true;
};

const resetFormAndCreateAnother = () => {
    createSuccess.value = false;
    form.name = '';
    form.description = '';
    form.image = null;
    form.price_min = null;
    form.price_max = null;
    form.stock = 0;
    form.category_id = '';
    form.sku = '';
    form.is_perishable = false;
    form.expiry_date = null;
    imagePreview.value = null;
    categorySearchQuery.value = '';
    skuAutoGenerated.value = false;
    Object.keys(errors).forEach(key => { errors[key] = ''; });
    const fileInput = document.getElementById('image');
    if (fileInput) fileInput.value = '';
};

const handleSubmit = async () => {
    // Réinitialiser les erreurs
    Object.keys(errors).forEach(key => {
        errors[key] = '';
    });

    if (!validateForm()) return;

    loading.value = true;

    try {
        // Créer un FormData pour envoyer les données avec l'image
        const formData = new FormData();
        formData.append('name', form.name);
        if (form.description) formData.append('description', form.description);
        if (form.image) formData.append('image', form.image);
        if (form.price_min != null && form.price_min !== '') formData.append('price_min', form.price_min);
        if (form.price_max != null && form.price_max !== '') formData.append('price_max', form.price_max);
        formData.append('stock', form.stock ?? 0);
        if (form.category_id) formData.append('category_id', form.category_id);
        if (form.sku) formData.append('sku', form.sku);
        formData.append('is_perishable', form.is_perishable ? '1' : '0');
        if (form.expiry_date) formData.append('expiry_date', form.expiry_date);

        await productService.create(formData);
        await loadProducts();
        createSuccess.value = true;
    } catch (error) {
        if (error.response?.status === 422 && error.response?.data?.errors) {
            const validationErrors = error.response.data.errors;
            Object.keys(validationErrors).forEach(key => {
                if (errors.hasOwnProperty(key)) {
                    errors[key] = validationErrors[key][0];
                }
            });
        } else {
            console.error('Erreur lors de la création du produit:', error);
            alert(error.response?.data?.message || 'Erreur lors de la création du produit');
        }
    } finally {
        loading.value = false;
    }
};

// Valider et appliquer un fichier image (depuis input ou drop)
const applyImageFile = (file, clearInput) => {
    if (!file) return;
    if (file.size > 2048 * 1024) {
        errors.image = 'L\'image ne peut pas dépasser 2 Mo.';
        if (clearInput) clearInput();
        return;
    }
    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        errors.image = 'L\'image doit être au format JPEG, PNG, GIF ou WebP.';
        if (clearInput) clearInput();
        return;
    }
    form.image = file;
    errors.image = '';
    isDragging.value = false;
    const reader = new FileReader();
    reader.onload = (e) => { imagePreview.value = e.target.result; };
    reader.readAsDataURL(file);
};

// Gérer le changement d'image (input file)
const handleImageChange = (event) => {
    const file = event.target?.files?.[0];
    applyImageFile(file, () => { if (event.target) event.target.value = ''; });
};

// Gérer le drop d'image
const handleImageDrop = (event) => {
    const file = event.dataTransfer?.files?.[0];
    applyImageFile(file, () => {});
};

// Supprimer l'image
const removeImage = () => {
    form.image = null;
    imagePreview.value = null;
    errors.image = '';
    const inputEl = fileInput.value || document.getElementById('image');
    if (inputEl) inputEl.value = '';
};

// Gérer la recherche de catégorie
const handleCategorySearch = async () => {
    showCategoryResults.value = true;
    errors.category_id = '';

    // Si le champ est vide, réinitialiser la sélection
    if (!categorySearchQuery.value.trim()) {
        form.category_id = '';
        // Réinitialiser le SKU s'il était auto-généré
        if (skuAutoGenerated.value) {
            form.sku = '';
            skuAutoGenerated.value = false;
        }
    } else {
        // Vérifier si la recherche correspond exactement à une catégorie
        const exactMatch = categories.value.find(cat =>
            cat.name.toLowerCase() === categorySearchQuery.value.toLowerCase().trim()
        );
        if (exactMatch) {
            form.category_id = exactMatch.id;
            // Générer le SKU automatiquement
            await generateSKU();
        } else if (form.category_id) {
            // Si on modifie la recherche et qu'une catégorie était sélectionnée,
            // vérifier si elle correspond encore
            const selected = categories.value.find(cat => cat.id === form.category_id);
            if (selected && !selected.name.toLowerCase().includes(categorySearchQuery.value.toLowerCase().trim())) {
                form.category_id = '';
                // Réinitialiser le SKU s'il était auto-généré
                if (skuAutoGenerated.value) {
                    form.sku = '';
                    skuAutoGenerated.value = false;
                }
            }
        }
    }
};

// Gérer le blur du champ de recherche
const handleCategoryBlur = () => {
    // Délai pour permettre le clic sur un résultat
    setTimeout(() => {
        showCategoryResults.value = false;

        // Si une catégorie est sélectionnée, afficher son nom
        if (form.category_id) {
            const category = categories.value.find(cat => cat.id === form.category_id);
            if (category) {
                categorySearchQuery.value = category.name;
            }
        } else if (categorySearchQuery.value.trim()) {
            // Si le champ n'est pas vide mais aucune catégorie n'est sélectionnée, vider le champ
            categorySearchQuery.value = '';
        }
    }, 200);
};

// Sélectionner une catégorie
const selectCategory = async (category) => {
    form.category_id = category.id;
    categorySearchQuery.value = category.name;
    showCategoryResults.value = false;
    errors.category_id = '';
    // Générer le SKU automatiquement
    await generateSKU();
};

// Sélectionner la première catégorie de la liste (pour la touche Entrée)
const selectFirstCategory = () => {
    if (filteredCategories.value.length > 0) {
        selectCategory(filteredCategories.value[0]);
    }
};

// Obtenir la date d'aujourd'hui au format YYYY-MM-DD
const getTodayDate = () => {
    const today = new Date();
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const day = String(today.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
};

onMounted(async () => {
    // Vérifier que l'utilisateur est authentifié
    if (!user.value) {
        router.push('/login');
    }

    // Charger les catégories et les produits
    await Promise.all([
        loadCategories(),
        loadProducts()
    ]);

    // Si une catégorie est déjà sélectionnée (par exemple après création), afficher son nom
    if (form.category_id) {
        const category = categories.value.find(cat => cat.id === form.category_id);
        if (category) {
            categorySearchQuery.value = category.name;
        }
    }
});
</script>

<style scoped>
/* Animation pour la modal */
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.3s ease, backdrop-filter 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
    backdrop-filter: blur(0);
}

.modal-enter-active .bg-white,
.modal-leave-active .bg-white {
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.modal-enter-from .bg-white,
.modal-leave-to .bg-white {
    transform: scale(0.9);
    opacity: 0;
}

/* Assurer que le flou s'applique bien à l'arrière-plan */
.fixed.inset-0 {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
</style>
