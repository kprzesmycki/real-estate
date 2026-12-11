<script setup lang="ts">
import type { Component } from 'vue';

defineProps<{
    icon: Component;
    title: string;
    description: string;
}>();
</script>

<template>
    <div
        class="flex flex-1 flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-sidebar-border/70 p-10 text-center dark:border-sidebar-border"
    >
        <component :is="icon" class="size-10 text-muted-foreground" />
        <h2 class="text-lg font-semibold">{{ title }}</h2>
        <p class="max-w-md text-sm text-muted-foreground">{{ description }}</p>
        <slot />
    </div>
</template>
