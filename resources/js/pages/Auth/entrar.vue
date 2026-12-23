<script setup lang="ts">
import 'vue-sonner/style.css';
import { useForm } from '@inertiajs/vue3';

import { store as actionForm } from '@/actions/App/Http/Controllers/Auth/LoginController';
import { LoaderCircle } from 'lucide-vue-next';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const handleSubmit = () => {
    form.submit(actionForm(), {
        preserveScroll: true,
        preserveState: true,

        onFinish: () => form.reset('password'),
    });
};

</script>

<template>

    <div class="flex min-h-screen bg-[#F8FAF5]">
        <!-- PAINEL ESQUERDO -->
        <div class="relative hidden w-145 shrink-0 overflow-hidden bg-[#08483E] lg:block">
            <div class="relative z-10 flex h-full flex-col px-12 py-10">
                <img src="/images/brand/realizze-animated.svg"alt="Realizze"class="h-7 w-auto self-start"/>

                <!-- Conteúdo centralizado -->
                <blockquote class="flex flex-1 flex-col justify-center gap-6">
                    <p class="font-serif text-[44px] leading-14 font-medium tracking-[-0.01em] text-balance text-emerald-50 italic">
                        “Organize suas finanças, acompanhe seus gastos e conquiste seus objetivos.”
                    </p>

                    <div class="h-px w-12 shrink-0 bg-linear-to-r from-gold-400 to-gold-400/0"></div>

                    <p class="max-w-90 text-sm leading-6 text-emerald-100/80">
                        Controle total do seu dinheiro, em um só lugar.
                    </p>
                </blockquote>
            </div>
        </div>

        <!-- LADO DO FORMULÁRIO -->
        <div class="flex w-full flex-1 items-center justify-center px-6 py-16 lg:px-20">
            <div class="flex w-full max-w-120 flex-col gap-10">
                <div class="flex justify-center lg:hidden">
                    <img
                        src="/images/brand/realizze-animated-green.svg"
                        alt="Realizze"
                        class="h-13 w-auto"
                    />
                </div>

                <!-- cabeçalho -->
                <div class="flex flex-col gap-2">
                    <span class="hidden text-[10px] leading-4 font-medium tracking-widest text-emerald-700 uppercase lg:block">
                        Suas finanças, sob controle
                    </span>
                    <h1 class="text-onyx-900 text-[33px] leading-9 font-extrabold tracking-[-0.02em] lg:leading-10">
                        Entre na sua conta
                    </h1>
                    <p class="text-onyx-600 text-[12px] leading-5 lg:text-sm">
                        Acompanhe seus gastos, receitas e metas de onde você parou.
                    </p>
                </div>

                <!-- Login Social -->
                <div class="flex flex-col gap-6">
                    <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                        <a href="#auth/google/redirect" class="bg-surface text-heading inset-ring-border hover:bg-surface-muted focus-visible:ring-primary-focus/15 flex w-full items-center justify-center gap-3 rounded-sm px-3 py-3 text-sm font-semibold shadow-xs inset-ring transition-colors focus-visible:ring-4 focus-visible:outline-none">
                            <svg viewBox="0 0 24 24" aria-hidden="true" class="size-5 shrink-0">
                                <path d="M12.0003 4.75C13.7703 4.75 15.3553 5.36002 16.6053 6.54998L20.0303 3.125C17.9502 1.19 15.2353 0 12.0003 0C7.31028 0 3.25527 2.69 1.28027 6.60998L5.27028 9.70498C6.21525 6.86002 8.87028 4.75 12.0003 4.75Z" fill="#EA4335" />
                                <path d="M23.49 12.275C23.49 11.49 23.415 10.73 23.3 10H12V14.51H18.47C18.18 15.99 17.34 17.25 16.08 18.1L19.945 21.1C22.2 19.01 23.49 15.92 23.49 12.275Z" fill="#4285F4" />
                                <path d="M5.26498 14.2949C5.02498 13.5699 4.88501 12.7999 4.88501 11.9999C4.88501 11.1999 5.01998 10.4299 5.26498 9.7049L1.275 6.60986C0.46 8.22986 0 10.0599 0 11.9999C0 13.9399 0.46 15.7699 1.28 17.3899L5.26498 14.2949Z" fill="#FBBC05" />
                                <path d="M12.0004 24.0001C15.2404 24.0001 17.9654 22.935 19.9454 21.095L16.0804 18.095C15.0054 18.82 13.6204 19.245 12.0004 19.245C8.8704 19.245 6.21537 17.135 5.2654 14.29L1.27539 17.385C3.25539 21.31 7.3104 24.0001 12.0004 24.0001Z" fill="#34A853" />
                            </svg>
                            <span>
                                <span class="lg:hidden">Entrar com o </span>Google
                            </span>
                        </a>

                        <a href="#auth/facebook/redirect" class="bg-surface text-heading inset-ring-border hover:bg-surface-muted focus-visible:ring-primary-focus/15 flex w-full items-center justify-center gap-3 rounded-sm px-3 py-3 text-sm font-semibold shadow-xs inset-ring transition-colors focus-visible:ring-4 focus-visible:outline-none">
                            <svg viewBox="0 0 24 24" fill="#1877F2" aria-hidden="true" class="size-5 shrink-0">
                                <path d="M24 12.07C24 5.41 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.04V9.41c0-3.02 1.8-4.7 4.54-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.5c-1.5 0-1.96.93-1.96 1.89v2.26h3.32l-.53 3.5h-2.8V24C19.62 23.1 24 18.1 24 12.07z" />
                            </svg>
                            <span>
                                <span class="lg:hidden">Entrar com o </span>Facebook
                            </span>
                        </a>
                    </div>

                    <div class="relative uppercase">
                        <div aria-hidden="true" class="absolute inset-0 flex items-center">
                            <div class="border-border w-full border-t"></div>
                        </div>
                        <div class="relative flex justify-center text-sm leading-6 font-medium">
                            <span class="bg-[#F8FAF5] text-body px-6 ">ou</span>
                        </div>
                    </div>
                </div>

                <!-- Formulário -->
                <form class="flex flex-col gap-5" @submit.prevent="handleSubmit">
    <!-- E-mail -->
    <div class="flex flex-col gap-2">
        <label
            for="email"
            class="block text-xs leading-4 font-medium tracking-widest text-[#34594F] uppercase"
        >
            E-mail
        </label>

        <div
            class="group flex w-full items-center gap-2.5 rounded-md border
                   border-[#C8D8D3] bg-white p-4 shadow-xs
                   transition-all duration-200
                   hover:border-[#83B5A8]
                   focus-within:border-[#0C5646]
                   focus-within:ring-3
                   focus-within:ring-[#0C5646]/10"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="size-4 shrink-0 text-[#648C81]
                       transition-colors duration-200
                       group-focus-within:text-[#0C5646]"
                aria-hidden="true"
            >
                <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />
                <rect x="2" y="4" width="20" height="16" rx="2" />
            </svg>

            <input
                id="email"
                v-model="form.email"
                type="email"
                autocomplete="email"
                placeholder="seu@email.com"
                class="w-full border-0 bg-transparent p-0
                       text-[15px] leading-4.5 text-[#123C34]
                       caret-[#0C5646]
                       placeholder:text-[#829791]
                       focus:ring-0 focus:outline-hidden"
            />
        </div>

        <p v-if="form.errors.email" class="text-sm text-red-600">
            {{ form.errors.email }}
        </p>
    </div>

    <!-- Senha -->
    <div class="flex flex-col gap-2">
        <label
            for="password"
            class="block text-xs leading-4 font-medium tracking-widest text-[#34594F] uppercase"
        >
            Senha
        </label>

        <div
            class="group flex w-full items-center gap-2.5 rounded-md border
                   border-[#C8D8D3] bg-white p-4 shadow-xs
                   transition-all duration-200
                   hover:border-[#83B5A8]
                   focus-within:border-[#0C5646]
                   focus-within:ring-3
                   focus-within:ring-[#0C5646]/10"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="size-4 shrink-0 text-[#648C81]
                       transition-colors duration-200
                       group-focus-within:text-[#0C5646]"
                aria-hidden="true"
            >
                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>

            <input
                id="password"
                v-model="form.password"
                type="password"
                autocomplete="current-password"
                placeholder="••••••••"
                class="w-full border-0 bg-transparent p-0
                       text-[15px] leading-4.5 text-[#123C34]
                       caret-[#0C5646]
                       placeholder:text-[#829791]
                       focus:ring-0 focus:outline-hidden"
            />
        </div>

        <p v-if="form.errors.password" class="text-sm text-red-600">
            {{ form.errors.password }}
        </p>
    </div>

    <!-- Lembrar-me e recuperação de senha -->
    <div class="flex items-center justify-between">
        <label class="group flex cursor-pointer items-center gap-2">
            <input
                v-model="form.remember"
                type="checkbox"
                name="remember"
                class="size-4 cursor-pointer rounded-sm
                       accent-[#0C5646]
                       focus-visible:ring-3
                       focus-visible:ring-[#0C5646]/15
                       focus-visible:ring-offset-2"
            />

            <span
                class="text-sm leading-4 text-[#34594F]
                       transition-colors duration-200
                       group-hover:text-[#0C5646]"
            >
                Lembrar-me
            </span>
        </label>

        <a
            href="#esqueci"
            class="text-sm leading-5 font-medium text-[#0C5646]
                   transition-colors duration-200
                   hover:text-[#08483E] hover:underline
                   hover:underline-offset-4"
        >
            Esqueceu a senha?
        </a>
    </div>

    <!-- Botão Entrar -->
    <button
        type="submit"
        :disabled="form.processing"
        class="mt-2 flex w-full cursor-pointer items-center
               justify-center gap-2 rounded-md bg-[#0C5646]
               px-4 py-4 text-[15px] leading-4.5
               font-semibold text-white shadow-xs
               transition-all duration-200
               hover:bg-[#08483E]
               hover:shadow-md hover:shadow-[#0C5646]/15
               active:scale-[0.99] active:bg-[#063B33]
               focus-visible:ring-4
               focus-visible:ring-[#0C5646]/20
               focus-visible:outline-none
               disabled:cursor-not-allowed
               disabled:opacity-60"
    >
        <LoaderCircle
            v-if="form.processing"
            class="size-4 animate-spin"
        />

        {{ form.processing ? 'Entrando...' : 'Entrar' }}
    </button>
</form>

                <!-- Rodapé -->
                <div class="flex flex-col items-center gap-4 text-center">
                    <p class="text-onyx-700 text-sm leading-5">
                        Ainda não tem conta?
                        <a href="#cadastro" class="font-semibold text-emerald-700 hover:text-emerald-600 hover:underline">Criar conta</a>
                    </p>

                    <div class="h-px w-full bg-linear-to-r from-transparent via-onyx-200 to-transparent"></div>

                    <p class="text-onyx-500 text-xs leading-4">
                        Ao fazer login, você concorda com nossos <br />
                        <a href="#termos" class="hover:text-onyx-900 underline underline-offset-2">Termos de Uso e Política de Privacidade</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
