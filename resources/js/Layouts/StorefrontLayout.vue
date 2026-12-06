<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useCart } from '@/lib/cart';
import { useTheme } from '@/lib/theme';
import { peso } from '@/lib/format';
import ToastNotification from '@/Components/ToastNotification.vue';

const page = usePage();
const { totalCount } = useCart();
const { theme, toggleTheme } = useTheme();

const navScentNotes = computed(() => page.props.navScentNotes || []);
const currentUrl = computed(() => page.url || '/');

const catOpen = ref(false);
const searchTerm = ref('');
const suggestions = ref([]);
const showSuggestions = ref(false);
let searchTimer = null;
let hoverTimer = null;

function isActive(prefix) {
    if (prefix === '/') return currentUrl.value === '/';
    return currentUrl.value.startsWith(prefix);
}

function handleSearchInput() {
    clearTimeout(searchTimer);
    const term = searchTerm.value.trim();
    if (!term) {
        suggestions.value = [];
        showSuggestions.value = false;
        return;
    }
    searchTimer = setTimeout(async () => {
        try {
            const res = await fetch(`/api/search?q=${encodeURIComponent(term)}`);
            if (res.ok) {
                suggestions.value = await res.json();
                showSuggestions.value = suggestions.value.length > 0;
            }
        } catch {
            suggestions.value = [];
        }
    }, 180);
}

function submitSearch() {
    showSuggestions.value = false;
    const term = searchTerm.value.trim();
    router.get('/shop', term ? { q: term } : {}, { preserveScroll: false });
}

function openCat() {
    clearTimeout(hoverTimer);
    catOpen.value = true;
}

function closeCatDelayed() {
    hoverTimer = setTimeout(() => {
        catOpen.value = false;
    }, 160);
}

function onDocClick(e) {
    if (!e.target.closest?.('[data-search-wrap]')) {
        showSuggestions.value = false;
    }
    if (!e.target.closest?.('[data-cat-wrap]')) {
        catOpen.value = false;
    }
}

function onKeydown(e) {
    if (e.key === 'Escape') {
        catOpen.value = false;
        showSuggestions.value = false;
    }
}

onMounted(() => {
    document.addEventListener('click', onDocClick);
    document.addEventListener('keydown', onKeydown);
});
onUnmounted(() => {
    document.removeEventListener('click', onDocClick);
    document.removeEventListener('keydown', onKeydown);
});
</script>

