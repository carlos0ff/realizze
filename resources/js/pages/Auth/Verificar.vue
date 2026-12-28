<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3'
import auth from '@/wayfinder/routes/auth'
import AuthLayout from '@/components/auth/AuthLayout.vue'


const props = defineProps<{ email: string }>()
const form = useForm({ code: '' })
const resend = useForm({ email: props.email })
function sendAgain() {
    resend.submit(auth.password.email(), { onSuccess: () => { form.reset(); form.clearErrors() } })
}
</script>

<template>
    <AuthLayout :step="2" title="Código de verificação" :subtitle="'Se houver uma conta para ' + email + ', você receberá um código válido por 10 minutos.'">
        <form @submit.prevent="form.submit(auth.password.verify())">
            <label for="code" class="text-sm font-medium">Digite os seis dígitos</label>
            <div class="relative">
                <input id="code" v-model="form.code" class="peer absolute inset-0 z-10 w-full cursor-text opacity-0" type="text" inputmode="numeric"
                    autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required />
                <div aria-hidden="true" class="grid grid-cols-6 gap-2 rounded-lg peer-focus:ring-2 peer-focus:ring-floresta peer-focus:ring-offset-2">
                    <span v-for="n in 6" :key="n" class="grid h-14 place-items-center rounded-md border bg-white font-mono text-2xl"
                        :class="n === form.code.length + 1 ? 'border-floresta' : 'border-floresta/30'">{{ form.code[n - 1] }}</span>
                </div>
            </div>
            <p v-if="form.errors.code || resend.errors.email" role="alert">{{ form.errors.code || resend.errors.email }}</p>
            <button type="submit" :disabled="form.processing || resend.processing">Verificar código</button>
        </form>
        <p class="mt-6 text-center text-sm">Não recebeu?
            <button type="button" class="cursor-pointer font-semibold text-floresta hover:text-profundo hover:underline" :disabled="resend.processing || form.processing" @click="sendAgain">Reenviar código</button>
        </p>
        <p v-if="resend.recentlySuccessful" role="status" class="mt-2 text-center text-sm">Solicitação enviada.</p>
        <Link :href="auth.password.request()" class="mt-4 block text-center text-sm">Alterar e-mail</Link>
    </AuthLayout>
</template>
