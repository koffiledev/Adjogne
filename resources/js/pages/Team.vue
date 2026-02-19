<template>
    <AppLayout>
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-black dark:text-white mb-2">Équipe</h1>
            <p class="text-gray-700 dark:text-gray-300">Gérez les membres de votre équipe</p>
        </div>

        <!-- Formulaire d'invitation -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 mb-8 transition-colors duration-200">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-black dark:text-white">Inviter un membre</h2>
                <button
                    @click="showInviteForm = !showInviteForm"
                    class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 flex items-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ showInviteForm ? 'Masquer' : 'Nouvelle invitation' }}
                </button>
            </div>

            <form v-if="showInviteForm" @submit.prevent="sendInvitation" class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-black dark:text-white mb-2">Type d'invitation *</label>
                    <select
                        v-model="inviteForm.type"
                        required
                        class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                        @change="inviteForm.email = ''; inviteForm.phone = ''"
                    >
                        <option value="email">Par Email</option>
                        <option value="phone">Par Téléphone (WhatsApp)</option>
                    </select>
                </div>

                <div class="space-y-4">
                    <div v-if="inviteForm.type === 'email'">
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Email *</label>
                        <input
                            v-model="inviteForm.email"
                            type="email"
                            required
                            placeholder="email@example.com"
                            class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white placeholder-gray-500 dark:placeholder-gray-400"
                        />
                    </div>
                    <div v-if="inviteForm.type === 'phone'">
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Numéro de téléphone *</label>
                        <input
                            v-model="inviteForm.phone"
                            type="tel"
                            required
                            placeholder="+33 6 12 34 56 78 ou +228 70 34 29 00"
                            class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                            @input="formatPhone"
                        />
                        <p v-if="invitePhoneCountry" class="mt-1 text-sm font-medium text-yellow-600 dark:text-yellow-400">Pays reconnu : {{ invitePhoneCountry }}</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Indicatif pays + numéro (ex: +33, +228, +237…)</p>
                    </div>

                    <!-- Sélection du rôle -->
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Rôle *</label>
                        <select
                            v-model="inviteForm.role"
                            required
                            class="w-full px-4 py-3 border-2 border-black dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-yellow-400 focus:border-yellow-400 bg-white dark:bg-gray-700 text-black dark:text-white"
                        >
                            <option value="facturier">Facturier (ventes, clients, consulter produits)</option>
                            <option value="manager">Manager (accès tout sauf modifier la boutique)</option>
                        </select>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Facturier : ventes, clients et consultation des produits. Manager : accès complet sauf les paramètres de la boutique (réservés à l'admin).
                        </p>
                    </div>

                    <!-- Information sur la boutique -->
                    <div class="bg-yellow-50 dark:bg-yellow-900/30 border-2 border-yellow-400 dark:border-yellow-500 rounded-xl p-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="text-sm font-bold text-black dark:text-white mb-1">Boutique : {{ user?.shop_name || 'Votre boutique' }}</p>
                                <p class="text-xs text-gray-700 dark:text-gray-300">
                                    L'invité sera automatiquement lié à votre boutique. Vous êtes le propriétaire de cette boutique.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex gap-4">
                    <button
                        type="submit"
                        :disabled="sendingInvitation"
                        class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-bold rounded-xl border-2 border-black dark:border-yellow-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[-2px] hover:translate-y-[-2px] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {{ sendingInvitation ? 'Envoi...' : 'Envoyer l\'invitation' }}
                    </button>
                    <button
                        type="button"
                        @click="resetInviteForm"
                        class="px-6 py-3 bg-white dark:bg-gray-700 text-black dark:text-white font-bold rounded-xl border-2 border-black dark:border-gray-600 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] dark:shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200"
                    >
                        Annuler
                    </button>
                </div>
            </form>
        </div>

        <!-- Liste des invitations -->
        <div v-if="filteredInvitations.length > 0" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 mb-8 transition-colors duration-200">
            <h2 class="text-2xl font-bold text-black dark:text-white mb-4">Invitations envoyées</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600">
                    <thead class="bg-black dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Boutique</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                        <tr v-for="invitation in filteredInvitations" :key="invitation.id" class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span
                                    :class="[
                                        'px-3 py-1 rounded-full text-xs font-bold border-2',
                                        invitation.type === 'email'
                                            ? 'bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 border-blue-600 dark:border-blue-500'
                                            : 'bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 border-green-600 dark:border-green-500'
                                    ]"
                                >
                                    {{ invitation.type === 'email' ? 'Email' : 'WhatsApp' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">
                                {{ invitation.type === 'email' ? invitation.email : invitation.phone }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ invitation.shop_name || 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span
                                    :class="[
                                        'px-3 py-1 rounded-full text-xs font-bold border-2',
                                        invitation.accepted
                                            ? 'bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 border-green-600 dark:border-green-500'
                                            : 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-800 dark:text-yellow-300 border-yellow-600 dark:border-yellow-500'
                                    ]"
                                >
                                    {{ invitation.accepted ? 'Acceptée' : 'En attente' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ formatDate(invitation.created_at) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex gap-2">
                                    <button
                                        v-if="!invitation.accepted"
                                        @click="copyInvitationLink(invitation.token)"
                                        class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 font-bold rounded-lg border-2 border-blue-600 dark:border-blue-500 hover:bg-blue-200 dark:hover:bg-blue-800/40 transition-colors"
                                        title="Copier le lien"
                                    >
                                        📋 Lien
                                    </button>
                                    <a
                                        v-if="!invitation.accepted && invitation.type === 'phone'"
                                        :href="getWhatsAppLink(invitation)"
                                        target="_blank"
                                        class="px-3 py-1 bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-300 font-bold rounded-lg border-2 border-green-600 dark:border-green-500 hover:bg-green-200 dark:hover:bg-green-800/40 transition-colors inline-block"
                                        title="Ouvrir WhatsApp"
                                    >
                                        💬 WhatsApp
                                    </a>
                                    <button
                                        v-if="!invitation.accepted"
                                        @click="deleteInvitation(invitation.id)"
                                        class="px-3 py-1 bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 font-bold rounded-lg border-2 border-red-600 dark:border-red-500 hover:bg-red-200 dark:hover:bg-red-800/40 transition-colors"
                                        title="Supprimer"
                                    >
                                        ✕
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-black dark:border-gray-600 transition-colors duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Total membres</p>
                        <p class="text-3xl font-bold text-black dark:text-white">{{ filteredTeamMembers.length }}</p>
                    </div>
                    <div class="bg-yellow-400 dark:bg-yellow-500 p-3 rounded-lg border-2 border-black dark:border-yellow-300">
                        <svg class="w-8 h-8 text-black dark:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des membres -->
        <div v-if="loading" class="flex justify-center items-center py-12">
            <div class="text-gray-700 dark:text-gray-300">Chargement...</div>
        </div>

        <div v-else-if="filteredTeamMembers.length > 0" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border-2 border-black dark:border-gray-600 overflow-hidden transition-colors duration-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-600">
                    <thead class="bg-black dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Rôle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Téléphone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Boutique</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Type d'activité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Date d'inscription</th>
                            <th v-if="user?.role === 'admin'" class="px-6 py-3 text-left text-xs font-medium text-yellow-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-300 dark:divide-gray-600">
                        <tr v-for="member in filteredTeamMembers" :key="member.id" class="hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors" :class="{ 'bg-yellow-100 dark:bg-yellow-900/30': isTeamLeader(member) }">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-black dark:text-white">
                                <div class="flex items-center gap-2">
                                    {{ member.name }}
                                    <span v-if="isTeamLeader(member)" class="text-yellow-600 dark:text-yellow-400" title="Chef d'équipe">
                                        👑
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span
                                    :class="[
                                        'px-3 py-1 rounded-full text-xs font-bold border-2',
                                        isTeamLeader(member)
                                            ? 'bg-yellow-400 dark:bg-yellow-500 text-black border-black dark:border-yellow-300'
                                            : getRoleBadgeClass(member.role)
                                    ]"
                                >
                                    {{ getRoleLabel(member) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ member.phone || 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ member.shop_name || 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ member.business_type || 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ formatDate(member.created_at) }}
                            </td>
                            <td v-if="user?.role === 'admin'" class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex gap-2 items-center">
                                    <select
                                        v-if="member.id !== user?.id"
                                        :value="member.role"
                                        @change="updateMemberRole(member.id, $event.target.value)"
                                        class="px-3 py-1.5 border-2 border-black dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-black dark:text-white text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors"
                                    >
                                        <option value="manager">Manager</option>
                                        <option value="facturier">Facturier</option>
                                    </select>
                                    <button
                                        v-if="member.id !== user?.id"
                                        @click="openPermissionsModal(member)"
                                        class="px-3 py-1.5 bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 font-bold rounded-lg border-2 border-blue-600 dark:border-blue-500 hover:bg-blue-200 dark:hover:bg-blue-800/40 transition-colors text-sm"
                                        title="Gérer les permissions"
                                    >
                                        🔐 Permissions
                                    </button>
                                    <button
                                        v-if="member.id !== user?.id"
                                        @click="deleteMember(member.id)"
                                        class="px-3 py-1.5 bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 font-bold rounded-lg border-2 border-red-600 dark:border-red-500 hover:bg-red-200 dark:hover:bg-red-800/40 transition-colors text-sm"
                                        title="Supprimer le membre"
                                    >
                                        ✕
                                    </button>
                                    <span v-else class="text-gray-400 dark:text-gray-500 text-xs">Vous</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 border-2 border-black dark:border-gray-600 text-center transition-colors duration-200">
            <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <h3 class="text-xl font-bold text-black dark:text-white mb-2">Aucun membre</h3>
            <p class="text-gray-600 dark:text-gray-300">Aucun membre d'équipe n'a été trouvé pour le moment.</p>
        </div>

        <!-- Modal de gestion des permissions -->
        <div
            v-if="showPermissionsModal"
            class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50 transition-all duration-300"
            @click.self="closePermissionsModal"
        >
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border-2 border-gray-200 dark:border-gray-700 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-100">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-yellow-50 to-yellow-100 dark:from-gray-800 dark:to-gray-750">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-bold text-black dark:text-white mb-1">
                                Gestion des permissions
                            </h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ selectedMember?.name }}
                            </p>
                        </div>
                        <button
                            @click="closePermissionsModal"
                            class="text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <div class="bg-gradient-to-r from-yellow-50 to-amber-50 dark:from-yellow-900/20 dark:to-amber-900/20 border-l-4 border-yellow-400 dark:border-yellow-500 rounded-lg p-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            Configurez les permissions pour <strong class="text-black dark:text-white">{{ selectedMember?.name }}</strong>. 
                            Les permissions déterminent ce que ce membre peut voir et modifier dans votre boutique.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <!-- Stocks -->
                        <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl p-5 hover:shadow-lg transition-shadow duration-200">
                            <h3 class="text-lg font-bold text-black dark:text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                Stocks
                            </h3>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.view_stock"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Voir les stocks</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.modify_stock"
                                        :disabled="!currentPermissions.view_stock"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Modifier les stocks</span>
                                </label>
                            </div>
                        </div>

                        <!-- Produits -->
                        <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl p-5 hover:shadow-lg transition-shadow duration-200">
                            <h3 class="text-lg font-bold text-black dark:text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                Produits
                            </h3>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.view_products"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Voir les produits</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.modify_products"
                                        :disabled="!currentPermissions.view_products"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Modifier les produits</span>
                                </label>
                            </div>
                        </div>

                        <!-- Clients -->
                        <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl p-5 hover:shadow-lg transition-shadow duration-200">
                            <h3 class="text-lg font-bold text-black dark:text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                Clients
                            </h3>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.view_clients"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Voir les clients</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.modify_clients"
                                        :disabled="!currentPermissions.view_clients"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Modifier les clients</span>
                                </label>
                            </div>
                        </div>

                        <!-- Ventes -->
                        <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl p-5 hover:shadow-lg transition-shadow duration-200">
                            <h3 class="text-lg font-bold text-black dark:text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Ventes
                            </h3>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.view_sales"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Voir les ventes</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.modify_sales"
                                        :disabled="!currentPermissions.view_sales"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Modifier les ventes</span>
                                </label>
                            </div>
                        </div>

                        <!-- Catégories -->
                        <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl p-5 hover:shadow-lg transition-shadow duration-200">
                            <h3 class="text-lg font-bold text-black dark:text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                Catégories
                            </h3>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.view_categories"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Voir les catégories</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.modify_categories"
                                        :disabled="!currentPermissions.view_categories"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Modifier les catégories</span>
                                </label>
                            </div>
                        </div>

                        <!-- Rapports -->
                        <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl p-5 hover:shadow-lg transition-shadow duration-200">
                            <h3 class="text-lg font-bold text-black dark:text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                Rapports
                            </h3>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input
                                        type="checkbox"
                                        v-model="currentPermissions.view_reports"
                                        class="w-5 h-5 text-yellow-500 border-2 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition-all"
                                    />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-black dark:group-hover:text-white transition-colors">Voir les rapports</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 flex gap-4 justify-end">
                    <button
                        @click="closePermissionsModal"
                        class="px-6 py-3 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200"
                    >
                        Annuler
                    </button>
                    <button
                        @click="savePermissions"
                        :disabled="savingPermissions"
                        class="px-6 py-3 bg-yellow-400 dark:bg-yellow-500 text-black font-semibold rounded-lg shadow-md hover:shadow-lg hover:bg-yellow-500 dark:hover:bg-yellow-600 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {{ savingPermissions ? 'Enregistrement...' : 'Enregistrer les permissions' }}
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import AppLayout from '../components/AppLayout.vue';
import { useAuth } from '../composables/useAuth';
import { usePhoneFormat, getCountryFromPhone } from '../composables/usePhoneFormat';
import { invitationService, userService, permissionService } from '../services/api';

const { user } = useAuth();
const loading = ref(false);
const teamMembers = ref([]);
const invitations = ref([]);
const showInviteForm = ref(false);
const sendingInvitation = ref(false);
const showPermissionsModal = ref(false);
const selectedMember = ref(null);
const currentPermissions = ref({
    view_stock: false,
    modify_stock: false,
    view_products: true,
    modify_products: false,
    view_clients: true,
    modify_clients: false,
    view_sales: true,
    modify_sales: false,
    view_categories: false,
    modify_categories: false,
    view_reports: false,
});
const savingPermissions = ref(false);

// Filtrer les membres de l'équipe pour ne montrer que ceux de la même boutique
const filteredTeamMembers = computed(() => {
    if (!user.value?.shop_name) return [];
    return teamMembers.value.filter(member => member.shop_name === user.value.shop_name);
});

// Filtrer les invitations pour ne montrer que celles de la même boutique
const filteredInvitations = computed(() => {
    if (!user.value?.shop_name) return [];
    return invitations.value.filter(invitation => invitation.shop_name === user.value.shop_name);
});

const inviteForm = ref({
    type: 'email',
    email: '',
    phone: '',
});

const loadTeamMembers = async () => {
    loading.value = true;
    try {
        const response = await userService.getAll();
        teamMembers.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des membres de l\'équipe:', error);
        alert('Erreur lors du chargement des membres de l\'équipe');
    } finally {
        loading.value = false;
    }
};

