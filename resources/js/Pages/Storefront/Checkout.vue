<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { useCart, FREE_SHIP_THRESHOLD } from '@/lib/cart';
import { peso } from '@/lib/format';
import { useToast } from '@/lib/toast';

const props = defineProps({
    regions: Object,
    paymentMethods: Array,
    catalogIndex: Array,
    shippingConfig: Object,
});

const { hydrateCartItems, computeSummary, clear, pruneUnavailable } = useCart();
const { show } = useToast();

onMounted(() => {
    const removed = pruneUnavailable(props.catalogIndex);
    if (removed > 0) {
        show(`${removed} unavailable item${removed === 1 ? '' : 's'} removed from your cart`);
    }
});

const items = computed(() => hydrateCartItems(props.catalogIndex));
const discountInput = ref('');
const appliedDiscountCode = ref('');

// Demo-only card inputs kept purely client-side and NEVER sent to server
const demoCard = ref({ number: '', name: '', exp: '', cvv: '' });

const form = useForm({
    email: '',
    newsletter_opt_in: false,
    first_name: '',
    last_name: '',
    shipping_address: '',
    shipping_apt: '',
    shipping_region: '',
    shipping_city: '',
    shipping_postal_code: '',
    phone: '',
    payment_method: props.paymentMethods?.[0] || 'QRPh',
    billing_same_as_shipping: true,
    billing_address: '',
    billing_city: '',
    billing_postal_code: '',
    discount_code: '',
    items: [],
});

const regionList = computed(() => Object.keys(props.regions || {}));
const citySuggestions = computed(() => {
    if (form.shipping_region && props.regions?.[form.shipping_region]) {
        return props.regions[form.shipping_region];
    }
    return Object.values(props.regions || {}).flat();
});

const summary = computed(() => computeSummary(items.value, appliedDiscountCode.value));
const freeThreshold = computed(() => props.shippingConfig?.free_ship_threshold ?? FREE_SHIP_THRESHOLD);

function applyDiscount() {
    const trimmed = discountInput.value.trim().toUpperCase();
    const expected = props.shippingConfig?.discount_code || 'FLPH10';
    if (trimmed === expected) {
        appliedDiscountCode.value = expected;
        form.discount_code = expected;
        show('Discount FLPH10 applied (10% off)');
    } else {
        appliedDiscountCode.value = '';
        form.discount_code = '';
        show('That discount code is not valid');
    }
}

function submit() {
    if (!items.value.length) return;
    form.discount_code = appliedDiscountCode.value;
    form.items = items.value.map((i) => ({
        perfume_id: i.perfume_id,
        size_label: i.size_label,
        quantity: i.quantity,
    }));

    form.post('/checkout', {
        onSuccess: () => {
            clear();
        },
    });
}
</script>

