<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { translations } from '../i18n.js'
import axios from 'axios'
import ChatWindow from './ChatWindow.vue'
import ChatToggleButton from './ChatToggleButton.vue'
import PresetSwitcher from './PresetSwitcher.vue'

const THEME_STORAGE_KEY = 'larachatpilot:theme'

const isOpen = ref(false)
const messages = ref([])
const conversation = ref(null)
const language = ref('en')
const isLoading = ref(false)
const isStreaming = ref(false)
const activePreset = ref('general')
const presets = ref({})
const presetConfig = ref({ name: 'AI Assistant', name_ar: 'المساعد الذكي', icon: 'chat', color: '#6366f1' })
const isDark = ref(loadInitialTheme())

function loadInitialTheme() {
    try {
        const stored = localStorage.getItem(THEME_STORAGE_KEY)
        if (stored === 'dark') return true
        if (stored === 'light') return false
    } catch {}
    // Fall back to system preference
    try {
        return window.matchMedia?.('(prefers-color-scheme: dark)').matches ?? false
    } catch {
        return false
    }
}

function toggleTheme() {
    isDark.value = !isDark.value
    try {
        localStorage.setItem(THEME_STORAGE_KEY, isDark.value ? 'dark' : 'light')
    } catch {}
}

const t = computed(() => translations[language.value] || translations.en)
const disclaimer = computed(() => {
    const d = { en: 'This is an AI assistant. Responses may not always be accurate.', ar: 'هذا مساعد ذكاء اصطناعي. قد لا تكون الإجابات دقيقة دائماً.' }
    return d[language.value] || d.en
})
const presetName = computed(() => {
    return language.value === 'ar' ? (presetConfig.value.name_ar || presetConfig.value.name) : presetConfig.value.name
})
const quickReplies = computed(() => {
    if (!presetConfig.value) return []
    return language.value === 'ar'
        ? (presetConfig.value.quick_replies_ar || presetConfig.value.quick_replies || [])
        : (presetConfig.value.quick_replies || [])
})
const showQuickReplies = computed(() =>
    !isLoading.value &&
    quickReplies.value.length > 0 &&
    messages.value.length === 1 &&
    messages.value[0]?.tempId === 'welcome'
)

onMounted(async () => {
    await loadPresets()
    await loadConversation()
})

async function loadPresets() {
    try {
        const { data } = await axios.get('/api/chat/presets')
        presets.value = data.presets
        activePreset.value = data.active
        if (data.presets[data.active]) {
            presetConfig.value = data.presets[data.active]
        }
    } catch (e) {
        console.error('Failed to load presets', e)
    }
}

async function loadConversation() {
    try {
        const { data } = await axios.get('/api/chat/conversations', { params: { preset: activePreset.value } })
        conversation.value = data.conversation
        messages.value = data.messages.map(formatMessage)
        if (data.conversation?.language) {
            language.value = data.conversation.language
        }
        if (data.preset) {
            presetConfig.value = data.preset
        }
        addWelcomeIfEmpty()
    } catch (e) {
        console.error('Failed to load conversation', e)
    }
}

function formatMessage(msg) {
    return {
        id: msg.id,
        role: msg.role,
        content: msg.content,
        timestamp: msg.created_at,
    }
}

function addWelcomeIfEmpty() {
    if (messages.value.length === 0) {
        const welcome = language.value === 'ar'
            ? (presetConfig.value.welcome_ar || presetConfig.value.welcome)
            : presetConfig.value.welcome
        if (welcome) {
            messages.value.push({
                tempId: 'welcome',
                role: 'assistant',
                content: welcome,
            })
        }
    }
}

