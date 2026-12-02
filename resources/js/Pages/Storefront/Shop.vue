<script setup>
import { computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import PerfumeCard from '@/Components/PerfumeCard.vue';

const props = defineProps({
    perfumes: Array,
    filters: Object,
    scentNotes: Array,
});

const genders = [
    ['him', 'For Him'],
    ['her', 'For Her'],
    ['all', 'For All'],
];

const genderLabels = Object.fromEntries(genders);

const pageTitle = computed(() => {
    const f = props.filters || {};
    if (f.q) return 'Search results';
    if (f.col === 'best') return 'Best sellers';
    if (f.col === 'new') return 'New arrivals';
    if (f.g && genderLabels[f.g]) return genderLabels[f.g];
    if (f.note) return `${f.note} scents`;
    return 'Shop';
});

function updateFilters(patch) {
    const next = { ...(props.filters || {}), ...patch };
    const clean = {};
    for (const [k, v] of Object.entries(next)) {
        if (v) clean[k] = v;
    }
    router.get('/shop', clean, { preserveState: true, preserveScroll: false });
}
</script>

<template>
    <Head :title="pageTitle" />
    <StorefrontLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-4xl font-medium text-ink sm:text-5xl">{{ pageTitle }}</h1>
                <p class="mt-2 text-sm text-mute">
                    {{ perfumes.length }} product{{ perfumes.length === 1 ? '' : 's' }}
                    <span v-if="filters.q"> for "{{ filters.q }}"</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 rounded-2xl border border-line bg-card p-3">
                <button
                    type="button"
                    class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer"
                    :class="!filters.col && !filters.g ? 'border-acc bg-acc text-on' : 'border-line bg-bg text-ink hover:border-acc'"
                    @click="updateFilters({ col: '', g: '', note: '', q: '' })"
                >
                    All
                </button>
                <button
                    type="button"
                    class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer"
                    :class="filters.col === 'best' ? 'border-acc bg-acc text-on' : 'border-line bg-bg text-ink hover:border-acc'"
                    @click="updateFilters({ col: 'best', g: '' })"
                >
                    Best Sellers
                </button>
                <button
                    type="button"
                    class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer"
                    :class="filters.col === 'new' ? 'border-acc bg-acc text-on' : 'border-line bg-bg text-ink hover:border-acc'"
                    @click="updateFilters({ col: 'new', g: '' })"
                >
                    New Arrivals
                </button>
                <button
                    v-for="[key, label] in genders"
                    :key="key"
                    type="button"
                    class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer"
                    :class="filters.g === key ? 'border-acc bg-acc text-on' : 'border-line bg-bg text-ink hover:border-acc'"
                    @click="updateFilters({ g: key, col: '' })"
                >
                    {{ label }}
                </button>

                <div class="ml-auto flex flex-wrap items-center gap-2">
                    <select
                        :value="filters.note || ''"
                        aria-label="Filter by scent note"
                        class="rounded-full border border-line bg-bg px-3.5 py-1.5 text-xs font-medium text-ink focus:border-acc focus:outline-none"
                        @change="updateFilters({ note: $event.target.value })"
                    >
                        <option value="">All scent notes</option>
                        <option v-for="n in scentNotes" :key="n" :value="n">{{ n }}</option>
                    </select>

                    <select
                        :value="filters.sort || ''"
                        aria-label="Sort products"
                        class="rounded-full border border-line bg-bg px-3.5 py-1.5 text-xs font-medium text-ink focus:border-acc focus:outline-none"
                        @change="updateFilters({ sort: $event.target.value })"
                    >
                        <option value="">Featured</option>
                        <option value="low">Price: low to high</option>
                        <option value="high">Price: high to low</option>
                    </select>
                </div>
            </div>

            <div v-if="perfumes.length" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <PerfumeCard v-for="perfume in perfumes" :key="perfume.id" :perfume="perfume" />
            </div>

            <div v-else class="rounded-3xl border border-line bg-card px-6 py-16 text-center">
                <h2 class="text-2xl font-medium text-ink">No matches</h2>
                <p class="mt-2 text-sm text-mute">Try a different keyword or clear the active filters.</p>
                <Link
                    href="/shop"
                    class="mt-6 inline-flex rounded-full bg-acc px-6 py-2.5 text-sm font-semibold text-on hover:opacity-90"
                >
                    Show all products
                </Link>
            </div>
        </div>
    </StorefrontLayout>
</template>
