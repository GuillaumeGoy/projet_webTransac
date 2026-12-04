<script setup>
import SessionStatus from "./components/SessionStatus.vue";
</script>

<template>
    <nav>
        <RouterLink :to="{ name: 'tournois' }">Tournois</RouterLink>
        <a href="/tournois/create">Créer un tournoi</a>
        <a href="/teams/create">Créer une équipe</a>
        <a href="/players/create">Créer un joueur</a>
        <a href="/compte">Mon compte</a>
        <SessionStatus />
    </nav>

    <main>
        <RouterView />
    </main>
</template>
