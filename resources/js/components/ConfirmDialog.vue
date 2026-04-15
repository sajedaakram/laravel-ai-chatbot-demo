<script setup>
import { computed, watch, onBeforeUnmount } from 'vue'

const props = defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: '' },
    message: { type: String, default: '' },
    confirmLabel: { type: String, default: 'Confirm' },
    cancelLabel: { type: String, default: 'Cancel' },
    destructive: { type: Boolean, default: false },
    color: { type: String, default: '#6366f1' },
    language: { type: String, default: 'en' },
    isDark: { type: Boolean, default: false },
})

const emit = defineEmits(['confirm', 'cancel'])

const isRtl = computed(() => props.language === 'ar')

function handleKeydown(e) {
    if (!props.show) return
    if (e.key === 'Escape') emit('cancel')
    if (e.key === 'Enter') emit('confirm')
}

watch(() => props.show, (val) => {
    if (val) {
        window.addEventListener('keydown', handleKeydown)
    } else {
        window.removeEventListener('keydown', handleKeydown)
    }
})

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleKeydown)
})
</script>

<template>
    <Transition name="confirm-fade">
        <div
            v-if="show"
            class="absolute inset-0 z-10 flex items-center justify-center p-4"
            :dir="isRtl ? 'rtl' : 'ltr'"
            @click.self="$emit('cancel')"
        >
            <!-- Backdrop -->
            <div
                class="absolute inset-0 backdrop-blur-[2px]"
                :class="isDark ? 'bg-black/60' : 'bg-gray-900/40'"
            ></div>

            <!-- Dialog card -->
            <div
                class="relative rounded-2xl shadow-2xl border max-w-[300px] w-full p-5 confirm-card transition-colors"
                :class="isDark
                    ? 'bg-gray-800 border-gray-700'
                    : 'bg-white border-gray-200'"
                role="dialog"
                aria-modal="true"
            >
                <!-- Icon -->
                <div
                    class="w-12 h-12 rounded-full flex items-center justify-center mb-3 mx-auto"
                    :class="destructive
                        ? (isDark ? 'bg-red-900/40' : 'bg-red-100')
                        : (isDark ? 'bg-indigo-900/40' : 'bg-indigo-100')"
                >
                    <svg
                        v-if="destructive"
                        class="w-6 h-6"
                        :class="isDark ? 'text-red-400' : 'text-red-600'"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <svg
                        v-else
                        class="w-6 h-6"
                        :class="isDark ? 'text-indigo-400' : 'text-indigo-600'"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <!-- Title -->
                <h3
                    v-if="title"
                    class="text-base font-semibold text-center mb-2"
                    :class="isDark ? 'text-gray-100' : 'text-gray-900'"
                >
                    {{ title }}
                </h3>

                <!-- Message -->
                <p
                    class="text-sm text-center mb-5 leading-relaxed"
                    :class="isDark ? 'text-gray-400' : 'text-gray-600'"
                >
                    {{ message }}
                </p>

                <!-- Buttons -->
                <div class="flex gap-2">
                    <button
                        type="button"
                        class="flex-1 px-4 py-2 text-sm font-medium rounded-xl transition"
                        :class="isDark
                            ? 'text-gray-200 bg-gray-700 hover:bg-gray-600'
                            : 'text-gray-700 bg-gray-100 hover:bg-gray-200'"
                        @click="$emit('cancel')"
                    >
                        {{ cancelLabel }}
                    </button>
                    <button
                        type="button"
                        class="flex-1 px-4 py-2 text-sm font-medium text-white rounded-xl transition"
                        :class="destructive
                            ? (isDark ? 'bg-red-500 hover:bg-red-600' : 'bg-red-600 hover:bg-red-700')
                            : 'hover:opacity-90'"
                        :style="!destructive ? { backgroundColor: color } : {}"
                        @click="$emit('confirm')"
                    >
                        {{ confirmLabel }}
                    </button>
                </div>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.confirm-fade-enter-active,
.confirm-fade-leave-active {
    transition: opacity 0.18s ease-out;
}
.confirm-fade-enter-active .confirm-card,
.confirm-fade-leave-active .confirm-card {
    transition: transform 0.18s ease-out;
}
.confirm-fade-enter-from,
.confirm-fade-leave-to {
    opacity: 0;
}
.confirm-fade-enter-from .confirm-card,
.confirm-fade-leave-to .confirm-card {
    transform: scale(0.92);
}
</style>
