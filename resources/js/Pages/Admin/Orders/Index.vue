<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { peso, formatDate, statusBadgeClass } from '@/lib/format';

const props = defineProps({
    orders: Object,
    statuses: Array,
    paymentMethods: Array,
    regions: Array,
    filters: Object,
});

const q = ref(props.filters?.q || '');
const status = ref(props.filters?.status || '');
const payment_method = ref(props.filters?.payment_method || '');
const region = ref(props.filters?.region || '');

function applyFilters() {
    const params = {};
    if (q.value.trim()) params.q = q.value.trim();
    if (status.value) params.status = status.value;
    if (payment_method.value) params.payment_method = payment_method.value;
    if (region.value) params.region = region.value;
    router.get('/admin/orders', params, { preserveState: true, replace: true });
}

function resetFilters() {
    q.value = '';
    status.value = '';
    payment_method.value = '';
    region.value = '';
    router.get('/admin/orders', {}, { preserveState: true, replace: true });
}

function deleteOrder(order) {
    if (!window.confirm(`Delete order ${order.order_number}? Stock will be restored if the order is not already cancelled.`)) {
        return;
    }
    router.delete(`/admin/orders/${order.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Customer Orders" />
    <AdminLayout>
        <div class="space-y-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-acc">Sales &amp; Fulfillment</p>
                <h1 class="mt-1 text-3xl font-medium text-ink">Customer Orders ({{ orders.total }})</h1>
            </div>

            <form class="grid grid-cols-1 gap-3 rounded-2xl border border-line bg-card p-4 sm:grid-cols-2 lg:grid-cols-6" @submit.prevent="applyFilters">
                <input
                    v-model="q"
                    type="search"
                    placeholder="Order #, customer name or email…"
                    class="rounded-xl border border-line bg-bg px-3.5 py-2 text-sm text-ink focus:border-acc focus:outline-none lg:col-span-2"
                >
                <select v-model="status" class="rounded-xl border border-line bg-bg px-3 py-2 text-sm text-ink" @change="applyFilters">
                    <option value="">All statuses</option>
                    <option v-for="s in statuses" :key="s" :value="s" class="capitalize">{{ s }}</option>
                </select>
                <select v-model="payment_method" class="rounded-xl border border-line bg-bg px-3 py-2 text-sm text-ink" @change="applyFilters">
                    <option value="">All payments</option>
                    <option v-for="m in paymentMethods" :key="m" :value="m">{{ m }}</option>
                </select>
                <select v-model="region" class="rounded-xl border border-line bg-bg px-3 py-2 text-sm text-ink" @change="applyFilters">
                    <option value="">All regions</option>
                    <option v-for="r in regions" :key="r" :value="r">{{ r }}</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 rounded-xl bg-ink px-3 py-2 text-xs font-semibold text-card cursor-pointer">
                        Filter
                    </button>
                    <button type="button" class="rounded-xl border border-line px-3 py-2 text-xs text-mute hover:text-ink cursor-pointer" @click="resetFilters">
                        Reset
                    </button>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-line bg-card">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-bg/60 text-xs uppercase tracking-wider text-mute">
                            <tr>
                                <th class="px-4 py-3">Order #</th>
                                <th class="px-4 py-3">Customer</th>
                                <th class="px-4 py-3">Destination</th>
                                <th class="px-4 py-3">Payment</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3">Placed</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="o in orders.data" :key="o.id" class="transition hover:bg-soft/40">
                                <td class="px-4 py-3 font-semibold">
                                    <Link :href="`/admin/orders/${o.id}`" class="text-acc hover:underline">{{ o.order_number }}</Link>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-ink">{{ o.customer_name }}</div>
                                    <div class="text-xs text-mute">{{ o.customer_email }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-mute">
                                    <div class="text-ink">{{ o.shipping_city }}</div>
                                    <div>{{ o.shipping_region }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-ink">{{ o.payment_method }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold capitalize" :class="statusBadgeClass(o.status)">
                                        {{ o.status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-ink">
                                    {{ peso(o.total) }}
                                    <div class="text-[11px] font-normal text-mute">{{ o.items_count }} line{{ o.items_count === 1 ? '' : 's' }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-mute">{{ formatDate(o.placed_at) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <Link
                                            :href="`/admin/orders/${o.id}`"
                                            class="rounded-lg border border-line px-3 py-1.5 text-xs font-semibold text-ink hover:border-acc hover:text-acc"
                                        >
                                            Manage
                                        </Link>
                                        <button
                                            type="button"
                                            class="rounded-lg border border-rose-500/30 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-500/10 dark:text-rose-400 cursor-pointer"
                                            @click="deleteOrder(o)"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!orders.data.length">
                                <td colspan="8" class="px-5 py-12 text-center text-sm text-mute">
                                    No orders match your filters.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="orders.links?.length > 3" class="flex flex-wrap items-center justify-between gap-2 border-t border-line px-5 py-3 text-xs">
                    <span class="text-mute">Showing {{ orders.from }}–{{ orders.to }} of {{ orders.total }}</span>
                    <div class="flex flex-wrap gap-1">
                        <template v-for="(link, idx) in orders.links" :key="idx">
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
