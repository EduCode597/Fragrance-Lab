<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    slides: {
        type: Array,
        required: true,
    },
});

const current = ref(0);
const paused = ref(false);
let intervalId = null;

function go(index) {
    if (!props.slides.length) return;
    current.value = (index + props.slides.length) % props.slides.length;
}

function startAuto() {
    clearInterval(intervalId);
    if (typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    intervalId = setInterval(() => {
        if (!paused.value) {
            go(current.value + 1);
        }
    }, 6000);
}

onMounted(startAuto);
onUnmounted(() => clearInterval(intervalId));

function splitHeading(text) {
    const words = String(text || '').split(' ');
    return {
        lead: words.slice(0, -1).join(' '),
        tail: words[words.length - 1] || '',
    };
}
</script>

<template>
    <section
        class="relative overflow-hidden rounded-3xl border border-line bg-card shadow-sm"
        aria-roledescription="carousel"
        aria-label="Featured collections"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
    >
        <div
            v-for="(slide, idx) in slides"
            :key="idx"
            v-show="idx === current"
            class="grid min-h-[360px] grid-cols-1 items-center gap-6 p-5 sm:min-h-[420px] sm:gap-8 sm:p-8 md:min-h-[480px] md:grid-cols-12 md:p-12"
            role="group"
            aria-roledescription="slide"
            :aria-label="`${idx + 1} of ${slides.length}`"
        >
            <div class="space-y-6 md:col-span-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-line bg-soft px-3.5 py-1 text-xs font-medium uppercase tracking-widest text-mute">
                    FragrancelabPH Signature
                </span>
                <h1 class="text-4xl font-medium leading-[1.02] tracking-tight text-ink sm:text-5xl lg:text-6xl">
                    {{ splitHeading(slide.heading).lead }}
                    <span class="font-editorial italic font-medium text-acc">
                        {{ splitHeading(slide.heading).tail }}
                    </span>
                </h1>
                <p class="max-w-md text-base leading-relaxed text-mute">
                    {{ slide.text }}
                </p>
                <div class="pt-1">
                    <Link
                        :href="slide.button_href"
                        class="inline-flex items-center gap-2 rounded-full bg-acc px-7 py-3 text-sm font-semibold text-on shadow-sm transition hover:opacity-90"
                    >
                        {{ slide.button_label }}
                        <span aria-hidden="true">→</span>
                    </Link>
                </div>
            </div>

            <div class="md:col-span-6">
                <div class="aspect-[4/3] overflow-hidden rounded-2xl border border-line bg-soft">
                    <img
                        :src="slide.image"
                        :alt="slide.alt"
                        class="h-full w-full object-cover transition duration-700 hover:scale-[1.03]"
                        :loading="idx === 0 ? 'eager' : 'lazy'"
                    >
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between border-t border-line bg-bg/60 px-6 py-3">
            <div class="flex items-center gap-2">
                <button
                    v-for="(_, idx) in slides"
                    :key="idx"
                    type="button"
                    class="h-2 rounded-full transition-all cursor-pointer"
                    :class="idx === current ? 'w-7 bg-acc' : 'w-2 bg-line hover:bg-mute'"
                    :aria-label="`Go to slide ${idx + 1}`"
                    :aria-current="idx === current"
                    @click="go(idx)"
                />
            </div>
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-line bg-card text-ink transition hover:border-acc hover:text-acc cursor-pointer"
                    aria-label="Previous slide"
                    @click="go(current - 1)"
                >
                    ‹
                </button>
                <button
                    type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-line bg-card text-ink transition hover:border-acc hover:text-acc cursor-pointer"
                    aria-label="Next slide"
                    @click="go(current + 1)"
                >
                    ›
                </button>
            </div>
        </div>
    </section>
</template>
