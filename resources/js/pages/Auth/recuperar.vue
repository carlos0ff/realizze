<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3'
import auth from '@/wayfinder/routes/auth'
import AuthLayout from '@/components/auth/AuthLayout.vue'
import AuthField from '@/components/auth/AuthField.vue'


const form = useForm({ email: '' })
</script>

<template>
    <AuthLayout :step="0" title="Esqueceu sua senha?" subtitle="Informe o e-mail que você usou no cadastro.">
        <form @submit.prevent="form.submit(auth.password.prepare())">
            <AuthField v-model="form.email" name="email" type="email" label="E-mail" autocomplete="email" placeholder="seu@email.com" :error="form.errors.email" />
            <button type="submit" :disabled="form.processing">Continuar</button>
        </form>
        <p class="mt-6 text-center text-sm">Lembrou a senha? <Link :href="auth.login()">Entrar</Link></p>
    </AuthLayout>
</template>
