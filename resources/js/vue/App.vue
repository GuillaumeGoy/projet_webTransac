<script setup>
import SessionStatus from "./components/SessionStatus.vue";
</script>

<template>
    <nav>
        <RouterLink :to="{ name: 'articles' }">Articles</RouterLink>
        <SessionStatus />
    </nav>

    <main>
        <RouterView />
    </main>
</template>
