<template>
    <nav>
        <RouterLink :to="{ name: 'tournois' }">Tournois</RouterLink>
    </nav>

    <main>
        <RouterView />
    </main>
</template>
