<template>
    <div class="min-h-screen bg-white dark:bg-gray-900 relative overflow-hidden py-12 sm:py-16 lg:py-20 transition-colors duration-200">
        <!-- Fond décoratif -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 right-0 w-[280px] h-[280px] sm:w-[380px] sm:h-[380px] bg-yellow-100 dark:bg-yellow-900/25 rounded-full blur-[100px] sm:blur-[120px] opacity-60 dark:opacity-40"></div>
            <div class="absolute bottom-1/4 left-0 w-[220px] h-[220px] sm:w-[320px] sm:h-[320px] bg-yellow-200 dark:bg-yellow-800/20 rounded-full blur-[80px] sm:blur-[100px] opacity-50 dark:opacity-30"></div>
            <div class="absolute top-1/2 right-1/4 w-[200px] h-[200px] sm:w-[300px] sm:h-[300px] bg-yellow-50 dark:bg-yellow-900/15 rounded-full blur-[90px] opacity-40 dark:opacity-25"></div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- En-tête -->
            <section class="text-center mb-12 sm:mb-16">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-full shadow-md mb-6">
                    <svg class="w-5 h-5 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-bold text-black dark:text-gray-900">Centre d'aide</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-black dark:text-white mb-4 leading-tight">
                    Questions
                    <span class="block text-yellow-500 dark:text-yellow-400">fréquentes</span>
                </h1>
                <p class="text-lg sm:text-xl text-gray-700 dark:text-gray-300 max-w-2xl mx-auto font-medium mb-8">
                    Retrouvez les réponses aux questions les plus posées sur <span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span>.
                </p>

                <!-- Barre de recherche -->
                <div class="max-w-2xl mx-auto mb-8">
                    <div class="relative">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Rechercher une question..."
                            class="w-full px-6 py-4 pl-14 bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 dark:focus:ring-yellow-500 focus:border-yellow-400 dark:focus:border-yellow-500 transition-all duration-200"
                        />
                        <svg class="absolute left-5 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <button
                            v-if="searchQuery"
                            @click="searchQuery = ''"
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 dark:text-gray-500 hover:text-black dark:hover:text-white transition-colors"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Statistiques -->
                <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6 mb-8">
                    <div class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-lg shadow-sm">
                        <svg class="w-5 h-5 text-yellow-500 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-bold text-black dark:text-white">{{ filteredFaqItems.length }} questions</span>
                    </div>
                    <div class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-lg shadow-sm">
                        <svg class="w-5 h-5 text-yellow-500 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span class="text-sm font-bold text-black dark:text-white">{{ categories.length }} catégories</span>
                    </div>
                </div>
            </section>

            <!-- Filtres par catégorie -->
            <section class="mb-8 sm:mb-12">
                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 max-w-4xl mx-auto">
                    <button
                        @click="selectedCategory = null"
                        :class="[
                            'px-4 sm:px-6 py-2 sm:py-3 rounded-lg sm:rounded-xl font-bold text-sm sm:text-base border-2 transition-all duration-200',
                            selectedCategory === null
                                ? 'bg-yellow-400 dark:bg-yellow-500 text-black dark:text-gray-900 border-black dark:border-yellow-300 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)]'
                                : 'bg-white dark:bg-gray-800 text-black dark:text-white border-black dark:border-gray-600 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px]'
                        ]"
                    >
                        Toutes
                    </button>
                    <button
                        v-for="category in categories"
                        :key="category"
                        @click="selectedCategory = category"
                        :class="[
                            'px-4 sm:px-6 py-2 sm:py-3 rounded-lg sm:rounded-xl font-bold text-sm sm:text-base border-2 transition-all duration-200',
                            selectedCategory === category
                                ? 'bg-yellow-400 dark:bg-yellow-500 text-black dark:text-gray-900 border-black dark:border-yellow-300 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)]'
                                : 'bg-white dark:bg-gray-800 text-black dark:text-white border-black dark:border-gray-600 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] dark:shadow-[2px_2px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px]'
                        ]"
                    >
                        {{ category }}
                    </button>
                </div>
            </section>

            <!-- Liste FAQ (accordéon) -->
            <section class="max-w-4xl mx-auto space-y-4 mb-16">
                <!-- Message si aucun résultat -->
                <div v-if="filteredFaqItems.length === 0" class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-300 mb-2">Aucun résultat trouvé</p>
                    <p class="text-gray-600 dark:text-gray-400">Essayez avec d'autres mots-clés ou <button @click="searchQuery = ''; selectedCategory = null" class="text-yellow-500 dark:text-yellow-400 hover:underline font-bold">réinitialiser les filtres</button></p>
                </div>

                <!-- Questions par catégorie -->
                <template v-for="category in categories" :key="category">
                    <div v-if="shouldShowCategory(category)" class="mb-8">
                        <h2 class="text-2xl sm:text-3xl font-black text-black dark:text-white mb-6 flex items-center gap-3">
                            <span class="w-1 h-8 bg-yellow-400 dark:bg-yellow-500 rounded-full"></span>
                            {{ category }}
                        </h2>
                        <div class="space-y-4">
                            <div
                                v-for="(item, index) in getCategoryItems(category)"
                                :key="`${category}-${index}`"
                                class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] overflow-hidden transition-all duration-200 hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.15)]"
                            >
                                <button
                                    type="button"
                                    @click="toggleFaq(`${category}-${index}`)"
                                    class="w-full flex items-center justify-between gap-4 px-6 py-5 text-left hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                                >
                                    <span class="font-bold text-black dark:text-white text-base sm:text-lg pr-4 flex-1" v-html="styleBrand(item.question)">
                                    </span>
                                    <span
                                        class="flex-shrink-0 w-10 h-10 rounded-lg bg-yellow-400 dark:bg-yellow-500 flex items-center justify-center border-2 border-black dark:border-yellow-300 transition-transform duration-200"
                                        :class="{ 'rotate-180': openIndex === `${category}-${index}` }"
                                    >
                                        <svg class="w-5 h-5 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </button>
                                <div
                                    v-show="openIndex === `${category}-${index}`"
                                    class="px-6 pb-5 pt-0 border-t-0 transition-all duration-300"
                                >
                                    <div class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium space-y-3" v-html="styleBrand(item.answer)">
                                    </div>
                                    <div v-if="item.links && item.links.length > 0" class="mt-4 pt-4 border-t-2 border-gray-200 dark:border-gray-700">
                                        <p class="text-sm font-bold text-gray-600 dark:text-gray-400 mb-2">En savoir plus :</p>
                                        <div class="flex flex-wrap gap-2">
                                            <router-link
                                                v-for="link in item.links"
                                                :key="link.url"
                                                :to="link.url"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-lg text-sm font-bold hover:bg-yellow-200 dark:hover:bg-yellow-900/50 transition-colors"
                                            >
                                                {{ link.label }}
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </router-link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </section>

            <!-- Section Contact -->
            <section class="max-w-4xl mx-auto mb-16">
                <div class="bg-gradient-to-br from-yellow-400 dark:from-yellow-500 to-yellow-500 dark:to-yellow-600 border-2 border-black dark:border-yellow-300 rounded-2xl p-8 sm:p-10 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)]">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-black dark:bg-gray-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-yellow-400 dark:text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black text-black dark:text-gray-900 mb-3">
                            Besoin d'aide supplémentaire ?
                        </h2>
                        <p class="text-gray-800 dark:text-gray-800 mb-6 font-medium">
                            Notre équipe est là pour vous aider. Contactez-nous et nous vous répondrons dans les plus brefs délais.
                        </p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                            <router-link
                                to="/register"
                                class="inline-flex justify-center px-6 sm:px-8 py-4 bg-black dark:bg-gray-900 text-yellow-400 dark:text-yellow-500 font-bold rounded-xl border-2 border-black dark:border-gray-900 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200"
                            >
                                Créer un compte gratuit
                            </router-link>
                            <a
                                href="mailto:support@adjogne.com"
                                class="inline-flex justify-center px-6 sm:px-8 py-4 bg-white dark:bg-gray-800 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200"
                            >
                                Contacter le support
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Final -->
            <section class="text-center">
                <p class="text-gray-700 dark:text-gray-300 font-medium mb-6">
                    Prêt à démarrer avec <span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span> ?
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <router-link
                        to="/register"
                        class="inline-flex justify-center px-6 sm:px-8 py-4 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200"
                    >
                        Essai gratuit de 3 jours
                    </router-link>
                    <router-link
                        to="/about"
                        class="inline-flex justify-center px-6 sm:px-8 py-4 bg-white dark:bg-gray-800 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200"
                    >
                        En savoir plus
                    </router-link>
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const openIndex = ref(null);
const searchQuery = ref('');
const selectedCategory = ref(null);

