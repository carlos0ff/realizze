<script setup lang="ts">
import { Head, Link } from "@inertiajs/vue3";
import { logout } from "@/wayfinder/routes/auth";

</script>

<template>
    <Head title="Início" />
    <main class="min-h-screen bg-onyx-100 text-profundo">
        <header class="flex items-center justify-between bg-petroleo px-6 py-5 text-white md:px-12">
            <img src="/images/brand/realizze-animated.svg" alt="Realizze" class="h-8 w-auto" />
            <Link :href="logout()" as="button" class="cursor-pointer rounded border border-white/50 px-5 py-2 hover:bg-white/10">Sair</Link>
        </header>
        <h1 class="px-6 py-12 text-3xl font-bold md:px-12">Boas-vindas ao Realizze!</h1>
    </main>
</template>
