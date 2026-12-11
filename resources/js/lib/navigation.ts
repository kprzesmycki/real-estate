import { Bookmark, Building2, Copy, LayoutGrid, Radar } from '@lucide/vue';
import { dashboard } from '@/routes';
import { index as duplicates } from '@/routes/duplicates';
import { index as listings } from '@/routes/listings';
import { index as searches } from '@/routes/searches';
import { index as sources } from '@/routes/sources';
import type { NavItem } from '@/types';

export const mainNavItems: NavItem[] = [
    { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
    { title: 'Oferty', href: listings(), icon: Building2 },
    { title: 'Wyszukiwania', href: searches(), icon: Bookmark },
    { title: 'Duplikaty', href: duplicates(), icon: Copy },
    { title: 'Źródła', href: sources(), icon: Radar },
];
