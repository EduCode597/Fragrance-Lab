import { ref, computed } from 'vue';

export const CART_STORAGE_KEY = 'flph-cart-v2';
export const DEFAULT_SIZE = '50ml';
export const FREE_SHIP_THRESHOLD = 1500;
export const SHIPPING_FEE = 99;
export const DISCOUNT_CODE = 'FLPH10';
export const DISCOUNT_RATE = 0.1;

const cartState = ref(loadFromStorage());

function loadFromStorage() {
    if (typeof localStorage === 'undefined') return {};
    try {
        const parsed = JSON.parse(localStorage.getItem(CART_STORAGE_KEY));
        return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : {};
    } catch {
        return {};
    }
}

function persistToStorage() {
    if (typeof localStorage === 'undefined') return;
    try {
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cartState.value));
    } catch {
        // Ignore storage errors
    }
}

export function makeCartKey(perfumeId, size = DEFAULT_SIZE) {
    return `${perfumeId}|${size}`;
}

export function parseCartKey(key) {
    const [rawId, size = DEFAULT_SIZE] = String(key).split('|');
    return {
        perfumeId: Number(rawId),
        size: size || DEFAULT_SIZE,
    };
}

export function computeSummary(items, rawDiscountCode = '') {
    const subtotal = Math.round(
        items.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0) * 100
    ) / 100;

    const normalized = String(rawDiscountCode || '').trim().toUpperCase();
    const discountCode = normalized === DISCOUNT_CODE ? DISCOUNT_CODE : null;
    const discountAmount = discountCode ? Math.round(subtotal * DISCOUNT_RATE * 100) / 100 : 0;
    const shippingFee = subtotal <= 0 || subtotal >= FREE_SHIP_THRESHOLD ? 0 : SHIPPING_FEE;
    const total = Math.round((subtotal - discountAmount + shippingFee) * 100) / 100;

    return {
        subtotal,
        discountCode,
        discountAmount,
        shippingFee,
        total,
    };
}

export function hydrateCartItems(catalogIndex) {
    const byId = new Map((catalogIndex || []).map((p) => [Number(p.id), p]));
    const hydrated = [];

    for (const [key, qty] of Object.entries(cartState.value)) {
        const quantity = Number(qty);
        if (!Number.isFinite(quantity) || quantity <= 0) continue;

        const { perfumeId, size } = parseCartKey(key);
        const perfume = byId.get(perfumeId);
        if (!perfume) continue;

        const variant = (perfume.variants || []).find((v) => v.size_label === size);
        if (!variant) continue;

        hydrated.push({
            key,
            perfume_id: perfume.id,
            name: perfume.name,
            gender_label: perfume.gender_label,
            image_path: perfume.image_path,
            size_label: variant.size_label,
            price: Number(variant.price),
            stock_qty: Number(variant.stock_qty),
            quantity,
            line_total: Math.round(Number(variant.price) * quantity * 100) / 100,
        });
    }

    return hydrated;
}

export function useCart() {
    const totalCount = computed(() =>
        Object.values(cartState.value).reduce((sum, q) => sum + Number(q || 0), 0)
    );

    function syncFromStorage() {
        cartState.value = loadFromStorage();
    }

    function addItem(perfumeId, size = DEFAULT_SIZE, qty = 1) {
        const key = makeCartKey(perfumeId, size);
        cartState.value = {
            ...cartState.value,
            [key]: (Number(cartState.value[key]) || 0) + Number(qty),
        };
        persistToStorage();
    }

    function increment(key) {
        if (!cartState.value[key]) return;
        cartState.value = {
            ...cartState.value,
            [key]: Number(cartState.value[key]) + 1,
        };
        persistToStorage();
    }

    function decrement(key) {
        const current = Number(cartState.value[key] || 0);
        if (current <= 1) {
            remove(key);
            return;
        }
        cartState.value = {
            ...cartState.value,
            [key]: current - 1,
        };
        persistToStorage();
    }

    function remove(key) {
        const next = { ...cartState.value };
        delete next[key];
        cartState.value = next;
        persistToStorage();
    }

    function clear() {
        cartState.value = {};
        persistToStorage();
    }

    function getQuantity(perfumeId, size = DEFAULT_SIZE) {
        return Number(cartState.value[makeCartKey(perfumeId, size)] || 0);
    }

    function pruneUnavailable(catalogIndex) {
        const byId = new Map((catalogIndex || []).map((p) => [Number(p.id), p]));
        const next = {};
        let removedCount = 0;
        let changed = false;

        for (const [key, rawQty] of Object.entries(cartState.value)) {
            const qty = Number(rawQty);
            if (!Number.isFinite(qty) || qty <= 0) {
                removedCount++;
                changed = true;
                continue;
            }
            const { perfumeId, size } = parseCartKey(key);
            const perfume = byId.get(perfumeId);
            const variant = perfume?.variants?.find((v) => v.size_label === size);

            if (!perfume || !variant || Number(variant.stock_qty) <= 0) {
                removedCount++;
                changed = true;
                continue;
            }

            const clamped = Math.min(qty, Number(variant.stock_qty));
            if (clamped !== qty) {
                changed = true;
            }
            next[key] = clamped;
        }

        if (changed) {
            cartState.value = next;
            persistToStorage();
        }

        return removedCount;
    }

    return {
        cartState,
        totalCount,
        syncFromStorage,
        addItem,
        increment,
        decrement,
        remove,
        clear,
        getQuantity,
        pruneUnavailable,
        hydrateCartItems,
        computeSummary,
    };
}
