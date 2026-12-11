<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Building2 } from '@lucide/vue';
import EmptyState from '@/components/EmptyState.vue';
import { index } from '@/routes/listings';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Oferty', href: index() }],
    },
});
</script>

<template>
    <Head title="Oferty" />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <EmptyState
            :icon="Building2"
            title="Brak ofert"
            description="Oferty pojawią się tutaj po pierwszym pobraniu z portali."
        />
    </div>
</template>
