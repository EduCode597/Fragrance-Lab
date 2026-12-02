<script setup>
import { ref, computed } from 'vue';
import { peso } from '@/lib/format';
import { useCart, DEFAULT_SIZE } from '@/lib/cart';
import { useToast } from '@/lib/toast';

const props = defineProps({
    perfume: {
        type: Object,
        required: true,
    },
});

const { addItem, getQuantity } = useCart();
const { show } = useToast();

const initialSize = computed(() => {
    const found = props.perfume.variants?.find((v) => v.size_label === DEFAULT_SIZE);
    return found ? found.size_label : props.perfume.variants?.[0]?.size_label || DEFAULT_SIZE;
});

const selectedSize = ref(initialSize.value);
const justAdded = ref(false);

const activeVariant = computed(() =>
    props.perfume.variants?.find((v) => v.size_label === selectedSize.value) ||
    props.perfume.variants?.[0] ||
    { size_label: DEFAULT_SIZE, price: props.perfume.default_price, stock_qty: 0 }
);

function handleAdd() {
    if (activeVariant.value.stock_qty <= 0) {
        show('This size is currently out of stock');
        return;
    }
    const inCart = getQuantity(props.perfume.id, activeVariant.value.size_label);
    if (inCart >= activeVariant.value.stock_qty) {
        show(`Maximum stock (${activeVariant.value.stock_qty}) already in your cart`);
        return;
    }
    addItem(props.perfume.id, activeVariant.value.size_label);
    show(`Added ${props.perfume.name} (${activeVariant.value.size_label}) to cart`);
    justAdded.value = true;
    setTimeout(() => {
        justAdded.value = false;
    }, 1100);
}
</script>

<template>
    <article class="group flex flex-col overflow-hidden rounded-2xl border border-line bg-card transition duration-200 hover:-translate-y-0.5 hover:border-acc/40 hover:shadow-md">
        <div class="relative aspect-square overflow-hidden bg-soft">
            <img
                v-if="perfume.image_path"
                :src="perfume.image_path"
                :alt="`${perfume.name} bottle`"
                width="600"
                height="600"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
            >
            <div v-else class="flex h-full w-full items-center justify-center text-mute/40">
                <svg class="h-20 w-20" viewBox="0 0 40 60" fill="currentColor" aria-hidden="true">
                    <rect x="15" y="2" width="10" height="9" rx="2" />
                    <rect x="8" y="13" width="24" height="44" rx="7" />
                </svg>
            </div>

            <span
                v-if="perfume.is_best_seller"
                class="absolute left-3 top-3 rounded-full bg-acc px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-on shadow-sm"
            >
                Best seller
            </span>
            <span
                v-else-if="perfume.is_new_arrival"
                class="absolute left-3 top-3 rounded-full bg-ink px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-card shadow-sm"
            >
                New
            </span>
        </div>

        <div class="flex flex-1 flex-col gap-2.5 p-4">
            <div class="flex items-center justify-between text-xs text-mute">
                <span class="uppercase tracking-wider">{{ perfume.gender_label }}</span>
                <span v-if="activeVariant.stock_qty <= 5 && activeVariant.stock_qty > 0" class="font-medium text-amber-600 dark:text-amber-400">
                    Only {{ activeVariant.stock_qty }} left
                </span>
                <span v-else-if="activeVariant.stock_qty <= 0" class="font-medium text-rose-600 dark:text-rose-400">
                    Out of stock
                </span>
            </div>

            <div>
                <h3 class="text-xl font-medium leading-tight text-ink">{{ perfume.name }}</h3>
                <p class="mt-0.5 line-clamp-1 text-xs text-mute">
                    Inspired by {{ perfume.inspired_by }}
                </p>
            </div>

            <div class="flex flex-wrap gap-1">
                <span
                    v-for="note in perfume.scent_notes"
                    :key="note"
                    class="rounded-full bg-soft px-2 py-0.5 text-[11px] text-mute"
                >
                    {{ note }}
                </span>
            </div>

            <div class="mt-auto pt-2 space-y-3">
                <div class="grid grid-cols-3 gap-1.5" role="group" :aria-label="`Choose size for ${perfume.name}`">
                    <button
                        v-for="v in perfume.variants"
                        :key="v.size_label"
                        type="button"
                        class="flex flex-col items-center rounded-xl border px-1.5 py-1.5 text-center transition cursor-pointer"
                        :class="selectedSize === v.size_label
                            ? 'border-acc bg-acc/10 text-ink'
                            : 'border-line bg-bg/60 text-mute hover:border-acc/50'"
                        :aria-pressed="selectedSize === v.size_label"
                        @click="selectedSize = v.size_label"
                    >
                        <span class="text-xs font-semibold leading-none">{{ v.size_label }}</span>
                        <span class="mt-1 text-[11px] leading-none opacity-80">{{ peso(v.price) }}</span>
                    </button>
                </div>

                <div class="flex items-center justify-between gap-2 pt-1">
                    <span class="text-lg font-semibold text-ink">{{ peso(activeVariant.price) }}</span>
                    <button
                        type="button"
                        :disabled="activeVariant.stock_qty <= 0"
                        class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition cursor-pointer disabled:cursor-not-allowed disabled:opacity-45"
                        :class="justAdded
                            ? 'bg-emerald-600 text-white'
                            : 'bg-acc text-on hover:opacity-90'"
                        @click="handleAdd"
                    >
                        <svg v-if="justAdded" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M4 10.5l4 4 8-9" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>{{ justAdded ? 'Added' : 'Add to cart' }}</span>
                    </button>
                </div>
            </div>
        </div>
    </article>
</template>
