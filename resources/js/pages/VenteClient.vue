<template>
    <AppLayout>
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Ventes clients</h1>
                <p class="text-gray-700 dark:text-gray-300">Gérez toutes les ventes clients</p>
            </div>
        </div>

        <!-- Interface de vente avec deux colonnes -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Colonne 1 : Formulaire de vente -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Nouvelle vente</h2>

                <!-- Recherche et sélection du client -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-black dark:text-white mb-2">Rechercher un client *</label>
                    <input
                        v-model="clientSearch"
                        @input="searchClients"
                        type="text"
                        placeholder="Rechercher par nom, téléphone ou numéro client..."
                        class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400 mb-3"
                    />

                    <!-- Liste des clients trouvés -->
                    <div v-if="filteredClients.length > 0" class="max-h-40 overflow-y-auto border-2 border-gray-300 dark:border-gray-600 rounded-lg mb-3">
                        <button
                            v-for="client in filteredClients"
                            :key="client.id"
                            @click="selectClient(client)"
                            class="w-full px-4 py-2 text-left hover:bg-yellow-100 dark:hover:bg-gray-600 border-b border-gray-200 dark:border-gray-600 last:border-b-0 text-black dark:text-white transition-colors"
                        >
                            <div class="font-medium">{{ client.name }}</div>
                            <div class="text-sm text-gray-600">
                                {{ client.phone || 'Pas de téléphone' }}
                                <span v-if="client.client_number">| N°: {{ client.client_number }}</span>
                            </div>
                        </button>
                    </div>

                    <!-- Client sélectionné -->
                    <div v-if="selectedClient" class="bg-yellow-50 dark:bg-yellow-900/30 border-2 border-yellow-400 dark:border-yellow-500 rounded-lg p-3 mb-3">
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="font-bold text-black dark:text-white">{{ selectedClient.name }}</div>
                                <div class="text-sm text-gray-600 dark:text-gray-300">
                                    {{ selectedClient.phone || 'Pas de téléphone' }}
                                    <span v-if="selectedClient.client_number">| N°: {{ selectedClient.client_number }}</span>
                                </div>
                            </div>
                            <button
                                @click="clearClient"
                                class="text-red-600 hover:text-red-800 font-bold"
                            >
                                ✕
                            </button>
                        </div>
                    </div>

                    <!-- Formulaire pour nouveau client -->
                    <div v-if="!selectedClient" class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-bold text-black dark:text-white mb-2">Nom du client *</label>
                                <input
                                    v-model="newClient.name"
                                    type="text"
                                    placeholder="Nom complet"
                                    class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-black dark:text-white mb-2">Numéro client</label>
                                <input
                                    v-model="newClient.client_number"
                                    type="text"
                                    placeholder="Numéro unique (optionnel)"
                                    class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recherche et sélection du produit -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-black dark:text-white mb-2">Rechercher un produit *</label>
                    <input
                        v-model="productSearch"
                        @input="searchProducts"
                        type="text"
                        placeholder="Rechercher un produit..."
                        class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400 mb-3"
                    />

                    <!-- Liste des produits trouvés -->
                    <div v-if="filteredProducts.length > 0" class="max-h-40 overflow-y-auto border-2 border-gray-300 dark:border-gray-600 rounded-lg mb-3">
                        <button
                            v-for="product in filteredProducts"
                            :key="product.id"
                            @click="selectProduct(product)"
                            class="w-full px-4 py-2 text-left hover:bg-yellow-100 dark:hover:bg-gray-600 border-b border-gray-200 dark:border-gray-600 last:border-b-0 text-black dark:text-white transition-colors"
                        >
                            <div class="font-medium text-black dark:text-white">{{ product.name }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-300">
                                Prix:
                                <span v-if="product.price_min && product.price_max">
                                    {{ formatPrice(product.price_min) }} - {{ formatPrice(product.price_max) }}
                                </span>
                                <span v-else-if="product.price_min">
                                    {{ formatPrice(product.price_min) }}
                                </span>
                                <span v-else-if="product.price_max">
                                    {{ formatPrice(product.price_max) }}
                                </span>
                                <span v-else>Non défini</span>
                                | Stock: {{ product.stock }}
                            </div>
                        </button>
                    </div>

                    <!-- Produit sélectionné -->
                    <div v-if="selectedProduct" class="bg-yellow-50 dark:bg-yellow-900/30 border-2 border-yellow-400 dark:border-yellow-500 rounded-lg p-3 mb-3">
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="font-bold text-black dark:text-white">{{ selectedProduct.name }}</div>
                                <div class="text-sm text-gray-600 dark:text-gray-300">
                                    Stock disponible: {{ selectedProduct.stock }}
                                </div>
                            </div>
                            <button
                                @click="clearProduct"
                                class="text-red-600 hover:text-red-800 font-bold"
                            >
                                ✕
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Prix unitaire et quantité -->
                <div v-if="selectedProduct" class="mb-6 space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Prix unitaire *</label>

                        <!-- Affichage des prix min et max -->
                        <div v-if="selectedProduct.price_min && selectedProduct.price_max" class="mb-3 p-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 rounded-lg">
                            <div class="flex justify-between items-center text-sm">
                                <div>
                                    <span class="text-gray-600 dark:text-gray-300">Prix minimum:</span>
                                    <span class="font-bold text-green-600 ml-2">{{ formatPrice(selectedProduct.price_min) }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600 dark:text-gray-300">Prix maximum:</span>
                                    <span class="font-bold text-red-600 ml-2">{{ formatPrice(selectedProduct.price_max) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Slider pour choisir le prix dans l'intervalle -->
                        <div v-if="selectedProduct.price_min && selectedProduct.price_max" class="mb-3">
                            <input
                                v-model.number="cartItem.unitPrice"
                                type="range"
                                :min="selectedProduct.price_min"
                                :max="selectedProduct.price_max"
                                :step="priceStep"
                                class="w-full h-3 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-yellow-400"
                                :style="sliderStyle"
                            />
                            <div class="flex justify-between text-xs text-gray-600 dark:text-gray-400 mt-1">
                                <span>{{ formatPrice(selectedProduct.price_min) }}</span>
                                <span class="font-bold text-black dark:text-white">{{ formatPrice(cartItem.unitPrice || selectedProduct.price_min) }}</span>
                                <span>{{ formatPrice(selectedProduct.price_max) }}</span>
                            </div>
                        </div>

                        <!-- Input pour saisie manuelle -->
                        <input
                            v-model.number="cartItem.unitPrice"
                            type="number"
                            step="0.01"
                            :min="selectedProduct.price_min || 0"
                            :max="selectedProduct.price_max || undefined"
                            :placeholder="selectedProduct.price_min ? formatPrice(selectedProduct.price_min) : (selectedProduct.price_max ? formatPrice(selectedProduct.price_max) : '0.00')"
                            class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                        />
                        <p v-if="selectedProduct.price_min && selectedProduct.price_max" class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                            Choisissez un prix entre {{ formatPrice(selectedProduct.price_min) }} et {{ formatPrice(selectedProduct.price_max) }}
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Quantité *</label>
                        <input
                            v-model.number="cartItem.quantity"
                            type="number"
                            min="1"
                            :max="selectedProduct.stock"
                            required
                            class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                        />
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Stock disponible: {{ selectedProduct.stock }}</p>
                    </div>
                    <button
                        @click="addToCart"
                        :disabled="!canAddToCart"
                        class="w-full px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Ajouter au panier
                    </button>
                </div>
            </div>

            <!-- Colonne 2 : Panier -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Panier</h2>

                <div v-if="cart.length === 0" class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <p class="text-gray-600 dark:text-gray-300">Le panier est vide</p>
                </div>

                <div v-else>
                    <!-- Liste des articles du panier -->
                    <div class="space-y-3 mb-6">
                        <div
                            v-for="(item, index) in cart"
                            :key="index"
                            class="bg-gray-50 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 rounded-lg p-4"
                        >
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex-1">
                                    <h3 class="font-bold text-black dark:text-white mb-2">{{ item.productName }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                                        Prix unitaire: {{ formatPrice(item.unitPrice) }}
                                    </p>
                                    <p class="text-sm text-gray-600 mb-2">
                                        Sous-total: {{ formatPrice(item.quantity * item.unitPrice) }}
                                    </p>
                                </div>
                                <button
                                    @click="removeFromCart(index)"
                                    class="text-red-600 hover:text-red-800 font-bold ml-2 flex-shrink-0"
                                >
                                    ✕
                                </button>
                            </div>
                            <div class="flex items-center gap-3">
                                <label class="text-sm font-bold text-black dark:text-white">Quantité:</label>
                                <input
                                    v-model.number="item.quantity"
                                    @change="updateCartQuantity(index, item.quantity)"
                                    type="number"
                                    min="1"
                                    :max="item.stock"
                                    class="w-20 px-3 py-2 border-2 border-black dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-600 text-black dark:text-white text-center"
                                />
                                <span class="text-xs text-gray-600 dark:text-gray-400">Max: {{ item.stock }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="border-t-2 border-black dark:border-gray-600 pt-4 mb-6">
                        <div class="flex justify-between items-center text-xl font-bold text-black dark:text-white">
                            <span>Total:</span>
                            <span>{{ formatPrice(cartTotal) }}</span>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="space-y-3">
                        <button
                            @click="processSale"
                            :disabled="submitting || cart.length === 0"
                            class="w-full px-6 py-3 bg-green-500 text-white font-bold rounded-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ submitting ? 'Traitement...' : 'Valider la vente' }}
                        </button>
                        <button
                            @click="clearCart"
                            :disabled="cart.length === 0"
                            class="w-full px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            Vider le panier
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des ventes récentes -->
        <div class="mt-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-black dark:text-white">Ventes récentes</h2>
                <div class="w-64">
                    <input
                        v-model="salesSearch"
                        type="text"
                        placeholder="Rechercher une vente..."
                        class="w-full px-4 py-2 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-800 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400"
                    />
                </div>
            </div>

            <div v-if="loading" class="flex justify-center items-center py-12">
                <div class="text-gray-700 dark:text-gray-300">Chargement...</div>
            </div>

            <div v-else-if="filteredMovements.length > 0" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border-2 border-black dark:border-gray-600 overflow-hidden transition-colors duration-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600">
                        <thead class="bg-black dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Client</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Produit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Quantité</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Prix unitaire</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Sous-total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Référence</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                            <tr v-for="movement in filteredMovements" :key="movement.id" class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ formatDate(movement.created_at) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">{{ movement.client?.name || '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">{{ movement.product?.name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-600">-{{ movement.quantity }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ formatPrice(movement.unit_price || 0) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">{{ formatPrice(movement.subtotal || (movement.quantity * (movement.unit_price || 0))) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ movement.reference || '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button
                                        @click="printSale(movement.sale_id || movement.id)"
                                        class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 font-bold rounded-lg border-2 border-blue-600 dark:border-blue-500 hover:bg-blue-200 dark:hover:bg-blue-800/40 transition-colors flex items-center gap-2"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                        Imprimer
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div v-else class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
                <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucune vente</h3>
                <p class="text-gray-600 dark:text-gray-300">Aucune vente client n'a été enregistrée pour le moment.</p>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import AppLayout from '../components/AppLayout.vue';
import { useAuth } from '../composables/useAuth';
import { clientService, productMovementService, productService, saleService } from '../services/api';

const router = useRouter();
const { user } = useAuth();

const loading = ref(false);
const submitting = ref(false);
const products = ref([]);
const clients = ref([]);
const movements = ref([]);

// Recherche
const clientSearch = ref('');
const productSearch = ref('');
const salesSearch = ref('');
const filteredClients = ref([]);
const filteredProducts = ref([]);

// Sélection
const selectedClient = ref(null);
const selectedProduct = ref(null);

// Nouveau client
const newClient = ref({
    name: '',
    client_number: '',
});

// Panier
const cart = ref([]);
const cartItem = ref({
    quantity: 1,
    unitPrice: 0,
});

// Computed
const canAddToCart = computed(() => {
    return selectedProduct.value &&
           cartItem.value.quantity > 0 &&
           cartItem.value.quantity <= selectedProduct.value.stock &&
           cartItem.value.unitPrice > 0 &&
           (selectedClient.value || newClient.value.name);
});

const cartTotal = computed(() => {
    return cart.value.reduce((total, item) => {
        return total + (item.quantity * item.unitPrice);
    }, 0);
});

const priceStep = computed(() => {
    if (!selectedProduct.value || !selectedProduct.value.price_min || !selectedProduct.value.price_max) {
        return 1;
    }
    const diff = selectedProduct.value.price_max - selectedProduct.value.price_min;
    return Math.max(0.01, diff / 100);
});

const sliderStyle = computed(() => {
    if (!selectedProduct.value || !selectedProduct.value.price_min || !selectedProduct.value.price_max) {
        return {};
    }
    const min = selectedProduct.value.price_min;
    const max = selectedProduct.value.price_max;
    const current = cartItem.value.unitPrice || min;
    const percentage = ((current - min) / (max - min)) * 100;
    return {
        background: `linear-gradient(to right, #10b981 0%, #10b981 ${percentage}%, #ef4444 ${percentage}%, #ef4444 100%)`
    };
});

const filteredMovements = computed(() => {
    if (!salesSearch.value.trim()) {
        return movements.value;
    }
    const search = salesSearch.value.toLowerCase();
    return movements.value.filter(movement => {
        const productName = movement.product?.name?.toLowerCase() || '';
        const clientName = movement.client?.name?.toLowerCase() || '';
        const reference = movement.reference?.toLowerCase() || '';
        return productName.includes(search) || clientName.includes(search) || reference.includes(search);
    });
});

// Méthodes
const loadProducts = async () => {
    try {
        const response = await productService.getAll();
        products.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des produits:', error);
    }
};

const loadClients = async () => {
    try {
        const response = await clientService.getAll();
        clients.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des clients:', error);
    }
};

const loadMovements = async () => {
    loading.value = true;
    try {
        // Charger les ventes depuis la table sales
        const sales = await saleService.getAll();
        // Convertir les ventes en format compatible avec l'affichage actuel
        movements.value = sales.flatMap(sale =>
            sale.items.map(item => ({
                id: item.id,
                product: item.product,
                quantity: item.quantity,
                unit_price: item.unit_price,
                subtotal: item.subtotal,
                reference: sale.reference,
                created_at: sale.created_at,
                client: sale.client,
                sale_id: sale.id,
            }))
        );
    } catch (error) {
        console.error('Erreur lors du chargement des ventes:', error);
        alert('Erreur lors du chargement des ventes');
    } finally {
        loading.value = false;
    }
};

const searchClients = async () => {
    if (!clientSearch.value.trim()) {
        filteredClients.value = [];
        return;
    }

    try {
        const response = await clientService.getAll(clientSearch.value);
        filteredClients.value = response;
    } catch (error) {
        console.error('Erreur lors de la recherche de clients:', error);
        filteredClients.value = [];
    }
};

const searchProducts = () => {
    if (!productSearch.value.trim()) {
        filteredProducts.value = [];
        return;
    }

    const search = productSearch.value.toLowerCase();
    filteredProducts.value = products.value.filter(product =>
        product.name.toLowerCase().includes(search) ||
        (product.sku && product.sku.toLowerCase().includes(search))
    ).slice(0, 10);
};

const selectClient = (client) => {
    selectedClient.value = client;
    clientSearch.value = '';
    filteredClients.value = [];
    newClient.value = { name: '', client_number: '' };
};

const clearClient = () => {
    selectedClient.value = null;
    clientSearch.value = '';
    filteredClients.value = [];
};

const selectProduct = (product) => {
    selectedProduct.value = product;
    // Utiliser price_min comme prix par défaut, sinon price_max, sinon 0
    cartItem.value.unitPrice = product.price_min || product.price_max || 0;
    cartItem.value.quantity = 1;
    productSearch.value = '';
    filteredProducts.value = [];
};

const clearProduct = () => {
    selectedProduct.value = null;
    cartItem.value = { quantity: 1, unitPrice: 0 };
    productSearch.value = '';
    filteredProducts.value = [];
};

const addToCart = async () => {
    if (!canAddToCart.value) return;

    // Créer le client si nécessaire
    let client = selectedClient.value;
    if (!client && newClient.value.name) {
        try {
            const response = await clientService.create(newClient.value);
            client = response.client;
            clients.value.push(client);
            selectedClient.value = client;
        } catch (error) {
            console.error('Erreur lors de la création du client:', error);
            alert('Erreur lors de la création du client');
            return;
        }
    }

    if (!client) {
        alert('Veuillez sélectionner ou créer un client');
        return;
    }

    // Vérifier si le produit existe déjà dans le panier
    const existingProductIndex = cart.value.findIndex(item => item.productId === selectedProduct.value.id);
    if (existingProductIndex !== -1) {
        alert('Ce produit est déjà dans le panier. Veuillez le retirer avant de l\'ajouter à nouveau.');
        return;
    }

    // Vérifier le stock
    if (cartItem.value.quantity > selectedProduct.value.stock) {
        alert('Quantité insuffisante en stock');
        return;
    }

    // Ajouter au panier
    cart.value.push({
        productId: selectedProduct.value.id,
        productName: selectedProduct.value.name,
        quantity: cartItem.value.quantity,
        unitPrice: cartItem.value.unitPrice,
        stock: selectedProduct.value.stock,
    });

    // Réinitialiser
    clearProduct();
    newClient.value = { name: '', client_number: '' };
};

const removeFromCart = (index) => {
    cart.value.splice(index, 1);
};

const updateCartQuantity = (index, quantity) => {
    if (quantity < 1) {
        cart.value[index].quantity = 1;
    } else if (quantity > cart.value[index].stock) {
        cart.value[index].quantity = cart.value[index].stock;
        alert(`La quantité maximale disponible est de ${cart.value[index].stock}`);
    } else {
        cart.value[index].quantity = quantity;
    }
};

const clearCart = () => {
    if (confirm('Êtes-vous sûr de vouloir vider le panier ?')) {
        cart.value = [];
        clearClient();
    }
};

const processSale = async () => {
    if (cart.value.length === 0) return;
    if (!selectedClient.value) {
        alert('Veuillez sélectionner un client');
        return;
    }

    submitting.value = true;
    try {
        // Préparer les items pour la vente
        const items = cart.value.map(item => ({
            product_id: item.productId,
            quantity: item.quantity,
            unit_price: item.unitPrice,
        }));

        // Créer la vente dans la table sales
        await saleService.create({
            client_id: selectedClient.value.id,
            items: items,
        });

        // Recharger les données
        await loadMovements();
        await loadProducts();

        // Vider le panier
        cart.value = [];
        clearClient();
        clearProduct();

        alert('Vente enregistrée avec succès !');
    } catch (error) {
        console.error('Erreur lors de l\'enregistrement de la vente:', error);
        alert(error.response?.data?.message || error.response?.data?.error || 'Erreur lors de l\'enregistrement de la vente');
    } finally {
        submitting.value = false;
    }
};

const confirmDelete = async (movement) => {
    if (confirm(`Êtes-vous sûr de vouloir supprimer cette vente ? Le stock sera restauré.`)) {
        try {
            // Supprimer la vente complète (tous les items seront supprimés en cascade)
            if (movement.sale_id) {
                console.log('Suppression de la vente ID:', movement.sale_id);
                await saleService.delete(movement.sale_id);
            } else {
                console.warn('sale_id non disponible, tentative de suppression via productMovementService');
                // Fallback si sale_id n'est pas disponible
                await productMovementService.delete(movement.id);
            }
            await loadMovements();
            await loadProducts();
            alert('Vente supprimée avec succès !');
        } catch (error) {
            console.error('Erreur lors de la suppression:', error);
            console.error('Détails de l\'erreur:', {
                response: error.response?.data,
                status: error.response?.status,
                movement: movement
            });
            const errorMessage = error.response?.data?.message || error.response?.data?.error || error.message || 'Erreur lors de la suppression';
            alert(`Erreur: ${errorMessage}`);
        }
    }
};

const printSale = (saleId) => {
    // Grouper tous les items de la vente
    const saleItems = movements.value.filter(m => m.sale_id === saleId);

    if (saleItems.length === 0) {
        alert('Aucun item trouvé pour cette vente');
        return;
    }

    // Récupérer les informations de la vente depuis le premier item
    const firstItem = saleItems[0];
    const client = firstItem.client;
    const reference = firstItem.reference;
    const saleDate = firstItem.created_at;

    // Calculer le total
    const total = saleItems.reduce((sum, item) => {
        return sum + (item.subtotal || (item.quantity * (item.unit_price || 0)));
    }, 0);

    // Créer le contenu HTML de la facture
    const printContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Facture - ${reference || 'Vente'}</title>
            <style>
                @media print {
                    @page {
                        margin: 20mm;
                    }
                    body {
                        margin: 0;
                        padding: 0;
                    }
                }
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    max-width: 800px;
                    margin: 0 auto;
                }
                .header {
                    text-align: center;
                    border-bottom: 3px solid #000;
                    padding-bottom: 20px;
                    margin-bottom: 30px;
                }
                .header h1 {
                    margin: 0;
                    font-size: 28px;
                    font-weight: bold;
                }
                .info-section {
                    display: flex;
                    justify-content: space-between;
                    margin-bottom: 30px;
                }
                .info-box {
                    flex: 1;
                }
                .info-box h3 {
                    margin: 0 0 10px 0;
                    font-size: 14px;
                    color: #666;
                    text-transform: uppercase;
                }
                .info-box p {
                    margin: 5px 0;
                    font-size: 14px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 30px;
                }
                th {
                    background-color: #000;
                    color: #fbbf24;
                    padding: 12px;
                    text-align: left;
                    font-weight: bold;
                    border: 1px solid #000;
                }
                td {
                    padding: 10px 12px;
                    border: 1px solid #ddd;
                }
                tr:nth-child(even) {
                    background-color: #f9f9f9;
                }
                .total-section {
                    text-align: right;
                    margin-top: 20px;
                }
                .total-line {
                    display: flex;
                    justify-content: flex-end;
                    margin: 10px 0;
                    font-size: 16px;
                }
                .total-label {
                    font-weight: bold;
                    margin-right: 20px;
                    width: 150px;
                }
                .total-amount {
                    font-weight: bold;
                    font-size: 20px;
                    color: #10b981;
                }
                .footer {
                    margin-top: 50px;
                    text-align: center;
                    font-size: 12px;
                    color: #666;
                    border-top: 2px solid #ddd;
                    padding-top: 20px;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>FACTURE</h1>
                <p style="margin-top: 10px; font-size: 14px;">Référence: ${reference || 'N/A'}</p>
            </div>

            <div class="info-section">
                <div class="info-box">
                    <h3>Informations Client</h3>
                    <p><strong>Nom:</strong> ${client?.name || 'N/A'}</strong></p>
                    <p>Téléphone: ${client?.phone || 'N/A'}</p>
                    ${client?.client_number ? `<p>N° Client: ${client.client_number}</p>` : ''}
                </div>
                <div class="info-box" style="text-align: right;">
                    <h3>Informations Vente</h3>
                    <p><strong>Date:</strong> ${formatDate(saleDate)}</p>
                    <p><strong>Référence:</strong> ${reference || 'N/A'}</p>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    ${saleItems.map(item => `
                        <tr>
                            <td>${item.product?.name || 'N/A'}</td>
                            <td>${item.quantity}</td>
                            <td>${formatPrice(item.unit_price || 0)}</td>
                            <td>${formatPrice(item.subtotal || (item.quantity * (item.unit_price || 0)))}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>

            <div class="total-section">
                <div class="total-line">
                    <span class="total-label">TOTAL:</span>
                    <span class="total-amount">${formatPrice(total)}</span>
                </div>
            </div>

            <div class="footer">
                <p>Merci pour votre achat !</p>
                <p>Document généré le ${new Date().toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</p>
            </div>
        </body>
        </html>
    `;

    // Ouvrir une nouvelle fenêtre et imprimer
    const printWindow = window.open('', '_blank');
    printWindow.document.write(printContent);
    printWindow.document.close();

    // Attendre que le contenu soit chargé avant d'imprimer
    printWindow.onload = () => {
        setTimeout(() => {
            printWindow.print();
        }, 250);
    };
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'XOF',
        minimumFractionDigits: 0,
    }).format(price);
};

onMounted(async () => {
    if (!user.value) {
        router.push('/login');
    }
    await loadProducts();
    await loadClients();
    await loadMovements();
});
</script>

<style scoped>
/* Style personnalisé pour le slider de prix */
input[type="range"] {
    -webkit-appearance: none;
    appearance: none;
    height: 8px;
    border-radius: 5px;
    outline: none;
}

input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #fbbf24;
    border: 2px solid #000;
    cursor: pointer;
    box-shadow: 2px 2px 0px 0px rgba(0,0,0,1);
    transition: all 0.2s;
}

input[type="range"]::-webkit-slider-thumb:hover {
    background: #f59e0b;
    transform: scale(1.1);
}

input[type="range"]::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #fbbf24;
    border: 2px solid #000;
    cursor: pointer;
    box-shadow: 2px 2px 0px 0px rgba(0,0,0,1);
    transition: all 0.2s;
}

input[type="range"]::-moz-range-thumb:hover {
    background: #f59e0b;
    transform: scale(1.1);
}
</style>
