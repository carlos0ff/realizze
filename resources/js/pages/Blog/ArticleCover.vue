<script setup lang="ts">
defineProps<{ post: { cover?: string | null; category?: { slug: string } | null } }>()
const photos: Record<string, string> = {
    organizacao: '/images/blog/organizacao.jpg',
    cartoes: '/images/blog/cartoes.jpg',
    metas: '/images/blog/metas.jpg',
    planejamento: '/images/blog/planejamento.jpg',
}
</script>

<template>
    <img
        :src="post.cover || photos[post.category?.slug ?? ''] || photos.planejamento"
        alt="" decoding="async"
        class="block size-full object-cover"
    />
</template>
