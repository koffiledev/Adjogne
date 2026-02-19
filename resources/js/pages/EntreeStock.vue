<template>
    <AppLayout>
                <div class="mb-8 flex justify-between items-center">
                    <div>
                        <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Ravitaillement</h1>
                        <p class="text-gray-700 dark:text-gray-300">Enregistrez les entrées de stock (réceptions, retours, inventaire)</p>
                    </div>
                    <button
                        @click="toggleForm"
                        class="px-6 py-3 bg-yellow-400 text-black font-bold rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Nouveau ravitaillement
                    </button>
                </div>

                <!-- Formulaire de création -->
                <div v-if="showForm" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 mb-6 transition-colors duration-200">
                    <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Enregistrer un ravitaillement</h2>
                    <form @submit.prevent="handleSubmit" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-black dark:text-white mb-2">Rechercher un produit *</label>
                                <div class="relative mb-3">
                                    <input
                                        v-model="productSearch"
                                        type="text"
                                        placeholder="Tapez le nom ou la référence..."
                                        class="w-full px-4 py-3 pl-11 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                                        autocomplete="off"
                                    />
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500 dark:text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <p v-if="productSearch.trim() && !selectedProduct && filteredProducts.length === 0" class="text-sm text-amber-600 dark:text-amber-400 mb-2">
                                    Aucun produit trouvé. Vérifiez l’orthographe ou créez le produit dans « Mes produits ».
                                </p>
                                <!-- Liste des produits trouvés -->
                                <div v-if="filteredProducts.length > 0 && !selectedProduct" class="max-h-48 overflow-y-auto border-2 border-gray-300 dark:border-gray-600 rounded-xl mb-3 shadow-inner">
                                    <button
                                        v-for="product in filteredProducts"
                                        :key="product.id"
                                        type="button"
                                        @click="selectProduct(product)"
                                        class="w-full px-4 py-2 text-left hover:bg-yellow-100 dark:hover:bg-gray-600 border-b border-gray-200 dark:border-gray-600 last:border-b-0 text-black dark:text-white"
                                    >
                                        <div class="font-medium">{{ product.name }}</div>
                                        <div v-if="canSeeStock || product.sku" class="text-sm text-gray-600 dark:text-gray-400">
                                            <template v-if="canSeeStock">Stock: {{ product.stock }}</template>
                                            <span v-if="product.sku" :class="{ 'ml-2': canSeeStock }" class="text-xs">({{ product.sku }})</span>
                                        </div>
                                    </button>
                                </div>

                                <!-- Produit sélectionné -->
                                <div v-if="selectedProduct" class="bg-yellow-50 dark:bg-yellow-900/30 border-2 border-yellow-400 dark:border-yellow-500 rounded-lg p-3 mb-3">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <div class="font-bold text-black dark:text-white">{{ selectedProduct.name }}</div>
                                            <div v-if="canSeeStock" class="text-sm text-gray-600 dark:text-gray-300">
                                                Stock disponible: {{ selectedProduct.stock }}
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            @click="clearProduct"
                                            class="text-red-600 hover:text-red-800 font-bold"
                                        >
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-black dark:text-white mb-2">Quantité *</label>
                                <input
                                    v-model.number="form.quantity"
                                    type="number"
                                    min="1"
                                    required
                                    class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                                />
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-black mb-2">Référence</label>
                                <input
                                    v-model="form.reference"
                                    type="text"
                                    :placeholder="generatedReference"
                                    :class="[
                                        'w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white',
                                        referenceAutoGenerated ? 'bg-yellow-50 dark:bg-yellow-900/20' : ''
                                    ]"
                                    @input="referenceAutoGenerated = false"
                                />
                                <p v-if="referenceAutoGenerated" class="mt-1 text-xs text-gray-500 italic">
                                    Référence générée automatiquement
                                </p>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-black dark:text-white mb-2">Notes</label>
                                <textarea
                                    v-model="form.notes"
                                    rows="3"
                                    placeholder="Notes supplémentaires..."
                                    class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                                ></textarea>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <button
                                type="submit"
                                :disabled="submitting"
                                class="px-6 py-3 bg-yellow-400 text-black font-bold rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {{ submitting ? 'Enregistrement...' : 'Enregistrer le ravitaillement' }}
                            </button>
                            <button
                                type="button"
                                @click="resetForm"
                                class="px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                            >
                                Réinitialiser
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Liste des ravitaillements -->
                <div v-if="loading" class="flex justify-center items-center py-12">
                    <div class="text-gray-700 dark:text-gray-300">Chargement...</div>
                </div>

                <div v-else-if="movements.length > 0" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border-2 border-black dark:border-gray-600 overflow-hidden transition-colors duration-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600">
                            <thead class="bg-black dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Produit</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Quantité</th>
                                    <th v-if="canSeeStock" class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Stock avant</th>
                                    <th v-if="canSeeStock" class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Stock après</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Référence</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                                <tr 
                                    v-for="movement in movements" 
                                    :key="movement.id" 
                                    @click="$router.push(`/product-movements/entree/${movement.id}`)"
                                    class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors cursor-pointer"
                                >
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ formatDate(movement.created_at) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">{{ movement.product?.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600 dark:text-green-400">+{{ movement.quantity }}</td>
                                    <td v-if="canSeeStock" class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ movement.stock_before }}</td>
                                    <td v-if="canSeeStock" class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black dark:text-white">{{ movement.stock_after }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ movement.reference || '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div v-else class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
                    <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucun ravitaillement</h3>
                    <p class="text-gray-600 dark:text-gray-300">Aucun ravitaillement n’a été enregistré. Cliquez sur « Nouveau ravitaillement » pour commencer.</p>
                </div>
            </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { useAuth } from '../composables/useAuth';
