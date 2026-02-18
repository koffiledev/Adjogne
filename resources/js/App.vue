<template>
    <Layout>
        <router-view />
    </Layout>
</template>

<script setup>
import { onMounted } from 'vue';
import Layout from './components/Layout.vue';
import { useAuth } from './composables/useAuth';

const { fetchUser } = useAuth();

onMounted(async () => {
    // Tenter de récupérer l'utilisateur au chargement de l'application
    try {
        await fetchUser();
    } catch (error) {
        // L'utilisateur n'est pas authentifié, ce n'est pas grave
    }
});
</script>

<style>
#app {
    min-height: 100vh;
    background-color: #ffffff;
}
.dark #app {
    background-color: #111827;
}
</style>
