<template>
    <div class="min-h-screen bg-white dark:bg-gray-900 relative overflow-hidden py-12 sm:py-16 lg:py-20 transition-colors duration-200">
        <!-- Fond décoratif -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 right-0 w-[280px] h-[280px] sm:w-[380px] sm:h-[380px] bg-yellow-100 dark:bg-yellow-900/25 rounded-full blur-[100px] sm:blur-[120px] opacity-60 dark:opacity-40"></div>
            <div class="absolute bottom-1/4 left-0 w-[220px] h-[220px] sm:w-[320px] sm:h-[320px] bg-yellow-200 dark:bg-yellow-800/20 rounded-full blur-[80px] sm:blur-[100px] opacity-50 dark:opacity-30"></div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- En-tête -->
            <section class="text-center mb-12 sm:mb-16">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-black dark:text-white mb-4 leading-tight">
                    Questions
                    <span class="block text-yellow-500 dark:text-yellow-400">fréquentes</span>
                </h1>
                <p class="text-lg sm:text-xl text-gray-700 dark:text-gray-300 max-w-2xl mx-auto font-medium">
                    Retrouvez les réponses aux questions les plus posées sur <span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span>.
                </p>
            </section>

            <!-- Liste FAQ (accordéon) -->
            <section class="max-w-3xl mx-auto space-y-4">
                <div
                    v-for="(item, index) in faqItems"
                    :key="index"
                    class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] overflow-hidden transition-all duration-200"
                >
                    <button
                        type="button"
                        @click="toggleFaq(index)"
                        class="w-full flex items-center justify-between gap-4 px-6 py-5 text-left hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                    >
                        <span class="font-bold text-black dark:text-white text-base sm:text-lg pr-4" v-html="styleBrand(item.question)">
                        </span>
                        <span
                            class="flex-shrink-0 w-10 h-10 rounded-lg bg-yellow-400 dark:bg-yellow-500 flex items-center justify-center border-2 border-black dark:border-yellow-300 transition-transform duration-200"
                            :class="{ 'rotate-180': openIndex === index }"
                        >
                            <svg class="w-5 h-5 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </button>
                    <div
                        v-show="openIndex === index"
                        class="px-6 pb-5 pt-0 border-t-0"
                    >
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium" v-html="styleBrand(item.answer)">
                        </p>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="mt-16 text-center">
                <p class="text-gray-700 dark:text-gray-300 font-medium mb-6">
                    Vous n'avez pas trouvé la réponse à votre question ?
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <router-link
                        to="/register"
                        class="inline-flex justify-center px-6 sm:px-8 py-4 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200"
                    >
                        Créer un compte gratuit
                    </router-link>
                    <router-link
                        to="/about"
                        class="inline-flex justify-center px-6 sm:px-8 py-4 bg-white dark:bg-gray-800 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:translate-x-[-1px] hover:translate-y-[-1px] transition-all duration-200"
                    >
                        En savoir plus sur <span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span>
                    </router-link>
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const openIndex = ref(null);

const faqItems = [
    {
        question: "Qu'est-ce qu'Adjogne ?",
        answer: "Adjogne est une plateforme SaaS de gestion de stock et de ventes. Elle vous permet de gérer vos produits, catégories, mouvements de stock, clients et ventes en un seul endroit, avec des rapports et un tableau de bord en temps réel. L'application propose trois rôles (Administrateur, Manager, Facturier) pour adapter les droits d'accès à chaque membre de votre équipe."
    },
    {
        question: "Comment créer un compte ?",
        answer: "Cliquez sur « Inscription » dans le menu, puis suivez les étapes : indiquez votre numéro de téléphone (avec indicatif pays), votre nom, le nom de votre boutique et créez un mot de passe. Le premier compte créé est automatiquement « Administrateur » (propriétaire). Un essai gratuit de 3 jours vous est offert."
    },
    {
        question: "Quels sont les rôles et qui peut faire quoi ?",
        answer: "Trois rôles existent : (1) Administrateur : accès total, seul à pouvoir modifier les paramètres de la boutique (nom, type d'activité, etc.) et gérer les autres utilisateurs. (2) Manager : accès à tout (produits, ventes, clients, catégories, mouvements, rapports, équipe, paramètres personnels), mais ne peut pas modifier les informations de la boutique — réservé à l'admin. (3) Facturier : uniquement les ventes (Vente client), la gestion des clients et la consultation des produits (sans créer, modifier ou supprimer). Pas d'accès aux entrées de stock, inventaire, catégories, équipe, rapports ni paramètres."
    },
    {
        question: "Puis-je inviter des membres à mon équipe ?",
        answer: "Oui. Les Administrateurs et les Managers peuvent aller dans « Équipe » et inviter des collaborateurs par email ou par téléphone (lien WhatsApp). Lors de l'invitation, vous choisissez le rôle : Facturier (ventes, clients, consultation des produits) ou Manager (accès complet sauf modification de la boutique). Seul l'Administrateur peut modifier ou supprimer des utilisateurs et changer les paramètres de la boutique."
    },
    {
        question: "Quels indicatifs téléphoniques sont acceptés ?",
        answer: "Tous les indicatifs pays sont acceptés (ex. : +33 pour la France, +228 pour le Togo, +237 pour le Cameroun). Saisissez votre numéro au format international avec l'indicatif pour vous inscrire ou vous connecter."
    },
    {
        question: "Quels sont les tarifs ?",
        answer: "Plusieurs formules sont disponibles : Beginner (15 000 FCFA/mois), Standard (20 000 FCFA/mois) et Premium (45 000 FCFA/mois). Chaque offre inclut un essai gratuit de 3 jours. Consultez la page d'accueil, section Tarifs, pour le détail des fonctionnalités."
    },
    {
        question: "Comment gérer mes produits et mon stock ?",
        answer: "Dans le menu : « Produits » pour ajouter et gérer vos articles (Admin et Manager), « Catégories » pour les classer. Les « Mouvements » permettent d'enregistrer les entrées de stock et l'inventaire (Admin et Manager). « Vente client » est accessible à tous les rôles pour enregistrer les ventes. Le Facturier peut uniquement consulter la liste des produits (sans les modifier). Le tableau de bord affiche vos statistiques et alertes."
    },
    {
        question: "Qui peut modifier les paramètres de la boutique ?",
        answer: "Seul l'Administrateur (propriétaire du compte) peut modifier les informations de la boutique : nom de la boutique, usage du SaaS, type d'activité, secteur, taille de l'entreprise. Les Managers et les Facturiers ont accès à leurs propres paramètres personnels (nom, téléphone, mot de passe) dans « Paramètres », mais la section « Informations de la boutique » n'est visible et modifiable que par l'admin."
    },
    {
        question: "Mes données sont-elles sécurisées ?",
        answer: "Oui. Nous mettons en œuvre des bonnes pratiques de sécurité et de confidentialité. Vos données sont hébergées de manière sécurisée et nous nous engageons à respecter les réglementations en vigueur (RGPD, etc.)."
    }
];

const toggleFaq = (index) => {
    openIndex.value = openIndex.value === index ? null : index;
};

const brandHtml = '<span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span>';
const styleBrand = (text) => {
    if (!text) return '';
    return text.replace(/Adjogne/g, brandHtml);
};
</script>
