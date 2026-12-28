<script setup lang="ts">
import { computed, ref } from 'vue'
import { defaultAuthor, type Article } from '@/lib/blog/article'

const props = defineProps<{
    author: Article['author']
}>()

const person = computed(() => props.author ?? defaultAuthor)
const failedPhoto = ref('')

const initials = computed(() => person.value.name.trim().split(/\s+/).slice(0, 2).map(word => word.charAt(0)).join('').toUpperCase())

</script>

<template>
    <span class="inline-flex min-w-0 items-center gap-3 text-sm font-bold">
        <img
            v-if="person.photo && failedPhoto !== person.photo"
            :src="person.photo"
            alt=""
            width="40"
            height="40"
            referrerpolicy="no-referrer"
            class="size-10 shrink-0 rounded-full object-cover ring-1 ring-current/20"
            @error="failedPhoto = person.photo"
        />
        <span
            v-else aria-hidden="true"
            class="grid size-10 shrink-0 place-items-center rounded-full bg-emerald-100 text-emerald-950">
            {{ initials }}
        </span>

        <span class="wrap-anywhere">
            {{ person.name }}
        </span>
    </span>
</template>
