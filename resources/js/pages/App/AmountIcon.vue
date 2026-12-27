<script setup lang="ts">

defineProps<{
    type: 'income' | 'expense' | 'balance'
}>()

</script>

<template>

    <svg aria-hidden="true" width="32" height="32" viewBox="0 0 256 256" fill="none"
        :stroke="type === 'balance' ? '#fff' : type === 'income' ? '#00b37e' : '#f75a68'"
        stroke-width="16" stroke-linecap="round" stroke-linejoin="round">
        <template v-if="type === 'balance'">
            <line x1="128" y1="24" x2="128" y2="232" />
            <path d="M184,88a40,40,0,0,0-40-40H108a40,40,0,0,0,0,80h44a40,40,0,0,1,0,80H104a40,40,0,0,1-40-40" />
        </template>

        <template v-else>
            <circle cx="128" cy="128" r="96" />
            <polyline :points="type === 'income' ? '94.1 121.9 128 88 161.9 121.9' : '94.1 134.1 128 168 161.9 134.1'" />
            <line x1="128" y1="88" x2="128" y2="168" />
        </template>
    </svg>
</template>
