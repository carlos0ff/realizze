<script setup lang="ts">
import { BriefcaseBusiness, BusFront, CreditCard, Gamepad2, Gift, House, ShoppingBasket, Target, Utensils, Zap } from 'lucide-vue-next'

defineProps<{ file: string }>()
// Centers in the original 375 × 812 screen, before scaling into the phone.
const overlays: Record<string, [typeof House, number, number, number][]> = {
    'new-bill': [
        [Zap, 56, 100, 24],
        [BriefcaseBusiness, 56, 196, 24], [Gamepad2, 144, 196, 24],
        [BusFront, 232, 196, 24], [House, 320, 196, 24],
        [ShoppingBasket, 56, 290, 24], [CreditCard, 144, 290, 24],
        [Gift, 232, 290, 24], [Utensils, 320, 290, 24],
    ],
    'category-details': [[Utensils, 188, 217, 38]],
    'category-new': [[House, 36, 554, 28]],
    'goal-edit': [[Target, 188, 217, 38]],
}
</script>

<template>
    <svg v-if="overlays[file]" viewBox="0 0 375 812" class="absolute inset-0 size-full text-[#23364b]" aria-hidden="true">
        <component v-for="([icon, x, y, size], i) in overlays[file]" :key="i"
            :is="icon" :x="x - size / 2" :y="y - size / 2" :size="size" :stroke-width="1.9" />
    </svg>
</template>
