<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { peso, formatDate, statusBadgeClass } from '@/lib/format';

defineProps({
    stats: Object,
    recentOrders: Array,
});
</script>

<template>
    <Head title="Admin Dashboard" />
    <AdminLayout>
        <div class="space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-acc">Operations Overview</p>
                    <h1 class="mt-1 text-3xl font-medium text-ink">Dashboard</h1>
                </div>
                <div class="flex flex-wrap gap-2">
                    <Link
                        href="/admin/perfumes/create"
                        class="rounded-full bg-acc px-5 py-2 text-sm font-semibold text-on shadow-sm transition hover:opacity-90"
                    >
                        + Add Perfume
                    </Link>
                    <Link
                        href="/admin/orders"
                        class="rounded-full border border-line bg-card px-5 py-2 text-sm font-medium text-ink transition hover:border-acc hover:text-acc"
                    >
                        Manage Orders
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-line bg-card p-5">
                    <p class="text-xs font-medium uppercase tracking-wider text-mute">Active Perfumes</p>
                    <p class="mt-2 text-3xl font-semibold text-ink">{{ stats.active_perfumes }}</p>
                    <p class="mt-1 text-xs text-mute">Live on storefront</p>
                </div>
                <div class="rounded-2xl border border-line bg-card p-5">
                    <p class="text-xs font-medium uppercase tracking-wider text-mute">Low-Stock Variants</p>
                    <p class="mt-2 text-3xl font-semibold" :class="stats.low_stock_variants > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-ink'">
                        {{ stats.low_stock_variants }}
                    </p>
                    <p class="mt-1 text-xs text-mute">Variants with ≤ 10 units</p>
                </div>
                <div class="rounded-2xl border border-line bg-card p-5">
                    <p class="text-xs font-medium uppercase tracking-wider text-mute">Active Orders</p>
                    <p class="mt-2 text-3xl font-semibold text-ink">{{ stats.total_orders }}</p>
                    <p class="mt-1 text-xs text-mute">{{ stats.cancelled_orders }} cancelled excluded</p>
                </div>
                <div class="rounded-2xl border border-line bg-card p-5">
                    <p class="text-xs font-medium uppercase tracking-wider text-mute">Gross Revenue</p>
                    <p class="mt-2 text-3xl font-semibold text-acc">{{ peso(stats.gross_revenue) }}</p>
                    <p class="mt-1 text-xs text-mute">Non-cancelled orders</p>
                </div>
            </div>

            <section class="rounded-2xl border border-line bg-card overflow-hidden">
                <div class="flex items-center justify-between border-b border-line px-5 py-4">
                    <h2 class="text-lg font-medium text-ink">Recent Customer Orders</h2>
                    <Link href="/admin/orders" class="text-xs font-semibold text-acc hover:underline">View all orders →</Link>
                </div>

                <div v-if="recentOrders.length" class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-bg/60 text-xs uppercase tracking-wider text-mute">
                            <tr>
                                <th class="px-5 py-3">Order #</th>
                                <th class="px-5 py-3">Customer</th>
                                <th class="px-5 py-3">Region</th>
                                <th class="px-5 py-3">Payment</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Total</th>
                                <th class="px-5 py-3">Placed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="o in recentOrders" :key="o.id" class="transition hover:bg-soft/40">
                                <td class="px-5 py-3 font-medium">
                                    <Link :href="`/admin/orders/${o.id}`" class="text-acc hover:underline">
                                        {{ o.order_number }}
                                    </Link>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="font-medium text-ink">{{ o.customer_name }}</div>
                                    <div class="text-xs text-mute">{{ o.customer_email }}</div>
                                </td>
                                <td class="px-5 py-3 text-xs text-mute">{{ o.shipping_region }}</td>
                                <td class="px-5 py-3 text-xs text-ink">{{ o.payment_method }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold capitalize" :class="statusBadgeClass(o.status)">
                                        {{ o.status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right font-semibold text-ink">{{ peso(o.total) }}</td>
                                <td class="px-5 py-3 text-xs text-mute">{{ formatDate(o.placed_at) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="px-6 py-12 text-center text-sm text-mute">
                    No customer orders recorded yet. Orders placed through the storefront checkout will appear here immediately.
                </div>
            </section>
        </div>
    </AdminLayout>
</template>
