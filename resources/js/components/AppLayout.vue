<template>
    <div class="flex min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
        <Sidebar />

        <!-- Contenu principal -->
        <div class="flex-1 ml-64 p-8">
            <div class="max-w-7xl mx-auto">
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup>
import Sidebar from './Sidebar.vue';
</script>
