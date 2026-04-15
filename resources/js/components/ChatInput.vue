<script setup>
import { ref, computed } from 'vue'
import { translations } from '../i18n.js'

const props = defineProps({
    disabled: Boolean,
    language: { type: String, default: 'en' },
    color: { type: String, default: '#6366f1' },
    isDark: { type: Boolean, default: false },
})

const emit = defineEmits(['send'])

const text = ref('')
const t = computed(() => translations[props.language] || translations.en)

function send() {
    const msg = text.value.trim()
    if (!msg || props.disabled) return
    emit('send', msg)
    text.value = ''
}

function onKeydown(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault()
        send()
    }
}
</script>

<template>
    <div
        class="border-t p-3 transition-colors"
        :class="isDark ? 'border-gray-700 bg-gray-900' : 'border-gray-200 bg-white'"
    >
        <div class="flex items-end gap-2">
            <textarea
                v-model="text"
                @keydown="onKeydown"
                :placeholder="t.placeholder"
                :disabled="disabled"
                :dir="language === 'ar' ? 'rtl' : 'ltr'"
                rows="1"
                class="flex-1 resize-none rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent transition disabled:opacity-50 disabled:cursor-not-allowed"
                :class="isDark
                    ? 'bg-gray-800 border-gray-700 text-gray-100 placeholder-gray-500'
                    : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400'"
                :style="{ '--tw-ring-color': color }"
                style="max-height: 100px; min-height: 36px;"
            ></textarea>
            <button
                @click="send"
                :disabled="!text.trim() || disabled"
                class="flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center text-white transition disabled:opacity-40 disabled:cursor-not-allowed hover:opacity-90"
                :style="{ backgroundColor: color }"
            >
                <svg class="w-4 h-4" :class="{ 'rotate-180': language === 'ar' }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </div>
    </div>
</template>
