<script setup>
import { ref, computed } from 'vue'
import { translations } from '../i18n.js'

const props = defineProps({
    message: { type: Object, required: true },
    language: { type: String, default: 'en' },
    color: { type: String, default: '#6366f1' },
    isDark: { type: Boolean, default: false },
})

const isUser = computed(() => props.message.role === 'user')
const isRtl = computed(() => props.language === 'ar')
const t = computed(() => translations[props.language] || translations.en)

const canCopy = computed(() =>
    !isUser.value &&
    props.message.tempId !== 'welcome' &&
    !!props.message.content
)

const copied = ref(false)
let copyTimeout = null

async function copyToClipboard() {
    if (!props.message.content) return
    try {
        await navigator.clipboard.writeText(props.message.content)
        copied.value = true
        if (copyTimeout) clearTimeout(copyTimeout)
        copyTimeout = setTimeout(() => { copied.value = false }, 1500)
    } catch (e) {
        console.error('Clipboard write failed', e)
    }
}

const formattedContent = computed(() => {
    const text = props.message.content
    if (!text) return ''
    const codeClass = props.isDark
        ? 'bg-gray-700 text-gray-200 px-1 rounded text-xs'
        : 'bg-gray-100 px-1 rounded text-xs'
    return text
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>')
        .replace(/`(.*?)`/g, `<code class="${codeClass}">$1</code>`)
        .replace(/\n/g, '<br>')
})
</script>

<template>
    <div
        class="flex flex-col animate-fade-in mb-3"
        :class="isUser ? (isRtl ? 'items-start' : 'items-end') : (isRtl ? 'items-end' : 'items-start')"
    >
        <div
            class="max-w-[80%] rounded-2xl px-4 py-2.5 text-sm leading-relaxed transition-colors"
            :class="[
                isUser
                    ? 'text-white rounded-br-sm'
                    : (isDark
                        ? 'bg-gray-800 text-gray-100 rounded-bl-sm'
                        : 'bg-gray-100 text-gray-800 rounded-bl-sm'),
            ]"
            :style="isUser ? { backgroundColor: color } : {}"
            :dir="isRtl ? 'rtl' : 'ltr'"
        >
            <div v-html="formattedContent"></div>
        </div>

        <!-- Copy button (assistant messages only, not welcome placeholder) -->
        <button
            v-if="canCopy"
            type="button"
            class="copy-btn mt-1 flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-md transition-all duration-150"
            :class="[
                copied
                    ? 'text-green-500'
                    : (isDark
                        ? 'text-gray-500 hover:text-gray-200 hover:bg-gray-800'
                        : 'text-gray-400 hover:text-gray-700 hover:bg-gray-100'),
            ]"
            :aria-label="copied ? t.copied : t.copy"
            @click="copyToClipboard"
        >
            <svg v-if="!copied" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
            <svg v-else class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ copied ? t.copied : t.copy }}</span>
        </button>
    </div>
</template>

<style scoped>
.copy-btn {
    opacity: 0.6;
}
.copy-btn:hover {
    opacity: 1;
}
</style>
