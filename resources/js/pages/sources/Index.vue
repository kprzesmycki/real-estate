<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Radar } from '@lucide/vue';
import EmptyState from '@/components/EmptyState.vue';
import { index } from '@/routes/sources';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Źródła', href: index() }],
    },
});
</script>

<template>
    <Head title="Źródła" />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <EmptyState
            :icon="Radar"
            title="Brak danych o źródłach"
            description="Tutaj zobaczysz stan scraperów dla poszczególnych portali."
        />
    </div>
</template>
