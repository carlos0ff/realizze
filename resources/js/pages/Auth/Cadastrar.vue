<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3'
import auth from '@/wayfinder/routes/auth'
import AuthLayout from '@/components/auth/AuthLayout.vue'
import AuthField from '@/components/auth/AuthField.vue'


const form = useForm({ name: '', email: '', password: '', password_confirmation: '' })
function submit() {
    form.submit(auth.register.store(), { onFinish: () => form.reset('password', 'password_confirmation') })
}
</script>

<template>
    <AuthLayout signup title="Crie sua conta" subtitle="Preencha seus dados para começar a usar o Realizze.">
        <form @submit.prevent="submit">
            <AuthField v-model="form.name" name="name" label="Nome completo" autocomplete="name" :error="form.errors.name" />
            <AuthField v-model="form.email" name="email" type="email" label="E-mail" autocomplete="email" placeholder="seu@email.com" :error="form.errors.email" />
            <AuthField v-model="form.password" name="password" label="Senha" type="password" autocomplete="new-password" placeholder="Pelo menos 8 caracteres" minlength="8" :error="form.errors.password" />
            <AuthField v-model="form.password_confirmation" name="password_confirmation" label="Confirme a senha" type="password" autocomplete="new-password" :error="form.errors.password_confirmation" />
            <button type="submit" :disabled="form.processing">Criar minha conta</button>
        </form>
        <p class="mt-6 text-center text-sm">Já tem uma conta? <Link :href="auth.login()">Entrar</Link></p>
    </AuthLayout>
</template>
