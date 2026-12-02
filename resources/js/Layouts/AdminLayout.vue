<script setup>
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useTheme } from '@/lib/theme';

const page = usePage();
const { theme, toggleTheme } = useTheme();

const user = computed(() => page.props.auth?.user);
const flash = computed(() => page.props.flash || {});
const url = computed(() => page.url || '/admin');

function navActive(path, exact = false) {
    if (exact) return url.value === path;
    return url.value.startsWith(path);
}

function logout() {
    router.post('/admin/logout');
}
</script>

<template>
    <div class="flex min-h-screen bg-bg text-ink">
        <aside class="hidden w-64 shrink-0 flex-col border-r border-line bg-card md:flex">
            <div class="border-b border-line px-6 py-5">
                <Link href="/admin" class="block text-2xl font-medium tracking-tight text-ink">
                    Fragrancelab<b class="font-semibold text-acc">PH</b>
                </Link>
                <p class="mt-1 text-xs uppercase tracking-widest text-mute">Admin &amp; Data Entry</p>
            </div>

            <nav class="flex-1 space-y-1 p-4 text-sm font-medium">
                <Link
                    href="/admin"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition"
                    :class="navActive('/admin', true) ? 'bg-acc text-on shadow-sm' : 'text-ink hover:bg-soft'"
                >
                    <span>Dashboard</span>
                </Link>
                <Link
                    href="/admin/perfumes"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition"
                    :class="navActive('/admin/perfumes') ? 'bg-acc text-on shadow-sm' : 'text-ink hover:bg-soft'"
                >
                    <span>Perfumes Catalog</span>
                </Link>
                <Link
                    href="/admin/orders"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition"
                    :class="navActive('/admin/orders') ? 'bg-acc text-on shadow-sm' : 'text-ink hover:bg-soft'"
                >
                    <span>Customer Orders</span>
                </Link>
            </nav>

            <div class="border-t border-line p-4 space-y-2 text-xs">
                <Link
                    href="/"
                    class="flex items-center justify-between rounded-xl border border-line bg-bg px-3.5 py-2.5 font-medium text-ink transition hover:border-acc hover:text-acc"
                >
                    <span>View Live Storefront</span>
                    <span aria-hidden="true">↗</span>
                </Link>
                <button
                    type="button"
                    class="w-full rounded-xl border border-line px-3.5 py-2 text-left font-medium text-mute transition hover:border-rose-500/40 hover:text-rose-600 cursor-pointer"
                    @click="logout"
                >
                    Sign out ({{ user?.email }})
                </button>
            </div>
        </aside>

        <div class="flex flex-1 flex-col min-w-0">
            <header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-line bg-card/95 px-5 py-3.5 backdrop-blur">
                <div class="flex items-center gap-3 md:hidden">
                    <Link href="/admin" class="text-lg font-medium text-ink">
                        Fragrancelab<b class="text-acc">PH</b>
                    </Link>
                    <nav class="flex items-center gap-2 text-xs font-medium">
                        <Link href="/admin" class="rounded-lg px-2 py-1" :class="navActive('/admin', true) ? 'bg-acc text-on' : 'bg-soft text-ink'">Home</Link>
                        <Link href="/admin/perfumes" class="rounded-lg px-2 py-1" :class="navActive('/admin/perfumes') ? 'bg-acc text-on' : 'bg-soft text-ink'">Perfumes</Link>
                        <Link href="/admin/orders" class="rounded-lg px-2 py-1" :class="navActive('/admin/orders') ? 'bg-acc text-on' : 'bg-soft text-ink'">Orders</Link>
                    </nav>
                </div>

                <div class="hidden text-sm text-mute md:block">
                    MySQL Data Entry Layer · Ready for Power BI
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="theme === 'dark'"
                        aria-label="Toggle dark mode"
                        class="relative flex h-8 w-14 items-center rounded-full border border-line bg-soft p-1 transition cursor-pointer"
                        @click="toggleTheme"
                    >
                        <span
                            class="flex h-6 w-6 items-center justify-center rounded-full bg-card text-xs shadow transition-transform"
                            :class="theme === 'dark' ? 'translate-x-6' : 'translate-x-0'"
                        >
                            {{ theme === 'dark' ? '☾' : '☀' }}
                        </span>
                    </button>
                    <span class="hidden text-xs font-medium text-mute sm:inline">{{ user?.name }}</span>
                </div>
            </header>

            <main class="mx-auto w-full max-w-6xl flex-1 px-5 py-7">
                <div
                    v-if="flash.success"
                    class="mb-5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300"
                >
                    {{ flash.success }}
                </div>
                <div
                    v-if="flash.error"
                    class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-700 dark:text-rose-300"
                >
                    {{ flash.error }}
                </div>

                <slot />
            </main>
        </div>
    </div>
</template>
