<script setup>
import SessionStatus from "./components/SessionStatus.vue";
</script>

<template>
    <nav>
        <RouterLink :to="{ name: 'tournois' }">Tournois</RouterLink>
        <SessionStatus />
    </nav>

    <main>
        <RouterView />
    </main>
</template>