<template>
    <Head title="Checkout" />
    <StorefrontLayout>
        <div v-if="!items.length" class="mx-auto max-w-lg rounded-3xl border border-line bg-card px-8 py-16 text-center">
            <h1 class="text-4xl font-medium text-ink">Checkout</h1>
            <p class="mt-3 text-base text-mute">Your cart is empty. Add a perfume before checking out.</p>
            <Link href="/shop" class="mt-6 inline-flex rounded-full bg-acc px-7 py-3 text-sm font-semibold text-on">
                Browse perfumes
            </Link>
        </div>

        <div v-else class="space-y-6">
            <h1 class="text-4xl font-medium text-ink">Checkout</h1>

            <div v-if="form.errors.items" class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-700 dark:text-rose-300">
                {{ form.errors.items }}
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <form class="space-y-7 rounded-2xl border border-line bg-card p-6 lg:col-span-7" @submit.prevent="submit">
                    <section class="space-y-4">
                        <h2 class="text-xl font-medium text-ink">Contact</h2>
                        <div>
                            <label class="block text-xs font-medium text-mute">Email</label>
                            <input
                                v-model="form.email"
                                type="email"
                                required
                                placeholder="e.g. juan@email.com"
                                class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none"
                            >
                            <p v-if="form.errors.email" class="mt-1 text-xs text-rose-600">{{ form.errors.email }}</p>
                        </div>
                        <label class="flex items-center gap-2.5 text-sm text-ink">
                            <input v-model="form.newsletter_opt_in" type="checkbox" class="h-4 w-4 accent-acc">
                            <span>Email me with news and offers</span>
                        </label>
                    </section>

                    <section class="space-y-4 border-t border-line pt-6">
                        <h2 class="text-xl font-medium text-ink">Delivery address</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-medium text-mute">First name</label>
                                <input v-model="form.first_name" type="text" required placeholder="e.g. Juan" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none">
                                <p v-if="form.errors.first_name" class="mt-1 text-xs text-rose-600">{{ form.errors.first_name }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-mute">Last name</label>
                                <input v-model="form.last_name" type="text" required placeholder="e.g. Dela Cruz" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none">
                                <p v-if="form.errors.last_name" class="mt-1 text-xs text-rose-600">{{ form.errors.last_name }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-mute">Address</label>
                            <input v-model="form.shipping_address" type="text" required placeholder="House no., street, barangay" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none">
                            <p v-if="form.errors.shipping_address" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_address }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-mute">Apartment, suite, etc. (optional)</label>
                            <input v-model="form.shipping_apt" type="text" placeholder="Unit, building, floor (optional)" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none">
                            <p v-if="form.errors.shipping_apt" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_apt }}</p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <label class="block text-xs font-medium text-mute">Region</label>
                                <select v-model="form.shipping_region" required class="mt-1 w-full rounded-xl border border-line bg-bg px-3 py-2.5 text-sm text-ink focus:border-acc focus:outline-none">
                                    <option value="">Select region</option>
                                    <option v-for="r in regionList" :key="r" :value="r">{{ r }}</option>
                                </select>
                                <p v-if="form.errors.shipping_region" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_region }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-mute">City</label>
                                <input v-model="form.shipping_city" list="ph-cities" type="text" required placeholder="e.g. Cebu City" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none">
                                <datalist id="ph-cities">
                                    <option v-for="c in citySuggestions" :key="c" :value="c" />
                                </datalist>
                                <p v-if="form.errors.shipping_city" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_city }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-mute">Postal code</label>
                                <input v-model="form.shipping_postal_code" type="text" required pattern="[0-9]{4}" maxlength="4" inputmode="numeric" placeholder="e.g. 1100" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none">
                                <p v-if="form.errors.shipping_postal_code" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_postal_code }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-mute">Phone</label>
                            <input v-model="form.phone" type="tel" required pattern="(\+63|0)9[0-9]{9}" placeholder="e.g. 09171234567" class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none">
                            <p v-if="form.errors.phone" class="mt-1 text-xs text-rose-600">{{ form.errors.phone }}</p>
                        </div>
                    </section>

                    <section class="space-y-3 border-t border-line pt-6">
                        <h2 class="text-xl font-medium text-ink">Payment</h2>
                        <p class="text-xs text-mute">Demo store: no live payment is taken, and card numbers are never stored in the database.</p>

                        <div class="space-y-2">
                            <label
                                v-for="method in paymentMethods"
                                :key="method"
                                class="flex items-center gap-3 rounded-xl border px-4 py-3 text-sm cursor-pointer transition"
                                :class="form.payment_method === method ? 'border-acc bg-acc/5' : 'border-line bg-bg/50'"
                            >
                                <input v-model="form.payment_method" type="radio" :value="method" class="accent-acc">
                                <span class="font-medium text-ink">{{ method }}</span>
                            </label>
                        </div>
                        <p v-if="form.errors.payment_method" class="text-xs text-rose-600">{{ form.errors.payment_method }}</p>

                        <div v-if="form.payment_method === 'Credit or debit card'" class="space-y-3 rounded-xl border border-line bg-bg/60 p-4">
                            <div>
                                <label class="block text-xs font-medium text-mute">Card number (demo only)</label>
                                <input v-model="demoCard.number" type="text" required pattern="[0-9 ]{13,19}" placeholder="1234 5678 9012 3456" class="mt-1 w-full rounded-xl border border-line bg-card px-3.5 py-2 text-sm text-ink">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-mute">Name on card</label>
                                <input v-model="demoCard.name" type="text" required placeholder="Name as shown on card" class="mt-1 w-full rounded-xl border border-line bg-card px-3.5 py-2 text-sm text-ink">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-mute">Expiration (MM / YY)</label>
                                    <input v-model="demoCard.exp" type="text" required pattern="(0[1-9]|1[0-2]) ?/ ?[0-9]{2}" placeholder="MM / YY" class="mt-1 w-full rounded-xl border border-line bg-card px-3.5 py-2 text-sm text-ink">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-mute">Security code</label>
                                    <input v-model="demoCard.cvv" type="text" required pattern="[0-9]{3,4}" placeholder="3 or 4 digits" class="mt-1 w-full rounded-xl border border-line bg-card px-3.5 py-2 text-sm text-ink">
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="space-y-3 border-t border-line pt-6">
                        <h2 class="text-xl font-medium text-ink">Billing address</h2>
                        <div class="flex flex-col gap-2">
                            <label class="flex items-center gap-2.5 text-sm">
                                <input v-model="form.billing_same_as_shipping" type="radio" :value="true" class="accent-acc">
                                <span>Same as shipping address</span>
                            </label>
                            <label class="flex items-center gap-2.5 text-sm">
                                <input v-model="form.billing_same_as_shipping" type="radio" :value="false" class="accent-acc">
                                <span>Use a different billing address</span>
                            </label>
                        </div>

                        <div v-if="!form.billing_same_as_shipping" class="space-y-3 rounded-xl border border-line bg-bg/60 p-4">
                            <div>
                                <label class="block text-xs font-medium text-mute">Billing address</label>
                                <input v-model="form.billing_address" type="text" required placeholder="House no., street, barangay" class="mt-1 w-full rounded-xl border border-line bg-card px-3.5 py-2 text-sm text-ink">
                                <p v-if="form.errors.billing_address" class="mt-1 text-xs text-rose-600">{{ form.errors.billing_address }}</p>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-mute">City</label>
                                    <input v-model="form.billing_city" type="text" required placeholder="e.g. Quezon City" class="mt-1 w-full rounded-xl border border-line bg-card px-3.5 py-2 text-sm text-ink">
                                    <p v-if="form.errors.billing_city" class="mt-1 text-xs text-rose-600">{{ form.errors.billing_city }}</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-mute">Postal code</label>
                                    <input v-model="form.billing_postal_code" type="text" required pattern="[0-9]{4}" maxlength="4" placeholder="1100" class="mt-1 w-full rounded-xl border border-line bg-card px-3.5 py-2 text-sm text-ink">
                                    <p v-if="form.errors.billing_postal_code" class="mt-1 text-xs text-rose-600">{{ form.errors.billing_postal_code }}</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6">
                        <Link href="/cart" class="text-sm font-medium text-mute hover:text-acc">← Return to cart</Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-full bg-acc px-8 py-3 text-sm font-semibold text-on shadow-sm transition hover:opacity-90 disabled:opacity-50 cursor-pointer"
                        >
                            {{ form.processing ? 'Placing order…' : 'Place order' }}
                        </button>
                    </div>
                </form>

                <aside class="lg:col-span-5">
                    <div class="sticky top-28 space-y-5 rounded-2xl border border-line bg-card p-6">
                        <h2 class="text-xl font-medium text-ink">Order summary</h2>

                        <div class="max-h-72 space-y-3 overflow-y-auto pr-1">
                            <div v-for="item in items" :key="item.key" class="flex items-center gap-3 text-sm">
                                <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg border border-line bg-soft">
                                    <img v-if="item.image_path" :src="item.image_path" :alt="item.name" class="h-full w-full object-cover">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium text-ink">{{ item.name }} × {{ item.quantity }}</p>
                                    <p class="text-xs text-mute">{{ item.size_label }}</p>
                                </div>
                                <span class="font-semibold text-ink">{{ peso(item.line_total) }}</span>
                            </div>
                        </div>

                        <div class="flex gap-2 border-t border-line pt-4">
                            <input
                                v-model="discountInput"
                                type="text"
                                placeholder="Discount code (FLPH10)"
                                class="flex-1 rounded-xl border border-line bg-bg px-3.5 py-2 text-sm text-ink focus:border-acc focus:outline-none"
                            >
                            <button
                                type="button"
                                class="rounded-xl border border-line bg-soft px-4 py-2 text-xs font-semibold text-ink transition hover:border-acc hover:text-acc cursor-pointer"
                                @click="applyDiscount"
                            >
                                Apply
                            </button>
                        </div>

                        <dl class="space-y-2 border-t border-line pt-4 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-mute">Subtotal</dt>
                                <dd class="font-medium text-ink">{{ peso(summary.subtotal) }}</dd>
                            </div>
                            <div v-if="summary.discountAmount > 0" class="flex justify-between text-emerald-600 dark:text-emerald-400">
                                <dt>Discount ({{ summary.discountCode }})</dt>
                                <dd>−{{ peso(summary.discountAmount) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-mute">Shipping</dt>
                                <dd class="font-medium text-ink">{{ summary.shippingFee ? peso(summary.shippingFee) : 'Free' }}</dd>
                            </div>
                            <div class="flex justify-between border-t border-line pt-3 text-base font-semibold text-ink">
                                <dt>Total</dt>
                                <dd>{{ peso(summary.total) }}</dd>
                            </div>
                        </dl>

                        <p v-if="summary.shippingFee > 0" class="text-xs text-mute">
                            Add {{ peso(freeThreshold - summary.subtotal) }} more for free shipping.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </StorefrontLayout>
</template>
