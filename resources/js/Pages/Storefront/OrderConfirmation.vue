<script setup>
import { Head, Link } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { peso } from '@/lib/format';

defineProps({
    order: Object,
});
</script>

<template>
    <Head :title="`Order ${order.order_number}`" />
    <StorefrontLayout>
        <div class="mx-auto max-w-xl rounded-3xl border border-line bg-card p-8 text-center shadow-sm">
            <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400">
                <svg class="h-10 w-10" viewBox="0 0 52 52" fill="none" stroke="currentColor" stroke-width="3">
                    <circle cx="26" cy="26" r="22" class="opacity-30" />
                    <path class="animate-check" d="M15 27l7 7 15-16" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>

            <h1 class="text-4xl font-medium text-ink">Thank you, {{ order.customer.first_name }}!</h1>
            <p class="mt-3 text-sm text-mute">
                Order <b class="text-ink">{{ order.order_number }}</b> has been recorded in our system. Total
                <b class="text-ink">{{ peso(order.total) }}</b> via {{ order.payment_method }}.
                <br>
                Confirmation details for <span class="text-ink">{{ order.customer.email }}</span>.
            </p>

            <div class="mt-6 rounded-2xl border border-line bg-bg/70 p-4 text-left text-sm">
                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mute">Items Ordered</p>
                <ul class="divide-y divide-line">
                    <li v-for="(item, idx) in order.items" :key="idx" class="flex items-center justify-between py-2">
                        <span>{{ item.perfume_name }} ({{ item.size_label }}) × {{ item.quantity }}</span>
                        <span class="font-medium">{{ peso(item.line_total) }}</span>
                    </li>
                </ul>
                <div class="mt-3 space-y-1 border-t border-line pt-3 text-xs text-mute">
                    <div class="flex justify-between">
                        <span>Delivering to</span>
                        <span class="text-ink">{{ order.shipping_city }}, {{ order.shipping_region }}</span>
                    </div>
                    <div class="flex justify-between text-sm font-semibold text-ink">
                        <span>Total Paid / Due</span>
                        <span>{{ peso(order.total) }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-7 flex justify-center gap-3">
                <Link href="/shop" class="rounded-full bg-acc px-7 py-2.5 text-sm font-semibold text-on hover:opacity-90">
                    Keep shopping
                </Link>
                <Link href="/" class="rounded-full border border-line px-6 py-2.5 text-sm font-medium text-ink hover:border-acc">
                    Back to home
                </Link>
            </div>
        </div>
    </StorefrontLayout>
</template>
