<template>
    <div class="flex min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200 overflow-x-hidden w-full">
        <!-- Overlay pour mobile -->
        <div
            v-if="sidebarOpen"
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-black/30 backdrop-blur-sm z-30 lg:hidden transition-opacity duration-200"
        ></div>

        <Sidebar :is-open="sidebarOpen" :collapsed="sidebarCollapsed" @close="sidebarOpen = false" @update:collapsed="sidebarCollapsed = $event" />

        <!-- Contenu principal -->
        <div
            class="flex-1 p-3 sm:p-4 md:p-6 lg:p-8 transition-all duration-300 min-w-0 w-full overflow-x-hidden"
            :class="sidebarCollapsed ? 'lg:ml-[5.5rem]' : 'lg:ml-72'"
        >
            <!-- Bouton pour ouvrir la sidebar sur mobile (quand elle est fermée) -->
            <button
                v-if="!sidebarOpen"
                @click="sidebarOpen = true"
                class="lg:hidden fixed bottom-4 left-4 z-50 p-3 rounded-lg border-2 border-black dark:border-gray-500 bg-yellow-400 dark:bg-yellow-500 text-black dark:text-gray-900 hover:bg-yellow-500 dark:hover:bg-yellow-400 transition-colors shadow-lg"
                aria-label="Ouvrir le menu"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="max-w-7xl mx-auto w-full">
                <!-- Message de paiement en attente de confirmation -->
                <div v-if="hasPendingPayment" class="mb-4 sm:mb-6 rounded-xl bg-amber-50 dark:bg-amber-900/20 border-2 border-amber-400 dark:border-amber-500 p-4 sm:p-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-base sm:text-lg font-bold text-amber-800 dark:text-amber-200 mb-1">Confirmation de paiement en attente</h3>
                            <p class="text-sm text-amber-700 dark:text-amber-300">
                                Votre paiement est en attente de confirmation par l'équipe administrative du site. 
                                Vous pouvez utiliser toutes les fonctionnalités de votre abonnement, mais la confirmation finale est nécessaire.
                            </p>
                        </div>
                        <button
                            @click="dismissPendingPayment"
                            class="flex-shrink-0 p-1 rounded-lg hover:bg-amber-100 dark:hover:bg-amber-800/50 transition-colors"
                            aria-label="Fermer"
                        >
                            <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch, computed } from 'vue';
import { useRoute } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { paymentService } from '../services/api';
import Sidebar from './Sidebar.vue';

const sidebarOpen = ref(false);
const sidebarCollapsed = ref(false);
const route = useRoute();
const { user, isAuthenticated } = useAuth();
const hasPendingPayment = ref(false);
const pendingPaymentDismissed = ref(false);

// Vérifier si le message a déjà été fermé (une seule fois)
const getPendingPaymentDismissedKey = () => {
    if (!user.value || !user.value.id) return null;
    return `pending_payment_dismissed_${user.value.id}`;
};

const isPendingPaymentDismissed = () => {
    if (!isAuthenticated.value || !user.value || !user.value.id) return false;
    const key = getPendingPaymentDismissedKey();
    if (!key) return false;
    return localStorage.getItem(key) === 'true';
};

const markPendingPaymentAsDismissed = () => {
    const key = getPendingPaymentDismissedKey();
    if (key) {
        localStorage.setItem(key, 'true');
    }
};

// Fermer la sidebar lors du changement de route sur mobile
watch(() => route.path, () => {
    if (window.innerWidth < 1024) {
        sidebarOpen.value = false;
    }
});

// Fermer la sidebar si on redimensionne vers desktop
const handleResize = () => {
    if (window.innerWidth >= 1024) {
        sidebarOpen.value = false;
    }
};

// Vérifier les paiements en attente
const checkPendingPayments = async () => {
    if (!isAuthenticated.value || pendingPaymentDismissed.value || isPendingPaymentDismissed()) return;
    
    try {
        const response = await paymentService.getPending();
        hasPendingPayment.value = response.has_pending;
    } catch (error) {
        // Ignorer les erreurs silencieusement
        console.error('Erreur lors de la vérification des paiements en attente:', error);
    }
};

// Fermer le message de paiement en attente
const dismissPendingPayment = () => {
    hasPendingPayment.value = false;
    pendingPaymentDismissed.value = true;
    markPendingPaymentAsDismissed();
};

onMounted(() => {
    window.addEventListener('resize', handleResize);
    if (isAuthenticated.value && !isPendingPaymentDismissed()) {
        checkPendingPayments();
    }
});

// Re-vérifier quand l'utilisateur change
watch(isAuthenticated, (newVal) => {
    if (newVal && !pendingPaymentDismissed.value && !isPendingPaymentDismissed()) {
        checkPendingPayments();
    } else {
        hasPendingPayment.value = false;
    }
});

// Re-vérifier quand l'utilisateur change (pour mettre à jour la clé localStorage)
watch(() => user.value?.id, () => {
    if (isAuthenticated.value && !isPendingPaymentDismissed()) {
        checkPendingPayments();
    } else {
        hasPendingPayment.value = false;
    }
});

onUnmounted(() => {
    window.removeEventListener('resize', handleResize);
});
</script>
