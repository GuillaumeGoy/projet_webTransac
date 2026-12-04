<script setup>
import { onMounted, ref } from "vue";
import { api } from "../services/http";

const tournois = ref([]);
const loading = ref(true);
const error = ref("");

async function loadTournois() {
    loading.value = true;
    error.value = "";

    try {
        const response = await api.get("/tournois");
        tournois.value = response.data.data;
    } catch {
        error.value = "Impossible de charger les tournois.";
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadTournois());
</script>

<template>
    <p v-if="loading">Chargement...</p>
    <p v-else-if="error" role="alert">{{ error }}</p>
    <p v-else-if="tournois.length === 0">Aucun tournoi.</p>

    <ul v-else>
        <li v-for="tournoi in tournois" :key="tournoi.id">
            <RouterLink :to="{ name: 'tournoi', params: { id: tournoi.id } }">
                {{ tournoi.tour_name }}
            </RouterLink>
        </li>
    </ul>
</template>
