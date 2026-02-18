<template>
    <div class="max-w-2xl mx-auto min-h-screen flex items-center justify-center p-4 py-8">
        <!-- Message d'invitation -->
        <div v-if="isInvited && invitation" class="mb-6 bg-yellow-50 dark:bg-yellow-900/30 border-2 border-yellow-400 dark:border-yellow-500 rounded-xl p-4 transition-colors duration-200">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="font-bold text-black dark:text-white">Vous avez été invité à rejoindre l'équipe !</p>
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            Vous serez lié à la boutique : <span class="font-semibold">{{ invitation.shop_name }}</span>
                            <span v-if="invitation.type === 'phone'" class="ml-2 text-xs text-gray-500">(Invitation par WhatsApp)</span>
                        </p>
                    </div>
                </div>
        </div>

        <!-- Phase 1: Slides de questions (seulement si pas d'invitation) -->
        <div v-if="showQuestions && !isInvited" class="w-full">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8 md:p-12 border-2 border-black dark:border-gray-600 relative overflow-hidden transition-colors duration-200">
                <!-- Indicateur de progression -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-bold text-gray-700 dark:text-gray-300">Question {{ currentQuestionIndex + 1 }} sur {{ questions.length }}</span>
                        <span class="text-sm font-bold text-gray-700 dark:text-gray-300">{{ Math.round(((currentQuestionIndex + 1) / questions.length) * 100) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-3 border-2 border-black dark:border-gray-500">
                        <div
                            class="bg-yellow-400 h-full rounded-full transition-all duration-500 border-2 border-black"
                            :style="{ width: `${((currentQuestionIndex + 1) / questions.length) * 100}%` }"
                        ></div>
                    </div>
                </div>

                <!-- Container des slides avec transition -->
                <div class="relative min-h-[450px] py-4">
                    <transition name="slide" mode="out-in">
                        <div :key="currentQuestionIndex" class="w-full">
                            <div class="space-y-8">
                                <!-- Question -->
                                <div>
                                    <h2 class="text-3xl md:text-4xl font-black text-black dark:text-white mb-4">
                                        {{ currentQuestion.title }}
                                    </h2>
                                    <p v-if="currentQuestion.description" class="text-lg text-gray-600 dark:text-gray-400 mb-6">
                                        {{ currentQuestion.description }}
                                    </p>
                                </div>

                                <!-- Réponse -->
                                <div>
                                    <!-- Input texte -->
                                    <template v-if="currentQuestion.type === 'text'">
                                        <input
                                            v-model="currentQuestion.value"
                                            type="text"
                                            :placeholder="currentQuestion.placeholder"
                                            :class="[
                                                'w-full px-6 py-4 text-lg border-2 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 transition-all text-black dark:text-white bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400',
                                                currentQuestion.error ? 'border-red-500' : 'border-black dark:border-gray-600'
                                            ]"
                                            @input="currentQuestion.error = ''"
                                            @keyup.enter="handleNextQuestion"
                                            autofocus
                                        />
                                    </template>

                                    <!-- Sélection par cartes -->
                                    <template v-else-if="currentQuestion.type === 'select' || currentQuestion.type === 'card'">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <button
                                                v-for="option in currentQuestion.options"
                                                :key="option.value"
                                                type="button"
                                                @click="selectOption(option.value)"
                                                :class="[
                                                    'p-6 rounded-xl border-2 transition-all text-left relative overflow-hidden group',
                                                    currentQuestion.value === option.value
                                                        ? 'bg-yellow-400 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]'
                                                        : 'bg-white border-black hover:bg-yellow-50 hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px]'
                                                ]"
                                            >
                                                <!-- Icône de sélection -->
                                                <div
                                                    v-if="currentQuestion.value === option.value"
                                                    class="absolute top-3 right-3"
                                                >
                                                    <svg
                                                        class="w-6 h-6 text-black"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        viewBox="0 0 24 24"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="3"
                                                            d="M5 13l4 4L19 7"
                                                        />
                                                    </svg>
                                                </div>
                                                <div class="pr-8">
                                                    <p class="text-lg font-bold text-black">
                                                        {{ option.label }}
                                                    </p>
                                                    <p v-if="option.description" class="text-sm text-gray-600 mt-2">
                                                        {{ option.description }}
                                                    </p>
                                                </div>
                                            </button>
                                        </div>
                                    </template>

                                    <!-- Message d'erreur -->
                                    <p v-if="currentQuestion.error" class="mt-2 text-sm text-red-600 font-medium">
                                        {{ currentQuestion.error }}
                                    </p>
                                </div>

                                <!-- Boutons de navigation -->
                                <div class="flex gap-4 pt-8 pb-4">
                                    <button
                                        v-if="currentQuestionIndex > 0"
                                        type="button"
                                        @click="previousQuestion"
                                        class="px-8 py-3 bg-white hover:bg-gray-50 text-black font-bold rounded-xl transition-all border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px]"
                                    >
                                        ← Précédent
                                    </button>
                                    <button
                                        type="button"
                                        @click="handleNextQuestion"
                                        :disabled="!isCurrentQuestionValid"
                                        class="flex-1 px-8 py-3 bg-yellow-400 hover:bg-yellow-500 text-black font-bold rounded-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] disabled:shadow-none disabled:hover:translate-x-0 disabled:hover:translate-y-0"
                                    >
                                        {{ currentQuestionIndex === questions.length - 1 ? 'Terminer' : 'Suivant →' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </transition>
                </div>
            </div>
        </div>

        <!-- Phase 2: Formulaire d'inscription -->
        <div v-else class="w-full max-w-2xl">
            <!-- Récapitulatif -->
            <div class="bg-yellow-50 border-2 border-black rounded-xl p-6 mb-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <h2 class="text-2xl font-black text-black mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Récapitulatif de votre entreprise
                </h2>
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="bg-white border-2 border-black rounded-lg p-4">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Usage du SaaS</p>
                        <p class="text-lg font-bold text-black">{{ getSaasUsageLabel(form.saas_usage) || 'Non renseigné' }}</p>
                    </div>
                    <div class="bg-white border-2 border-black rounded-lg p-4">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Nom de la boutique</p>
                        <p class="text-lg font-bold text-black">{{ form.shop_name || 'Non renseigné' }}</p>
                    </div>
                    <div class="bg-white border-2 border-black rounded-lg p-4">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Type de business</p>
                        <p class="text-lg font-bold text-black">{{ getBusinessTypeLabel(form.business_type) || 'Non renseigné' }}</p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="showQuestions = true; currentQuestionIndex = 0"
                    class="mt-4 text-sm text-yellow-600 hover:text-yellow-700 font-bold underline"
                >
                    Modifier ces informations
                </button>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 border-2 border-black">
                <h1 class="text-3xl font-bold text-black mb-6 text-center">Créez votre compte</h1>

                <div v-if="error" class="bg-red-50 border-2 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                    {{ error }}
                </div>

                <form @submit.prevent="handleRegister" class="space-y-6">
                    <!-- Affichage de la boutique si invitation -->
                    <div v-if="isInvited && invitation">
                        <label class="block text-sm font-medium text-black mb-2">
                            Boutique
                        </label>
                        <input
                            type="text"
                            :value="invitation.shop_name"
                            readonly
                            disabled
                            class="w-full px-4 py-2 border-2 border-gray-300 rounded-md bg-gray-100 text-gray-700 cursor-not-allowed"
                        />
                        <p class="mt-1 text-xs text-gray-500">Vous serez automatiquement lié à cette boutique</p>
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-black mb-2">
                            Nom complet <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            :class="[
                                'w-full px-4 py-2 border-2 rounded-md focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 text-black dark:text-white bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400',
                                fieldErrors.name ? 'border-red-500' : 'border-black dark:border-gray-600'
                            ]"
                            placeholder="Votre nom complet"
                            @blur="validateField('name')"
                        />
                        <p v-if="fieldErrors.name" class="mt-1 text-sm text-red-600">{{ fieldErrors.name }}</p>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-black mb-2">
                            Numéro de téléphone <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            required
                            :class="[
                                'w-full px-4 py-2 border-2 rounded-md focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 text-black dark:text-white bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400',
                                fieldErrors.phone ? 'border-red-500' : 'border-black dark:border-gray-600'
                            ]"
                            placeholder="06 12 34 56 78 ou 70 34 29 00"
                            @blur="validateField('phone')"
                        />
                        <p v-if="fieldErrors.phone" class="mt-1 text-sm text-red-600">{{ fieldErrors.phone }}</p>
                        <p v-else class="mt-1 text-xs text-gray-500">Numéro avec ou sans indicatif pays</p>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-black mb-2">
                            Mot de passe <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                minlength="8"
                                :class="[
                                    'w-full px-4 py-2 pr-12 border-2 rounded-md focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 text-black dark:text-white bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400',
                                    fieldErrors.password ? 'border-red-500' : 'border-black dark:border-gray-600'
                                ]"
                                placeholder="••••••••"
                                @blur="validateField('password')"
                            />
                            <button
                                type="button"
                                :aria-label="showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                                class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 rounded-md text-gray-500 hover:text-black hover:bg-gray-100 dark:hover:text-white dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                                @click="showPassword = !showPassword"
                            >
                                <svg v-if="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878a4.5 4.5 0 106.262 6.262M4.031 11.117A8.959 8.959 0 003 12c0 4.478 2.943 8.268 7 9.542 2.125-.757 4.07-1.9 5.625-3.423" />
                                </svg>
                            </button>
                        </div>
                        <p v-if="fieldErrors.password" class="mt-1 text-sm text-red-600">{{ fieldErrors.password }}</p>
                        <p v-else class="mt-1 text-xs text-gray-500">Minimum 8 caractères</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-black mb-2">
                            Confirmer le mot de passe <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                :type="showPasswordConfirmation ? 'text' : 'password'"
                                required
                                minlength="8"
                                :class="[
                                    'w-full px-4 py-2 pr-12 border-2 rounded-md focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 text-black dark:text-white bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400',
                                    fieldErrors.password_confirmation ? 'border-red-500' : 'border-black dark:border-gray-600'
                                ]"
                                placeholder="••••••••"
                                @blur="validateField('password_confirmation')"
                            />
                            <button
                                type="button"
                                :aria-label="showPasswordConfirmation ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                                class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 rounded-md text-gray-500 hover:text-black hover:bg-gray-100 dark:hover:text-white dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                                @click="showPasswordConfirmation = !showPasswordConfirmation"
                            >
                                <svg v-if="!showPasswordConfirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878a4.5 4.5 0 106.262 6.262M4.031 11.117A8.959 8.959 0 003 12c0 4.478 2.943 8.268 7 9.542 2.125-.757 4.07-1.9 5.625-3.423" />
                                </svg>
                            </button>
                        </div>
                        <p v-if="fieldErrors.password_confirmation" class="mt-1 text-sm text-red-600">{{ fieldErrors.password_confirmation }}</p>
                    </div>

                    <button
                        type="submit"
                        :disabled="loading || !isStep2Valid"
                        class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-medium py-2 px-4 rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed border-2 border-black"
                    >
                        {{ loading ? 'Inscription...' : 'S\'inscrire' }}
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-700">
                        Déjà un compte ?
                        <router-link to="/login" class="text-yellow-500 hover:text-yellow-600 font-medium">
                            Se connecter
                        </router-link>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { invitationService } from '../services/api';

