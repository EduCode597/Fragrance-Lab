<script setup>
import { Head, Link } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
</script>

<template>
    <Head title="About" />
    <StorefrontLayout>
        <div class="space-y-8">
            <h1 class="text-4xl font-medium text-ink sm:text-5xl">About FragrancelabPH</h1>

            <div class="grid grid-cols-1 items-center gap-8 rounded-3xl border border-line bg-card p-6 md:grid-cols-12 md:p-10">
                <div class="overflow-hidden rounded-2xl border border-line bg-soft md:col-span-6">
                    <img
                        src="/images/hero-2.webp"
                        alt="FragrancelabPH signature perfume bottle"
                        class="h-full w-full object-cover"
                    >
                </div>

                <div class="space-y-4 md:col-span-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-acc">Our Craft</p>
                    <h2 class="text-3xl font-medium text-ink">
                        Fine inspired scents crafted for <span class="font-editorial italic text-acc">everyday rituals</span>
                    </h2>
                    <p class="text-sm leading-relaxed text-mute">
                        FragrancelabPH is a Philippine fragrance studio built for people who love to explore, layer, and gift memorable scents across 10ml travel sprays, 30ml daily bottles, and 50ml signature flacons.
                    </p>
                    <p class="text-sm leading-relaxed text-mute">
                        Every bottle in our catalog and every order placed through our storefront is backed by our centralized MySQL database, powering real-time catalog updates and Business Intelligence reporting in Power BI.
                    </p>
                    <div class="pt-2">
                        <Link href="/shop" class="inline-flex rounded-full bg-acc px-6 py-2.5 text-sm font-semibold text-on hover:opacity-90">
                            Explore the catalog
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </StorefrontLayout>
</template>
