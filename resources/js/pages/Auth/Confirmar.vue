<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3'
import auth from '@/wayfinder/routes/auth'
import AuthLayout from '@/components/auth/AuthLayout.vue'
import AuthField from '@/components/auth/AuthField.vue'


const props = defineProps<{ email: string }>()
const form = useForm({ email: props.email })
</script>

<template>
    <AuthLayout :step="1" title="Confirme seu e-mail" subtitle="Confira o endereço antes de solicitar o código de verificação.">
        <form @submit.prevent="form.submit(auth.password.email())">
            <AuthField v-model="form.email" name="email" type="email" label="E-mail" autocomplete="email" placeholder="seu@email.com" :error="form.errors.email" />
            <button type="submit" :disabled="form.processing">
                {{ form.processing ? 'Enviando…' : 'Enviar código de verificação' }}
            </button>
        </form>
        <Link :href="auth.password.request()" class="mt-6 block text-center text-sm">Voltar</Link>
    </AuthLayout>
</template>
