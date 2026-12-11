<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Monitor, Moon, Sun } from '@lucide/vue';
import { useEventListener } from '@vueuse/core';
import { ref } from 'vue';
import {
    CommandDialog,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
    CommandSeparator,
} from '@/components/ui/command';
import { useAppearance } from '@/composables/useAppearance';
import { mainNavItems } from '@/lib/navigation';
import type { NavItem } from '@/types';

const open = ref(false);
const { updateAppearance } = useAppearance();

const themes = [
    { value: 'light', label: 'Motyw: jasny', icon: Sun },
    { value: 'dark', label: 'Motyw: ciemny', icon: Moon },
    { value: 'system', label: 'Motyw: systemowy', icon: Monitor },
] as const;

useEventListener(window, 'keydown', (event: KeyboardEvent) => {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        open.value = !open.value;
    }
});

function go(href: NavItem['href']): void {
    open.value = false;
    router.visit(href);
}

function setTheme(value: (typeof themes)[number]['value']): void {
    open.value = false;
    updateAppearance(value);
}
</script>

<template>
    <CommandDialog v-model:open="open">
        <CommandInput placeholder="Dokąd chcesz przejść?" />
        <CommandList>
            <CommandEmpty>Brak wyników.</CommandEmpty>
            <CommandGroup heading="Nawigacja">
                <CommandItem
                    v-for="page in mainNavItems"
                    :key="page.title"
                    :value="page.title"
                    @select="go(page.href)"
                >
                    <component :is="page.icon" v-if="page.icon" />
                    <span>{{ page.title }}</span>
                </CommandItem>
            </CommandGroup>
            <CommandSeparator />
            <CommandGroup heading="Wygląd">
                <CommandItem
                    v-for="theme in themes"
                    :key="theme.value"
                    :value="theme.label"
                    @select="setTheme(theme.value)"
                >
                    <component :is="theme.icon" />
                    <span>{{ theme.label }}</span>
                </CommandItem>
            </CommandGroup>
        </CommandList>
    </CommandDialog>
</template>