const loadInvitations = async () => {
    try {
        const response = await invitationService.getAll();
        invitations.value = response;
    } catch (error) {
        console.error('Erreur lors du chargement des invitations:', error);
    }
};

const { formatPhone } = usePhoneFormat(inviteForm, 'phone');
const invitePhoneCountry = computed(() => getCountryFromPhone(inviteForm.value.phone));

const sendInvitation = async () => {
    sendingInvitation.value = true;
    try {
        const response = await invitationService.create({
            type: inviteForm.value.type,
            email: inviteForm.value.type === 'email' ? inviteForm.value.email : null,
            phone: inviteForm.value.type === 'phone' ? inviteForm.value.phone : null,
            shop_name: inviteForm.value.shop_name || user.value?.shop_name,
            role: inviteForm.value.role || 'facturier',
        });

        // Si c'est une invitation WhatsApp, ouvrir le lien
        if (inviteForm.value.type === 'phone' && response.whatsapp_link) {
            window.open(response.whatsapp_link, '_blank');
        }

        await loadInvitations();
        resetInviteForm();
        alert('Invitation envoyée avec succès !');
    } catch (error) {
        console.error('Erreur lors de l\'envoi de l\'invitation:', error);
        alert(error.response?.data?.message || 'Erreur lors de l\'envoi de l\'invitation');
    } finally {
        sendingInvitation.value = false;
    }
};

