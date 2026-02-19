import axios from 'axios';

// Configuration de base d'axios
const apiClient = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
    withCredentials: true,
});

// Intercepteur pour les requêtes
apiClient.interceptors.request.use(
    (config) => {
        // Ajouter le token CSRF si disponible
        const token = document.querySelector('meta[name="csrf-token"]');
        if (token) {
            config.headers['X-CSRF-TOKEN'] = token.getAttribute('content');
        }

        // Ajouter le token d'authentification si disponible
        const authToken = localStorage.getItem('auth_token');
        if (authToken) {
            config.headers['Authorization'] = `Bearer ${authToken}`;
        }

        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Intercepteur pour les réponses
apiClient.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            // Supprimer le token invalide
            localStorage.removeItem('auth_token');
            // Rediriger vers la page de connexion si non authentifié
            if (window.location.pathname !== '/login' && window.location.pathname !== '/register') {
                window.location.href = '/login';
            }
        }
        return Promise.reject(error);
    }
);

// Services API
export const authService = {
    async login(credentials) {
        const response = await apiClient.post('/login', credentials);
        return response.data;
    },

    async register(userData) {
        const response = await apiClient.post('/register', userData);
        return response.data;
    },

    async logout() {
        const response = await apiClient.post('/logout');
        return response.data;
    },

    async getUser() {
        const response = await apiClient.get('/user');
        return response.data;
    },
};

export const userService = {
    async getAll() {
        const response = await apiClient.get('/users');
        return response.data;
    },

    async getById(id) {
        const response = await apiClient.get(`/users/${id}`);
        return response.data;
    },

    async update(id, data) {
        const response = await apiClient.put(`/users/${id}`, data);
        return response.data;
    },

    async delete(id) {
        const response = await apiClient.delete(`/users/${id}`);
        return response.data;
    },
};

export const productService = {
    async getAll() {
        const response = await apiClient.get('/products');
        return response.data;
    },

    async getById(id) {
        const response = await apiClient.get(`/products/${id}`);
        return response.data;
    },

    async create(data) {
        // Si data est un FormData, changer les headers
        const config = {};
        if (data instanceof FormData) {
            config.headers = {
                'Content-Type': 'multipart/form-data',
            };
        }
        const response = await apiClient.post('/products', data, config);
        return response.data;
    },

    async update(id, data) {
        // Si data est un FormData, changer les headers
        const config = {};
        if (data instanceof FormData) {
            config.headers = {
                'Content-Type': 'multipart/form-data',
            };
        }
        const response = await apiClient.put(`/products/${id}`, data, config);
        return response.data;
    },

    async delete(id) {
        const response = await apiClient.delete(`/products/${id}`);
        return response.data;
    },
};

export const categoryService = {
    async getAll() {
        const response = await apiClient.get('/categories');
        return response.data;
    },

    async getById(id) {
        const response = await apiClient.get(`/categories/${id}`);
        return response.data;
    },

    async create(data) {
        const response = await apiClient.post('/categories', data);
        return response.data;
    },

    async update(id, data) {
        const response = await apiClient.put(`/categories/${id}`, data);
        return response.data;
    },

    async delete(id) {
        const response = await apiClient.delete(`/categories/${id}`);
        return response.data;
    },
};

export const clientService = {
    async getAll(search = '') {
        const params = search ? `?search=${encodeURIComponent(search)}` : '';
        const response = await apiClient.get(`/clients${params}`);
        return response.data;
    },

    async getById(id) {
        const response = await apiClient.get(`/clients/${id}`);
        return response.data;
    },

    async create(data) {
        const response = await apiClient.post('/clients', data);
        return response.data;
    },

    async update(id, data) {
        const response = await apiClient.put(`/clients/${id}`, data);
        return response.data;
    },

    async delete(id) {
        const response = await apiClient.delete(`/clients/${id}`);
        return response.data;
    },
};

export const productMovementService = {
    async getAll(filters = {}) {
        const params = new URLSearchParams();
        Object.keys(filters).forEach(key => {
            if (filters[key]) {
                params.append(key, filters[key]);
            }
        });
        const queryString = params.toString();
        const url = `/product-movements${queryString ? '?' + queryString : ''}`;
        const response = await apiClient.get(url);
        return response.data;
    },

    async getById(id) {
        const response = await apiClient.get(`/product-movements/${id}`);
        return response.data;
    },

    async create(data) {
        const response = await apiClient.post('/product-movements', data);
        return response.data;
    },

    async delete(id) {
        const response = await apiClient.delete(`/product-movements/${id}`);
        return response.data;
    },
};

export const saleService = {
    async getAll(filters = {}) {
        const params = new URLSearchParams();
        Object.keys(filters).forEach(key => {
            if (filters[key]) {
                params.append(key, filters[key]);
            }
        });
        const queryString = params.toString();
        const url = `/sales${queryString ? '?' + queryString : ''}`;
        const response = await apiClient.get(url);
        return response.data;
    },

    async getById(id) {
        const response = await apiClient.get(`/sales/${id}`);
        return response.data;
    },

    async create(data) {
        const response = await apiClient.post('/sales', data);
        return response.data;
    },
};

export const invitationService = {
    async getAll() {
        const response = await apiClient.get('/invitations');
        return response.data;
    },

    async create(data) {
        const response = await apiClient.post('/invitations', data);
        return response.data;
    },

    async verify(token) {
        const response = await apiClient.get(`/invitations/verify/${token}`);
        return response.data;
    },

    async delete(id) {
        const response = await apiClient.delete(`/invitations/${id}`);
        return response.data;
    },
};

export const permissionService = {
    async getByUserId(userId) {
        const response = await apiClient.get(`/users/${userId}/permissions`);
        return response.data;
    },

    async update(userId, permissions) {
        const response = await apiClient.put(`/users/${userId}/permissions`, { permissions });
        return response.data;
    },
};

export const paymentService = {
    /** Récupérer toutes les facturations de l'utilisateur. */
    async getAll() {
        const response = await apiClient.get('/payments');
        return response.data;
    },
    /** Initialiser un paiement Mobile Money (PayGateGlobal). Retourne { payment_url, transaction_id }. */
    async init(plan) {
        const response = await apiClient.post('/payments/init', { plan });
        return response.data;
    },
    /** Vérifier le statut d'un paiement (après retour du guichet). */
    async check(transactionId) {
        const response = await apiClient.get('/payments/check', { params: { transaction_id: transactionId } });
        return response;
    },
    /** Récupérer les paiements en attente de confirmation. */
    async getPending() {
        const response = await apiClient.get('/payments/pending');
        return response.data;
    },
    /** Soumettre un paiement avec référence Mobile Money et capture d'écran. */
    async submit(formData) {
        const config = {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        };
        const response = await apiClient.post('/payments/submit', formData, config);
        return response.data;
    },
    /** Confirmer un paiement soumis (admin uniquement). */
    async confirm(transactionId) {
        const response = await apiClient.post(`/payments/${transactionId}/confirm`);
        return response.data;
    },
};

export default apiClient;
