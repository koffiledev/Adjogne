<template>
    <AppLayout>
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Paramètres</h1>
            <p class="text-gray-700 dark:text-gray-300">Gérez vos informations personnelles et les paramètres de votre boutique</p>
        </div>

        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="text-gray-700 dark:text-gray-300">Chargement...</div>
        </div>

        <div v-else class="space-y-6">
            <!-- Informations personnelles -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Informations personnelles</h2>

                <form @submit.prevent="updateProfile" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2">
                                Nom complet <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="profileForm.name"
                                type="text"
                                required
                                :class="[
                                    'w-full px-4 py-3 border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white',
                                    formErrors.name ? 'border-red-500' : 'border-black dark:border-gray-600'
                                ]"
                            />
                            <p v-if="formErrors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ formErrors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2">
                                Téléphone <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="profileForm.phone"
                                type="tel"
                                required
                                :class="[
                                    'w-full px-4 py-3 border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white',
                                    formErrors.phone ? 'border-red-500' : 'border-black dark:border-gray-600'
                                ]"
                                placeholder="+33 6 12 34 56 78 ou +228 70 34 29 00"
                                @input="formatPhone"
                            />
                            <p v-if="phoneCountry" class="mt-1 text-sm font-medium text-yellow-600 dark:text-yellow-400">Pays reconnu : {{ phoneCountry }}</p>
                            <p v-if="formErrors.phone" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ formErrors.phone }}</p>
                            <p v-else class="mt-1 text-xs text-gray-500 dark:text-gray-400">Indicatif pays + numéro (ex: +33, +228, +237…)</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button
                            type="submit"
                            :disabled="savingProfile"
                            class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ savingProfile ? 'Enregistrement...' : 'Enregistrer' }}
                        </button>
                        <button
                            type="button"
                            @click="resetProfileForm"
                            class="px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200"
                        >
                            Annuler
                        </button>
                    </div>
                </form>
            </div>

            <!-- Informations de la boutique (réservé à l'admin) -->
            <div v-if="canEditBoutique" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Informations de la boutique</h2>

                <form @submit.prevent="updateShop" class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">
                            Nom de la boutique <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model="shopForm.shop_name"
                            type="text"
                            required
                            :class="[
                                'w-full px-4 py-3 border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white',
                                formErrors.shop_name ? 'border-red-500' : 'border-black dark:border-gray-600'
                            ]"
                        />
                        <p v-if="formErrors.shop_name" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ formErrors.shop_name }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2">
                                Usage du SaaS <span class="text-red-500">*</span>
                            </label>
                            <select
                                v-model="shopForm.saas_usage"
                                required
                                :class="[
                                    'w-full px-4 py-3 border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white',
                                    formErrors.saas_usage ? 'border-red-500' : 'border-black dark:border-gray-600'
                                ]"
                            >
                                <option value="boutique">Boutique</option>
                                <option value="entrepot">Entrepôt</option>
                                <option value="magasin">Magasin</option>
                                <option value="depot">Dépôt</option>
                                <option value="showroom">Showroom</option>
                                <option value="autre">Autre</option>
                            </select>
                            <p v-if="formErrors.saas_usage" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ formErrors.saas_usage }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2">
                                Type de business <span class="text-red-500">*</span>
                            </label>
                            <select
                                v-model="shopForm.business_type"
                                required
                                :class="[
                                    'w-full px-4 py-3 border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white',
                                    formErrors.business_type ? 'border-red-500' : 'border-black dark:border-gray-600'
                                ]"
                            >
                                <option value="retail">Commerce de détail</option>
                                <option value="ecommerce">E-commerce</option>
                                <option value="wholesale">Commerce de gros</option>
                                <option value="service">Service</option>
                                <option value="restaurant">Restaurant / Café</option>
                                <option value="other">Autre</option>
                            </select>
                            <p v-if="formErrors.business_type" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ formErrors.business_type }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2">Secteur</label>
                            <select
                                v-model="shopForm.sector"
                                class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                            >
                                <option value="">Sélectionner un secteur</option>
                                <option value="fashion">Mode</option>
                                <option value="electronics">Électronique</option>
                                <option value="food">Alimentation</option>
                                <option value="beauty">Beauté</option>
                                <option value="sports">Sports</option>
                                <option value="home">Maison</option>
                                <option value="automotive">Automobile</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-black dark:text-white mb-2">Taille de l'entreprise</label>
                            <select
                                v-model="shopForm.company_size"
                                class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                            >
                                <option value="">Sélectionner une taille</option>
                                <option value="solo">Solo</option>
                                <option value="small">Petite (2-10)</option>
                                <option value="medium">Moyenne (11-50)</option>
                                <option value="large">Grande (50+)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button
                            type="submit"
                            :disabled="savingShop"
                            class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ savingShop ? 'Enregistrement...' : 'Enregistrer' }}
                        </button>
                        <button
                            type="button"
                            @click="resetShopForm"
                            class="px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200"
                        >
                            Annuler
                        </button>
                    </div>
                </form>
            </div>

            <!-- Changement de mot de passe -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Changer le mot de passe</h2>

                <form @submit.prevent="updatePassword" class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">
                            Nouveau mot de passe <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model="passwordForm.password"
                            type="password"
                            required
                            minlength="8"
                            :class="[
                                'w-full px-4 py-3 border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                formErrors.password ? 'border-red-500' : 'border-black dark:border-gray-600'
                            ]"
                            placeholder="Minimum 8 caractères"
                        />
                        <p v-if="formErrors.password" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ formErrors.password }}</p>
                        <p v-else class="mt-1 text-xs text-gray-500 dark:text-gray-400">Minimum 8 caractères</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">
                            Confirmer le mot de passe <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model="passwordForm.password_confirmation"
                            type="password"
                            required
                            minlength="8"
                            :class="[
                                'w-full px-4 py-3 border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400',
                                formErrors.password_confirmation ? 'border-red-500' : 'border-black dark:border-gray-600'
                            ]"
                            placeholder="Confirmer le mot de passe"
                        />
                        <p v-if="formErrors.password_confirmation" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ formErrors.password_confirmation }}</p>
                    </div>

                    <div class="flex gap-4">
                        <button
                            type="submit"
                            :disabled="savingPassword"
                            class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ savingPassword ? 'Enregistrement...' : 'Changer le mot de passe' }}
                        </button>
                        <button
                            type="button"
                            @click="resetPasswordForm"
                            class="px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200"
                        >
                            Annuler
                        </button>
                    </div>
                </form>
            </div>

            <!-- Informations du compte -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Informations du compte</h2>
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border-2 border-gray-200 dark:border-gray-600">
                        <div>
                            <p class="text-sm font-bold text-gray-700 dark:text-gray-300">Date de création</p>
                            <p class="text-lg text-black dark:text-white">{{ formatDate(user?.created_at) }}</p>
                        </div>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border-2 border-gray-200 dark:border-gray-600">
                        <div>
                            <p class="text-sm font-bold text-gray-700 dark:text-gray-300">Rôle</p>
                            <p class="text-lg text-black dark:text-white">{{ getRoleLabel(user?.role) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { useAuth } from '../composables/useAuth';
import { useRole } from '../composables/useRole';
import { usePhoneFormat, getCountryFromPhone } from '../composables/usePhoneFormat';
import { userService } from '../services/api';

const { user, fetchUser } = useAuth();
const { canEditBoutique } = useRole();
const loading = ref(false);
const savingProfile = ref(false);
const savingShop = ref(false);
const savingPassword = ref(false);

const profileForm = ref({
    name: '',
    phone: '',
});

const shopForm = ref({
    shop_name: '',
    saas_usage: '',
    business_type: '',
    sector: '',
    company_size: '',
});

const passwordForm = ref({
    password: '',
    password_confirmation: '',
});

const formErrors = ref({
    name: '',
    phone: '',
    shop_name: '',
    saas_usage: '',
    business_type: '',
    password: '',
    password_confirmation: '',
});

const { formatPhone } = usePhoneFormat(profileForm, 'phone');
const phoneCountry = computed(() => getCountryFromPhone(profileForm.value.phone));

const resetProfileForm = () => {
    if (user.value) {
        profileForm.value = {
            name: user.value.name || '',
            phone: user.value.phone || '',
        };
    }
    formErrors.value.name = '';
    formErrors.value.phone = '';
};

const resetShopForm = () => {
    if (user.value) {
        shopForm.value = {
            shop_name: user.value.shop_name || '',
            saas_usage: user.value.saas_usage || '',
            business_type: user.value.business_type || '',
            sector: user.value.sector || '',
            company_size: user.value.company_size || '',
        };
    }
    formErrors.value.shop_name = '';
    formErrors.value.saas_usage = '';
    formErrors.value.business_type = '';
};

const resetPasswordForm = () => {
    passwordForm.value = {
        password: '',
        password_confirmation: '',
    };
    formErrors.value.password = '';
    formErrors.value.password_confirmation = '';
};

const updateProfile = async () => {
    formErrors.value.name = '';
    formErrors.value.phone = '';

    if (!profileForm.value.name.trim()) {
        formErrors.value.name = 'Le nom est requis';
        return;
    }

    savingProfile.value = true;
    try {
        const response = await userService.update(user.value.id, {
            name: profileForm.value.name,
            phone: profileForm.value.phone,
        });

        await fetchUser();
        alert('Profil mis à jour avec succès !');
    } catch (error) {
        console.error('Erreur lors de la mise à jour du profil:', error);
        if (error.response?.status === 422 && error.response?.data?.errors) {
            const errors = error.response.data.errors;
            if (errors.name) formErrors.value.name = errors.name[0];
            if (errors.phone) formErrors.value.phone = errors.phone[0];
        } else {
            alert(error.response?.data?.message || 'Erreur lors de la mise à jour du profil');
        }
    } finally {
        savingProfile.value = false;
    }
};

const updateShop = async () => {
    formErrors.value.shop_name = '';
    formErrors.value.saas_usage = '';
    formErrors.value.business_type = '';

    if (!shopForm.value.shop_name.trim()) {
        formErrors.value.shop_name = 'Le nom de la boutique est requis';
        return;
    }

    savingShop.value = true;
    try {
        // Note: Le UserController actuel ne gère que name, phone et password
        // Pour les champs de la boutique, on pourrait créer un endpoint spécifique
        // Pour l'instant, on essaie de mettre à jour via l'endpoint existant
        const response = await userService.update(user.value.id, {
            shop_name: shopForm.value.shop_name,
            saas_usage: shopForm.value.saas_usage,
            business_type: shopForm.value.business_type,
            sector: shopForm.value.sector,
            company_size: shopForm.value.company_size,
        });

        await fetchUser();
        alert('Informations de la boutique mises à jour avec succès !');
    } catch (error) {
        console.error('Erreur lors de la mise à jour de la boutique:', error);
        if (error.response?.status === 422 && error.response?.data?.errors) {
            const errors = error.response.data.errors;
            if (errors.shop_name) formErrors.value.shop_name = errors.shop_name[0];
            if (errors.saas_usage) formErrors.value.saas_usage = errors.saas_usage[0];
            if (errors.business_type) formErrors.value.business_type = errors.business_type[0];
        } else {
            alert(error.response?.data?.message || 'Erreur lors de la mise à jour des informations de la boutique');
        }
    } finally {
        savingShop.value = false;
    }
};

const updatePassword = async () => {
    formErrors.value.password = '';
    formErrors.value.password_confirmation = '';

    if (!passwordForm.value.password) {
        formErrors.value.password = 'Le mot de passe est requis';
        return;
    }

    if (passwordForm.value.password.length < 8) {
        formErrors.value.password = 'Le mot de passe doit contenir au moins 8 caractères';
        return;
    }

    if (passwordForm.value.password !== passwordForm.value.password_confirmation) {
        formErrors.value.password_confirmation = 'Les mots de passe ne correspondent pas';
        return;
    }

    savingPassword.value = true;
    try {
        const response = await userService.update(user.value.id, {
            password: passwordForm.value.password,
        });

        resetPasswordForm();
        alert('Mot de passe changé avec succès !');
    } catch (error) {
        console.error('Erreur lors du changement de mot de passe:', error);
        if (error.response?.status === 422 && error.response?.data?.errors) {
            const errors = error.response.data.errors;
            if (errors.password) formErrors.value.password = errors.password[0];
        } else {
            alert(error.response?.data?.message || 'Erreur lors du changement de mot de passe');
        }
    } finally {
        savingPassword.value = false;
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

const getRoleLabel = (role) => {
    if (!role) return 'Membre';
    const roleLabels = {
        'admin': 'Administrateur',
        'manager': 'Manager',
        'facturier': 'Facturier',
        'membre': 'Membre',
    };
    return roleLabels[role] || role.charAt(0).toUpperCase() + role.slice(1);
};

onMounted(async () => {
    loading.value = true;
    try {
        await fetchUser();
        if (user.value) {
            profileForm.value = {
                name: user.value.name || '',
                phone: user.value.phone || '',
            };
            shopForm.value = {
                shop_name: user.value.shop_name || '',
                saas_usage: user.value.saas_usage || '',
                business_type: user.value.business_type || '',
                sector: user.value.sector || '',
                company_size: user.value.company_size || '',
            };
        }
    } catch (error) {
        console.error('Erreur lors du chargement des données:', error);
    } finally {
        loading.value = false;
    }
});
</script>
