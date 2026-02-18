<template>
    <AppLayout>
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Mes catégories</h1>
                <p class="text-gray-700 dark:text-gray-300">Gérez toutes vos catégories de produits</p>
            </div>
            <button
                @click="showCreateModal = true"
                class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 flex items-center gap-2"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nouvelle catégorie
            </button>
        </div>

        <!-- Barre de recherche -->
        <div class="mb-6">
            <div class="relative">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Rechercher une catégorie..."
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

        <!-- Liste des catégories -->
        <div v-else-if="filteredCategories.length > 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border-2 border-black dark:border-gray-600 overflow-hidden transition-colors duration-200">
            <div
                v-for="(category, index) in filteredCategories"
                :key="category.id"
                class="border-b-2 border-black dark:border-gray-600 last:border-b-0 hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors"
            >
                <div class="p-6 flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-black dark:text-white mb-2">{{ category.name }}</h3>
                        <p v-if="category.description" class="text-gray-600 dark:text-gray-300 mb-3">
                            {{ category.description }}
                        </p>
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            Créée le {{ formatDate(category.created_at) }}
                        </div>
                    </div>
                    <div class="flex gap-2 ml-4">
                        <button
                            @click="editCategory(category)"
                            class="px-4 py-2 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200 flex items-center gap-2"
                            title="Modifier"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Modifier
                        </button>
                        <button
                            @click="confirmDelete(category)"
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

        <!-- Message si aucune catégorie -->
        <div v-else-if="categories.length === 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
            <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucune catégorie</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Commencez par créer votre première catégorie</p>
            <button
                @click="showCreateModal = true"
                class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
            >
                Créer une catégorie
            </button>
        </div>

        <!-- Message si aucun résultat de recherche -->
        <div v-else class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
            <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucun résultat</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Aucune catégorie ne correspond à votre recherche "{{ searchQuery }}"</p>
            <button
                @click="searchQuery = ''"
                class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
            >
                Réinitialiser la recherche
            </button>
        </div>

        <!-- Modal de création/édition de catégorie -->
        <transition name="modal">
            <div
                v-if="showCreateModal || editingCategory"
                class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-md flex items-center justify-center z-50 p-4"
                @click.self="closeModal"
            >
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 border-2 border-black dark:border-gray-600 max-w-md w-full relative z-10 transition-colors duration-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-black dark:text-white">
                            {{ editingCategory ? 'Modifier la catégorie' : 'Créer une catégorie' }}
                        </h2>
                        <button
                            @click="closeModal"
                            class="text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form @submit.prevent="handleSubmit" class="space-y-4">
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
                                @click="closeModal"
                                class="flex-1 px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200"
                            >
                                Annuler
                            </button>
                            <button
                                type="submit"
                                :disabled="loadingCategory"
                                class="flex-1 px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {{ loadingCategory ? 'Enregistrement...' : (editingCategory ? 'Modifier' : 'Créer') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </transition>

        <!-- Modal de confirmation de suppression -->
        <transition name="modal">
            <div
                v-if="categoryToDelete"
                class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-md flex items-center justify-center z-50 p-4"
                @click.self="categoryToDelete = null"
            >
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 border-2 border-black dark:border-gray-600 max-w-md w-full relative z-10 transition-colors duration-200">
                    <h2 class="text-2xl font-bold text-black dark:text-white mb-4">Confirmer la suppression</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-6">
                        Êtes-vous sûr de vouloir supprimer la catégorie <strong class="text-black dark:text-white">"{{ categoryToDelete?.name }}"</strong> ?
                        Cette action est irréversible.
                    </p>
                    <div class="flex gap-4">
                        <button
                            @click="categoryToDelete = null"
                            class="flex-1 px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200"
                        >
                            Annuler
                        </button>
                        <button
                            @click="handleDelete"
                            :disabled="loadingCategory"
                            class="flex-1 px-6 py-3 bg-red-600 dark:bg-red-600 text-white font-bold rounded-xl border-2 border-black dark:border-red-500 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(248,113,113,0.3)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ loadingCategory ? 'Suppression...' : 'Supprimer' }}
                        </button>
                    </div>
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
import { categoryService } from '../services/api';

const router = useRouter();
const { user, logout } = useAuth();

const loading = ref(false);
const loadingCategory = ref(false);
const showCreateModal = ref(false);
const categories = ref([]);
const editingCategory = ref(null);
const categoryToDelete = ref(null);
const searchQuery = ref('');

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
    if (!searchQuery.value.trim()) {
        return categories.value;
    }
    const query = searchQuery.value.toLowerCase().trim();
    return categories.value.filter(category =>
        category.name.toLowerCase().includes(query) ||
        (category.description && category.description.toLowerCase().includes(query))
    );
});

const loadCategories = async () => {
    loading.value = true;
    try {
        const response = await categoryService.getAll();
        categories.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des catégories:', error);
        alert('Erreur lors du chargement des catégories');
    } finally {
        loading.value = false;
    }
};

const handleSubmit = async () => {
    categoryErrors.name = '';
    categoryErrors.description = '';

    loadingCategory.value = true;

    try {
        if (editingCategory.value) {
            await categoryService.update(editingCategory.value.id, categoryForm);
        } else {
            await categoryService.create(categoryForm);
        }

        await loadCategories();
        closeModal();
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
            console.error('Erreur lors de l\'enregistrement:', error);
            alert(error.response?.data?.message || 'Erreur lors de l\'enregistrement');
        }
    } finally {
        loadingCategory.value = false;
    }
};

const editCategory = (category) => {
    editingCategory.value = category;
    categoryForm.name = category.name;
    categoryForm.description = category.description || '';
};

const confirmDelete = (category) => {
    categoryToDelete.value = category;
};

const handleDelete = async () => {
    if (!categoryToDelete.value) return;

    loadingCategory.value = true;

    try {
        await categoryService.delete(categoryToDelete.value.id);
        await loadCategories();
        categoryToDelete.value = null;
    } catch (error) {
        console.error('Erreur lors de la suppression:', error);
        alert(error.response?.data?.message || 'Erreur lors de la suppression');
    } finally {
        loadingCategory.value = false;
    }
};

const closeModal = () => {
    showCreateModal.value = false;
    editingCategory.value = null;
    categoryForm.name = '';
    categoryForm.description = '';
    categoryErrors.name = '';
    categoryErrors.description = '';
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

onMounted(async () => {
    await loadCategories();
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

.fixed.inset-0 {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
</style>
