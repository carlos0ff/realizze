<script setup lang="ts">
import { ref } from 'vue'
import { Eye, EyeOff } from 'lucide-vue-next'

defineOptions({ inheritAttrs: false })
defineProps<{ name: string; label: string; type?: string; error?: string }>()
const model = defineModel<string>({required:true})
const visible = ref(false)
</script>

<template>
    <div>
        <label :for="name" class="mb-2 block text-sm font-medium">{{ label }}</label>
        <div class="relative">
            <input :id="name" v-model="model" :name="name" :type="visible ? 'text' : type || 'text'"
                :aria-invalid="!!error" :aria-describedby="error ? name + '-error' : undefined"
                class="h-12 w-full rounded-md border border-floresta/30 bg-white px-4 text-profundo placeholder:text-profundo/60 focus:border-floresta focus:ring-3 focus:ring-floresta/15 focus:outline-none aria-invalid:border-red-600"
                :class="type === 'password' && 'pr-12'" required v-bind="$attrs" />
            <button v-if="type === 'password'" type="button" :aria-label="visible ? 'Ocultar senha' : 'Mostrar senha'"
                class="absolute inset-y-0 right-0 grid w-12 cursor-pointer place-items-center text-floresta hover:text-profundo" @click="visible = !visible">
                <component :is="visible ? EyeOff : Eye" class="size-5" />
            </button>
        </div>
        <p v-if="error" :id="name + '-error'" role="alert" class="mt-1">{{ error }}</p>
    </div>
</template>