const resetInviteForm = () => {
    inviteForm.value = {
        type: 'email',
        email: '',
        phone: '',
        role: 'facturier',
    };
    showInviteForm.value = false;
};

const getInvitationLink = (token) => {
    return `${window.location.origin}/invitation/${token}`;
};

const getWhatsAppLink = (invitation) => {
    if (invitation.type !== 'phone' || !invitation.phone) return '#';
    const link = getInvitationLink(invitation.token);
    const phoneDigits = invitation.phone.replace(/\D/g, ''); // Chiffres seuls (indicatif + numéro)
    const message = encodeURIComponent(`Bonjour ! Vous avez été invité à rejoindre l'équipe de ${invitation.shop_name || 'notre boutique'}. Cliquez sur ce lien pour vous inscrire : ${link}`);
    return `https://wa.me/${phoneDigits}?text=${message}`;
};

const copyInvitationLink = async (token) => {
    const link = getInvitationLink(token);
    try {
        await navigator.clipboard.writeText(link);
        alert('Lien copié dans le presse-papiers !');
    } catch (error) {
        // Fallback pour les navigateurs qui ne supportent pas clipboard API
        const textarea = document.createElement('textarea');
        textarea.value = link;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        alert('Lien copié dans le presse-papiers !');
    }
};

const deleteInvitation = async (id) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette invitation ?')) {
        return;
    }
    try {
        await invitationService.delete(id);
        await loadInvitations();
        alert('Invitation supprimée avec succès !');
    } catch (error) {
        console.error('Erreur lors de la suppression:', error);
        alert('Erreur lors de la suppression de l\'invitation');
    }
};

