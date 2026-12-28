<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import auth from '@/wayfinder/routes/auth';
import AuthLayout from '@/components/auth/AuthLayout.vue';
import AuthField from '@/components/auth/AuthField.vue';
import { toast } from 'vue-sonner';

defineProps<{ status?: string }>()

const form = useForm({ email: '', password: '', remember: false });
function submit() {
    form.submit(auth.login.store(), {
        onError: errors => toast.error(errors.email || errors.password || 'Confira os dados informados.'),
        onFinish: () => form.reset('password'),
    })
};

</script>

<template>
    <AuthLayout title="Entre na sua conta" subtitle="Use seu e-mail e sua senha para acessar o Realizze.">
        <p v-if="status" role="status" class="mb-5 rounded-md bg-dourado/20 p-3 text-sm text-profundo">
            {{ status }}
        </p>

        <form @submit.prevent="submit">
            <AuthField
                v-model="form.email"
                name="email"
                type="email"
                label="E-mail"
                autocomplete="email"
                placeholder="seu@email.com"
                :error="form.errors.email"
            />
            <AuthField
                v-model="form.password"
                name="password"
                type="password"
                label="Senha"
                autocomplete="current-password"
                :error="form.errors.password"
            />
            <div class="flex flex-wrap justify-between gap-3 text-sm">
                <label class="flex items-center gap-2">
                    <input
                        v-model="form.remember"
                        type="checkbox"
                        class="size-4 accent-floresta"
                    />
                    Lembrar-me
                </label>
                <Link :href="auth.password.request()">Esqueceu a senha?</Link>
            </div>
            <button type="submit" :disabled="form.processing">
                {{ form.processing ? 'Entrando…' : 'Entrar' }}
            </button>
        </form>
        
        <p class="mt-6 text-center text-sm">
            Ainda não tem conta?
            <Link :href="auth.register()">
                Criar conta
            </Link>
        </p>
    </AuthLayout>
</template>
