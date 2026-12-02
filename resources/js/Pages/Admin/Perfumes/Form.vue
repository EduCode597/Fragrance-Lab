<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    perfume: Object,
    scentNotes: Array,
    genders: Object,
    defaultVariants: Array,
});

const isEdit = computed(() => Boolean(props.perfume));

const form = useForm({
    name: props.perfume?.name || '',
    gender: props.perfume?.gender || 'all',
    inspired_by: props.perfume?.inspired_by || '',
    description: props.perfume?.description || '',
    is_best_seller: props.perfume?.is_best_seller ?? false,
    is_new_arrival: props.perfume?.is_new_arrival ?? false,
    is_active: props.perfume?.is_active ?? true,
    scent_note_ids: props.perfume?.scent_note_ids ? [...props.perfume.scent_note_ids] : [],
    variants: props.perfume?.variants?.length
        ? props.perfume.variants.map((v) => ({ ...v }))
        : props.defaultVariants.map((v) => ({ ...v })),
    image: null,
    remove_image: false,
});

const previewUrl = ref(props.perfume?.image_path || null);

function toggleNote(id) {
    const idx = form.scent_note_ids.indexOf(id);
    if (idx >= 0) {
        form.scent_note_ids.splice(idx, 1);
    } else {
        form.scent_note_ids.push(id);
    }
}

function handleFileChange(e) {
    const file = e.target.files?.[0] || null;
    form.image = file;
    if (file) {
        form.remove_image = false;
        previewUrl.value = URL.createObjectURL(file);
    }
}

function clearImage() {
    form.image = null;
    form.remove_image = true;
    previewUrl.value = null;
}

function submit() {
    if (isEdit.value) {
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(`/admin/perfumes/${props.perfume.id}`, {
            forceFormData: true,
        });
    } else {
        form.post('/admin/perfumes', {
            forceFormData: true,
        });
    }
}
</script>

