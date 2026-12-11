<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Copy } from '@lucide/vue';
import EmptyState from '@/components/EmptyState.vue';
import { index } from '@/routes/duplicates';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Duplikaty', href: index() }],
    },
});
</script>

<template>
    <Head title="Duplikaty" />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <EmptyState
            :icon="Copy"
            title="Brak duplikatów do przejrzenia"
            description="Pary ofert, których nie da się scalić automatycznie, trafią tutaj."
        />
    </div>
</template>
