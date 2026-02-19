import { createRouter, createWebHistory } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import About from '../pages/About.vue';
import Categories from '../pages/Categories.vue';
import Faq from '../pages/Faq.vue';
import Client from '../pages/Client.vue';
import CreateProduct from '../pages/CreateProduct.vue';
import Dashboard from '../pages/Dashboard.vue';
import EditProduct from '../pages/EditProduct.vue';
import EntreeStock from '../pages/EntreeStock.vue';
import RavitaillementDetails from '../pages/RavitaillementDetails.vue';
import Home from '../pages/Home.vue';
import Inventaire from '../pages/Inventaire.vue';
import Login from '../pages/Login.vue';
import Parametres from '../pages/Parametres.vue';
import FormatImpression from '../pages/FormatImpression.vue';
import ProductMovements from '../pages/ProductMovements.vue';
import Products from '../pages/Products.vue';
import Rapports from '../pages/Rapports.vue';
import Register from '../pages/Register.vue';
import Invitation from '../pages/Invitation.vue';
import SaleDetails from '../pages/SaleDetails.vue';
import SalesList from '../pages/SalesList.vue';
import ShowProduct from '../pages/ShowProduct.vue';
import Paiement from '../pages/Paiement.vue';
import Subscription from '../pages/Subscription.vue';
import Team from '../pages/Team.vue';
import VenteClient from '../pages/VenteClient.vue';
import Facturations from '../pages/Facturations.vue';

const routes = [
    {
        path: '/',
        name: 'home',
        component: Home
    },
    {
        path: '/about',
        name: 'about',
        component: About
    },
    {
        path: '/faq',
        name: 'faq',
        component: Faq
    },
    {
        path: '/login',
        name: 'login',
        component: Login,
        meta: { requiresGuest: true }
    },
    {
        path: '/invitation/:token',
        name: 'invitation',
        component: Invitation,
        meta: { requiresGuest: true }
    },
    {
        path: '/register',
        name: 'register',
        component: Register,
        meta: { requiresGuest: true }
    },
    {
        path: '/dashboard',
        name: 'dashboard',
        component: Dashboard,
        meta: { requiresAuth: true }
    },
    {
        path: '/products',
        name: 'products',
        component: Products,
        meta: { requiresAuth: true }
    },
    {
        path: '/products/create',
        name: 'create-product',
        component: CreateProduct,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/products/:id',
        name: 'show-product',
        component: ShowProduct,
        meta: { requiresAuth: true }
    },
    {
        path: '/products/:id/edit',
        name: 'edit-product',
        component: EditProduct,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/sales',
        name: 'sales-list',
        component: SalesList,
        meta: { requiresAuth: true }
    },
    {
        path: '/sales/:id',
        name: 'sale-details',
        component: SaleDetails,
        meta: { requiresAuth: true }
    },
    {
        path: '/categories',
        name: 'categories',
        component: Categories,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/team',
        name: 'team',
        component: Team,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/clients',
        name: 'clients',
        component: Client,
        meta: { requiresAuth: true }
    },
    {
        path: '/product-movements',
        name: 'product-movements',
        component: ProductMovements,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/product-movements/vente-client',
        name: 'vente-client',
        component: VenteClient,
        meta: { requiresAuth: true }
    },
    {
        path: '/product-movements/entree',
        name: 'entree-stock',
        component: EntreeStock,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/product-movements/entree/:id',
        name: 'ravitaillement-details',
        component: RavitaillementDetails,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/product-movements/inventaire',
        name: 'inventaire',
        component: Inventaire,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/rapports',
        name: 'rapports',
        component: Rapports,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/parametres',
        name: 'parametres',
        component: Parametres,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/format-impression',
        name: 'format-impression',
        component: FormatImpression,
        meta: { requiresAuth: true, requiresAdminOrManager: true }
    },
    {
        path: '/subscription',
        name: 'subscription',
        component: Subscription,
        meta: { requiresAuth: true }
    },
    {
        path: '/paiement',
        name: 'paiement',
        component: Paiement,
        meta: { requiresAuth: true }
    },
    {
        path: '/facturations',
        name: 'facturations',
        component: Facturations,
        meta: { requiresAuth: true }
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

// Garde de navigation
router.beforeEach(async (to, from, next) => {
    const { isAuthenticated, fetchUser } = useAuth();

    // Tenter de récupérer l'utilisateur si on a un token
    if (!isAuthenticated.value) {
        try {
            await fetchUser();
        } catch (error) {
            // L'utilisateur n'est pas authentifié
        }
    }

    // Vérifier si la route nécessite une authentification
    if (to.meta.requiresAuth && !isAuthenticated.value) {
        next({ name: 'login', query: { redirect: to.fullPath } });
        return;
    }

    // Vérifier si la route nécessite d'être un invité (non authentifié)
    if (to.meta.requiresGuest && isAuthenticated.value) {
        next({ name: 'dashboard' });
        return;
    }

    // Facturier : accès uniquement à dashboard, ventes, clients, consultation produits
    if (to.meta.requiresAdminOrManager) {
        const { user } = useAuth();
        if (user.value?.role === 'facturier') {
            next({ name: 'dashboard' });
            return;
        }
    }

    next();
});

export default router;
