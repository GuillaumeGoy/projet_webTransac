<script setup>
import { onMounted, ref } from "vue";
import { api } from "../services/http";

const currentUser = ref(null);

onMounted(async () => {
    try {
        const response = await api.get("/api/me");
        currentUser.value = response.data.user;
    } catch (error) {
        if (error.response?.status !== 401) {
            console.error("Impossible de charger la session.");
        }
    }
});
</script>

<template>
    <div v-if="currentUser">
        <span>Connecté : {{ currentUser.name }}</span>
    </div>
    <template v-else>
        <a href="/connexion">Connexion</a>
        <a href="/inscription">Inscription</a>
    </template>
</template>
