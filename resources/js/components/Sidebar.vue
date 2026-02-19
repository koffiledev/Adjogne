<template>
    <aside
        :class="[
            'sidebar-aside bg-white dark:bg-gray-800 border-r-2 border-black dark:border-gray-700 shadow-lg fixed left-0 top-0 h-screen z-40 transition-all duration-300 flex flex-col overflow-x-hidden',
            isOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
            collapsed ? 'lg:w-[5.5rem] sidebar-collapsed' : 'w-72'
        ]"
    >
        <div class="sidebar-inner flex flex-col h-full">
            <!-- En-tête : logo + fermer (mobile) -->
            <div class="sidebar-header flex-shrink-0 flex items-center justify-between gap-2 p-5 border-b border-gray-200 dark:border-gray-600 lg:border-0">
                <router-link to="/dashboard" @click="$emit('close')" class="flex items-center min-w-0">
                    <h2 v-if="!collapsed" class="text-2xl font-black whitespace-nowrap truncate"><span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span></h2>
                    <span v-else class="sidebar-logo-collapsed text-2xl font-black text-yellow-500 dark:text-yellow-400 mx-auto" title="Adjogne">A</span>
                </router-link>
                <button
                    v-if="!collapsed"
                    @click="$emit('close')"
                    class="lg:hidden p-2.5 rounded-lg border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-yellow-400 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors flex-shrink-0"
                    aria-label="Fermer le menu"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="sidebar-nav flex-1 overflow-y-auto py-4 px-4 min-h-0 space-y-2">
                <router-link
                    to="/dashboard"
                    @click="$emit('close')"
                    :title="collapsed ? 'Tableau de bord' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="nav-label">Tableau de bord</span>
                </router-link>

                <router-link
                    to="/products"
                    @click="$emit('close')"
                    :title="collapsed ? 'Produits' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span class="nav-label">Produits</span>
                </router-link>

                <router-link
                    to="/sales"
                    @click="$emit('close')"
                    :title="collapsed ? 'Ventes' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span class="nav-label">Ventes</span>
                </router-link>

                <router-link
                    to="/product-movements/vente-client"
                    @click="$emit('close')"
                    :title="collapsed ? 'Vente client' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="nav-label">Vente client</span>
                </router-link>

                <router-link
                    v-if="canAccessMovements"
                    to="/product-movements/entree"
                    @click="$emit('close')"
                    :title="collapsed ? 'Ravitaillement' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span class="nav-label">Ravitaillement</span>
                </router-link>

                <router-link
                    v-if="canAccessMovements"
                    to="/product-movements/inventaire"
                    @click="$emit('close')"
                    :title="collapsed ? 'Inventaire' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <span class="nav-label">Inventaire</span>
                </router-link>

                <router-link
                    v-if="canAccessCategories"
                    to="/categories"
                    @click="$emit('close')"
                    :title="collapsed ? 'Catégories' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span class="nav-label">Catégories</span>
                </router-link>

                <router-link
                    v-if="canAccessTeam"
                    to="/team"
                    @click="$emit('close')"
                    :title="collapsed ? 'Équipe' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="nav-label">Équipe</span>
                </router-link>

                <router-link
                    to="/clients"
                    @click="$emit('close')"
                    :title="collapsed ? 'Clients' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="nav-label">Clients</span>
                </router-link>

                <router-link
                    v-if="canAccessRapports"
                    to="/rapports"
                    @click="$emit('close')"
                    :title="collapsed ? 'Rapports' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span class="nav-label">Rapports</span>
                </router-link>

                <router-link
                    to="/facturations"
                    @click="$emit('close')"
                    :title="collapsed ? 'Facturations' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="nav-label">Facturations</span>
                </router-link>

                <router-link
                    v-if="canAccessParametres"
                    to="/format-impression"
                    @click="$emit('close')"
                    :title="collapsed ? 'Format d\'impression' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span class="nav-label">Format d'impression</span>
                </router-link>

                <router-link
                    v-if="canAccessParametres"
                    to="/parametres"
                    @click="$emit('close')"
                    :title="collapsed ? 'Paramètres' : undefined"
                    class="nav-link"
                    active-class="!bg-yellow-400 dark:!bg-yellow-500 !text-black dark:!text-black"
                >
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="nav-label">Paramètres</span>
                </router-link>
            </nav>

            <div class="sidebar-footer flex-shrink-0 pt-2 px-3 pb-2 border-t-2 border-gray-200 dark:border-gray-600">
                <!-- Bouton pour choisir l'abonnement si la boutique n'a pas encore de plan -->
                <router-link
                    v-if="!user?.subscription_plan"
                    to="/subscription"
                    @click="$emit('close')"
                    :title="collapsed ? 'Abonnement' : undefined"
                    class="sidebar-footer-link w-full mb-2 flex items-center justify-center px-3 py-2 bg-yellow-400 dark:bg-yellow-500 text-black font-bold text-sm rounded-lg border-2 border-black dark:border-yellow-300 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200 relative"
                >
                    <span class="absolute -top-0.5 -right-0.5 flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-500 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-600"></span>
                    </span>
                    <svg class="w-4 h-4 mr-2 flex-shrink-0 sidebar-footer-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="sidebar-footer-text truncate text-xs">Abonnement</span>
                </router-link>

                <div class="sidebar-footer-user px-2 py-1.5 mb-2">
                    <p class="sidebar-footer-text text-xs font-semibold text-black dark:text-white mb-0.5 truncate">{{ user?.name }}</p>
                    <p class="sidebar-footer-text text-xs text-gray-600 dark:text-gray-400 truncate">{{ user?.phone }}</p>
                </div>
                <button
                    @click="handleLogout"
                    :title="collapsed ? 'Déconnexion' : undefined"
                    class="sidebar-footer-link w-full flex items-center justify-center px-3 py-2 bg-black dark:bg-gray-900 text-yellow-400 font-bold text-sm rounded-lg border-2 border-black dark:border-gray-700 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200"
                >
                    <svg class="w-4 h-4 mr-2 flex-shrink-0 sidebar-footer-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span class="sidebar-footer-text truncate text-xs">Déconnexion</span>
                </button>
            </div>

            <!-- Bouton pour rétracter / étendre la sidebar (desktop uniquement) -->
            <div class="hidden lg:flex mt-2 pt-2 border-t-2 border-black dark:border-gray-600 flex-shrink-0 justify-center">
                <button
                    @click="$emit('update:collapsed', !collapsed)"
                    class="p-2.5 rounded-lg border-2 border-black dark:border-gray-500 bg-white dark:bg-gray-700 text-black dark:text-yellow-400 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
                    :aria-label="collapsed ? 'Développer le menu' : 'Rétracter le menu'"
                >
                    <svg class="w-6 h-6 transition-transform" :class="collapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                    </svg>
                </button>
            </div>

            <!-- Bouton pour fermer la sidebar (mobile uniquement) -->
            <div class="lg:hidden mt-3 sm:mt-4 pt-3 sm:pt-4 border-t-2 border-black dark:border-gray-600 flex-shrink-0">
                <button
                    @click="$emit('close')"
                    class="w-full flex items-center justify-center px-4 sm:px-5 py-3 sm:py-3.5 bg-gray-100 dark:bg-gray-700 text-black dark:text-white font-bold text-sm sm:text-base rounded-lg sm:rounded-xl border-2 border-black dark:border-gray-600 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200"
                    aria-label="Fermer le menu"
                >
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 sm:mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span class="truncate">Fermer le menu</span>
                </button>
            </div>
        </div>
    </aside>
