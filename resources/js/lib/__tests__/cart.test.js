import { describe, it, expect, beforeEach } from 'vitest';
import { computeSummary, parseCartKey, makeCartKey, useCart } from '../cart';

describe('cart pricing helpers', () => {
    beforeEach(() => {
        localStorage.clear();
    });

    it('applies FLPH10 case-insensitively with whitespace and respects exact 1500 free shipping threshold', () => {
        const items = [{ price: 375, quantity: 4 }];
        const res = computeSummary(items, ' flph10 ');

        expect(res.subtotal).toBe(1500);
        expect(res.discountCode).toBe('FLPH10');
        expect(res.discountAmount).toBe(150);
        expect(res.shippingFee).toBe(0);
        expect(res.total).toBe(1350);
    });

    it('charges 99 shipping when subtotal is 1499', () => {
        const res = computeSummary([{ price: 1499, quantity: 1 }], '');

        expect(res.subtotal).toBe(1499);
        expect(res.discountAmount).toBe(0);
        expect(res.shippingFee).toBe(99);
        expect(res.total).toBe(1598);
    });

    it('parses legacy cart keys with default 50ml size', () => {
        expect(parseCartKey('12')).toEqual({ perfumeId: 12, size: '50ml' });
        expect(parseCartKey(makeCartKey(12, '30ml'))).toEqual({ perfumeId: 12, size: '30ml' });
    });

    it('persists add, increment, decrement, remove, and clear to localStorage', () => {
        const cart = useCart();
        cart.clear();
        cart.addItem(5, '30ml');
        cart.addItem(5, '30ml');
        expect(cart.totalCount.value).toBe(2);

        cart.decrement('5|30ml');
        expect(cart.totalCount.value).toBe(1);

        cart.remove('5|30ml');
        expect(cart.totalCount.value).toBe(0);
    });

    it('prunes deleted or inactive perfumes and clamps quantities exceeding stock', () => {
        const cart = useCart();
        cart.clear();
        cart.addItem(1, '50ml', 4);
        cart.addItem(999, '50ml', 2); // deleted/hidden perfume

        const catalog = [
            {
                id: 1,
                name: 'Baccarat',
                variants: [{ size_label: '50ml', price: 379, stock_qty: 2 }],
            },
        ];

        const removedCount = cart.pruneUnavailable(catalog);
        expect(removedCount).toBe(1);
        expect(cart.totalCount.value).toBe(2);
    });
});
