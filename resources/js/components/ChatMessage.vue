<script setup>
import { computed } from 'vue'

const props = defineProps({
    message: { type: Object, required: true },
    language: { type: String, default: 'en' },
    color: { type: String, default: '#6366f1' },
})

const isUser = computed(() => props.message.role === 'user')
const isRtl = computed(() => props.language === 'ar')

function renderMarkdown(text) {
    if (!text) return ''
    return text
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>')
        .replace(/`(.*?)`/g, '<code class="bg-gray-100 px-1 rounded text-xs">$1</code>')
        .replace(/\n/g, '<br>')
}

const formattedContent = computed(() => renderMarkdown(props.message.content))
</script>

<template>
    <div
        class="flex animate-fade-in mb-3"
        :class="isUser ? (isRtl ? 'justify-start' : 'justify-end') : (isRtl ? 'justify-end' : 'justify-start')"
    >
        <div
            class="max-w-[80%] rounded-2xl px-4 py-2.5 text-sm leading-relaxed"
            :class="isUser
                ? 'text-white rounded-br-sm'
                : 'bg-gray-100 text-gray-800 rounded-bl-sm'"
            :style="isUser ? { backgroundColor: color } : {}"
            :dir="isRtl ? 'rtl' : 'ltr'"
        >
            <div v-html="formattedContent"></div>
        </div>
    </div>
</template>
