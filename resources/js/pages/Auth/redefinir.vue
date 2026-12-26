<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import auth from '@/wayfinder/routes/auth'
import AuthLayout from '@/components/auth/AuthLayout.vue'
import AuthField from '@/components/auth/AuthField.vue'


const form = useForm({ password: '', password_confirmation: '' })
</script>

<template>
    <AuthLayout :step="3" title="Crie uma nova senha" subtitle="Use pelo menos oito caracteres.">
        <form @submit.prevent="form.submit(auth.password.update())">
            <AuthField v-model="form.password" name="password" label="Senha" type="password" autocomplete="new-password" placeholder="Pelo menos 8 caracteres" minlength="8" :error="form.errors.password" />
            <AuthField v-model="form.password_confirmation" name="password_confirmation" label="Confirme a senha" type="password" autocomplete="new-password" :error="form.errors.password_confirmation" />
            <button type="submit" :disabled="form.processing">Salvar nova senha</button>
        </form>
    </AuthLayout>
</template>
