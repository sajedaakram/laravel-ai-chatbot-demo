<script setup>
import { ref, watch, nextTick, computed } from 'vue'
import { translations } from '../i18n.js'
import ChatMessage from './ChatMessage.vue'
import ChatInput from './ChatInput.vue'
import LanguageToggle from './LanguageToggle.vue'
import QuickReplies from './QuickReplies.vue'
import ConfirmDialog from './ConfirmDialog.vue'

const props = defineProps({
    messages: { type: Array, default: () => [] },
    isLoading: Boolean,
    isStreaming: Boolean,
    language: { type: String, default: 'en' },
    presetName: { type: String, default: 'AI Assistant' },
    color: { type: String, default: '#6366f1' },
    disclaimer: { type: String, default: '' },
    quickReplies: { type: Array, default: () => [] },
    showQuickReplies: { type: Boolean, default: false },
    isDark: { type: Boolean, default: false },
})

const emit = defineEmits(['send', 'close', 'language-change', 'clear', 'toggle-theme'])

const messagesContainer = ref(null)
const showClearConfirm = ref(false)
const t = computed(() => translations[props.language] || translations.en)
const isRtl = computed(() => props.language === 'ar')

function requestClear() {
    if (props.isLoading) return
    showClearConfirm.value = true
}

function confirmClear() {
    showClearConfirm.value = false
    emit('clear')
}

function cancelClear() {
    showClearConfirm.value = false
}

watch(() => props.messages.length, () => {
    nextTick(scrollToBottom)
})

watch(() => {
    const last = props.messages[props.messages.length - 1]
    return last?.content
}, () => {
    nextTick(scrollToBottom)
})

function scrollToBottom() {
    if (messagesContainer.value) {
        messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
    }
}
</script>

<template>
    <div
        class="fixed bottom-24 right-6 z-50 w-[380px] max-h-[550px] rounded-2xl shadow-2xl border flex flex-col overflow-hidden animate-slide-up transition-colors"
        :class="isDark ? 'bg-gray-900 border-gray-700' : 'bg-white border-gray-200'"
        :dir="isRtl ? 'rtl' : 'ltr'"
    >
        <!-- Header -->
        <div
            class="flex items-center justify-between px-4 py-3 text-white"
            :style="{ backgroundColor: color }"
        >
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-sm leading-tight">{{ presetName }}</div>
                    <div class="text-xs opacity-70">{{ t.online }}</div>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <button
                    type="button"
                    :title="isDark ? t.lightMode : t.darkMode"
                    :aria-label="isDark ? t.lightMode : t.darkMode"
                    class="w-7 h-7 rounded-full hover:bg-white/20 flex items-center justify-center transition"
                    @click="$emit('toggle-theme')"
                >
                    <!-- Sun icon (shown in dark mode to switch to light) -->
                    <svg v-if="isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <!-- Moon icon (shown in light mode to switch to dark) -->
                    <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
                <button
                    type="button"
                    :disabled="isLoading"
                    :title="t.clearChat"
                    :aria-label="t.clearChat"
                    class="w-7 h-7 rounded-full hover:bg-white/20 flex items-center justify-center transition disabled:opacity-40 disabled:cursor-not-allowed"
                    @click="requestClear"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
                <LanguageToggle
                    :language="language"
                    :color="color"
                    @change="$emit('language-change', $event)"
                />
                <button
                    @click="$emit('close')"
                    class="w-7 h-7 rounded-full hover:bg-white/20 flex items-center justify-center transition"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Disclaimer -->
        <div
            v-if="disclaimer"
            class="px-4 py-2 border-b text-xs flex items-start gap-1.5 transition-colors"
            :class="isDark
                ? 'bg-amber-950/40 border-amber-900/50 text-amber-300'
                : 'bg-amber-50 border-amber-100 text-amber-700'"
        >
            <svg class="w-3.5 h-3.5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ disclaimer }}</span>
        </div>

        <!-- Messages -->
        <div
            ref="messagesContainer"
            class="flex-1 overflow-y-auto p-4 chat-scrollbar transition-colors"
            :class="isDark ? 'bg-gray-900' : 'bg-white'"
            style="min-height: 300px; max-height: 380px;"
        >
            <template v-if="messages.length === 0 && !isLoading">
                <div
                    class="flex items-center justify-center h-full text-sm"
                    :class="isDark ? 'text-gray-500' : 'text-gray-400'"
                >
                    {{ t.emptyChat }}
                </div>
            </template>

            <ChatMessage
                v-for="msg in messages"
                :key="msg.id || msg.tempId"
                :message="msg"
                :language="language"
                :color="color"
                :is-dark="isDark"
            />

            <!-- Quick Reply Suggestions -->
            <QuickReplies
                v-if="showQuickReplies"
                :prompts="quickReplies"
                :color="color"
                :language="language"
                :is-dark="isDark"
                @select="$emit('send', $event)"
            />

            <!-- Typing Indicator -->
            <div v-if="isLoading && !isStreaming" class="flex justify-start mb-3">
                <div
                    class="rounded-2xl rounded-bl-sm px-4 py-3 flex gap-1.5"
                    :class="isDark ? 'bg-gray-800' : 'bg-gray-100'"
                >
                    <span class="typing-dot w-2 h-2 bg-gray-400 rounded-full"></span>
                    <span class="typing-dot w-2 h-2 bg-gray-400 rounded-full"></span>
                    <span class="typing-dot w-2 h-2 bg-gray-400 rounded-full"></span>
                </div>
            </div>
        </div>

        <!-- Input -->
        <ChatInput
            :disabled="isLoading"
            :language="language"
            :color="color"
            :is-dark="isDark"
            @send="$emit('send', $event)"
        />

        <!-- Confirm Clear Dialog -->
        <ConfirmDialog
            :show="showClearConfirm"
            :title="t.clearChatTitle"
            :message="t.confirmClear"
            :confirm-label="t.clear"
            :cancel-label="t.cancel"
            :destructive="true"
            :color="color"
            :language="language"
            :is-dark="isDark"
            @confirm="confirmClear"
            @cancel="cancelClear"
        />
    </div>
</template>