<template>
    <Head :title="isEdit ? `Edit ${perfume.name}` : 'Add Perfume'" />
    <AdminLayout>
        <div class="mx-auto max-w-3xl space-y-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-acc">Catalog Data Entry</p>
                    <h1 class="mt-1 text-3xl font-medium text-ink">
                        {{ isEdit ? `Edit ${perfume.name}` : 'Add New Perfume' }}
                    </h1>
                </div>
                <Link href="/admin/perfumes" class="text-sm font-medium text-mute hover:text-acc">
                    ← Back to list
                </Link>
            </div>

            <form class="space-y-6 rounded-2xl border border-line bg-card p-6" @submit.prevent="submit">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium text-mute">Perfume Name *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="e.g. Velvet Oud"
                            class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none"
                        >
                        <p v-if="form.errors.name" class="mt-1 text-xs text-rose-600">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-mute">Gender Category *</label>
                        <select
                            v-model="form.gender"
                            required
                            class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none"
                        >
                            <option v-for="(label, key) in genders" :key="key" :value="key">{{ label }}</option>
                        </select>
                        <p v-if="form.errors.gender" class="mt-1 text-xs text-rose-600">{{ form.errors.gender }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-mute">Inspired By *</label>
                    <input
                        v-model="form.inspired_by"
                        type="text"
                        required
                        placeholder="e.g. Maison Francis Kurkdjian Baccarat Rouge 540"
                        class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none"
                    >
                    <p v-if="form.errors.inspired_by" class="mt-1 text-xs text-rose-600">{{ form.errors.inspired_by }}</p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-mute">Description (optional)</label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        placeholder="Short scent profile or wearing notes…"
                        class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none"
                    />
                    <p v-if="form.errors.description" class="mt-1 text-xs text-rose-600">{{ form.errors.description }}</p>
                </div>

                <div class="space-y-2 border-t border-line pt-5">
                    <label class="block text-xs font-medium text-mute">Scent Notes * (select at least 1)</label>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="note in scentNotes"
                            :key="note.id"
                            type="button"
                            class="rounded-full border px-3.5 py-1.5 text-xs font-medium transition cursor-pointer"
                            :class="form.scent_note_ids.includes(note.id)
                                ? 'border-acc bg-acc text-on'
                                : 'border-line bg-bg text-ink hover:border-acc'"
                            @click="toggleNote(note.id)"
                        >
                            {{ note.name }}
                        </button>
                    </div>
                    <p v-if="form.errors.scent_note_ids" class="text-xs text-rose-600">{{ form.errors.scent_note_ids }}</p>
                </div>

                <div class="flex flex-wrap gap-6 border-t border-line pt-5 text-sm">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input v-model="form.is_active" type="checkbox" class="h-4 w-4 accent-acc">
                        <span>Visible on live storefront</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input v-model="form.is_best_seller" type="checkbox" class="h-4 w-4 accent-acc">
                        <span>Best Seller</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input v-model="form.is_new_arrival" type="checkbox" class="h-4 w-4 accent-acc">
                        <span>New Arrival</span>
                    </label>
                </div>

                <div class="space-y-3 border-t border-line pt-5">
                    <label class="block text-xs font-medium text-mute">Bottle Image (.webp, .jpg, .png — max 2MB)</label>
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-2xl border border-line bg-soft">
                            <img v-if="previewUrl" :src="previewUrl" alt="Bottle preview" class="h-full w-full object-cover">
                            <span v-else class="text-xs text-mute">No image</span>
                        </div>
                        <div class="space-y-2">
                            <input
                                type="file"
                                accept=".webp,.jpg,.jpeg,.png"
                                class="block text-xs text-mute file:mr-3 file:rounded-full file:border-0 file:bg-soft file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ink hover:file:bg-acc/15"
                                @change="handleFileChange"
                            >
                            <button
                                v-if="previewUrl"
                                type="button"
                                class="text-xs font-medium text-rose-600 hover:underline cursor-pointer"
                                @click="clearImage"
                            >
                                Remove current image
                            </button>
                        </div>
                    </div>
                    <p v-if="form.errors.image" class="text-xs text-rose-600">{{ form.errors.image }}</p>
                </div>

                <div class="space-y-3 border-t border-line pt-5">
                    <div>
                        <h2 class="text-base font-medium text-ink">Size Variants, Pricing &amp; Inventory</h2>
                        <p class="text-xs text-mute">Unit cost feeds Power BI gross margin calculations; stock decrements automatically on checkout.</p>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-line">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-line bg-bg/60 text-xs uppercase text-mute">
                                <tr>
                                    <th class="px-3.5 py-2.5">Size</th>
                                    <th class="px-3.5 py-2.5">Selling Price (₱)</th>
                                    <th class="px-3.5 py-2.5">Unit Cost / COGS (₱)</th>
                                    <th class="px-3.5 py-2.5">Stock Qty</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                <tr v-for="(v, idx) in form.variants" :key="v.size_label">
                                    <td class="px-3.5 py-2.5 font-semibold text-ink">{{ v.size_label }}</td>
                                    <td class="px-3.5 py-2.5">
                                        <input v-model.number="v.price" type="number" step="0.01" min="1" required class="w-28 rounded-lg border border-line bg-bg px-2.5 py-1.5 text-sm text-ink">
                                        <p v-if="form.errors[`variants.${idx}.price`]" class="mt-1 text-xs text-rose-600">{{ form.errors[`variants.${idx}.price`] }}</p>
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        <input v-model.number="v.unit_cost" type="number" step="0.01" min="0" class="w-28 rounded-lg border border-line bg-bg px-2.5 py-1.5 text-sm text-ink">
                                        <p v-if="form.errors[`variants.${idx}.unit_cost`]" class="mt-1 text-xs text-rose-600">{{ form.errors[`variants.${idx}.unit_cost`] }}</p>
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        <input v-model.number="v.stock_qty" type="number" min="0" required class="w-24 rounded-lg border border-line bg-bg px-2.5 py-1.5 text-sm text-ink">
                                        <p v-if="form.errors[`variants.${idx}.stock_qty`]" class="mt-1 text-xs text-rose-600">{{ form.errors[`variants.${idx}.stock_qty`] }}</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p v-if="form.errors.variants" class="text-xs text-rose-600">{{ form.errors.variants }}</p>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-line pt-5">
                    <Link href="/admin/perfumes" class="rounded-full border border-line px-5 py-2 text-sm font-medium text-mute hover:text-ink">
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-full bg-acc px-7 py-2.5 text-sm font-semibold text-on shadow-sm transition hover:opacity-90 disabled:opacity-50 cursor-pointer"
                    >
                        {{ form.processing ? 'Saving…' : isEdit ? 'Update Perfume' : 'Create Perfume' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
