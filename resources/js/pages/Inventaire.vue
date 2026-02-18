<template>
    <AppLayout>
                <div class="mb-8 flex justify-between items-center">
                    <div>
                        <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Inventaire</h1>
                        <p class="text-gray-700 dark:text-gray-300">Gérez tous les mouvements d'inventaire</p>
                    </div>
                    <button
                        @click="showForm = !showForm"
                        class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Nouvel inventaire
                    </button>
                </div>

                <!-- Formulaire de création -->
                <div v-if="showForm" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 mb-6 transition-colors duration-200">
                    <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Enregistrer un inventaire</h2>
                    <form @submit.prevent="handleSubmit" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-black dark:text-white mb-2">Produit *</label>
                                <select
                                    v-model="form.product_id"
                                    required
                                    class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                                >
                                    <option value="">Sélectionner un produit</option>
                                    <option v-for="product in products" :key="product.id" :value="product.id">
                                        {{ product.name }} (Stock: {{ product.stock }})
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-black dark:text-white mb-2">Type d'inventaire *</label>
                                <select
                                    v-model="form.mouvement_type"
                                    required
                                    class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                                >
                                    <option value="">Sélectionner un type</option>
                                    <option value="inventaire_positif">Inventaire positif</option>
                                    <option value="inventaire_negatif">Inventaire négatif</option>
                                    <option value="inventaire">Inventaire (ajustement)</option>
                                </select>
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
                                <label class="block text-sm font-bold text-black dark:text-white mb-2">Référence</label>
                                <input
                                    v-model="form.reference"
                                    type="text"
                                    placeholder="Ex: INV-2024-001"
                                    class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                                />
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
                                class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {{ submitting ? 'Enregistrement...' : 'Enregistrer l\'inventaire' }}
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

                <!-- Liste des inventaires -->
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Quantité</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Stock avant</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Stock après</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Référence</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                                <tr v-for="movement in movements" :key="movement.id" class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ formatDate(movement.created_at) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">{{ movement.product?.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span
                                            :class="{
                                                'bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 border-green-600 dark:border-green-500': movement.type === 'entree' || movement.type === 'ajustement',
                                                'bg-red-100 dark:bg-red-900/40 text-red-800 dark:text-red-300 border-red-600 dark:border-red-500': movement.type === 'sortie'
                                            }"
                                            class="px-3 py-1 rounded-full border-2 text-xs font-bold"
                                        >
                                            {{ getMouvementTypeLabel(movement.mouvement_type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold"
                                        :class="{
                                            'text-green-600 dark:text-green-400': movement.type === 'entree' || movement.type === 'ajustement',
                                            'text-red-600 dark:text-red-400': movement.type === 'sortie'
                                        }"
                                    >
                                        {{ movement.type === 'sortie' ? '-' : '+' }}{{ movement.quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ movement.stock_before }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black dark:text-white">{{ movement.stock_after }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ movement.reference || '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <button
                                            @click="confirmDelete(movement)"
                                            class="px-3 py-1 bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 font-bold rounded-lg border-2 border-red-600 dark:border-red-500 hover:bg-red-200 dark:hover:bg-red-800/40 transition-colors"
                                        >
                                            Supprimer
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div v-else class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
                    <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucun inventaire</h3>
                    <p class="text-gray-600 dark:text-gray-300">Aucun mouvement d'inventaire n'a été enregistré pour le moment.</p>
                </div>
            </AppLayout>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { productService, productMovementService } from '../services/api';
const router = useRouter();
const loading = ref(false);
const submitting = ref(false);
const showForm = ref(false);
const products = ref([]);
const movements = ref([]);

const form = ref({
    product_id: '',
    mouvement_type: '',
    quantity: 1,
    notes: '',
    reference: '',
});

const mouvementTypes = {
    inventaire_positif: 'Inventaire positif',
    inventaire_negatif: 'Inventaire négatif',
    inventaire: 'Inventaire (ajustement)',
};

const getMouvementTypeLabel = (mouvementType) => {
    return mouvementTypes[mouvementType] || mouvementType;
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
        // Charger tous les mouvements et filtrer côté client pour les types d'inventaire
        const allMovements = await productMovementService.getAll({});
        movements.value = allMovements.filter(m =>
            m.mouvement_type === 'inventaire_positif' ||
            m.mouvement_type === 'inventaire_negatif' ||
            m.mouvement_type === 'inventaire'
        );
    } catch (error) {
        console.error('Erreur lors du chargement des inventaires:', error);
        alert('Erreur lors du chargement des inventaires');
    } finally {
        loading.value = false;
    }
};

const handleSubmit = async () => {
    submitting.value = true;
    try {
        // Déterminer le type selon le mouvement_type
        let type = 'ajustement';
        if (form.value.mouvement_type === 'inventaire_positif') {
            type = 'entree';
        } else if (form.value.mouvement_type === 'inventaire_negatif') {
            type = 'sortie';
        }

        await productMovementService.create({
            ...form.value,
            type: type
        });
        await loadMovements();
        await loadProducts();
        resetForm();
        showForm.value = false;
        alert('Inventaire enregistré avec succès !');
    } catch (error) {
        console.error('Erreur lors de l\'enregistrement de l\'inventaire:', error);
        alert(error.response?.data?.message || 'Erreur lors de l\'enregistrement de l\'inventaire');
    } finally {
        submitting.value = false;
    }
};

const resetForm = () => {
    form.value = {
        product_id: '',
        mouvement_type: '',
        quantity: 1,
        notes: '',
        reference: '',
    };
};

const confirmDelete = async (movement) => {
    if (confirm(`Êtes-vous sûr de vouloir supprimer cet inventaire ? Le stock sera restauré.`)) {
        try {
            await productMovementService.delete(movement.id);
            await loadMovements();
            await loadProducts();
            alert('Inventaire supprimé avec succès !');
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

const { user } = useAuth();

onMounted(async () => {
    if (!user.value) {
        router.push('/login');
    }
    await loadProducts();
    await loadMovements();
});
</script>