<template>
    <div class="flex min-h-screen flex-col bg-bg text-ink">
        <header class="sticky top-0 z-30 border-b border-line bg-card/95 backdrop-blur">
            <div class="mx-auto flex max-w-[1180px] flex-wrap items-center gap-3 px-4 py-3 sm:gap-4 sm:px-5">
                <Link href="/" class="flex items-center gap-1 text-2xl font-medium tracking-tight text-ink sm:text-3xl" aria-label="FragrancelabPH home">
                    <span>Fragrancelab<b class="font-semibold text-acc">PH</b></span>
                </Link>

                <form
                    data-search-wrap
                    class="relative order-3 flex w-full flex-1 items-center gap-2 sm:order-none sm:w-auto"
                    role="search"
                    @submit.prevent="submitSearch"
                >
                    <input
                        v-model="searchTerm"
                        type="search"
                        placeholder="Search perfumes, notes or scents"
                        autocomplete="off"
                        aria-label="Search products"
                        class="w-full rounded-full border border-line bg-bg px-4 py-2 text-sm text-ink placeholder:text-mute focus:border-acc focus:outline-none"
                        @input="handleSearchInput"
                        @focus="showSuggestions = suggestions.length > 0"
                    >
                    <button
                        type="submit"
                        class="rounded-full bg-acc px-5 py-2 text-sm font-semibold text-on transition hover:opacity-90 cursor-pointer"
                    >
                        Search
                    </button>

                    <ul
                        v-if="showSuggestions && suggestions.length"
                        class="absolute left-0 right-0 top-[calc(100%+6px)] z-40 rounded-2xl border border-line bg-card p-1.5 shadow-xl"
                    >
                        <li v-for="item in suggestions" :key="item.id">
                            <Link
                                :href="`/shop?q=${encodeURIComponent(item.name)}`"
                                class="flex items-center justify-between rounded-xl px-3 py-2 text-sm transition hover:bg-soft"
                                @click="showSuggestions = false"
                            >
                                <span class="font-medium text-ink">{{ item.name }}</span>
                                <span class="text-xs text-mute">from {{ peso(item.min_price) }}</span>
                            </Link>
                        </li>
                    </ul>
                </form>

                <button
                    type="button"
                    role="switch"
                    :aria-checked="theme === 'dark'"
                    aria-label="Toggle dark mode"
                    title="Toggle dark mode"
                    class="relative ml-auto flex h-8 w-14 items-center rounded-full border border-line bg-soft p-1 transition cursor-pointer sm:ml-0"
                    @click="toggleTheme"
                >
                    <span
                        class="flex h-6 w-6 items-center justify-center rounded-full bg-card text-xs shadow transition-transform"
                        :class="theme === 'dark' ? 'translate-x-6' : 'translate-x-0'"
                    >
                        {{ theme === 'dark' ? '☾' : '☀' }}
                    </span>
                </button>
            </div>

            <nav class="relative mx-auto flex max-w-[1180px] flex-wrap items-center gap-x-4 gap-y-1 px-4 text-sm font-medium sm:gap-6 sm:px-5" aria-label="Main">
                <Link
                    href="/"
                    class="border-b-2 py-2.5 transition"
                    :class="isActive('/') ? 'border-acc text-acc' : 'border-transparent text-ink hover:text-acc'"
                >
                    Home
                </Link>

                <div
                    data-cat-wrap
                    class="relative"
                    @mouseenter="openCat"
                    @mouseleave="closeCatDelayed"
                >
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 border-b-2 py-2.5 transition cursor-pointer"
                        :class="catOpen ? 'border-acc text-acc' : 'border-transparent text-ink hover:text-acc'"
                        :aria-expanded="catOpen"
                        @click="catOpen = !catOpen"
                    >
                        Categories
                        <span class="text-xs" aria-hidden="true">▾</span>
                    </button>

                    <div
                        v-if="catOpen"
                        class="fixed left-0 right-0 top-auto z-40 max-h-[75vh] overflow-y-auto border-b border-line bg-card shadow-2xl"
                        @mouseenter="openCat"
                        @mouseleave="closeCatDelayed"
                    >
                        <div class="mx-auto grid max-w-[1180px] grid-cols-1 gap-8 px-5 py-6 md:grid-cols-12">
                            <div class="md:col-span-3">
                                <h4 class="mb-3 text-xs font-semibold uppercase tracking-widest text-mute">Collections</h4>
                                <ul class="space-y-2 text-sm">
                                    <li><Link href="/shop?col=best" class="hover:text-acc" @click="catOpen = false">Best Sellers</Link></li>
                                    <li><Link href="/shop?col=new" class="hover:text-acc" @click="catOpen = false">New Arrivals</Link></li>
                                    <li><Link href="/shop" class="hover:text-acc" @click="catOpen = false">Shop All</Link></li>
                                </ul>
                            </div>

                            <div class="md:col-span-3">
                                <h4 class="mb-3 text-xs font-semibold uppercase tracking-widest text-mute">By Gender</h4>
                                <ul class="space-y-2 text-sm">
                                    <li><Link href="/shop?g=him" class="hover:text-acc" @click="catOpen = false">For Him</Link></li>
                                    <li><Link href="/shop?g=her" class="hover:text-acc" @click="catOpen = false">For Her</Link></li>
                                    <li><Link href="/shop?g=all" class="hover:text-acc" @click="catOpen = false">For All</Link></li>
                                </ul>
                            </div>

                            <div class="md:col-span-6">
                                <h4 class="mb-3 text-xs font-semibold uppercase tracking-widest text-mute">Scent Notes</h4>
                                <ul class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                                    <li v-for="note in navScentNotes" :key="note.id">
                                        <Link
                                            :href="`/shop?note=${encodeURIComponent(note.name)}`"
                                            class="flex items-center gap-2 rounded-lg px-2 py-1 text-sm transition hover:bg-soft hover:text-acc"
                                            @click="catOpen = false"
                                        >
                                            <img :src="note.image_path" alt="" width="24" height="24" class="h-6 w-6 rounded-full object-cover">
                                            <span>{{ note.name }}</span>
                                        </Link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <Link
                    href="/shop"
                    class="border-b-2 py-2.5 transition"
                    :class="isActive('/shop') ? 'border-acc text-acc' : 'border-transparent text-ink hover:text-acc'"
                >
                    Shop
                </Link>

                <Link
                    href="/cart"
                    class="inline-flex items-center gap-1.5 border-b-2 py-2.5 transition"
                    :class="isActive('/cart') || isActive('/checkout') ? 'border-acc text-acc' : 'border-transparent text-ink hover:text-acc'"
                >
                    Cart
                    <span class="rounded-full bg-acc px-2 py-0.5 text-[11px] font-semibold text-on">
                        {{ totalCount }}
                    </span>
                </Link>

                <Link
                    href="/about"
                    class="border-b-2 py-2.5 transition"
                    :class="isActive('/about') ? 'border-acc text-acc' : 'border-transparent text-ink hover:text-acc'"
                >
                    About
                </Link>
            </nav>
        </header>

        <main class="mx-auto w-full max-w-[1180px] flex-1 px-4 py-6 sm:px-5 sm:py-8">
            <slot />
        </main>

        <footer class="mt-16 border-t border-line bg-card/60">
            <div class="mx-auto flex max-w-[1180px] flex-wrap items-center justify-between gap-4 px-5 py-6 text-xs text-mute">
                <p>&copy; {{ new Date().getFullYear() }} FragrancelabPH. Fine inspired fragrances, powered by Laravel &amp; MySQL.</p>
                <div class="flex items-center gap-4">
                    <Link href="/shop" class="hover:text-acc">Catalog</Link>
                    <Link href="/about" class="hover:text-acc">About</Link>
                    <Link href="/admin" class="font-medium text-ink hover:text-acc">Admin Portal</Link>
                </div>
            </div>
        </footer>

        <ToastNotification />
    </div>
</template>
