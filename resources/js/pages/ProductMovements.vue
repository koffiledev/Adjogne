<template>
    <AppLayout>
                <div class="mb-8 flex justify-between items-center">
                    <div>
                        <h1 class="text-4xl font-bold text-black mb-2">Mouvements des produits</h1>
                        <p class="text-gray-700">Gérez les entrées, sorties et ajustements de stock</p>
                    </div>
                    <button
                        @click="showForm = !showForm"
                        class="px-6 py-3 bg-yellow-400 text-black font-bold rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        {{ showForm ? 'Masquer le formulaire' : 'Nouveau mouvement' }}
                    </button>
                </div>

                <!-- Formulaire de création -->
                <div v-if="showForm" class="bg-white rounded-lg shadow-lg p-6 border-2 border-black mb-6">
                    <h2 class="text-2xl font-bold text-black mb-6">Créer un mouvement</h2>
                    <form @submit.prevent="handleSubmit" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-black mb-2">Produit *</label>
                                <select
                                    v-model="form.product_id"
                                    required
                                    class="w-full px-4 py-3 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                                >
                                    <option value="">Sélectionner un produit</option>
                                    <option v-for="product in products" :key="product.id" :value="product.id">
                                        {{ product.name }}{{ canSeeStock ? ` (Stock: ${product.stock})` : '' }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-black mb-2">Type de mouvement *</label>
                                <select
                                    v-model="form.type"
                                    required
                                    @change="updateMouvementTypes"
                                    class="w-full px-4 py-3 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                                >
                                    <option value="">Sélectionner un type</option>
                                    <option value="entree">Entrée</option>
                                    <option value="sortie">Sortie</option>
                                    <option value="ajustement">Ajustement</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-black mb-2">Type détaillé *</label>
                                <select
                                    v-model="form.mouvement_type"
                                    required
                                    class="w-full px-4 py-3 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                                >
                                    <option value="">Sélectionner un type détaillé</option>
                                    <option v-for="type in availableMouvementTypes" :key="type.value" :value="type.value">
                                        {{ type.label }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-black mb-2">Quantité *</label>
                                <input
                                    v-model.number="form.quantity"
                                    type="number"
                                    min="1"
                                    required
                                    class="w-full px-4 py-3 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                                />
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-black mb-2">Référence</label>
                                <input
                                    v-model="form.reference"
                                    type="text"
                                    placeholder="Ex: BL-2024-001"
                                    class="w-full px-4 py-3 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                                />
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-black mb-2">Notes</label>
                                <textarea
                                    v-model="form.notes"
                                    rows="3"
                                    placeholder="Notes supplémentaires..."
                                    class="w-full px-4 py-3 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                                ></textarea>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <button
                                type="submit"
                                :disabled="submitting"
                                class="px-6 py-3 bg-yellow-400 text-black font-bold rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {{ submitting ? 'Enregistrement...' : 'Enregistrer le mouvement' }}
                            </button>
                            <button
                                type="button"
                                @click="resetForm"
                                class="px-6 py-3 bg-white text-black font-bold rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                            >
                                Réinitialiser
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Filtres -->
                <div class="bg-white rounded-lg shadow-lg p-6 border-2 border-black mb-6">
                    <h2 class="text-xl font-bold text-black mb-4">Filtres</h2>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-black mb-2">Produit</label>
                            <select
                                v-model="filters.product_id"
                                @change="loadMovements"
                                class="w-full px-4 py-2 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                            >
                                <option value="">Tous les produits</option>
                                <option v-for="product in products" :key="product.id" :value="product.id">
                                    {{ product.name }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-black mb-2">Type</label>
                            <select
                                v-model="filters.type"
                                @change="loadMovements"
                                class="w-full px-4 py-2 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                            >
                                <option value="">Tous les types</option>
                                <option value="entree">Entrée</option>
                                <option value="sortie">Sortie</option>
                                <option value="ajustement">Ajustement</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-black mb-2">Date de début</label>
                            <input
                                v-model="filters.date_from"
                                type="date"
                                @change="loadMovements"
                                class="w-full px-4 py-2 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-black mb-2">Date de fin</label>
                            <input
                                v-model="filters.date_to"
                                type="date"
                                @change="loadMovements"
                                class="w-full px-4 py-2 border-2 border-black rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white"
                            />
                        </div>
                    </div>
                </div>

                <!-- Liste des mouvements -->
                <div v-if="loading" class="flex justify-center items-center py-12">
                    <div class="text-gray-700">Chargement...</div>
                </div>

                <div v-else-if="movements.length > 0" class="bg-white rounded-lg shadow-lg border-2 border-black overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-black">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                        Date
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                        Produit
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                        Type
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                        Type détaillé
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                        Quantité
                                    </th>
                                    <th v-if="canSeeStock" class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                        Stock avant
                                    </th>
                                    <th v-if="canSeeStock" class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                        Stock après
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                        Référence
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-300">
                                <tr v-for="movement in movements" :key="movement.id" class="hover:bg-yellow-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ formatDate(movement.created_at) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black">
                                        {{ movement.product?.name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span
                                            :class="{
                                                'bg-green-100 text-green-800 border-green-600': movement.type === 'entree',
                                                'bg-red-100 text-red-800 border-red-600': movement.type === 'sortie',
                                                'bg-blue-100 text-blue-800 border-blue-600': movement.type === 'ajustement'
                                            }"
                                            class="px-3 py-1 rounded-full border-2 text-xs font-bold"
                                        >
                                            {{ getTypeLabel(movement.type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ getMouvementTypeLabel(movement.mouvement_type) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold"
                                        :class="{
                                            'text-green-600': movement.type === 'entree',
                                            'text-red-600': movement.type === 'sortie',
                                            'text-blue-600': movement.type === 'ajustement'
                                        }"
                                    >
                                        {{ movement.type === 'sortie' ? '-' : '+' }}{{ movement.quantity }}
                                    </td>
                                    <td v-if="canSeeStock" class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ movement.stock_before }}
                                    </td>
                                    <td v-if="canSeeStock" class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black">
                                        {{ movement.stock_after }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ movement.reference || '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <button
                                            @click="confirmDelete(movement)"
                                            class="px-3 py-1 bg-red-100 text-red-600 font-bold rounded-lg border-2 border-red-600 hover:bg-red-200 transition-colors"
                                        >
                                            Supprimer
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div v-else class="bg-white rounded-lg shadow-lg p-12 border-2 border-black text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <h3 class="text-xl font-bold text-black mb-2">Aucun mouvement</h3>
                    <p class="text-gray-600">Aucun mouvement de stock n'a été enregistré pour le moment.</p>
                </div>
            </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { useRole } from '../composables/useRole';
import { productService, productMovementService } from '../services/api';

const router = useRouter();
const route = useRoute();
const { canSeeStock } = useRole();
const { user } = useAuth();
const loading = ref(false);
const submitting = ref(false);
const showForm = ref(false);
const products = ref([]);
const movements = ref([]);

const form = ref({
    product_id: '',
    type: '',
    mouvement_type: '',
    quantity: 1,
    notes: '',
    reference: '',
});

const filters = ref({
    product_id: '',
    type: '',
    date_from: '',
    date_to: '',
});

const mouvementTypes = {
    entree: [
        { value: 'reception_fournisseur', label: 'Réception fournisseur' },
        { value: 'retour_client', label: 'Retour client' },
        { value: 'inventaire_positif', label: 'Inventaire positif' },
        { value: 'transfert_entrant', label: 'Transfert entrant' },
    ],
    sortie: [
        { value: 'vente_client', label: 'Vente client' },
        { value: 'perte_casse', label: 'Perte/Casse' },
        { value: 'inventaire_negatif', label: 'Inventaire négatif' },
        { value: 'transfert_sortant', label: 'Transfert sortant' },
    ],
    ajustement: [
        { value: 'correction_erreur', label: 'Correction d\'erreur' },
        { value: 'inventaire', label: 'Inventaire' },
    ],
};

const availableMouvementTypes = computed(() => {
    if (!form.value.type) return [];
    return mouvementTypes[form.value.type] || [];
});

const updateMouvementTypes = () => {
    form.value.mouvement_type = '';
};

const loadProducts = async () => {
    try {
        const response = await productService.getAll();
        products.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des produits:', error);
    }
};

const loadMovements = async () => {
    loading.value = true;
    try {
        const response = await productMovementService.getAll(filters.value);
        movements.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des mouvements:', error);
        alert('Erreur lors du chargement des mouvements');
    } finally {
        loading.value = false;
    }
};

const handleSubmit = async () => {
    submitting.value = true;
    try {
        await productMovementService.create(form.value);
        await loadMovements();
        await loadProducts(); // Recharger pour avoir les stocks à jour
        resetForm();
        showForm.value = false;
        alert('Mouvement créé avec succès !');
    } catch (error) {
        console.error('Erreur lors de la création du mouvement:', error);
        alert(error.response?.data?.message || 'Erreur lors de la création du mouvement');
    } finally {
        submitting.value = false;
    }
};

const resetForm = () => {
    form.value = {
        product_id: '',
        type: '',
        mouvement_type: '',
        quantity: 1,
        notes: '',
        reference: '',
    };
};

const confirmDelete = async (movement) => {
    if (confirm(`Êtes-vous sûr de vouloir supprimer ce mouvement ? Le stock sera restauré.`)) {
        try {
            await productMovementService.delete(movement.id);
            await loadMovements();
            await loadProducts(); // Recharger pour avoir les stocks à jour
            alert('Mouvement supprimé avec succès !');
        } catch (error) {
            console.error('Erreur lors de la suppression:', error);
            alert(error.response?.data?.message || 'Erreur lors de la suppression');
        }
    }
};

const getTypeLabel = (type) => {
    const labels = {
        entree: 'Entrée',
        sortie: 'Sortie',
        ajustement: 'Ajustement',
    };
    return labels[type] || type;
};

const getMouvementTypeLabel = (mouvementType) => {
    const allTypes = [
        ...mouvementTypes.entree,
        ...mouvementTypes.sortie,
        ...mouvementTypes.ajustement,
    ];
    const found = allTypes.find(t => t.value === mouvementType);
    return found ? found.label : mouvementType;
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
    }

    // Charger les filtres depuis les query params
    if (route.query.type) {
        filters.value.type = route.query.type;
    }
    if (route.query.mouvement_type) {
        filters.value.mouvement_type = route.query.mouvement_type;
    }

    await loadProducts();
    await loadMovements();
});
</script>
