<script setup>
import { ref } from 'vue'

const menuAberto = ref(false)

const links = [
  { texto: 'Recursos', href: '/#recursos', seta: true },
  { texto: 'Planos', href: '/planos' },
  { texto: 'Aprender', href: 'https://www.organizze.com.br/blog/', seta: true },
]
</script>

<template>

  <header class="relative z-10 bg-[#f2f4e7] font-['AllianceNo2','Inter',sans-serif] text-[#26281C]">
    <div class="mx-auto flex h-21 max-w-298 items-center justify-between gap-4 px-4">
      <a href="/" aria-label="Organizze, página inicial" class="flex">
       <img
        src="/images/brand/realizze.svg"
        alt="Organizze"
        width="176"
        height="42"
        class="block h-auto w-42.5"
        />
      </a>

      <nav aria-label="Principal" class="hidden md:block">
        <ul class="flex items-center gap-9 text-[17px]">
          <li v-for="link in links" :key="link.texto">
            <a :href="link.href" class="flex items-center gap-2 hover:text-[#0E7A31]">
              {{ link.texto }}
              <svg v-if="link.seta" class="size-4"viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" >
                <path d="m6 9 6 6 6-6" />
              </svg>
            </a>
          </li>
        </ul>
      </nav>

      <div class="flex items-center gap-5.5">
        <a href="#" class="hidden text-[17px] md:block">Entrar</a>
        <a href="#" class="flex min-h-12 items-center whitespace-nowrap rounded-xl bg-[#0E7A31] px-5 font-semibold text-[#FEFDF9] hover:bg-[#0B6328]">
          Testar grátis
        </a>

        <button type="button" class="flex size-11 items-center justify-center rounded-xl border border-[#DBDED8] bg-[#FEFDF9] md:hidden"aria-label="Abrir menu" :aria-expanded="menuAberto" @click="menuAberto = !menuAberto" >
          <svg class="size-5.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>

    <nav v-if="menuAberto" aria-label="Menu mobile" class="border-t border-[#E8EAE4] px-4 py-3 md:hidden">
      <ul class="flex flex-col gap-3">
        <li v-for="link in links" :key="link.texto">
          <a :href="link.href" class="block py-1">{{ link.texto }}</a>
        </li>
        <li>
          <a href="#" class="block py-1">Entrar</a>
        </li>
      </ul>
    </nav>
  </header>


</template>