const categories = [
    'Général',
    'Compte & Inscription',
    'Fonctionnalités',
    'Paiement & Abonnement',
    'Gestion d\'équipe',
    'Sécurité & Confidentialité',
    'Support & Assistance'
];

const faqItems = [
    // Général
    {
        category: 'Général',
        question: "Qu'est-ce qu'Adjogne ?",
        answer: "<span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span> est une plateforme SaaS moderne de gestion de stock et de ventes. Elle vous permet de gérer vos produits, catégories, mouvements de stock, clients et ventes en un seul endroit, avec des rapports et un tableau de bord en temps réel. L'application propose trois rôles (Administrateur, Manager, Facturier) pour adapter les droits d'accès à chaque membre de votre équipe.",
        links: [
            { label: 'Page d\'accueil', url: '/' },
            { label: 'À propos', url: '/about' }
        ]
    },
    {
        category: 'Général',
        question: "Pourquoi choisir Adjogne ?",
        answer: "<span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span> offre une solution complète et intuitive pour la gestion de votre entreprise : <br><br>• <strong>Interface moderne</strong> : Design épuré et facile à utiliser<br>• <strong>Gestion complète</strong> : Produits, stock, ventes, clients en un seul endroit<br>• <strong>Rapports détaillés</strong> : Statistiques et analyses en temps réel<br>• <strong>Gestion d'équipe</strong> : Collaboration efficace avec des rôles personnalisés<br>• <strong>Tarifs accessibles</strong> : Plans adaptés à tous les budgets<br>• <strong>Support réactif</strong> : Équipe disponible pour vous aider",
        links: [
            { label: 'Découvrir les fonctionnalités', url: '/' }
        ]
    },
    {
        category: 'Général',
        question: "Quels types d'entreprises peuvent utiliser Adjogne ?",
        answer: "<span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span> convient à tous les types d'entreprises qui gèrent un stock : boutiques physiques, e-commerce, grossistes, détaillants, restaurants, pharmacies, magasins de vêtements, et bien plus encore. Que vous soyez une petite entreprise ou une grande structure, notre plateforme s'adapte à vos besoins.",
    },

    // Compte & Inscription
    {
        category: 'Compte & Inscription',
        question: "Comment créer un compte ?",
        answer: "C'est très simple ! Cliquez sur « Inscription » dans le menu, puis suivez ces étapes :<br><br>1. <strong>Numéro de téléphone</strong> : Indiquez votre numéro avec l'indicatif pays (ex: +228, +33, +237)<br>2. <strong>Informations personnelles</strong> : Votre nom complet<br>3. <strong>Informations boutique</strong> : Le nom de votre boutique<br>4. <strong>Mot de passe</strong> : Créez un mot de passe sécurisé<br><br>Le premier compte créé est automatiquement « Administrateur » (propriétaire). Un essai gratuit de 3 jours vous est offert dès l'inscription !",
        links: [
            { label: 'Créer un compte', url: '/register' }
        ]
    },
    {
        category: 'Compte & Inscription',
        question: "Quels indicatifs téléphoniques sont acceptés ?",
        answer: "Tous les indicatifs pays sont acceptés ! Par exemple :<br>• <strong>+228</strong> pour le Togo<br>• <strong>+33</strong> pour la France<br>• <strong>+237</strong> pour le Cameroun<br>• <strong>+225</strong> pour la Côte d'Ivoire<br>• Et tous les autres indicatifs internationaux<br><br>Saisissez votre numéro au format international avec l'indicatif pour vous inscrire ou vous connecter.",
    },
    {
        category: 'Compte & Inscription',
        question: "Puis-je avoir plusieurs boutiques avec un seul compte ?",
        answer: "Actuellement, chaque compte <span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span> est associé à une seule boutique. Si vous gérez plusieurs boutiques, vous devrez créer un compte séparé pour chacune. Cela permet une meilleure organisation et une séparation claire des données entre vos différentes activités.",
    },
    {
        category: 'Compte & Inscription',
        question: "Que se passe-t-il après la période d'essai de 3 jours ?",
        answer: "Après votre essai gratuit de 3 jours, vous devrez souscrire à un plan d'abonnement pour continuer à utiliser <span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span>. Vous pouvez choisir entre trois formules : Beginner (15 000 FCFA/mois), Standard (20 000 FCFA/mois) ou Premium (45 000 FCFA/mois). Vos données sont conservées et vous pouvez reprendre là où vous vous êtes arrêté.",
        links: [
            { label: 'Voir les tarifs', url: '/' }
        ]
    },

    // Fonctionnalités
    {
        category: 'Fonctionnalités',
        question: "Comment gérer mes produits et mon stock ?",
        answer: "La gestion de produits et de stock est simple avec <span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span> :<br><br><strong>Pour les Administrateurs et Managers :</strong><br>• <strong>Produits</strong> : Ajoutez, modifiez et supprimez vos articles avec photos, descriptions, prix<br>• <strong>Catégories</strong> : Organisez vos produits par catégories<br>• <strong>Mouvements de stock</strong> : Enregistrez les entrées de stock et effectuez des inventaires<br>• <strong>Alertes</strong> : Recevez des notifications quand un produit est en rupture<br><br><strong>Pour les Facturiers :</strong><br>• Consultation uniquement de la liste des produits (sans modification)",
    },
    {
        category: 'Fonctionnalités',
        question: "Comment enregistrer une vente ?",
        answer: "Pour enregistrer une vente :<br><br>1. Allez dans <strong>« Vente client »</strong> dans le menu<br>2. Sélectionnez le client (ou créez-en un nouveau)<br>3. Ajoutez les produits vendus avec les quantités<br>4. Vérifiez le total<br>5. Validez la vente<br><br>La vente est automatiquement enregistrée et le stock est mis à jour en temps réel. Vous pouvez ensuite imprimer ou envoyer la facture au client.",
    },
    {
        category: 'Fonctionnalités',
        question: "Comment gérer mes clients ?",
        answer: "La gestion des clients est accessible à tous les rôles :<br><br>• <strong>Ajouter un client</strong> : Nom, téléphone, email, adresse<br>• <strong>Consulter l'historique</strong> : Voir toutes les ventes d'un client<br>• <strong>Modifier les informations</strong> : Mettre à jour les coordonnées<br>• <strong>Rechercher rapidement</strong> : Trouvez un client par nom ou téléphone<br><br>Les clients peuvent être associés aux ventes pour un suivi complet de votre relation commerciale.",
    },
    {
        category: 'Fonctionnalités',
        question: "Quels types de rapports puis-je générer ?",
        answer: "Les rapports disponibles (pour Admin et Manager) incluent :<br><br>• <strong>Ventes</strong> : Chiffre d'affaires, nombre de ventes, évolution dans le temps<br>• <strong>Produits</strong> : Produits les plus vendus, stocks faibles, rotation<br>• <strong>Clients</strong> : Clients les plus actifs, historique des achats<br>• <strong>Stock</strong> : Valeur du stock, mouvements, alertes<br>• <strong>Tableau de bord</strong> : Vue d'ensemble avec statistiques en temps réel<br><br>Tous les rapports peuvent être filtrés par période (jour, semaine, mois, année).",
    },
    {
        category: 'Fonctionnalités',
        question: "Puis-je imprimer des factures et tickets ?",
        answer: "Oui ! <span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span> permet d'imprimer :<br><br>• <strong>Factures</strong> : Format professionnel avec tous les détails de la vente<br>• <strong>Tickets de caisse</strong> : Format compact pour les ventes rapides<br>• <strong>Rapports</strong> : Export de vos statistiques<br><br>Vous pouvez personnaliser le format d'impression dans les paramètres (Admin et Manager uniquement) pour adapter les factures à votre image de marque.",
    },
    {
        category: 'Fonctionnalités',
        question: "Comment fonctionne l'inventaire ?",
        answer: "L'inventaire permet de vérifier et ajuster vos stocks :<br><br>1. Allez dans <strong>« Mouvements » → « Inventaire »</strong><br>2. Sélectionnez les produits à inventorier<br>3. Saisissez les quantités réelles<br>4. Le système calcule automatiquement les écarts<br>5. Validez pour mettre à jour le stock<br><br>Un historique complet de tous les inventaires est conservé pour traçabilité.",
    },
    {
        category: 'Fonctionnalités',
        question: "Puis-je ajouter des photos à mes produits ?",
        answer: "Oui ! Lors de la création ou modification d'un produit, vous pouvez :<br><br>• <strong>Uploader une photo</strong> : Formats acceptés (JPG, PNG, WEBP)<br>• <strong>Voir la photo</strong> : Affichage dans la liste et les détails du produit<br>• <strong>Remplacer la photo</strong> : Modifiez l'image à tout moment<br><br>Les photos aident à identifier rapidement vos produits et améliorent l'expérience utilisateur.",
    },

    // Paiement & Abonnement
    {
        category: 'Paiement & Abonnement',
        question: "Quels sont les tarifs et plans disponibles ?",
        answer: "Trois formules sont disponibles :<br><br><strong>Beginner</strong> - 15 000 FCFA/mois :<br>• Gestion de base du stock<br>• Jusqu'à 25 produits<br>• 1 utilisateur<br>• Support par email<br><br><strong>Standard</strong> - 20 000 FCFA/mois (Populaire) :<br>• Gestion avancée du stock<br>• Jusqu'à 250 produits<br>• 3 utilisateurs<br>• Rapports et analyses<br>• Support prioritaire<br><br><strong>Premium</strong> - 45 000 FCFA/mois :<br>• Gestion illimitée<br>• Produits illimités<br>• Utilisateurs illimités<br>• Analytics avancés + IA<br>• Support 24/7 dédié<br>• API personnalisée<br><br>Chaque offre inclut un essai gratuit de 3 jours !",
        links: [
            { label: 'Voir les tarifs', url: '/' }
        ]
    },
    {
        category: 'Paiement & Abonnement',
        question: "Comment payer mon abonnement ?",
        answer: "Le paiement se fait par <strong>Mobile Money</strong> :<br><br>1. Allez dans <strong>« Abonnement »</strong> dans votre tableau de bord<br>2. Choisissez votre plan<br>3. Effectuez le paiement Mobile Money<br>4. Entrez la référence de paiement<br>5. Uploadez une capture d'écran du paiement<br>6. Validez<br><br>Votre abonnement est activé immédiatement pour 30 jours. Le paiement est ensuite confirmé par notre équipe.",
        links: [
            { label: 'Gérer mon abonnement', url: '/subscription' }
        ]
    },
    {
        category: 'Paiement & Abonnement',
        question: "Quand mon abonnement expire-t-il ?",
        answer: "Chaque abonnement dure <strong>30 jours</strong> à compter de la date de paiement. Vous recevrez des notifications avant l'expiration pour renouveler votre abonnement. Vos données sont conservées même après expiration, vous pouvez reprendre votre activité dès le renouvellement.",
    },
    {
        category: 'Paiement & Abonnement',
        question: "Puis-je changer de plan à tout moment ?",
        answer: "Oui, vous pouvez changer de plan à tout moment. Si vous passez à un plan supérieur, la différence sera calculée au prorata. Si vous passez à un plan inférieur, le changement prendra effet au renouvellement suivant. Contactez le support pour effectuer un changement de plan.",
    },
    {
        category: 'Paiement & Abonnement',
        question: "Que se passe-t-il si je dépasse les limites de mon plan ?",
        answer: "Si vous atteignez les limites de votre plan (nombre de produits ou d'utilisateurs), vous recevrez des notifications vous invitant à passer à un plan supérieur. Vous pourrez toujours consulter vos données, mais certaines actions seront limitées jusqu'à la mise à niveau.",
    },

    // Gestion d'équipe
    {
        category: 'Gestion d\'équipe',
        question: "Quels sont les rôles et qui peut faire quoi ?",
        answer: "Trois rôles existent dans <span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span> :<br><br><strong>1. Administrateur</strong> :<br>• Accès total à toutes les fonctionnalités<br>• Seul à pouvoir modifier les paramètres de la boutique<br>• Gestion complète des utilisateurs (inviter, modifier, supprimer)<br>• Accès aux rapports et statistiques<br><br><strong>2. Manager</strong> :<br>• Accès à tout sauf modification des paramètres boutique<br>• Peut gérer produits, ventes, clients, catégories, mouvements<br>• Accès aux rapports et équipe<br>• Peut inviter d'autres utilisateurs<br><br><strong>3. Facturier</strong> :<br>• Uniquement les ventes (Vente client)<br>• Gestion des clients<br>• Consultation des produits (sans créer, modifier ou supprimer)<br>• Pas d'accès aux entrées de stock, inventaire, catégories, équipe, rapports ni paramètres",
    },
    {
        category: 'Gestion d\'équipe',
        question: "Puis-je inviter des membres à mon équipe ?",
        answer: "Oui ! Les Administrateurs et les Managers peuvent inviter des collaborateurs :<br><br>1. Allez dans <strong>« Équipe »</strong> dans le menu<br>2. Cliquez sur <strong>« Inviter un membre »</strong><br>3. Choisissez le mode d'invitation :<br>   • Par email : Un lien d'invitation sera envoyé<br>   • Par téléphone : Un lien WhatsApp sera généré<br>4. Sélectionnez le rôle (Facturier ou Manager)<br>5. Envoyez l'invitation<br><br>L'invité recevra un lien pour créer son compte et rejoindre votre équipe.",
    },
    {
        category: 'Gestion d\'équipe',
        question: "Comment modifier ou supprimer un membre de l'équipe ?",
        answer: "Seul l'<strong>Administrateur</strong> peut modifier ou supprimer des membres :<br><br>• <strong>Modifier un membre</strong> : Changez son rôle, ses informations<br>• <strong>Supprimer un membre</strong> : Retirez l'accès d'un utilisateur<br>• <strong>Voir l'activité</strong> : Consultez les actions récentes de chaque membre<br><br>Les Managers peuvent voir la liste de l'équipe mais ne peuvent pas modifier ou supprimer les membres.",
    },
    {
        category: 'Gestion d\'équipe',
        question: "Combien d'utilisateurs puis-je avoir selon mon plan ?",
        answer: "Le nombre d'utilisateurs dépend de votre plan :<br><br>• <strong>Beginner</strong> : 1 utilisateur<br>• <strong>Standard</strong> : 3 utilisateurs<br>• <strong>Premium</strong> : Utilisateurs illimités<br><br>L'Administrateur compte comme un utilisateur. Si vous avez besoin de plus d'utilisateurs, vous pouvez passer à un plan supérieur.",
    },

    // Sécurité & Confidentialité
    {
        category: 'Sécurité & Confidentialité',
        question: "Mes données sont-elles sécurisées ?",
        answer: "Oui, absolument ! Nous mettons en œuvre des bonnes pratiques de sécurité :<br><br>• <strong>Chiffrement</strong> : Toutes les données sont chiffrées en transit et au repos<br>• <strong>Authentification sécurisée</strong> : Mots de passe hashés et protégés<br>• <strong>Hébergement sécurisé</strong> : Infrastructure moderne et sécurisée<br>• <strong>Sauvegardes régulières</strong> : Vos données sont sauvegardées quotidiennement<br>• <strong>Conformité RGPD</strong> : Respect des réglementations en vigueur<br><br>Vos données sont précieuses et nous les protégeons comme les nôtres.",
    },
    {
        category: 'Sécurité & Confidentialité',
        question: "Qui peut voir mes données ?",
        answer: "Vos données sont privées et sécurisées :<br><br>• <strong>Vous seul</strong> et les membres de votre équipe (selon leurs rôles) peuvent accéder à vos données<br>• <strong>Notre équipe technique</strong> peut accéder aux données uniquement pour le support technique, avec votre autorisation<br>• <strong>Aucune donnée</strong> n'est partagée avec des tiers<br>• <strong>Conformité RGPD</strong> : Vos droits sont respectés (accès, modification, suppression)",
    },
    {
        category: 'Sécurité & Confidentialité',
        question: "Que se passe-t-il si j'oublie mon mot de passe ?",
        answer: "Si vous oubliez votre mot de passe :<br><br>1. Allez sur la page de connexion<br>2. Cliquez sur <strong>« Mot de passe oublié ? »</strong><br>3. Entrez votre numéro de téléphone<br>4. Vous recevrez un code de réinitialisation<br>5. Entrez le code et créez un nouveau mot de passe<br><br>Assurez-vous d'utiliser un mot de passe fort avec au moins 8 caractères, incluant des lettres, chiffres et caractères spéciaux.",
    },
    {
        category: 'Sécurité & Confidentialité',
        question: "Puis-je exporter mes données ?",
        answer: "Oui, vous pouvez exporter vos données à tout moment :<br><br>• <strong>Rapports</strong> : Export en PDF ou Excel<br>• <strong>Liste des produits</strong> : Export CSV<br>• <strong>Ventes</strong> : Export détaillé avec historique<br>• <strong>Clients</strong> : Liste complète exportable<br><br>Contactez le support si vous avez besoin d'un export complet de toutes vos données.",
    },

    // Support & Assistance
    {
        category: 'Support & Assistance',
        question: "Comment contacter le support ?",
        answer: "Plusieurs moyens de nous contacter :<br><br>• <strong>Email</strong> : support@adjogne.com<br>• <strong>Via l'application</strong> : Section « Support » dans les paramètres<br>• <strong>Documentation</strong> : Consultez cette FAQ et les guides disponibles<br><br>Nous répondons généralement dans les 24 heures. Pour les abonnés Premium, le support est disponible 24/7.",
    },
    {
        category: 'Support & Assistance',
        question: "Qui peut modifier les paramètres de la boutique ?",
        answer: "Seul l'<strong>Administrateur</strong> (propriétaire du compte) peut modifier les informations de la boutique :<br><br>• Nom de la boutique<br>• Usage du SaaS<br>• Type d'activité<br>• Secteur<br>• Taille de l'entreprise<br><br>Les Managers et les Facturiers ont accès à leurs propres paramètres personnels (nom, téléphone, mot de passe) dans « Paramètres », mais la section « Informations de la boutique » n'est visible et modifiable que par l'admin.",
    },
    {
        category: 'Support & Assistance',
        question: "L'application fonctionne-t-elle sur mobile ?",
        answer: "Oui ! <span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span> est une application web responsive qui fonctionne parfaitement sur :<br><br>• <strong>Smartphones</strong> : iOS et Android<br>• <strong>Tablettes</strong> : Toutes tailles<br>• <strong>Ordinateurs</strong> : Windows, Mac, Linux<br><br>L'interface s'adapte automatiquement à la taille de votre écran. Vous pouvez également ajouter l'application à l'écran d'accueil de votre téléphone pour une expérience optimale.",
    },
    {
        category: 'Support & Assistance',
        question: "Y a-t-il une application mobile native ?",
        answer: "Actuellement, <span class='text-yellow-500 dark:text-yellow-400 font-bold'>Adjogne</span> est une application web progressive (PWA) qui fonctionne parfaitement sur mobile via le navigateur. Une application mobile native est en développement et sera disponible prochainement. En attendant, l'expérience web mobile est optimisée pour une utilisation confortable sur smartphone.",
    },
    {
        category: 'Support & Assistance',
        question: "Comment signaler un bug ou suggérer une fonctionnalité ?",
        answer: "Nous apprécions vos retours ! Pour signaler un bug ou suggérer une fonctionnalité :<br><br>• <strong>Email</strong> : support@adjogne.com avec le sujet « Bug » ou « Suggestion »<br>• <strong>Via l'application</strong> : Section « Support » → « Signaler un problème »<br>• <strong>Détails importants</strong> : Décrivez le problème, les étapes pour le reproduire, et votre navigateur/appareil<br><br>Nous examinons chaque demande et intégrons régulièrement les meilleures suggestions dans nos mises à jour.",
    }
];

const filteredFaqItems = computed(() => {
    let items = faqItems;

    // Filtre par catégorie
    if (selectedCategory.value) {
        items = items.filter(item => item.category === selectedCategory.value);
    }

    // Filtre par recherche
    if (searchQuery.value.trim()) {
        const query = searchQuery.value.toLowerCase().trim();
        items = items.filter(item => 
            item.question.toLowerCase().includes(query) ||
            item.answer.toLowerCase().includes(query) ||
            item.category.toLowerCase().includes(query)
        );
    }

    return items;
});

const shouldShowCategory = (category) => {
    if (selectedCategory.value && selectedCategory.value !== category) {
        return false;
    }
    return getCategoryItems(category).length > 0;
};

const getCategoryItems = (category) => {
    return filteredFaqItems.value.filter(item => item.category === category);
};

const toggleFaq = (index) => {
    openIndex.value = openIndex.value === index ? null : index;
};

const brandHtml = '<span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span>';
const styleBrand = (text) => {
    if (!text) return '';
    return text.replace(/Adjogne/g, brandHtml);
};
</script>