const updateMemberRole = async (memberId, newRoleValue) => {
    if (!newRoleValue) {
        return;
    }
    
    try {
        await userService.update(memberId, { role: newRoleValue });
        await loadTeamMembers();
        alert('Rôle mis à jour avec succès !');
    } catch (error) {
        console.error('Erreur lors de la mise à jour du rôle:', error);
        alert(error.response?.data?.message || 'Erreur lors de la mise à jour du rôle');
    }
};

const deleteMember = async (memberId) => {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce membre de l\'équipe ?')) {
        return;
    }
    try {
        await userService.delete(memberId);
        await loadTeamMembers();
        alert('Membre supprimé avec succès !');
    } catch (error) {
        console.error('Erreur lors de la suppression:', error);
        alert(error.response?.data?.message || 'Erreur lors de la suppression du membre');
    }
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const isTeamLeader = (member) => {
    return member.id === user.value?.id || member.role === 'admin' || (!member.role && member.id === user.value?.id);
};

const getRoleLabel = (member) => {
    if (isTeamLeader(member)) {
        return 'Administrateur';
    }
    const role = member.role || 'membre';
    const roleLabels = {
        'admin': 'Administrateur',
        'manager': 'Manager',
        'facturier': 'Facturier',
        'membre': 'Membre',
    };
    return roleLabels[role] || role.charAt(0).toUpperCase() + role.slice(1);
};

