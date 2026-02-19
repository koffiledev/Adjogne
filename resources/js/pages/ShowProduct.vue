<template>
    <AppLayout>
        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="text-gray-700">Chargement...</div>
        </div>

        <div v-else-if="product" class="space-y-6">
            <!-- Image du produit -->
            <div
                v-if="product.image"
                class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-black dark:border-gray-600 overflow-hidden shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)]"
            >
                <div class="aspect-video w-full max-w-2xl mx-auto bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                    <img
                        :src="`/storage/${product.image}`"
                        :alt="product.name"
                        class="w-full h-full object-contain"
                    />
                </div>
            </div>

            <!-- En-tête avec boutons d'action -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-black text-black dark:text-white mb-2">{{ product.name }}</h1>
                    <div class="flex items-center gap-3 flex-wrap">
                        <template v-if="canSeeStock">
                            <span
                                v-if="product.stock > 0"
                                class="px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full border-2 border-green-600"
                            >
                                En stock
                            </span>
                            <span
                                v-else
                                class="px-3 py-1 bg-red-100 text-red-800 text-xs font-bold rounded-full border-2 border-red-600"
                            >
                                Rupture de stock
                            </span>
                        </template>
                        <span v-if="product.category" class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full border-2 border-yellow-600">
                            {{ product.category.name }}
                        </span>
                    </div>
                </div>
                <div class="flex gap-3">
                    <router-link
                        :to="`/products/${product.id}/edit`"
                        class="px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-black font-bold rounded-lg border-2 border-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                    >
                        Modifier
                    </router-link>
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
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Nom du produit</label>
                            <p class="text-lg font-medium text-black mt-1">{{ product.name }}</p>
                        </div>
                        <div v-if="product.sku">
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Référence (SKU)</label>
                            <p class="text-lg font-medium text-black mt-1 font-mono">{{ product.sku }}</p>
                        </div>
                        <div v-if="product.description">
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Description</label>
                            <p class="text-base text-gray-700 mt-1 whitespace-pre-wrap">{{ product.description }}</p>
                        </div>
                        <div v-if="product.category">
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Catégorie</label>
                            <p class="text-lg font-medium text-black mt-1">{{ product.category.name }}</p>
                        </div>
                    </div>
                </div>

                <!-- Carte Prix (et Stock si admin) -->
                <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] p-6">
                    <h2 class="text-xl font-black text-black mb-4 border-b-2 border-black pb-2">{{ canSeeStock ? 'Prix et Stock' : 'Prix' }}</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Prix minimum</label>
                            <p class="text-2xl font-black text-yellow-500 mt-1">
                                {{ product.price_min ? formatPrice(product.price_min) + ' FCFA' : 'Non défini' }}
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Prix maximum</label>
                            <p class="text-2xl font-black text-yellow-500 mt-1">
                                {{ product.price_max ? formatPrice(product.price_max) + ' FCFA' : 'Non défini' }}
                            </p>
                        </div>
                        <div v-if="canSeeStock">
                            <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Stock disponible</label>
                            <p class="text-3xl font-black mt-1" :class="product.stock <= 5 ? 'text-red-600' : 'text-green-600'">
                                {{ product.stock }} unités
                            </p>
                            <div v-if="product.stock <= 5" class="mt-2 text-sm text-red-600 font-medium">
                                ⚠️ Stock faible - Réapprovisionnement recommandé
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] p-6">
                <h2 class="text-xl font-black text-black mb-4 border-b-2 border-black pb-2">Informations supplémentaires</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Date de création</label>
                        <p class="text-base font-medium text-black mt-1">{{ formatDate(product.created_at) }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-bold text-gray-600 uppercase tracking-wide">Dernière modification</label>
                        <p class="text-base font-medium text-black mt-1">{{ formatDate(product.updated_at) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-12">
            <p class="text-gray-700 text-lg">Produit introuvable</p>
            <button
                @click="goBack"
                class="mt-4 px-6 py-3 bg-yellow-400 hover:bg-yellow-500 text-black font-bold rounded-lg border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
            >
                Retour aux produits
            </button>
        </div>
    </AppLayout>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { useRole } from '../composables/useRole';
import { productService } from '../services/api';

const route = useRoute();
const router = useRouter();
const { canSeeStock } = useRole();

const loading = ref(false);
const product = ref(null);

const loadProduct = async () => {
    loading.value = true;
    try {
        const productId = route.params.id;
        const response = await productService.getById(productId);
        product.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement du produit:', error);
        product.value = null;
    } finally {
        loading.value = false;
    }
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
    router.push('/products');
};

onMounted(async () => {
    await loadProduct();
});
</script>