import { useRole } from '../composables/useRole';
import { productMovementService, productService } from '../services/api';

const router = useRouter();
const { user } = useAuth();
const { canSeeStock } = useRole();
const loading = ref(false);
const submitting = ref(false);
const showForm = ref(false);
const products = ref([]);
const movements = ref([]);

// Recherche de produit
const productSearch = ref('');
const selectedProduct = ref(null);
const referenceAutoGenerated = ref(false);

// Liste des produits filtrés (computed réactif pour que la recherche fonctionne)
const filteredProducts = computed(() => {
    const search = productSearch.value?.trim().toLowerCase() || '';
    if (!search) return [];
    const list = Array.isArray(products.value) ? products.value : [];
    return list
        .filter(p => (p.name && p.name.toLowerCase().includes(search)) || (p.sku && p.sku.toLowerCase().includes(search)))
        .slice(0, 12);
});

const form = ref({
    product_id: '',
    quantity: 1,
    notes: '',
    reference: '',
});

// Générer une référence automatique
const generateReference = () => {
    const date = new Date();
    const dateStr = date.toISOString().slice(0, 10).replace(/-/g, ''); // YYYYMMDD
    const uniqueId = Math.random().toString(36).substring(2, 8).toUpperCase();
    return `RAVIT-${dateStr}-${uniqueId}`;
};

const generatedReference = computed(() => {
    return generateReference();
});

// Sélectionner un produit
const selectProduct = (product) => {
    selectedProduct.value = product;
    form.value.product_id = product.id;
    productSearch.value = '';

    // Générer automatiquement la référence si elle est vide
    if (!form.value.reference || referenceAutoGenerated.value) {
        form.value.reference = generateReference();
        referenceAutoGenerated.value = true;
    }
};

// Effacer la sélection du produit
const clearProduct = () => {
    selectedProduct.value = null;
    form.value.product_id = '';
    productSearch.value = '';
};

// Toggle le formulaire et générer la référence si on l'ouvre
const toggleForm = () => {
    if (!showForm.value) {
        // Générer automatiquement la référence quand on ouvre le formulaire
        form.value.reference = generateReference();
        referenceAutoGenerated.value = true;
    }
    showForm.value = !showForm.value;
};

const loadProducts = async () => {
    try {
        const response = await productService.getAll();
        products.value = Array.isArray(response) ? response : (response?.data ?? []);
    } catch (error) {
        console.error('Erreur lors du chargement des produits:', error);
        products.value = [];
    }
};

const loadMovements = async () => {
    loading.value = true;
    try {
        const response = await productMovementService.getAll({
            type: 'entree'
        });
        movements.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des ravitaillements:', error);
        alert('Erreur lors du chargement des ravitaillements');
    } finally {
        loading.value = false;
    }
};

const handleSubmit = async () => {
    if (!form.value.product_id) {
        alert('Veuillez sélectionner un produit');
        return;
    }

    submitting.value = true;
    try {
        // Générer la référence si elle est vide
        if (!form.value.reference) {
            form.value.reference = generateReference();
        }

        await productMovementService.create({
            ...form.value,
            type: 'entree',
            mouvement_type: 'reception_fournisseur'
        });
        await loadMovements();
        await loadProducts();
        resetForm();
        showForm.value = false;
        alert('Ravitaillement enregistré avec succès !');
    } catch (error) {
        console.error('Erreur lors de l\'enregistrement du ravitaillement:', error);
        alert(error.response?.data?.message || 'Erreur lors de l\'enregistrement du ravitaillement');
    } finally {
        submitting.value = false;
    }
};

const resetForm = () => {
    form.value = {
        product_id: '',
        quantity: 1,
        notes: '',
        reference: '',
    };
    clearProduct();
    referenceAutoGenerated.value = false;
};

const confirmDelete = async (movement) => {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce ravitaillement ? Le stock sera restauré.')) {
        try {
            await productMovementService.delete(movement.id);
            await loadMovements();
            await loadProducts();
            alert('Ravitaillement supprimé avec succès !');
        } catch (error) {
            console.error('Erreur lors de la suppression:', error);
            alert(error.response?.data?.message || 'Erreur lors de la suppression');
        }
    }
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

onMounted(async () => {
    if (!user.value) {
        router.push('/login');
        return;
    }
    await loadProducts();
    await loadMovements();
});
</script>
