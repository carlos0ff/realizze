<script setup lang="ts">
import { Toaster as Sonner } from "vue-sonner";
import type { ToasterProps } from "vue-sonner";

const props = withDefaults(defineProps<ToasterProps>(), {
    position: "top-right",
    theme: "light",
    richColors: true,
    closeButton: true,
    duration: 4000,
    visibleToasts: 3,
    expand: false,
    offset: "24px",
});
</script>

<template>
    <Sonner
        v-bind="props"
        class="realizze-toaster"
        :toast-options="{
            style: {
                borderRadius: '12px',
                fontFamily: 'Sora, sans-serif',
            },
        }"
    />
</template>
