<template>
    <AppLayout>
                <div class="mb-8 flex justify-between items-center">
                    <div>
                        <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Mes produits</h1>
                        <p class="text-gray-700 dark:text-gray-300">Gérez tous vos produits</p>
                    </div>
                    <router-link
                        v-if="canManageProducts"
                        to="/products/create"
                        class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Nouveau produit
                    </router-link>
                </div>

                <!-- Barre de recherche -->
                <div class="mb-6">
                    <div class="relative">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Rechercher un produit..."
                            class="w-full px-4 py-3 text-lg border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-800 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400 transition-colors pl-12"
                        />
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Message de chargement -->
                <div v-if="loading" class="flex justify-center items-center py-12">
                    <div class="text-gray-700 dark:text-gray-300">Chargement...</div>
                </div>

                <!-- Liste des produits -->
                <div v-else-if="filteredProducts.length > 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border-2 border-black dark:border-gray-600 overflow-hidden transition-colors duration-200">
                    <div
                        v-for="(product, index) in filteredProducts"
                        :key="product.id"
                        class="border-b-2 border-black dark:border-gray-600 last:border-b-0 hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors"
                    >
                        <div class="p-6 flex justify-between items-start">
                            <!-- Image du produit -->
                            <div v-if="product.image" class="w-20 h-20 flex-shrink-0 mr-4">
                                <img
                                    :src="`/storage/${product.image}`"
                                    :alt="product.name"
                                    class="w-full h-full object-cover rounded-xl border-2 border-black dark:border-gray-600"
                                />
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start gap-4 mb-3 flex-wrap">
                                    <h3 class="text-xl font-bold text-black dark:text-white">{{ product.name }}</h3>
                                    <span
                                        v-if="product.stock > 0"
                                        class="px-3 py-1 bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold rounded-full border-2 border-green-600 dark:border-green-500"
                                    >
                                        En stock
                                    </span>
                                    <span
                                        v-else
                                        class="px-3 py-1 bg-red-100 dark:bg-red-900/40 text-red-800 dark:text-red-300 text-xs font-bold rounded-full border-2 border-red-600 dark:border-red-500"
                                    >
                                        Rupture
                                    </span>
                                    <span
                                        v-if="product.is_perishable"
                                        class="px-3 py-1 bg-orange-100 dark:bg-orange-900/40 text-orange-800 dark:text-orange-300 text-xs font-bold rounded-full border-2 border-orange-600 dark:border-orange-500 flex items-center gap-1"
                                        title="Produit périssable"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Périssable
                                    </span>
                                </div>
                                <p v-if="product.description" class="text-gray-600 dark:text-gray-300 mb-3">
                                    {{ product.description }}
                                </p>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                    <div>
                                        <span class="font-semibold text-gray-600 dark:text-gray-400">Prix:</span>
                                        <span class="ml-2 font-bold text-black dark:text-white">
                                            <span v-if="product.price_min && product.price_max">
                                                {{ formatPrice(product.price_min) }} - {{ formatPrice(product.price_max) }} FCFA
                                            </span>
                                            <span v-else-if="product.price_min">
                                                {{ formatPrice(product.price_min) }} FCFA
                                            </span>
                                            <span v-else-if="product.price_max">
                                                {{ formatPrice(product.price_max) }} FCFA
                                            </span>
                                            <span v-else class="text-gray-400 dark:text-gray-500">Non défini</span>
                                        </span>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-gray-600 dark:text-gray-400">Stock:</span>
                                        <span class="ml-2 font-bold" :class="product.stock > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                                            {{ product.stock }}
                                        </span>
                                    </div>
                                    <div v-if="product.sku">
                                        <span class="font-semibold text-gray-600 dark:text-gray-400">SKU:</span>
                                        <span class="ml-2 font-medium text-gray-700 dark:text-gray-300">{{ product.sku }}</span>
                                    </div>
                                    <div v-if="product.expiry_date">
                                        <span class="font-semibold text-gray-600 dark:text-gray-400">Expire le:</span>
                                        <span class="ml-2 font-medium" :class="isExpiringSoon(product.expiry_date) ? 'text-red-600 dark:text-red-400' : 'text-gray-700 dark:text-gray-300'">
                                            {{ formatDate(product.expiry_date) }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-gray-600 dark:text-gray-400">Créé le:</span>
                                        <span class="ml-2 text-gray-500 dark:text-gray-400">{{ formatDate(product.created_at) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div v-if="canManageProducts" class="flex gap-2 ml-4">
                                <button
                                    @click="editProduct(product)"
                                    class="px-4 py-2 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200 flex items-center gap-2"
                                    title="Modifier"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Modifier
                                </button>
                                <button
                                    @click="confirmDelete(product)"
                                    class="px-4 py-2 bg-white dark:bg-gray-700 text-red-600 dark:text-red-400 font-bold rounded-xl border-2 border-red-600 dark:border-red-500 shadow-[2px_2px_0px_0px_rgba(220,38,38,1)] dark:shadow-[2px_2px_0px_0px_rgba(248,113,113,0.3)] hover:bg-red-50 dark:hover:bg-red-900/20 transition-all duration-200 flex items-center gap-2"
                                    title="Supprimer"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Supprimer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message si aucun produit -->
                <div v-else-if="products.length === 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
                    <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucun produit</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-6">Vous n'avez pas encore créé de produit</p>
                    <router-link
                        v-if="canManageProducts"
                        to="/products/create"
                        class="inline-block px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                    >
                        Créer un produit
                    </router-link>
                </div>

                <!-- Message si aucun résultat de recherche -->
                <div v-else class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
                    <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucun résultat</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-6">Aucun produit ne correspond à votre recherche "{{ searchQuery }}"</p>
                    <button
                        @click="searchQuery = ''"
                        class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                    >
                        Réinitialiser la recherche
                    </button>
                </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { useAuth } from '../composables/useAuth';
import { useRole } from '../composables/useRole';
import { productService } from '../services/api';

const router = useRouter();
const { user } = useAuth();
const { canManageProducts } = useRole();

const loading = ref(false);
const products = ref([]);
const searchQuery = ref('');
const productToDelete = ref(null);

// Filtrer les produits en fonction de la recherche
const filteredProducts = computed(() => {
    if (!searchQuery.value.trim()) {
        return products.value;
    }
    const query = searchQuery.value.toLowerCase().trim();
    return products.value.filter(product =>
        product.name.toLowerCase().includes(query) ||
        (product.description && product.description.toLowerCase().includes(query)) ||
        (product.sku && product.sku.toLowerCase().includes(query))
    );
});

const loadProducts = async () => {
    loading.value = true;
    try {
        const response = await productService.getAll();
        products.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des produits:', error);
        alert('Erreur lors du chargement des produits');
    } finally {
        loading.value = false;
    }
};

const editProduct = (product) => {
    router.push(`/products/${product.id}/edit`);
};

const confirmDelete = (product) => {
    if (confirm(`Êtes-vous sûr de vouloir supprimer le produit "${product.name}" ?`)) {
        handleDelete(product);
    }
};

const handleDelete = async (product) => {
    try {
        await productService.delete(product.id);
        await loadProducts();
    } catch (error) {
        console.error('Erreur lors de la suppression:', error);
        alert(error.response?.data?.message || 'Erreur lors de la suppression');
    }
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR').format(price);
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

// Vérifier si un produit expire bientôt (dans les 7 jours)
const isExpiringSoon = (expiryDate) => {
    if (!expiryDate) return false;
    const today = new Date();
    const expiry = new Date(expiryDate);
    const daysUntilExpiry = Math.ceil((expiry - today) / (1000 * 60 * 60 * 24));
    return daysUntilExpiry <= 7 && daysUntilExpiry >= 0;
};

onMounted(async () => {
    if (!user.value) {
        router.push('/login');
    }
    await loadProducts();
});
</script>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
