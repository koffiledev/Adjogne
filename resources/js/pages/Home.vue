<template>
    <div class="min-h-screen bg-white dark:bg-gray-900 relative overflow-x-hidden transition-colors duration-200 w-full max-w-[100vw] box-border">
        <!-- Background decorative elements with yellow theme -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none max-w-full w-full">
            <div class="absolute top-0 right-0 w-[300px] h-[300px] sm:w-[400px] sm:h-[400px] md:w-[500px] md:h-[500px] lg:w-[600px] lg:h-[600px] bg-yellow-100 dark:bg-yellow-900/30 rounded-full blur-[100px] sm:blur-[120px] md:blur-[140px] lg:blur-[150px] opacity-60 dark:opacity-40 max-w-[100vw]"></div>
            <div class="absolute top-1/3 left-0 w-[250px] h-[250px] sm:w-[350px] sm:h-[350px] md:w-[450px] md:h-[450px] lg:w-[500px] lg:h-[500px] bg-yellow-200 dark:bg-yellow-800/20 rounded-full blur-[80px] sm:blur-[100px] md:blur-[110px] lg:blur-[120px] opacity-50 dark:opacity-30 max-w-[100vw]"></div>
            <div class="absolute bottom-0 right-1/3 w-[350px] h-[350px] sm:w-[500px] sm:h-[500px] md:w-[600px] md:h-[600px] lg:w-[700px] lg:h-[700px] bg-yellow-50 dark:bg-yellow-900/20 rounded-full blur-[100px] sm:blur-[120px] md:blur-[130px] lg:blur-[140px] opacity-70 dark:opacity-30 max-w-[100vw]"></div>
        </div>

        <!-- Hero Section -->
        <section class="relative z-10 py-8 sm:py-12 sm:py-16 md:py-20 lg:py-28 w-full overflow-x-hidden ">
            <div class="container mx-auto px-3 sm:px-4 sm:px-6 w-full max-w-full box-border">
                <div class="text-center space-y-6 sm:space-y-8 max-w-5xl mx-auto">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-full shadow-md">
                        <span class="relative flex h-2 w-2 sm:h-2.5 sm:w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-black dark:bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 sm:h-2.5 sm:w-2.5 bg-black dark:bg-white"></span>
                        </span>
                        <span class="text-xs sm:text-sm font-bold text-black dark:text-gray-900">Nouvelle version disponible</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="text-3xl sm:text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-black text-black dark:text-white leading-[1.1] tracking-tight px-2 break-words">
                        Propulsez votre
                        <span class="block mt-2 sm:mt-3 text-yellow-500 dark:text-yellow-400">
                            Business
                        </span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-sm sm:text-base sm:text-base md:text-lg lg:text-xl xl:text-2xl text-gray-700 dark:text-gray-300 max-w-3xl mx-auto leading-relaxed font-medium px-2 sm:px-4 break-words">
                        Une plateforme SaaS moderne et performante pour automatiser vos processus et optimiser votre croissance.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-4 sm:pt-6 px-4">
                        <router-link
                            to="/register"
                            class="group relative inline-flex px-5 sm:px-6 md:px-8 lg:px-10 py-3 sm:py-4 md:py-5 bg-yellow-400 text-black rounded-lg sm:rounded-xl font-bold text-sm sm:text-base md:text-lg shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] sm:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] sm:hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 border-2 border-black w-full sm:w-auto justify-center"
                        >
                            <span class="relative flex items-center justify-center gap-2">
                                Essayer gratuitement
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </span>
                        </router-link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="relative z-10 py-8 sm:py-12 sm:py-16 md:py-20 lg:py-24 w-full overflow-x-hidden">
            <div class="container mx-auto px-3 sm:px-4 sm:px-6 w-full max-w-full box-border">
                <div class="text-center mb-8 sm:mb-12 md:mb-16 px-4">
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-black text-black dark:text-white mb-2 sm:mb-3 md:mb-4">
                        Fonctionnalités
                    </h2>
                    <p class="text-sm sm:text-base md:text-lg lg:text-xl text-gray-700 dark:text-gray-300 font-medium">
                        Tout ce dont vous avez besoin pour réussir
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 max-w-6xl mx-auto px-2 sm:px-4">
                    <!-- Feature 1 -->
                    <div class="group bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl sm:rounded-2xl p-5 sm:p-6 md:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] sm:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:sm:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] sm:hover:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[8px_8px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-lg sm:rounded-xl flex items-center justify-center mb-4 sm:mb-5 md:mb-6 group-hover:rotate-6 transition-transform">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-black text-black dark:text-white mb-2 sm:mb-3">Performance</h3>
                        <p class="text-sm sm:text-base text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                            Infrastructure ultra-rapide avec Laravel 12 et Vue.js 3 pour une expérience exceptionnelle.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="group bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl sm:rounded-2xl p-5 sm:p-6 md:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] sm:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] sm:hover:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-lg sm:rounded-xl flex items-center justify-center mb-4 sm:mb-5 md:mb-6 group-hover:rotate-6 transition-transform">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-black text-black dark:text-white mb-2 sm:mb-3">Sécurité</h3>
                        <p class="text-sm sm:text-base text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                            Protection maximale de vos données avec chiffrement et conformité RGPD garantie.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="group bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl sm:rounded-2xl p-5 sm:p-6 md:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] sm:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] sm:hover:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 sm:col-span-2 lg:col-span-1">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-lg sm:rounded-xl flex items-center justify-center mb-4 sm:mb-5 md:mb-6 group-hover:rotate-6 transition-transform">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                            </svg>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-black text-black dark:text-white mb-2 sm:mb-3">Analytics</h3>
                        <p class="text-sm sm:text-base text-gray-700 dark:text-gray-300 leading-relaxed font-medium">
                            Tableaux de bord intuitifs pour piloter votre activité en temps réel efficacement.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section class="relative z-10 py-8 sm:py-12 sm:py-16 md:py-20 lg:py-24 bg-yellow-50 dark:bg-gray-800/50 transition-colors duration-200 w-full overflow-x-hidden">
            <div class="container mx-auto px-3 sm:px-4 sm:px-6 w-full max-w-full box-border">
                <div class="text-center mb-8 sm:mb-10 md:mb-12 px-4">
                    <div class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-full shadow-md mb-4 sm:mb-5 md:mb-6">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-xs sm:text-sm font-bold text-black dark:text-gray-900">3 jours d'essai gratuit</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black text-black dark:text-white mb-3 sm:mb-4">
                        Nos Tarifs
                    </h2>
                    <p class="text-base sm:text-lg md:text-xl text-gray-700 dark:text-gray-300 font-medium">
                        Choisissez l'offre qui correspond à vos besoins
                    </p>
                </div>

                <!-- Carte offre gratuite avec compte à rebours -->
                <div class="flex justify-center mb-6 sm:mb-8 px-4">
                    <div class="max-w-md w-full">
                        <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-lg sm:rounded-xl p-3 sm:p-4 md:p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.15)] transition-all duration-200 hover:border-yellow-400 dark:hover:border-yellow-500 group">
                            <div class="flex items-start gap-2 sm:gap-3 md:gap-4">
                                <div class="bg-yellow-400 dark:bg-yellow-500 rounded-lg p-1.5 sm:p-2 md:p-2.5 flex-shrink-0 group-hover:bg-yellow-500 dark:group-hover:bg-yellow-400 transition-colors border-2 border-black dark:border-yellow-300">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-xs sm:text-sm md:text-base font-black text-black dark:text-white mb-1 sm:mb-2">Essai gratuit</h3>
                                    <div class="mb-2 sm:mb-3">
                                        <div class="flex items-baseline gap-1 sm:gap-1.5 md:gap-2 flex-wrap">
                                            <span class="text-lg sm:text-xl md:text-2xl font-black text-yellow-500 dark:text-yellow-400">{{ timeRemaining.days }}</span>
                                            <span class="text-xs font-bold text-gray-700 dark:text-gray-300">{{ timeRemaining.days === 1 ? 'jour' : 'jours' }}</span>
                                            <span class="text-base sm:text-lg md:text-xl font-black text-yellow-500 dark:text-yellow-400">:</span>
                                            <span class="text-lg sm:text-xl md:text-2xl font-black text-yellow-500 dark:text-yellow-400">{{ String(timeRemaining.hours).padStart(2, '0') }}</span>
                                            <span class="text-xs font-bold text-gray-700 dark:text-gray-300">h</span>
                                            <span class="text-base sm:text-lg md:text-xl font-black text-yellow-500 dark:text-yellow-400">:</span>
                                            <span class="text-lg sm:text-xl md:text-2xl font-black text-yellow-500 dark:text-yellow-400">{{ String(timeRemaining.minutes).padStart(2, '0') }}</span>
                                            <span class="text-xs font-bold text-gray-700 dark:text-gray-300">min</span>
                                        </div>
                                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">sur 3 jours d'essai</p>
                                    </div>
                                    <router-link
                                        to="/register?from=pricing"
                                        class="inline-flex items-center text-xs sm:text-sm text-yellow-600 dark:text-yellow-400 hover:text-yellow-700 dark:hover:text-yellow-300 font-bold group-hover:underline transition-colors"
                                    >
                                        Commencer maintenant
                                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 md:w-4 md:h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </router-link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 sm:gap-8 max-w-6xl mx-auto px-2 sm:px-4">
                    <!-- Beginner Plan -->
                    <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl sm:rounded-2xl p-5 sm:p-6 md:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] sm:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] sm:hover:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[8px_8px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="text-center mb-4 sm:mb-5 md:mb-6">
                            <h3 class="text-xl sm:text-2xl font-black text-black dark:text-white mb-2">Beginner</h3>
                            <div class="flex items-baseline justify-center gap-1">
                                <span class="text-3xl sm:text-4xl md:text-5xl font-black text-black dark:text-white">15.000</span>
                                <span class="text-base sm:text-lg md:text-xl font-bold text-gray-600 dark:text-gray-400">FCFA</span>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-2 font-medium">par mois</p>
                        </div>
                        <div class="border-t-2 border-black dark:border-gray-600 pt-4 sm:pt-5 md:pt-6 mb-4 sm:mb-5 md:mb-6">
                            <h4 class="text-sm sm:text-base font-black text-black dark:text-white mb-3 sm:mb-4 uppercase tracking-wide">Fonctionnalités incluses</h4>
                            <ul class="space-y-3 sm:space-y-4">
                                <li class="flex items-start gap-2 sm:gap-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm sm:text-base text-gray-700 dark:text-gray-300 font-medium">Gestion de base du stock</span>
                                </li>
                                <li class="flex items-start gap-2 sm:gap-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm sm:text-base text-gray-700 dark:text-gray-300 font-medium">Jusqu'à 25 produits</span>
                                </li>
                                <li class="flex items-start gap-2 sm:gap-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm sm:text-base text-gray-700 dark:text-gray-300 font-medium">1 utilisateur</span>
                                </li>
                                <li class="flex items-start gap-2 sm:gap-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm sm:text-base text-gray-700 dark:text-gray-300 font-medium">Support par email</span>
                                </li>
                            </ul>
                        </div>
                        <router-link
                            to="/register?from=pricing&plan=beginner"
                            class="block w-full px-4 sm:px-6 py-3 sm:py-4 bg-white dark:bg-gray-700 text-black dark:text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base border-2 border-black dark:border-gray-600 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] dark:shadow-[3px_3px_0px_0px_rgba(255,255,255,0.2)] hover:shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 text-center"
                        >
                            Commencer
                        </router-link>
                    </div>

                    <!-- Standard Plan (Featured) -->
                    <div class="bg-yellow-400 dark:bg-yellow-500 border-2 border-black dark:border-yellow-300 rounded-xl sm:rounded-2xl p-5 sm:p-6 md:p-8 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] sm:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] sm:hover:shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 relative">
                        <div class="absolute -top-3 sm:-top-4 left-1/2 transform -translate-x-1/2">
                            <span class="bg-black dark:bg-gray-900 text-yellow-400 dark:text-yellow-300 px-3 sm:px-4 py-1 rounded-full text-xs font-black uppercase tracking-wide">Populaire</span>
                        </div>
                        <div class="text-center mb-4 sm:mb-5 md:mb-6">
                            <h3 class="text-xl sm:text-2xl font-black text-black dark:text-gray-900 mb-2">Standard</h3>
                            <div class="flex items-baseline justify-center gap-1">
                                <span class="text-3xl sm:text-4xl md:text-5xl font-black text-black dark:text-gray-900">20.000</span>
                                <span class="text-base sm:text-lg md:text-xl font-bold text-gray-800 dark:text-gray-700">FCFA</span>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-800 dark:text-gray-700 mt-2 font-medium">par mois</p>
                        </div>
                        <div class="border-t-2 border-black dark:border-gray-800 pt-4 sm:pt-5 md:pt-6 mb-4 sm:mb-5 md:mb-6">
                            <h4 class="text-sm sm:text-base font-black text-black dark:text-gray-900 mb-3 sm:mb-4 uppercase tracking-wide">Fonctionnalités incluses</h4>
                            <ul class="space-y-3 sm:space-y-4">
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-black dark:text-gray-900 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-900 dark:text-gray-800 font-medium">Gestion avancée du stock</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-black dark:text-gray-900 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-900 dark:text-gray-800 font-medium">Jusqu'à 250 produits</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-black dark:text-gray-900 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-900 dark:text-gray-800 font-medium">3 utilisateurs</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-black dark:text-gray-900 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-900 dark:text-gray-800 font-medium">Rapports et analyses</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-black dark:text-gray-900 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-900 dark:text-gray-800 font-medium">Support prioritaire</span>
                                </li>
                            </ul>
                        </div>
                        <router-link
                            to="/register?from=pricing&plan=standard"
                            class="block w-full px-6 py-4 bg-black dark:bg-gray-900 text-yellow-400 dark:text-yellow-300 rounded-xl font-bold text-base border-2 border-black dark:border-gray-800 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 text-center"
                        >
                            Commencer
                        </router-link>
                    </div>

                    <!-- Premium Plan -->
                    <div class="bg-white dark:bg-gray-800 border-2 border-black dark:border-gray-600 rounded-xl sm:rounded-2xl p-5 sm:p-6 md:p-8 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] sm:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] sm:hover:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[8px_8px_0px_0px_rgba(255,255,255,0.15)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200">
                        <div class="text-center mb-4 sm:mb-5 md:mb-6">
                            <h3 class="text-xl sm:text-2xl font-black text-black dark:text-white mb-2">Premium</h3>
                            <div class="flex items-baseline justify-center gap-1">
                                <span class="text-3xl sm:text-4xl md:text-5xl font-black text-black dark:text-white">45.000</span>
                                <span class="text-base sm:text-lg md:text-xl font-bold text-gray-600 dark:text-gray-400">FCFA</span>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-2 font-medium">par mois</p>
                        </div>
                        <div class="border-t-2 border-black dark:border-gray-600 pt-4 sm:pt-5 md:pt-6 mb-4 sm:mb-5 md:mb-6">
                            <h4 class="text-sm sm:text-base font-black text-black dark:text-white mb-3 sm:mb-4 uppercase tracking-wide">Fonctionnalités incluses</h4>
                            <ul class="space-y-3 sm:space-y-4">
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">Gestion illimitée</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">Produits illimités</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">Utilisateurs illimités</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">Analytics avancés + IA</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">Support 24/7 dédié</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-yellow-500 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">API personnalisée</span>
                                </li>
                            </ul>
                        </div>
                        <router-link
                            to="/register?from=pricing&plan=premium"
                            class="block w-full px-6 py-4 bg-yellow-400 dark:bg-yellow-500 text-black dark:text-gray-900 rounded-xl font-bold text-base border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 text-center"
                        >
                            Commencer
                        </router-link>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative z-10 py-8 sm:py-10 sm:py-12 md:py-16 lg:py-20 xl:py-24 w-full overflow-x-hidden">
            <div class="container mx-auto px-3 sm:px-4 sm:px-6 w-full max-w-full box-border flex justify-center">
                <div class="max-w-5xl w-full bg-black dark:bg-gray-800 border-2 border-black dark:border-yellow-500/50 rounded-xl sm:rounded-2xl md:rounded-3xl p-4 sm:p-5 sm:p-6 md:p-8 lg:p-12 xl:p-16 shadow-[4px_4px_0px_0px_rgba(234,179,8,1)] dark:shadow-[4px_4px_0px_0px_rgba(234,179,8,0.5)] sm:shadow-[6px_6px_0px_0px_rgba(234,179,8,1)] md:shadow-[8px_8px_0px_0px_rgba(234,179,8,1)] transition-colors duration-200">
                    <div class="text-center space-y-3 sm:space-y-4 md:space-y-5 lg:space-y-6">
                        <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl xl:text-5xl 2xl:text-6xl font-black text-white">
                            Prêt à transformer votre
                            <span class="text-yellow-400 dark:text-yellow-300"> business</span> ?
                        </h2>
                        <p class="text-sm sm:text-base md:text-lg lg:text-xl text-gray-300 dark:text-gray-400 max-w-2xl mx-auto font-medium">
                            Rejoignez des milliers d'entreprises qui nous font confiance pour optimiser leur croissance.
                        </p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-3 sm:pt-4 md:pt-5 lg:pt-6">
                            <router-link
                                to="/register?from=pricing"
                                class="inline-flex justify-center px-5 sm:px-6 md:px-8 lg:px-10 py-3 sm:py-4 md:py-5 bg-yellow-400 dark:bg-yellow-500 text-black dark:text-gray-900 rounded-lg sm:rounded-xl font-bold text-sm sm:text-base md:text-lg border-2 border-yellow-400 dark:border-yellow-400 shadow-[3px_3px_0px_0px_rgba(234,179,8,1)] sm:shadow-[4px_4px_0px_0px_rgba(234,179,8,1)] hover:shadow-[5px_5px_0px_0px_rgba(234,179,8,1)] sm:hover:shadow-[6px_6px_0px_0px_rgba(234,179,8,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 w-full sm:w-auto"
                            >
                                Commencer gratuitement
                            </router-link>
                            <a
                                href="https://wa.me/22891959720"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex justify-center px-5 sm:px-6 md:px-8 lg:px-10 py-3 sm:py-4 md:py-5 bg-black dark:bg-gray-700 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base md:text-lg border-2 border-white dark:border-gray-500 shadow-[3px_3px_0px_0px_rgba(255,255,255,1)] dark:shadow-[3px_3px_0px_0px_rgba(255,255,255,0.3)] hover:shadow-[5px_5px_0px_0px_rgba(255,255,255,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 w-full sm:w-auto"
                            >
                                Contacter l'équipe
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const timeRemaining = ref({ days: 3, hours: 0, minutes: 0, seconds: 0 });
let intervalId = null;

const calculateTimeRemaining = () => {
    // Pour la page publique, on affiche la durée d'essai (3 jours)
    const today = new Date();
    const endDate = new Date(today);
    endDate.setDate(today.getDate() + 3);

    const diffTime = endDate - today;

    if (diffTime <= 0) {
        timeRemaining.value = { days: 0, hours: 0, minutes: 0, seconds: 0 };
        return;
    }

    const days = Math.floor(diffTime / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diffTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((diffTime % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((diffTime % (1000 * 60)) / 1000);

    timeRemaining.value = {
        days: Math.max(0, days),
        hours: Math.max(0, hours),
        minutes: Math.max(0, minutes),
        seconds: Math.max(0, seconds)
    };
};

onMounted(() => {
    calculateTimeRemaining();
    // Mettre à jour toutes les minutes
    intervalId = setInterval(calculateTimeRemaining, 60000);
});

onUnmounted(() => {
    if (intervalId) {
        clearInterval(intervalId);
    }
});
</script>

<style scoped>
/* No additional styles needed - using Tailwind classes */
</style>
