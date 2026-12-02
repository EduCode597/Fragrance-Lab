<script setup>
import { computed } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { peso, formatDate, statusBadgeClass } from '@/lib/format';

const props = defineProps({
    order: Object,
    statuses: Array,
    paymentMethods: Array,
    regions: Object,
});

const form = useForm({
    status: props.order.status,
    payment_method: props.order.payment_method,
    shipping_address: props.order.shipping_address,
    shipping_apt: props.order.shipping_apt || '',
    shipping_region: props.order.shipping_region,
    shipping_city: props.order.shipping_city,
    shipping_postal_code: props.order.shipping_postal_code,
    notes: props.order.notes || '',
});

const regionList = computed(() => Object.keys(props.regions || {}));

function submit() {
    form.put(`/admin/orders/${props.order.id}`);
}

function removeOrder() {
    if (!window.confirm(`Permanently delete order ${props.order.order_number}?`)) {
        return;
    }
    router.delete(`/admin/orders/${props.order.id}`);
}
</script>

<template>
    <Head :title="`Order ${order.order_number}`" />
    <AdminLayout>
        <div class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-medium text-ink">{{ order.order_number }}</h1>
                        <span class="inline-flex rounded-full border px-3 py-0.5 text-xs font-semibold capitalize" :class="statusBadgeClass(order.status)">
                            {{ order.status }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-mute">Placed {{ formatDate(order.placed_at) }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <Link href="/admin/orders" class="text-sm font-medium text-mute hover:text-acc">← Back to orders</Link>
                    <button
                        type="button"
                        class="rounded-full border border-rose-500/30 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-500/10 dark:text-rose-400 cursor-pointer"
                        @click="removeOrder"
                    >
                        Delete Order
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-7">
                    <section class="overflow-hidden rounded-2xl border border-line bg-card">
                        <div class="border-b border-line px-5 py-4">
                            <h2 class="text-base font-medium text-ink">Order Line Items</h2>
                        </div>
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-line bg-bg/60 text-xs uppercase text-mute">
                                <tr>
                                    <th class="px-5 py-2.5">Perfume</th>
                                    <th class="px-5 py-2.5">Size</th>
                                    <th class="px-5 py-2.5 text-right">Qty</th>
                                    <th class="px-5 py-2.5 text-right">Unit Price</th>
                                    <th class="px-5 py-2.5 text-right">Line Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                <tr v-for="item in order.items" :key="item.id">
                                    <td class="px-5 py-3 font-medium text-ink">{{ item.perfume_name }}</td>
                                    <td class="px-5 py-3 text-xs text-mute">{{ item.size_label }}</td>
                                    <td class="px-5 py-3 text-right">{{ item.quantity }}</td>
                                    <td class="px-5 py-3 text-right text-mute">{{ peso(item.unit_price) }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-ink">{{ peso(item.line_total) }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <dl class="space-y-1.5 border-t border-line bg-bg/40 px-5 py-4 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-mute">Subtotal</dt>
                                <dd>{{ peso(order.subtotal) }}</dd>
                            </div>
                            <div v-if="order.discount_amount > 0" class="flex justify-between text-emerald-600 dark:text-emerald-400">
                                <dt>Discount ({{ order.discount_code }})</dt>
                                <dd>−{{ peso(order.discount_amount) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-mute">Shipping</dt>
                                <dd>{{ order.shipping_fee ? peso(order.shipping_fee) : 'Free' }}</dd>
                            </div>
                            <div class="flex justify-between border-t border-line pt-2 text-base font-semibold text-ink">
                                <dt>Total</dt>
                                <dd>{{ peso(order.total) }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="rounded-2xl border border-line bg-card p-5 space-y-2 text-sm">
                        <h2 class="text-base font-medium text-ink">Customer Contact</h2>
                        <p class="font-medium text-ink">{{ order.customer.first_name }} {{ order.customer.last_name }}</p>
                        <p class="text-mute">{{ order.customer.email }} · {{ order.customer.phone }}</p>
                        <p v-if="!order.billing_same_as_shipping" class="pt-2 text-xs text-mute">
                            Billing: {{ order.billing_address }}, {{ order.billing_city }} {{ order.billing_postal_code }}
                        </p>
                    </section>
                </div>

                <form class="space-y-4 rounded-2xl border border-line bg-card p-6 lg:col-span-5" @submit.prevent="submit">
                    <h2 class="text-lg font-medium text-ink">Update Order</h2>

                    <div>
                        <label class="block text-xs font-medium text-mute">Order Status</label>
                        <select v-model="form.status" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm capitalize text-ink focus:border-acc focus:outline-none">
                            <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
                        </select>
                        <p v-if="form.errors.status" class="mt-1 text-xs text-rose-600">{{ form.errors.status }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-mute">Payment Method</label>
                        <select v-model="form.payment_method" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none">
                            <option v-for="m in paymentMethods" :key="m" :value="m">{{ m }}</option>
                        </select>
                        <p v-if="form.errors.payment_method" class="mt-1 text-xs text-rose-600">{{ form.errors.payment_method }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-mute">Shipping Address</label>
                        <input v-model="form.shipping_address" type="text" required class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2 text-sm text-ink">
                        <p v-if="form.errors.shipping_address" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_address }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-mute">Apartment / Suite</label>
                        <input v-model="form.shipping_apt" type="text" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2 text-sm text-ink">
                        <p v-if="form.errors.shipping_apt" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_apt }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-mute">Region</label>
                        <select v-model="form.shipping_region" required class="mt-1 w-full rounded-xl border border-line bg-bg px-3 py-2 text-sm text-ink">
                            <option v-for="r in regionList" :key="r" :value="r">{{ r }}</option>
                        </select>
                        <p v-if="form.errors.shipping_region" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_region }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-mute">City</label>
                            <input v-model="form.shipping_city" type="text" required class="mt-1 w-full rounded-xl border border-line bg-bg px-3 py-2 text-sm text-ink">
                            <p v-if="form.errors.shipping_city" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_city }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-mute">Postal Code</label>
                            <input v-model="form.shipping_postal_code" type="text" required pattern="[0-9]{4}" maxlength="4" class="mt-1 w-full rounded-xl border border-line bg-bg px-3 py-2 text-sm text-ink">
                            <p v-if="form.errors.shipping_postal_code" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_postal_code }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-mute">Admin Notes</label>
                        <textarea v-model="form.notes" rows="3" placeholder="Courier tracking, customer requests, etc." class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2 text-sm text-ink" />
                        <p v-if="form.errors.notes" class="mt-1 text-xs text-rose-600">{{ form.errors.notes }}</p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-full bg-acc px-6 py-2.5 text-sm font-semibold text-on shadow-sm transition hover:opacity-90 disabled:opacity-50 cursor-pointer"
                    >
                        {{ form.processing ? 'Saving…' : 'Save Changes' }}
                    </button>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
