<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { peso } from '@/lib/format';

const props = defineProps({
    perfumes: Object,
    scentNotes: Array,
    genders: Object,
    filters: Object,
});

const q = ref(props.filters?.q || '');
const gender = ref(props.filters?.gender || '');
const note = ref(props.filters?.note || '');
const flag = ref(props.filters?.flag || '');
const status = ref(props.filters?.status || '');

function applyFilters() {
    const params = {};
    if (q.value.trim()) params.q = q.value.trim();
    if (gender.value) params.gender = gender.value;
    if (note.value) params.note = note.value;
    if (flag.value) params.flag = flag.value;
    if (status.value) params.status = status.value;
    router.get('/admin/perfumes', params, { preserveState: true, replace: true });
}

function resetFilters() {
    q.value = '';
    gender.value = '';
    note.value = '';
    flag.value = '';
    status.value = '';
    router.get('/admin/perfumes', {}, { preserveState: true, replace: true });
}

function removePerfume(perfume) {
    if (!window.confirm(`Remove "${perfume.name}" from the storefront catalog? Past order history will be preserved for Power BI.`)) {
        return;
    }
    router.delete(`/admin/perfumes/${perfume.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Manage Perfumes" />
    <AdminLayout>
        <div class="space-y-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-acc">Catalog Data Entry</p>
                    <h1 class="mt-1 text-3xl font-medium text-ink">Perfumes ({{ perfumes.total }})</h1>
                </div>
                <Link
                    href="/admin/perfumes/create"
                    class="rounded-full bg-acc px-5 py-2.5 text-sm font-semibold text-on shadow-sm transition hover:opacity-90"
                >
                    + Add Perfume
                </Link>
            </div>

            <form class="grid grid-cols-1 gap-3 rounded-2xl border border-line bg-card p-4 sm:grid-cols-2 lg:grid-cols-6" @submit.prevent="applyFilters">
                <input
                    v-model="q"
                    type="search"
                    placeholder="Search name or inspired by…"
                    class="rounded-xl border border-line bg-bg px-3.5 py-2 text-sm text-ink focus:border-acc focus:outline-none lg:col-span-2"
                >
                <select v-model="gender" class="rounded-xl border border-line bg-bg px-3 py-2 text-sm text-ink" @change="applyFilters">
                    <option value="">All genders</option>
                    <option v-for="(label, key) in genders" :key="key" :value="key">{{ label }}</option>
                </select>
                <select v-model="note" class="rounded-xl border border-line bg-bg px-3 py-2 text-sm text-ink" @change="applyFilters">
                    <option value="">All scent notes</option>
                    <option v-for="n in scentNotes" :key="n" :value="n">{{ n }}</option>
                </select>
                <select v-model="status" class="rounded-xl border border-line bg-bg px-3 py-2 text-sm text-ink" @change="applyFilters">
                    <option value="">All visibility</option>
                    <option value="active">Active</option>
                    <option value="inactive">Hidden</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 rounded-xl bg-ink px-3 py-2 text-xs font-semibold text-card hover:opacity-90 cursor-pointer">
                        Filter
                    </button>
                    <button type="button" class="rounded-xl border border-line px-3 py-2 text-xs font-medium text-mute hover:text-ink cursor-pointer" @click="resetFilters">
                        Reset
                    </button>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-line bg-card">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-bg/60 text-xs uppercase tracking-wider text-mute">
                            <tr>
                                <th class="px-4 py-3">Perfume</th>
                                <th class="px-4 py-3">Gender</th>
                                <th class="px-4 py-3">Scent Notes</th>
                                <th class="px-4 py-3">Variants &amp; Stock</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="p in perfumes.data" :key="p.id" class="transition hover:bg-soft/40">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl border border-line bg-soft">
                                            <img v-if="p.image_path" :src="p.image_path" :alt="p.name" class="h-full w-full object-cover">
                                        </div>
                                        <div>
                                            <div class="font-medium text-ink">
                                                {{ p.name }}
                                                <span v-if="p.is_best_seller" class="ml-1 rounded-full bg-acc/15 px-2 py-0.5 text-[10px] font-semibold text-acc">Best</span>
                                                <span v-if="p.is_new_arrival" class="ml-1 rounded-full bg-ink/10 px-2 py-0.5 text-[10px] font-semibold text-ink">New</span>
                                            </div>
                                            <div class="text-xs text-mute">Inspired by {{ p.inspired_by }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs text-mute">{{ p.gender_label }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        <span v-for="n in p.scent_notes" :key="n" class="rounded-full bg-soft px-2 py-0.5 text-[11px] text-mute">
                                            {{ n }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="space-y-0.5 text-xs">
                                        <div v-for="v in p.variants" :key="v.size_label" class="flex items-center justify-between gap-3">
                                            <span class="font-medium text-ink">{{ v.size_label }}: {{ peso(v.price) }}</span>
                                            <span :class="v.stock_qty <= 10 ? 'font-semibold text-amber-600 dark:text-amber-400' : 'text-mute'">
                                                {{ v.stock_qty }} pcs
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                                        :class="p.is_active
                                            ? 'border-emerald-500/30 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300'
                                            : 'border-line bg-soft text-mute'"
                                    >
                                        {{ p.is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <Link
                                            :href="`/admin/perfumes/${p.id}/edit`"
                                            class="rounded-lg border border-line px-3 py-1.5 text-xs font-semibold text-ink transition hover:border-acc hover:text-acc"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            type="button"
                                            class="rounded-lg border border-rose-500/30 px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-500/10 dark:text-rose-400 cursor-pointer"
                                            @click="removePerfume(p)"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!perfumes.data.length">
                                <td colspan="6" class="px-5 py-12 text-center text-sm text-mute">
                                    No perfumes match the current filter.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="perfumes.links?.length > 3" class="flex flex-wrap items-center justify-between gap-2 border-t border-line px-5 py-3 text-xs">
                    <span class="text-mute">
                        Showing {{ perfumes.from }}–{{ perfumes.to }} of {{ perfumes.total }}
                    </span>
                    <div class="flex flex-wrap gap-1">
                        <template v-for="(link, idx) in perfumes.links" :key="idx">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                class="rounded-lg border px-2.5 py-1 transition"
                                :class="link.active ? 'border-acc bg-acc text-on font-semibold' : 'border-line bg-bg text-ink hover:border-acc'"
                                v-html="link.label"
                            />
                            <span v-else class="rounded-lg border border-line/50 px-2.5 py-1 text-mute opacity-50" v-html="link.label" />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
