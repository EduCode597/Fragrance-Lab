<script setup>
import { Head, Link } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import HeroCarousel from '@/Components/HeroCarousel.vue';
import PerfumeCard from '@/Components/PerfumeCard.vue';
import { peso } from '@/lib/format';

defineProps({
    slides: Array,
    bestSellers: Array,
    newArrivals: Array,
    scentNotes: Array,
    shippingConfig: Object,
});
</script>

<template>
    <Head title="Home" />
    <StorefrontLayout>
        <div class="space-y-16">
            <HeroCarousel :slides="slides" />

            <section>
                <div class="mb-6 flex items-end justify-between border-b border-line pb-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-acc">Customer Favorites</p>
                        <h2 class="mt-1 text-3xl font-medium text-ink">Best sellers</h2>
                    </div>
                    <Link href="/shop?col=best" class="text-sm font-medium text-acc hover:underline">
                        View all →
                    </Link>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <PerfumeCard v-for="perfume in bestSellers" :key="perfume.id" :perfume="perfume" />
                </div>
            </section>

            <section>
                <div class="mb-6 flex items-end justify-between border-b border-line pb-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-acc">Fresh Releases</p>
                        <h2 class="mt-1 text-3xl font-medium text-ink">New arrivals</h2>
                    </div>
                    <Link href="/shop?col=new" class="text-sm font-medium text-acc hover:underline">
                        View all →
                    </Link>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <PerfumeCard v-for="perfume in newArrivals" :key="perfume.id" :perfume="perfume" />
                </div>
            </section>

            <section>
                <div class="mb-6 flex items-end justify-between border-b border-line pb-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-acc">Olfactory Families</p>
                        <h2 class="mt-1 text-3xl font-medium text-ink">Sample the spectrum</h2>
                    </div>
                    <Link href="/shop" class="text-sm font-medium text-acc hover:underline">
                        Shop all →
                    </Link>
                </div>
                <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-3 md:grid-cols-5">
                    <Link
                        v-for="note in scentNotes"
                        :key="note.id"
                        :href="`/shop?note=${encodeURIComponent(note.name)}`"
                        class="group flex flex-col items-center rounded-2xl border border-line bg-card p-4 text-center transition hover:-translate-y-0.5 hover:border-acc/50 hover:shadow-sm"
                    >
                        <div class="mb-3 h-20 w-20 overflow-hidden rounded-full border border-line bg-soft">
                            <img
                                :src="note.image_path"
                                :alt="`${note.name} scent note`"
                                width="120"
                                height="120"
                                loading="lazy"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-110"
                            >
                        </div>
                        <h3 class="text-base font-medium text-ink group-hover:text-acc">{{ note.name }}</h3>
                        <span class="mt-0.5 text-xs text-mute">
                            {{ note.active_perfumes_count }} item{{ note.active_perfumes_count === 1 ? '' : 's' }}
                        </span>
                    </Link>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 rounded-3xl border border-line bg-card p-6 sm:grid-cols-3">
                <div class="rounded-2xl bg-bg/70 p-4">
                    <p class="text-sm font-semibold text-ink">Free shipping</p>
                    <p class="mt-1 text-xs text-mute">
                        On orders of {{ peso(shippingConfig?.free_ship_threshold ?? 1500) }} and up
                    </p>
                </div>
                <div class="rounded-2xl bg-bg/70 p-4">
                    <p class="text-sm font-semibold text-ink">Cash on delivery</p>
                    <p class="mt-1 text-xs text-mute">Pay comfortably when your bottles arrive</p>
                </div>
                <div class="rounded-2xl bg-bg/70 p-4">
                    <p class="text-sm font-semibold text-ink">Carefully packed</p>
                    <p class="mt-1 text-xs text-mute">Boxed and bubble-wrapped for nationwide PH shipping</p>
                </div>
            </section>
        </div>
    </StorefrontLayout>
</template>