const getRoleBadgeClass = (role) => {
    const roleClasses = {
        'admin': 'bg-yellow-400 dark:bg-yellow-500 text-black border-black dark:border-yellow-300',
        'manager': 'bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 border-blue-600 dark:border-blue-500',
        'facturier': 'bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 border-green-600 dark:border-green-500',
        'membre': 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 border-gray-600 dark:border-gray-500',
    };
    return roleClasses[role] || 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 border-gray-600 dark:border-gray-500';
};

const openPermissionsModal = async (member) => {
    selectedMember.value = member;
    showPermissionsModal.value = true;
    
    try {
        const response = await permissionService.getByUserId(member.id);
        currentPermissions.value = { ...response.permissions };
    } catch (error) {
        console.error('Erreur lors du chargement des permissions:', error);
        // Utiliser les permissions par défaut en cas d'erreur
        currentPermissions.value = {
            view_stock: false,
            modify_stock: false,
            view_products: true,
            modify_products: false,
            view_clients: true,
            modify_clients: false,
            view_sales: true,
            modify_sales: false,
            view_categories: false,
            modify_categories: false,
            view_reports: false,
        };
    }
};

const closePermissionsModal = () => {
    showPermissionsModal.value = false;
    selectedMember.value = null;
    currentPermissions.value = {
        view_stock: false,
        modify_stock: false,
        view_products: true,
        modify_products: false,
        view_clients: true,
        modify_clients: false,
        view_sales: true,
        modify_sales: false,
        view_categories: false,
        modify_categories: false,
        view_reports: false,
    };
};

const savePermissions = async () => {
    if (!selectedMember.value) return;
    
    savingPermissions.value = true;
    try {
        await permissionService.update(selectedMember.value.id, currentPermissions.value);
        alert('Permissions mises à jour avec succès !');
        closePermissionsModal();
    } catch (error) {
        console.error('Erreur lors de la sauvegarde des permissions:', error);
        alert(error.response?.data?.message || 'Erreur lors de la sauvegarde des permissions');
    } finally {
        savingPermissions.value = false;
    }
};

onMounted(async () => {
    await loadTeamMembers();
    await loadInvitations();
});
</script>
