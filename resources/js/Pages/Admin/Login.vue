<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useTheme } from '@/lib/theme';

const { theme, toggleTheme } = useTheme();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/admin/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Admin Sign In" />
    <div class="flex min-h-screen flex-col items-center justify-center bg-bg px-5 py-12 text-ink">
        <div class="w-full max-w-md space-y-6 rounded-3xl border border-line bg-card p-8 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <Link href="/" class="text-2xl font-medium tracking-tight text-ink">
                        Fragrancelab<b class="font-semibold text-acc">PH</b>
                    </Link>
                    <h1 class="mt-2 text-2xl font-medium text-ink">Admin Portal</h1>
                    <p class="mt-1 text-xs text-mute">Sign in to manage perfumes, inventory, and customer orders.</p>
                </div>

                <button
                    type="button"
                    role="switch"
                    :aria-checked="theme === 'dark'"
                    aria-label="Toggle dark mode"
                    class="flex h-8 w-8 items-center justify-center rounded-full border border-line bg-soft text-xs cursor-pointer"
                    @click="toggleTheme"
                >
                    {{ theme === 'dark' ? '☾' : '☀' }}
                </button>
            </div>

            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="block text-xs font-medium text-mute">Admin Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        autofocus
                        placeholder="admin@fragrancelab.ph"
                        class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none"
                    >
                    <p v-if="form.errors.email" class="mt-1 text-xs text-rose-600">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-mute">Password</label>
                    <input
                        v-model="form.password"
                        type="password"
                        required
                        placeholder="••••••••"
                        class="mt-1 w-full rounded-xl border border-line bg-bg px-3.5 py-2.5 text-sm text-ink focus:border-acc focus:outline-none"
                    >
                    <p v-if="form.errors.password" class="mt-1 text-xs text-rose-600">{{ form.errors.password }}</p>
                </div>

                <label class="flex items-center gap-2 text-xs text-mute">
                    <input v-model="form.remember" type="checkbox" class="h-4 w-4 accent-acc">
                    <span>Keep me signed in</span>
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-full bg-acc px-6 py-2.5 text-sm font-semibold text-on shadow-sm transition hover:opacity-90 disabled:opacity-50 cursor-pointer"
                >
                    {{ form.processing ? 'Signing in…' : 'Sign in' }}
                </button>
            </form>

            <div class="border-t border-line pt-4 text-center text-xs text-mute">
                <Link href="/" class="hover:text-acc">← Back to FragrancelabPH Storefront</Link>
            </div>
        </div>
    </div>
</template>