const route = useRoute();
const router = useRouter();
const { register, loading, error } = useAuth();

const isInvited = ref(false);
const invitation = ref(null);
const invitationToken = ref(null);
const showQuestions = ref(true);
const currentQuestionIndex = ref(0);

// Configuration des questions
const questions = ref([
    {
        title: 'À quoi va servir ce SaaS ?',
        description: 'Sélectionnez le lieu physique où vous utiliserez ce système',
        type: 'card',
        placeholder: 'Sélectionnez une option',
        value: '',
        error: '',
        key: 'saas_usage',
        options: [
            { value: 'boutique', label: 'Boutique', description: 'Un point de vente physique' },
            { value: 'entrepot', label: 'Entrepôt', description: 'Un entrepôt de stockage' },
            { value: 'magasin', label: 'Magasin', description: 'Un magasin de vente' },
            { value: 'depot', label: 'Dépôt', description: 'Un dépôt de marchandises' },
            { value: 'showroom', label: 'Showroom', description: 'Un espace d\'exposition' },
            { value: 'autre', label: 'Autre', description: 'Autre lieu physique' }
        ]
    },
    {
        title: 'Quel est le nom de votre boutique ?',
        description: 'Donnez-nous le nom de votre entreprise ou boutique',
        type: 'text',
        placeholder: 'Ex: Ma Super Boutique',
        value: '',
        error: '',
        key: 'shop_name'
    },
    {
        title: 'Quel type de business avez-vous ?',
        description: 'Sélectionnez le type qui correspond le mieux à votre activité',
        type: 'card',
        placeholder: 'Sélectionnez un type',
        value: '',
        error: '',
        key: 'business_type',
        options: [
            { value: 'retail', label: 'Commerce de détail', description: 'Vente directe aux consommateurs' },
            { value: 'ecommerce', label: 'E-commerce', description: 'Vente en ligne' },
            { value: 'wholesale', label: 'Commerce de gros', description: 'Vente en gros aux professionnels' },
            { value: 'service', label: 'Service', description: 'Prestation de services' },
            { value: 'restaurant', label: 'Restaurant / Café', description: 'Restauration et hôtellerie' },
            { value: 'other', label: 'Autre', description: 'Autre type d\'activité' }
        ]
    }
]);

