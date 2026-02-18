import { ref, computed } from 'vue';
import { authService } from '../services/api';

const user = ref(null);
const loading = ref(false);
const error = ref(null);

export function useAuth() {
    const isAuthenticated = computed(() => !!user.value);

    const login = async (credentials) => {
        loading.value = true;
        error.value = null;
        try {
            const response = await authService.login(credentials);
            user.value = response.user;
            // Stocker le token
            if (response.token) {
                localStorage.setItem('auth_token', response.token);
            }
            return response;
        } catch (err) {
            error.value = err.response?.data?.message || err.response?.data?.errors?.phone?.[0] || 'Erreur de connexion';
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const register = async (userData) => {
        loading.value = true;
        error.value = null;
        try {
            const response = await authService.register(userData);
            user.value = response.user;
            // Stocker le token
            if (response.token) {
                localStorage.setItem('auth_token', response.token);
            }
            return response;
        } catch (err) {
            // Gérer les erreurs de validation Laravel
            if (err.response?.status === 422 && err.response?.data?.errors) {
                const errors = err.response.data.errors;
                // Construire un message d'erreur avec tous les champs en erreur
                const errorMessages = [];
                // Parcourir tous les champs en erreur
                Object.keys(errors).forEach(field => {
                    const fieldLabels = {
                        'name': 'Nom',
                        'phone': 'Téléphone',
                        'password': 'Mot de passe',
                        'password_confirmation': 'Confirmation',
                        'saas_usage': 'Usage SaaS',
                        'shop_name': 'Nom boutique',
                        'business_type': 'Type business',
                        'sector': 'Secteur',
                        'company_size': 'Taille entreprise',
                        'invitation_token': 'Invitation',
                    };
                    const label = fieldLabels[field] || field;
                    errorMessages.push(`${label}: ${errors[field][0]}`);
                });
                error.value = errorMessages.length > 0 ? errorMessages.join('. ') : 'Erreur de validation';
            } else if (err.response?.status === 500) {
                // Erreur serveur - afficher le message détaillé si disponible
                const errorMessage = err.response?.data?.message || err.response?.data?.error || 'Erreur serveur. Veuillez réessayer.';
                error.value = errorMessage;
                console.error('Erreur serveur lors de l\'inscription:', err.response?.data);
            } else {
                error.value = err.response?.data?.message || err.message || 'Erreur d\'inscription. Veuillez réessayer.';
                console.error('Erreur lors de l\'inscription:', err);
            }
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const logout = async () => {
        loading.value = true;
        try {
            await authService.logout();
            user.value = null;
            // Supprimer le token
            localStorage.removeItem('auth_token');
        } catch (err) {
            error.value = err.response?.data?.message || 'Erreur de déconnexion';
            // Supprimer le token même en cas d'erreur
            localStorage.removeItem('auth_token');
            user.value = null;
        } finally {
            loading.value = false;
        }
    };

    const fetchUser = async () => {
        // Ne pas faire de requête si on n'a pas de token
        const token = localStorage.getItem('auth_token');
        if (!token) {
            user.value = null;
            return null;
        }

        loading.value = true;
        try {
            const response = await authService.getUser();
            user.value = response;
            return response;
        } catch (err) {
            user.value = null;
            // Supprimer le token invalide
            localStorage.removeItem('auth_token');
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        user: computed(() => user.value),
        isAuthenticated,
        loading: computed(() => loading.value),
        error: computed(() => error.value),
        login,
        register,
        logout,
        fetchUser,
    };
}
