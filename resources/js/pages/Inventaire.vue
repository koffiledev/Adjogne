<template>
    <AppLayout>
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-black dark:text-white mb-1">Inventaire</h1>
            <p class="text-sm text-gray-700 dark:text-gray-300">Consultez et ajustez le stock de tous vos produits</p>
        </div>

        <!-- Barre de recherche -->
        <div class="mb-4">
            <div class="relative">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Rechercher un produit..."
                    class="w-full px-3 py-2 text-sm border-2 border-black dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-800 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400 transition-colors pl-10"
                />
                <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
        <div v-else-if="filteredProducts.length > 0" class="space-y-2">
            <div
                v-for="product in filteredProducts"
                :key="product.id"
                class="bg-white dark:bg-gray-800 rounded-lg border-2 border-black dark:border-gray-600 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] dark:shadow-[3px_3px_0px_0px_rgba(255,255,255,0.1)] p-3 transition-colors duration-200 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]"
            >
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <!-- Informations du produit -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3">
                            <!-- Image du produit -->
                            <div v-if="product.image" class="w-10 h-10 flex-shrink-0">
                                <img
                                    :src="`/storage/${product.image}`"
                                    :alt="product.name"
                                    class="w-full h-full object-cover rounded border border-black dark:border-gray-600"
                                />
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base font-bold text-black dark:text-white mb-0.5 truncate">{{ product.name }}</h3>
                                <p v-if="product.sku" class="text-xs text-gray-600 dark:text-gray-400 font-mono mb-1">{{ product.sku }}</p>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-semibold text-gray-600 dark:text-gray-400">Stock:</span>
                                    <span class="text-lg font-black text-green-600 dark:text-green-400">{{ product.stock }}</span>
                                    <span class="text-xs text-gray-600 dark:text-gray-400">unité(s)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire de modification -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2 flex-shrink-0">
                        <div class="flex items-center gap-2">
                            <label class="text-xs font-bold text-black dark:text-white whitespace-nowrap">Nouveau:</label>
                            <input
                                v-model.number="editingStocks[product.id]"
                                type="number"
                                min="0"
                                :disabled="updatingProducts.includes(product.id)"
                                class="w-20 px-2 py-1.5 border-2 border-black dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white text-center font-bold text-sm"
                                @keyup.enter="updateStock(product)"
                            />
                        </div>
                        <button
                            @click="updateStock(product)"
                            :disabled="updatingProducts.includes(product.id) || editingStocks[product.id] === product.stock || editingStocks[product.id] === undefined || editingStocks[product.id] < 0"
                            class="px-4 py-1.5 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-lg border-2 border-black dark:border-yellow-300 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] disabled:hover:translate-x-0 disabled:hover:translate-y-0 text-sm"
                        >
                            <span v-if="updatingProducts.includes(product.id)">...</span>
                            <span v-else>Mettre à jour</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Message si aucun produit -->
        <div v-else class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
            <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucun produit trouvé</h3>
            <p class="text-gray-600 dark:text-gray-300">
                {{ searchQuery ? 'Aucun produit ne correspond à votre recherche.' : 'Aucun produit n\'a été créé pour le moment.' }}
            </p>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { useAuth } from '../composables/useAuth';
import { useRole } from '../composables/useRole';
import { productService, productMovementService } from '../services/api';

const router = useRouter();
const { user } = useAuth();
const { canSeeStock } = useRole();

const loading = ref(false);
const products = ref([]);
const searchQuery = ref('');
const editingStocks = ref({});
const updatingProducts = ref([]);

// Liste des produits filtrés
const filteredProducts = computed(() => {
    const search = searchQuery.value?.trim().toLowerCase() || '';
    const list = Array.isArray(products.value) ? products.value : [];
    if (!search) return list;
    return list.filter(p =>
        (p.name && p.name.toLowerCase().includes(search)) ||
        (p.sku && p.sku.toLowerCase().includes(search))
    );
});

// Charger les produits
const loadProducts = async () => {
    loading.value = true;
    try {
        const response = await productService.getAll();
        products.value = Array.isArray(response) ? response : (response?.data ?? []);
        // Initialiser les valeurs d'édition avec le stock actuel
        products.value.forEach(product => {
            editingStocks.value[product.id] = product.stock;
        });
    } catch (error) {
        console.error('Erreur lors du chargement des produits:', error);
        alert('Erreur lors du chargement des produits');
    } finally {
        loading.value = false;
    }
};

// Mettre à jour le stock d'un produit
const updateStock = async (product) => {
    const newStock = editingStocks.value[product.id];
    
    // Validation
    if (newStock === undefined || newStock < 0) {
        alert('Le stock doit être un nombre positif ou zéro');
        return;
    }

    if (newStock === product.stock) {
        return; // Pas de changement
    }

    const stockDifference = newStock - product.stock;
    
    if (!confirm(`Modifier le stock de "${product.name}" de ${product.stock} à ${newStock} ?`)) {
        // Réinitialiser la valeur si l'utilisateur annule
        editingStocks.value[product.id] = product.stock;
        return;
    }

    updatingProducts.value.push(product.id);

    try {
        // Déterminer le type de mouvement selon la différence
        let type = 'ajustement';
        let mouvementType = 'inventaire';
        
        if (stockDifference > 0) {
            type = 'entree';
            mouvementType = 'inventaire_positif';
        } else if (stockDifference < 0) {
            type = 'sortie';
            mouvementType = 'inventaire_negatif';
        }

        // Créer le mouvement d'inventaire
        await productMovementService.create({
            product_id: product.id,
            type: type,
            mouvement_type: mouvementType,
            quantity: Math.abs(stockDifference),
            notes: `Ajustement d'inventaire: ${product.stock} → ${newStock}`,
            reference: `INV-${new Date().toISOString().slice(0, 10).replace(/-/g, '')}-${Math.random().toString(36).substring(2, 8).toUpperCase()}`
        });

        // Recharger les produits pour avoir les valeurs à jour
        await loadProducts();
        
        alert(`Stock de "${product.name}" mis à jour avec succès !`);
    } catch (error) {
        console.error('Erreur lors de la mise à jour du stock:', error);
        // Réinitialiser la valeur en cas d'erreur
        editingStocks.value[product.id] = product.stock;
        alert(error.response?.data?.message || 'Erreur lors de la mise à jour du stock');
    } finally {
        updatingProducts.value = updatingProducts.value.filter(id => id !== product.id);
    }
};

onMounted(async () => {
    if (!user.value) {
        router.push('/login');
        return;
    }
    await loadProducts();
});
</script>