const form = ref({
    saas_usage: '',
    shop_name: '',
    business_type: '',
    sector: 'other', // Valeur par défaut
    company_size: 'small', // Valeur par défaut
    invitation_token: null,
    name: '',
    phone: '',
    password: '',
    password_confirmation: '',
});

const fieldErrors = ref({
    name: '',
    phone: '',
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const currentQuestion = computed(() => questions.value[currentQuestionIndex.value]);

const isCurrentQuestionValid = computed(() => {
    const question = currentQuestion.value;
    if (question.type === 'text') {
        return question.value.trim().length >= 2;
    } else if (question.type === 'select' || question.type === 'card') {
        return question.value !== '';
    }
    return false;
});

const selectOption = (value) => {
    currentQuestion.value.value = value;
    currentQuestion.value.error = '';
};

const handleNextQuestion = () => {
    const question = currentQuestion.value;

    // Validation
    if (question.type === 'text' && question.value.trim().length < 2) {
        question.error = 'Ce champ doit contenir au moins 2 caractères';
        return;
    }

    if ((question.type === 'select' || question.type === 'card') && question.value === '') {
        question.error = 'Veuillez faire une sélection';
        return;
    }

    // Sauvegarder la valeur dans le formulaire
    form.value[question.key] = question.value;
    question.error = '';

    // Passer à la question suivante ou afficher le formulaire
    if (currentQuestionIndex.value < questions.value.length - 1) {
        currentQuestionIndex.value++;
    } else {
        // Toutes les questions sont répondues, passer au formulaire d'inscription
        showQuestions.value = false;
    }
};

const previousQuestion = () => {
    if (currentQuestionIndex.value > 0) {
        currentQuestionIndex.value--;
    }
};

// Validation d'un seul champ (au blur) pour ne pas mettre les autres en rouge
const validateField = (field) => {
    fieldErrors.value[field] = '';
    if (field === 'name') {
        if (!form.value.name.trim()) {
            fieldErrors.value.name = 'Le nom complet est requis';
        } else if (form.value.name.length < 2) {
            fieldErrors.value.name = 'Le nom doit contenir au moins 2 caractères';
        }
    } else if (field === 'phone') {
        const phoneDigits = form.value.phone.replace(/\D/g, '');
        if (!form.value.phone.trim()) {
            fieldErrors.value.phone = 'Le numéro de téléphone est requis';
        } else if (phoneDigits.length < 8 || phoneDigits.length > 15) {
            fieldErrors.value.phone = 'Le numéro doit contenir entre 8 et 15 chiffres';
        }
    } else if (field === 'password') {
        if (!form.value.password) {
            fieldErrors.value.password = 'Le mot de passe est requis';
        } else if (form.value.password.length < 8) {
            fieldErrors.value.password = 'Le mot de passe doit contenir au moins 8 caractères';
        }
    } else if (field === 'password_confirmation') {
        if (!form.value.password_confirmation) {
            fieldErrors.value.password_confirmation = 'La confirmation du mot de passe est requise';
        } else if (form.value.password !== form.value.password_confirmation) {
            fieldErrors.value.password_confirmation = 'Les mots de passe ne correspondent pas';
        }
    }
};

// Validation étape 2 (tous les champs, au submit)
const validateStep2 = () => {
    fieldErrors.value.name = '';
    fieldErrors.value.phone = '';
    fieldErrors.value.password = '';
    fieldErrors.value.password_confirmation = '';

    let isValid = true;

    if (!form.value.name.trim()) {
        fieldErrors.value.name = 'Le nom complet est requis';
        isValid = false;
    } else if (form.value.name.length < 2) {
        fieldErrors.value.name = 'Le nom doit contenir au moins 2 caractères';
        isValid = false;
    }

    // Validation du téléphone (avec ou sans indicatif)
    const phoneDigits = form.value.phone.replace(/\D/g, '');
    if (!form.value.phone.trim()) {
        fieldErrors.value.phone = 'Le numéro de téléphone est requis';
        isValid = false;
    } else if (phoneDigits.length < 8 || phoneDigits.length > 15) {
        fieldErrors.value.phone = 'Le numéro doit contenir entre 8 et 15 chiffres';
        isValid = false;
    }

    if (!form.value.password) {
        fieldErrors.value.password = 'Le mot de passe est requis';
        isValid = false;
    } else if (form.value.password.length < 8) {
        fieldErrors.value.password = 'Le mot de passe doit contenir au moins 8 caractères';
        isValid = false;
    }

    if (!form.value.password_confirmation) {
        fieldErrors.value.password_confirmation = 'La confirmation du mot de passe est requise';
        isValid = false;
    } else if (form.value.password !== form.value.password_confirmation) {
        fieldErrors.value.password_confirmation = 'Les mots de passe ne correspondent pas';
        isValid = false;
    }

    return isValid;
};

const isStep2Valid = computed(() => {
    const phoneDigits = form.value.phone.replace(/\D/g, '');
    return form.value.name.trim().length >= 2 &&
           phoneDigits.length >= 8 &&
           form.value.password.length >= 8 &&
           form.value.password === form.value.password_confirmation;
});

// Fonctions pour obtenir les labels des valeurs sélectionnées
const getSaasUsageLabel = (value) => {
    const question = questions.value.find(q => q.key === 'saas_usage');
    if (!question || !value) return '';
    const option = question.options.find(opt => opt.value === value);
    return option ? option.label : '';
};

const getBusinessTypeLabel = (value) => {
    const question = questions.value.find(q => q.key === 'business_type');
    if (!question || !value) return '';
    const option = question.options.find(opt => opt.value === value);
    return option ? option.label : '';
};

const getSectorLabel = (value) => {
    const question = questions.value.find(q => q.key === 'sector');
    if (!question || !value) return '';
    const option = question.options.find(opt => opt.value === value);
    return option ? option.label : '';
};

const getCompanySizeLabel = (value) => {
    const question = questions.value.find(q => q.key === 'company_size');
    if (!question || !value) return '';
    const option = question.options.find(opt => opt.value === value);
    return option ? option.label : '';
};

const loadInvitation = async (token) => {
    try {
        const response = await invitationService.verify(token);
        invitation.value = response.invitation;
        invitationToken.value = token;
        isInvited.value = true;
        showQuestions.value = false; // Passer directement au formulaire d'inscription

        // Pré-remplir le nom de la boutique et autres champs avec valeurs par défaut
        form.value.shop_name = response.invitation.shop_name;
        form.value.invitation_token = token;
        form.value.saas_usage = 'autre';
        form.value.business_type = 'other';
    } catch (error) {
        console.error('Erreur lors du chargement de l\'invitation:', error);
        alert('Invitation invalide ou expirée');
        // Rediriger vers l'inscription normale
        isInvited.value = false;
    }
};

const handleRegister = async () => {
    if (!validateStep2()) {
        return;
    }

    try {
        // Préparer les données d'inscription
        const registerData = { ...form.value };

        // Si ce n'est PAS une invitation, supprimer le champ invitation_token
        if (!isInvited.value || !invitationToken.value) {
            delete registerData.invitation_token;
        } else {
            // Si c'est une invitation, s'assurer que le token est bien présent
            registerData.invitation_token = invitationToken.value;
        }

        await register(registerData);
        router.push('/dashboard');
    } catch (err) {
        if (err.response?.status === 422 && err.response?.data?.errors) {
            const errors = err.response.data.errors;
            if (errors.name) fieldErrors.value.name = errors.name[0];
            if (errors.phone) fieldErrors.value.phone = errors.phone[0];
            if (errors.password) fieldErrors.value.password = errors.password[0];
            if (errors.saas_usage && !isInvited.value) {
                showQuestions.value = true;
                const saasUsageIndex = questions.value.findIndex(q => q.key === 'saas_usage');
                if (saasUsageIndex !== -1) {
                    currentQuestionIndex.value = saasUsageIndex;
                    questions.value[saasUsageIndex].error = errors.saas_usage[0];
                }
            } else if (errors.shop_name && !isInvited.value) {
                // Retourner aux questions si erreur sur les champs de questions (seulement si pas d'invitation)
                showQuestions.value = true;
                const shopNameIndex = questions.value.findIndex(q => q.key === 'shop_name');
                if (shopNameIndex !== -1) {
                    currentQuestionIndex.value = shopNameIndex;
                    questions.value[shopNameIndex].error = errors.shop_name[0];
                }
            }
        }
    }
};

onMounted(async () => {
    // Vérifier si l'utilisateur vient de la page Tarifs (pour notification sur le dashboard)
    if (route.query.from === 'pricing') {
        localStorage.setItem('signup_from_pricing', '1');
        if (route.query.plan) {
            localStorage.setItem('signup_plan', route.query.plan);
        }
    }

    // Vérifier si un token d'invitation est présent dans l'URL
    const token = route.query.token;
    if (token) {
        await loadInvitation(token);
    }
});
</script>

<style scoped>
.slide-enter-active,
.slide-leave-active {
    transition: all 0.4s cubic-bezier(0.55, 0.085, 0.68, 0.53);
}

.slide-enter-from {
    opacity: 0;
    transform: translateX(30px);
}

.slide-leave-to {
    opacity: 0;
    transform: translateX(-30px);
}

/* Styles personnalisés pour le select */
.custom-select {
    background-image: none;
    padding-right: 3.5rem;
}

.custom-select:focus {
    outline: none;
    box-shadow: 0 0 0 4px rgba(234, 179, 8, 0.3);
}

.custom-select:hover {
    background-color: #fefce8;
}

.custom-select option {
    padding: 0.75rem;
    background-color: white;
    color: black;
    font-weight: 500;
}

.custom-select option:checked {
    background-color: #fefce8;
    color: black;
}

.custom-select option:hover {
    background-color: #fefce8;
}

/* Pour les navigateurs WebKit (Chrome, Safari, Edge) */
.custom-select::-webkit-scrollbar {
    width: 12px;
}

.custom-select::-webkit-scrollbar-track {
    background: #f3f4f6;
    border-radius: 6px;
    border: 2px solid black;
}

.custom-select::-webkit-scrollbar-thumb {
    background: #000;
    border-radius: 4px;
    border: 2px solid #f3f4f6;
}

.custom-select::-webkit-scrollbar-thumb:hover {
    background: #1f2937;
}
</style>