async function sendMessage(text) {
    if (!text.trim() || isLoading.value) return

    messages.value = messages.value.filter(m => m.tempId !== 'welcome')

    const userMsg = { tempId: Date.now(), role: 'user', content: text }
    messages.value.push(userMsg)

    isLoading.value = true
    isStreaming.value = false

    const assistantMsg = reactive({ tempId: Date.now() + 1, role: 'assistant', content: '' })
    messages.value.push(assistantMsg)

    try {
        const response = await fetch('/api/chat/message', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'text/event-stream',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({
                message: text,
                conversation_id: conversation.value?.id,
                preset: activePreset.value,
            }),
        })

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`)
        }

        const reader = response.body.getReader()
        const decoder = new TextDecoder()
        let buffer = ''

        isStreaming.value = true

        while (true) {
            const { done, value } = await reader.read()
            if (done) break

            buffer += decoder.decode(value, { stream: true })
            const lines = buffer.split('\n')
            buffer = lines.pop() || ''

            for (const line of lines) {
                if (!line.startsWith('data: ')) continue
                const payload = line.slice(6).trim()
                if (payload === '[DONE]') continue

                try {
                    const parsed = JSON.parse(payload)
                    if (parsed.content) {
                        assistantMsg.content += parsed.content
                    }
                } catch {}
            }
        }

        if (!conversation.value?.id) {
            await loadConversation()
        }
    } catch (e) {
        console.error('Stream error', e)
        assistantMsg.content = t.value.error
    } finally {
        isLoading.value = false
        isStreaming.value = false
    }
}

async function switchPreset(key) {
    if (key === activePreset.value) return

    activePreset.value = key
    presetConfig.value = presets.value[key]

    try {
        const { data } = await axios.post(`/api/chat/presets/${key}`, { language: language.value })
        conversation.value = data.conversation
        messages.value = []
        addWelcomeIfEmpty()
    } catch (e) {
        console.error('Failed to switch preset', e)
    }
}

async function clearConversation() {
    if (isLoading.value) return

    if (conversation.value?.id) {
        try {
            await axios.delete(`/api/chat/conversations/${conversation.value.id}/messages`)
        } catch (e) {
            console.error('Failed to clear conversation', e)
            return
        }
    }

    messages.value = []
    addWelcomeIfEmpty()
}

function toggleLanguage(lang) {
    language.value = lang
    if (conversation.value?.id) {
        axios.patch(`/api/chat/conversations/${conversation.value.id}/language`).catch(() => {})
    }
    if (messages.value.length <= 1 && messages.value[0]?.tempId === 'welcome') {
        messages.value = []
        addWelcomeIfEmpty()
    }
}

function toggle() {
    isOpen.value = !isOpen.value
}
</script>

<template>
    <!-- Preset Switcher (embedded in the page, above the "Try It" section) -->
    <Teleport to="#app">
        <div class="fixed top-[unset] bottom-[unset]" style="display: none;">
            <!-- Presets are shown via the slot below -->
        </div>
    </Teleport>

    <!-- Preset Switcher Section -->
    <div v-if="Object.keys(presets).length > 0" class="fixed bottom-24 left-1/2 -translate-x-1/2 z-40 hidden md:block">
        <div class="bg-white/90 backdrop-blur-sm border border-gray-200 rounded-2xl px-4 py-3 shadow-lg">
            <p class="text-xs text-gray-500 text-center mb-2">Switch Industry Preset</p>
            <PresetSwitcher
                :presets="presets"
                :active-preset="activePreset"
                @switch="switchPreset"
            />
        </div>
    </div>

    <!-- Chat Window -->
    <ChatWindow
        v-if="isOpen"
        :messages="messages"
        :is-loading="isLoading"
        :is-streaming="isStreaming"
        :language="language"
        :preset-name="presetName"
        :color="presetConfig.color"
        :disclaimer="disclaimer"
        :quick-replies="quickReplies"
        :show-quick-replies="showQuickReplies"
        :is-dark="isDark"
        @send="sendMessage"
        @close="toggle"
        @language-change="toggleLanguage"
        @clear="clearConversation"
        @toggle-theme="toggleTheme"
    />

    <!-- Toggle Button -->
    <ChatToggleButton
        :is-open="isOpen"
        :color="presetConfig.color"
        :icon="presetConfig.icon"
        @toggle="toggle"
    />
</template>
