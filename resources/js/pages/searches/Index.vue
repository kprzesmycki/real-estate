<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Bookmark } from '@lucide/vue';
import EmptyState from '@/components/EmptyState.vue';
import { index } from '@/routes/searches';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Zapisane wyszukiwania', href: index() }],
    },
});
</script>

<template>
    <Head title="Zapisane wyszukiwania" />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <EmptyState
            :icon="Bookmark"
            title="Brak zapisanych wyszukiwań"
            description="Zapisane wyszukiwania określają, czego szukamy i jak często."
        />
    </div>
</template>
