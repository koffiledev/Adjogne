import { computed } from 'vue';
import { useAuth } from './useAuth';

/**
 * Rôles : admin (propriétaire), manager (accès tout sauf modifier la boutique), facturier (ventes, clients, consulter produits)
 */
export function useRole() {
    const { user } = useAuth();

    const role = computed(() => user.value?.role || 'membre');

    const isAdmin = computed(() => role.value === 'admin');
    const isManager = computed(() => role.value === 'manager');
    const isFacturier = computed(() => role.value === 'facturier');

    /** Seul l'admin peut modifier les paramètres de la boutique */
    const canEditBoutique = computed(() => isAdmin.value);

    /** Admin et manager peuvent gérer produits (créer, modifier, supprimer) */
    const canManageProducts = computed(() => isAdmin.value || isManager.value);

    /** Seul le propriétaire de la boutique (admin) peut voir le stock */
    const canSeeStock = computed(() => isAdmin.value);

    /** Admin et manager : catégories, mouvements, équipe, rapports */
    const canAccessCategories = computed(() => isAdmin.value || isManager.value);
    const canAccessMovements = computed(() => isAdmin.value || isManager.value);
    const canAccessTeam = computed(() => isAdmin.value || isManager.value);
    const canAccessRapports = computed(() => isAdmin.value || isManager.value);

    /** Facturier ne voit pas la page Paramètres (profil + mot de passe visibles pour admin/manager) */
    const canAccessParametres = computed(() => isAdmin.value || isManager.value);

    const roleLabel = computed(() => {
        const labels = { admin: 'Administrateur', manager: 'Manager', facturier: 'Facturier' };
        return labels[role.value] || role.value;
    });

    return {
        role,
        isAdmin,
        isManager,
        isFacturier,
        canEditBoutique,
        canManageProducts,
        canSeeStock,
        canAccessCategories,
        canAccessMovements,
        canAccessTeam,
        canAccessRapports,
        canAccessParametres,
        roleLabel,
    };
}
