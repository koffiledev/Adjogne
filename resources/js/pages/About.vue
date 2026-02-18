<template>
    <div class="min-h-screen bg-white dark:bg-gray-900 relative overflow-hidden py-12 sm:py-16 lg:py-20 transition-colors duration-200">
        <!-- Background decorative elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 right-0 w-[300px] h-[300px] sm:w-[400px] sm:h-[400px] md:w-[500px] md:h-[500px] bg-yellow-100 dark:bg-yellow-900/30 rounded-full blur-[100px] sm:blur-[120px] md:blur-[140px] opacity-60 dark:opacity-40"></div>
            <div class="absolute top-1/3 left-0 w-[250px] h-[250px] sm:w-[350px] sm:h-[350px] md:w-[450px] md:h-[450px] bg-yellow-200 dark:bg-yellow-800/20 rounded-full blur-[80px] sm:blur-[100px] md:blur-[110px] opacity-50 dark:opacity-30"></div>
            <div class="absolute bottom-0 right-1/3 w-[350px] h-[350px] sm:w-[500px] sm:h-[500px] md:w-[600px] md:h-[600px] bg-yellow-50 dark:bg-yellow-900/20 rounded-full blur-[100px] sm:blur-[120px] md:blur-[130px] opacity-70 dark:opacity-30"></div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Hero Section -->
            <section class="text-center mb-16 sm:mb-20">
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-black dark:text-white mb-6 leading-tight">
                    À propos de
                    <span class="block"><span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span></span>
                </h1>
                <p class="text-lg sm:text-xl md:text-2xl text-gray-700 dark:text-gray-300 max-w-3xl mx-auto font-medium leading-relaxed">
                    Votre partenaire de confiance pour une gestion de stock optimale et efficace
                </p>
            </section>

            <!-- Notre Mission -->
            <section class="mb-16 sm:mb-20">
                <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-2xl p-8 sm:p-10 lg:p-12 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.1)] max-w-4xl mx-auto transition-colors duration-200">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-black text-black dark:text-white">Notre Mission</h2>
                    </div>
                    <p class="text-lg text-gray-700 dark:text-gray-300 leading-relaxed mb-4 font-medium">
                        Chez <span class="font-bold"><span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span></span>, nous croyons que chaque entreprise mérite une solution de gestion de stock simple, puissante et accessible. Notre mission est de démocratiser la gestion d'inventaire en offrant une plateforme intuitive qui permet aux entreprises de toutes tailles de prendre le contrôle total de leur stock.
                    </p>
                    <p class="text-lg text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                        Nous nous engageons à fournir des outils qui transforment la complexité de la gestion de stock en simplicité, permettant à nos clients de se concentrer sur ce qui compte vraiment : faire croître leur entreprise.
                    </p>
                </div>
            </section>

            <!-- Nos Valeurs -->
            <section class="mb-16 sm:mb-20">
                <h2 class="text-3xl sm:text-4xl font-black text-black dark:text-white mb-12 text-center">Nos Valeurs</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 max-w-6xl mx-auto">
                    <!-- Valeur 1 -->
                    <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="w-14 h-14 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-black text-black dark:text-white mb-3">Simplicité</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                            Nous croyons que la meilleure technologie est celle que vous n'avez pas besoin d'apprendre. Notre interface intuitive permet à n'importe qui de gérer son stock efficacement.
                        </p>
                    </div>

                    <!-- Valeur 2 -->
                    <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="w-14 h-14 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-black text-black dark:text-white mb-3">Fiabilité</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                            Vos données sont précieuses. Nous garantissons une disponibilité maximale et une sécurité de niveau entreprise pour protéger vos informations critiques.
                        </p>
                    </div>

                    <!-- Valeur 3 -->
                    <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="w-14 h-14 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-black text-black dark:text-white mb-3">Service Client</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                            Votre succès est notre priorité. Notre équipe de support est toujours là pour vous aider, avec une réponse rapide et des solutions adaptées à vos besoins.
                        </p>
                    </div>

                    <!-- Valeur 4 -->
                    <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="w-14 h-14 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-black text-black dark:text-white mb-3">Innovation</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                            Nous évoluons constamment pour répondre aux besoins changeants de nos clients. Chaque mise à jour apporte de nouvelles fonctionnalités et améliorations.
                        </p>
                    </div>

                    <!-- Valeur 5 -->
                    <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="w-14 h-14 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-black text-black dark:text-white mb-3">Accessibilité</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                            Une gestion de stock professionnelle ne devrait pas coûter une fortune. Nous proposons des tarifs transparents et accessibles pour tous les budgets.
                        </p>
                    </div>

                    <!-- Valeur 6 -->
                    <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="w-14 h-14 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-black text-black dark:text-white mb-3">Passion</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                            Nous aimons ce que nous faisons. Cette passion se reflète dans chaque aspect de notre produit et dans notre engagement envers votre succès.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Pourquoi Nous Choisir -->
            <section class="mb-16 sm:mb-20">
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-3xl sm:text-4xl font-black text-black dark:text-white mb-12 text-center">Pourquoi Choisir <span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span> ?</h2>
                    <div class="space-y-6">
                        <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)]">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-black dark:text-white mb-2">Gestion Complète</h3>
                                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                                        Suivez vos produits, catégories, mouvements de stock et ventes en temps réel. Tout ce dont vous avez besoin en un seul endroit.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)]">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-black dark:text-white mb-2">Rapports Détaillés</h3>
                                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                                        Analysez vos performances avec des rapports complets et des statistiques en temps réel pour prendre des décisions éclairées.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)]">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-black dark:text-white mb-2">Gestion d'Équipe</h3>
                                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                                        Collaborez efficacement avec votre équipe. Gérez les permissions et travaillez ensemble sur vos inventaires.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl p-6 sm:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)]">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-black dark:text-white mb-2">Interface Intuitive</h3>
                                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                                        Une interface moderne et facile à utiliser. Pas besoin de formation complexe, vous serez opérationnel en quelques minutes.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact -->
            <section class="mb-12">
                <div class="max-w-4xl mx-auto">
                    <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-2xl p-8 sm:p-10 lg:p-12 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.1)] text-center transition-colors duration-200">
                        <h2 class="text-3xl sm:text-4xl font-black text-black dark:text-white mb-6">Rejoignez l'Aventure <span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span></h2>
                        <p class="text-lg text-gray-700 dark:text-gray-300 mb-8 leading-relaxed font-medium max-w-2xl mx-auto">
                            Prêt à transformer votre gestion de stock ? Découvrez comment <span class="text-yellow-500 dark:text-yellow-400">Adjo</span><span class="text-black dark:text-white">gne</span> peut aider votre entreprise à atteindre de nouveaux sommets.
                        </p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                            <router-link
                                to="/register"
                                class="px-8 py-4 bg-yellow-400 dark:bg-yellow-500 text-black rounded-xl font-bold text-lg shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 border-2 border-black dark:border-yellow-300"
                            >
                                Commencer gratuitement
                            </router-link>
                            <router-link
                                to="/"
                                class="px-8 py-4 bg-white dark:bg-gray-700 text-black dark:text-white rounded-xl font-bold text-lg border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200"
                            >
                                En savoir plus
                            </router-link>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
</script>
