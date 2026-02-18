<template>
    <AppLayout>
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Clients</h1>
                <p class="text-gray-700 dark:text-gray-300">Gérez votre base de clients</p>
            </div>
            <button
                @click="showCreateForm = !showCreateForm"
                class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 flex items-center gap-2"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                {{ showCreateForm ? 'Masquer' : 'Nouveau client' }}
            </button>
        </div>

        <!-- Formulaire de création/édition -->
        <div v-if="showCreateForm || editingClient" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 mb-8 transition-colors duration-200">
            <h2 class="text-2xl font-bold text-black dark:text-white mb-6">
                {{ editingClient ? 'Modifier le client' : 'Nouveau client' }}
            </h2>

            <form @submit.prevent="handleSubmit" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">
                            Nom complet <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model="clientForm.name"
                            type="text"
                            required
                            placeholder="Nom complet du client"
                            :class="[
                                'w-full px-4 py-3 border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                formErrors.name ? 'border-red-500' : 'border-black dark:border-gray-600'
                            ]"
                        />
                        <p v-if="formErrors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ formErrors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black mb-2">Téléphone</label>
                        <input
                            v-model="clientForm.phone"
                            type="tel"
                            placeholder="+33 6 12 34 56 78 ou +228 70 34 29 00"
                            class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                            @input="formatPhone"
                        />
                        <p v-if="phoneCountry" class="mt-1 text-sm font-medium text-yellow-600 dark:text-yellow-400">Pays reconnu : {{ phoneCountry }}</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Indicatif pays + numéro (ex: +33, +228, +237…)</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-black dark:text-white mb-2">Numéro client</label>
                    <input
                        v-model="clientForm.client_number"
                        type="text"
                        placeholder="Numéro unique (optionnel)"
                        :class="[
                            'w-full px-4 py-3 border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                            formErrors.client_number ? 'border-red-500' : 'border-black dark:border-gray-600'
                        ]"
                    />
                    <p v-if="formErrors.client_number" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ formErrors.client_number }}</p>
                    <p v-else class="mt-1 text-xs text-gray-500 dark:text-gray-400">Numéro unique pour identifier le client</p>
                </div>

                <div class="flex gap-4">
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {{ submitting ? 'Enregistrement...' : (editingClient ? 'Modifier' : 'Créer') }}
                    </button>
                    <button
                        type="button"
                        @click="resetForm"
                        class="px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200"
                    >
                        Annuler
                    </button>
                </div>
            </form>
        </div>

        <!-- Barre de recherche -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 mb-8 transition-colors duration-200">
            <div class="flex gap-4 items-center">
                <div class="flex-1">
                    <input
                        v-model="searchQuery"
                        @input="handleSearch"
                        type="text"
                        placeholder="Rechercher par nom, téléphone ou numéro client..."
                        class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400"
                    />
                </div>
                <button
                    v-if="searchQuery"
                    @click="clearSearch"
                    class="px-4 py-3 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 transition-colors"
                >
                    Effacer
                </button>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Total clients</p>
                        <p class="text-3xl font-bold text-black dark:text-white">{{ clients.length }}</p>
                    </div>
                    <div class="bg-yellow-400 dark:bg-yellow-500 p-3 rounded-lg border-2 border-black dark:border-yellow-300">
                        <svg class="w-8 h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des clients -->
        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="text-gray-700 dark:text-gray-300">Chargement...</div>
        </div>

        <div v-else-if="clients.length > 0" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border-2 border-black dark:border-gray-600 overflow-hidden transition-colors duration-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600">
                    <thead class="bg-black dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Téléphone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Numéro client</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Date de création</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                        <tr v-for="client in clients" :key="client.id" class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">
                                {{ client.name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ client.phone || 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                <span v-if="client.client_number" class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 rounded-full text-xs font-bold border-2 border-blue-600 dark:border-blue-500">
                                    {{ client.client_number }}
                                </span>
                                <span v-else class="text-gray-400 dark:text-gray-500">N/A</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ formatDate(client.created_at) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex gap-2">
                                    <button
                                        @click="editClient(client)"
                                        class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 font-bold rounded-lg border-2 border-blue-600 dark:border-blue-500 hover:bg-blue-200 dark:hover:bg-blue-800/40 transition-colors"
                                        title="Modifier"
                                    >
                                        ✏️ Modifier
                                    </button>
                                    <button
                                        @click="deleteClient(client.id)"
                                        class="px-3 py-1 bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 font-bold rounded-lg border-2 border-red-600 dark:border-red-500 hover:bg-red-200 dark:hover:bg-red-800/40 transition-colors"
                                        title="Supprimer"
                                    >
                                        🗑️ Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
            <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucun client</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-4">
                {{ searchQuery ? 'Aucun client ne correspond à votre recherche.' : 'Commencez par créer votre premier client.' }}
            </p>
            <button
                v-if="!searchQuery"
                @click="showCreateForm = true"
                class="inline-block bg-yellow-400 dark:bg-yellow-500 hover:bg-yellow-500 dark:hover:bg-yellow-400 text-black font-medium py-2 px-4 rounded-md transition-colors border-2 border-black dark:border-yellow-300"
            >
                Créer un client
            </button>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { usePhoneFormat, getCountryFromPhone } from '../composables/usePhoneFormat';
import { clientService } from '../services/api';

const loading = ref(false);
const submitting = ref(false);
const clients = ref([]);
const showCreateForm = ref(false);
const editingClient = ref(null);
const searchQuery = ref('');
let searchTimeout = null;

const clientForm = ref({
    name: '',
    phone: '',
    client_number: '',
});

const formErrors = ref({
    name: '',
    phone: '',
    client_number: '',
});

const loadClients = async (search = '') => {
    loading.value = true;
    try {
        const response = await clientService.getAll(search);
        clients.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des clients:', error);
        alert('Erreur lors du chargement des clients');
    } finally {
        loading.value = false;
    }
};

const handleSearch = () => {
    // Debounce la recherche
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }
    searchTimeout = setTimeout(() => {
        loadClients(searchQuery.value);
    }, 300);
};

const clearSearch = () => {
    searchQuery.value = '';
    loadClients();
};

const { formatPhone } = usePhoneFormat(clientForm, 'phone');
const phoneCountry = computed(() => getCountryFromPhone(clientForm.value.phone));

const resetForm = () => {
    clientForm.value = {
        name: '',
        phone: '',
        client_number: '',
    };
    formErrors.value = {
        name: '',
        phone: '',
        client_number: '',
    };
    editingClient.value = null;
    showCreateForm.value = false;
};

const editClient = (client) => {
    editingClient.value = client;
    clientForm.value = {
        name: client.name,
        phone: client.phone || '',
        client_number: client.client_number || '',
    };
    showCreateForm.value = true;
    // Scroll vers le formulaire
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const handleSubmit = async () => {
    // Réinitialiser les erreurs
    formErrors.value = {
        name: '',
        phone: '',
        client_number: '',
    };

    // Validation
    if (!clientForm.value.name.trim()) {
        formErrors.value.name = 'Le nom est requis';
        return;
    }

    submitting.value = true;
    try {
        if (editingClient.value) {
            // Mise à jour
            await clientService.update(editingClient.value.id, clientForm.value);
            alert('Client modifié avec succès !');
        } else {
            // Création
            await clientService.create(clientForm.value);
            alert('Client créé avec succès !');
        }
        resetForm();
        await loadClients(searchQuery.value);
    } catch (error) {
        console.error('Erreur lors de l\'enregistrement:', error);
        if (error.response?.status === 422 && error.response?.data?.errors) {
            const errors = error.response.data.errors;
            if (errors.name) formErrors.value.name = errors.name[0];
            if (errors.phone) formErrors.value.phone = errors.phone[0];
            if (errors.client_number) formErrors.value.client_number = errors.client_number[0];
        } else {
            alert(error.response?.data?.message || 'Erreur lors de l\'enregistrement du client');
        }
    } finally {
        submitting.value = false;
    }
};

const deleteClient = async (id) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce client ?')) {
        return;
    }
    try {
        await clientService.delete(id);
        alert('Client supprimé avec succès !');
        await loadClients(searchQuery.value);
    } catch (error) {
        console.error('Erreur lors de la suppression:', error);
        alert('Erreur lors de la suppression du client');
    }
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

onMounted(async () => {
    await loadClients();
});
</script>
