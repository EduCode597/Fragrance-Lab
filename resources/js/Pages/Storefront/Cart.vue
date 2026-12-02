<script setup>
import { computed, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { useCart, FREE_SHIP_THRESHOLD } from '@/lib/cart';
import { peso } from '@/lib/format';
import { useToast } from '@/lib/toast';

const props = defineProps({
    catalogIndex: Array,
    shippingConfig: Object,
});

const { hydrateCartItems, computeSummary, increment, decrement, remove, pruneUnavailable } = useCart();
const { show } = useToast();

onMounted(() => {
    const removed = pruneUnavailable(props.catalogIndex);
    if (removed > 0) {
        show(`${removed} unavailable item${removed === 1 ? '' : 's'} removed from your cart`);
    }
});

const items = computed(() => hydrateCartItems(props.catalogIndex));
const summary = computed(() => computeSummary(items.value, ''));
const freeThreshold = computed(() => props.shippingConfig?.free_ship_threshold ?? FREE_SHIP_THRESHOLD);

function handleIncrement(item) {
    if (item.quantity >= item.stock_qty) {
        show(`Only ${item.stock_qty} available for ${item.name} (${item.size_label})`);
        return;
    }
    increment(item.key);
}
</script>

<template>
    <Head title="Your Cart" />
    <StorefrontLayout>
        <div v-if="!items.length" class="mx-auto max-w-lg rounded-3xl border border-line bg-card px-8 py-16 text-center">
            <h1 class="text-4xl font-medium text-ink">Your cart</h1>
            <p class="mt-3 text-base text-mute">Your cart is currently empty. Begin your exploration with our signature collections.</p>
            <Link
                href="/shop"
                class="mt-6 inline-flex rounded-full bg-acc px-7 py-3 text-sm font-semibold text-on hover:opacity-90"
            >
                Continue shopping
            </Link>
        </div>

        <div v-else class="space-y-6">
            <h1 class="text-4xl font-medium text-ink">Your cart</h1>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="space-y-3 lg:col-span-8">
                    <div
                        v-for="item in items"
                        :key="item.key"
                        class="flex items-center gap-4 rounded-2xl border border-line bg-card p-4"
                    >
                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-line bg-soft">
                            <img
                                v-if="item.image_path"
                                :src="item.image_path"
                                :alt="item.name"
                                class="h-full w-full object-cover"
                            >
                        </div>

                        <div class="min-w-0 flex-1">
                            <h3 class="text-lg font-medium text-ink">{{ item.name }}</h3>
                            <p class="text-xs text-mute">{{ item.size_label }} · {{ peso(item.price) }} each</p>

                            <div class="mt-3 flex items-center gap-2">
                                <button
                                    type="button"
                                    aria-label="Decrease quantity"
                                    class="flex h-8 w-8 items-center justify-center rounded-full border border-line bg-bg text-sm font-semibold hover:border-acc cursor-pointer"
                                    @click="decrement(item.key)"
                                >
                                    −
                                </button>
                                <span class="w-7 text-center text-sm font-semibold">{{ item.quantity }}</span>
                                <button
                                    type="button"
                                    aria-label="Increase quantity"
                                    :disabled="item.quantity >= item.stock_qty"
                                    class="flex h-8 w-8 items-center justify-center rounded-full border border-line bg-bg text-sm font-semibold hover:border-acc disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                    @click="handleIncrement(item)"
                                >
                                    +
                                </button>
                                <button
                                    type="button"
                                    class="ml-3 text-xs font-medium text-mute underline hover:text-acc cursor-pointer"
                                    @click="remove(item.key)"
                                >
                                    Remove
                                </button>
                            </div>
                        </div>

                        <div class="text-right text-base font-semibold text-ink">
                            {{ peso(item.line_total) }}
                        </div>
                    </div>
                </div>

                <aside class="lg:col-span-4">
                    <div class="rounded-2xl border border-line bg-card p-6 space-y-5">
                        <h2 class="text-xl font-medium text-ink">Order summary</h2>

                        <dl class="space-y-2.5 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-mute">Subtotal</dt>
                                <dd class="font-medium text-ink">{{ peso(summary.subtotal) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-mute">Shipping</dt>
                                <dd class="font-medium text-ink">{{ summary.shippingFee ? peso(summary.shippingFee) : 'Free' }}</dd>
                            </div>
                            <div class="flex justify-between border-t border-line pt-3 text-base font-semibold">
                                <dt>Total</dt>
                                <dd>{{ peso(summary.total) }}</dd>
                            </div>
                        </dl>

                        <p v-if="summary.shippingFee > 0" class="rounded-xl bg-soft px-3.5 py-2 text-xs text-mute">
                            Add <b class="text-ink">{{ peso(freeThreshold - summary.subtotal) }}</b> more for free shipping.
                        </p>

                        <Link
                            href="/checkout"
                            class="block w-full rounded-full bg-acc px-6 py-3 text-center text-sm font-semibold text-on transition hover:opacity-90"
                        >
                            Proceed to checkout
                        </Link>
                    </div>
                </aside>
            </div>
        </div>
    </StorefrontLayout>
</template>
