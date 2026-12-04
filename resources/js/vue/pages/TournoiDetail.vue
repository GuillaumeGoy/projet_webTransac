<script setup>
import { ref, watch } from "vue";
import { useRoute } from "vue-router";
import { api } from "../services/http";

const route = useRoute();
const tournoi = ref(null);
const loading = ref(true);
const notFound = ref(false);
const errorMessage = ref("");

watch(
    () => route.params.id,
    async (id) => {
        loading.value = true;
        tournoi.value = null;
        notFound.value = false;
        errorMessage.value = "";

        try {
            const response = await api.get(`/tournois/${id}`);
            if (id !== route.params.id) return;
            article.value = response.data.data;
        } catch (error) {
            if (id !== route.params.id) return;
            notFound.value = error.response?.status === 404;
            if (!notFound.value) {
                errorMessage.value = "Impossible de charger cet article.";
            }
        } finally {
            if (id === route.params.id) loading.value = false;
        }
    },
    { immediate: true },
);
</script>

<template>
    <p v-if="loading">Chargement...</p>
    <p v-else-if="notFound">Ressource introuvable.</p>
    <p v-else-if="errorMessage" role="alert">{{ errorMessage }}</p>
    <tournoi v-else-if="tournoi">
        <h1>{{ tournoi.title }}</h1>
        <p>{{ tournoi.content }}</p>
    </tournoi>
</template>