</template>

<script setup>
import { useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { useRole } from '../composables/useRole';

defineProps({
    isOpen: {
        type: Boolean,
        default: false
    },
    collapsed: {
        type: Boolean,
        default: false
    }
});

defineEmits(['close', 'update:collapsed']);

const router = useRouter();
const { user, logout } = useAuth();
const {
    canAccessCategories,
    canAccessMovements,
    canAccessTeam,
    canAccessRapports,
    canAccessParametres,
} = useRole();

const handleLogout = async () => {
    await logout();
    router.push('/');
};
</script>

<style scoped>
/* Padding du contenu : cohérent étendu / réduit */
.sidebar-inner {
    padding: 0;
}
@media (min-width: 1024px) {
    .sidebar-collapsed .sidebar-inner .sidebar-header {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    .sidebar-collapsed .sidebar-nav {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
    .sidebar-collapsed .sidebar-footer {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
}

/* Liens de navigation : style commun */
.nav-link {
    display: flex;
    align-items: center;
    width: 100%;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    font-weight: 700;
    color: rgb(0 0 0);
    background: rgb(255 255 255);
    border-radius: 0.75rem;
    border: 2px solid rgb(0 0 0);
    box-shadow: 3px 3px 0 0 rgb(0 0 0);
    transition: box-shadow 0.2s, transform 0.2s;
    text-decoration: none;
}
.nav-link:hover {
    box-shadow: 5px 5px 0 0 rgb(0 0 0);
    transform: translate(-1px, -1px);
}
.dark .nav-link {
    color: rgb(255 255 255);
    background: rgb(55 65 81);
    border-color: rgb(75 85 99);
    box-shadow: 3px 3px 0 0 rgba(255, 255, 255, 0.1);
}
.dark .nav-link:hover {
    box-shadow: 5px 5px 0 0 rgba(255, 255, 255, 0.15);
}
.nav-icon {
    width: 1.5rem;
    height: 1.5rem;
    margin-right: 1rem;
    flex-shrink: 0;
}
.nav-label {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Mode rétracté sur desktop (lg+) */
@media (min-width: 1024px) {
    .sidebar-collapsed .nav-link {
        justify-content: center;
        padding: 0.75rem;
        width: 3rem;
        margin-left: auto;
        margin-right: auto;
    }
    .sidebar-collapsed .nav-label,
    .sidebar-collapsed .sidebar-footer-text {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border-width: 0;
    }
    .sidebar-collapsed .nav-icon,
    .sidebar-collapsed .sidebar-footer-icon {
        margin-right: 0;
    }
    .sidebar-collapsed .sidebar-footer-link {
        justify-content: center;
        padding: 0.5rem;
        width: 2.5rem;
        margin-left: auto;
        margin-right: auto;
    }
    .sidebar-collapsed .sidebar-footer-user {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
        text-align: center;
    }
    .sidebar-collapsed .sidebar-header .flex.items-center {
        justify-content: center;
        width: 100%;
    }
}
</style>
