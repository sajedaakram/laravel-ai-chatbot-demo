<script setup>
import { computed } from 'vue'
import { translations } from '../i18n.js'

const props = defineProps({
    prompts: { type: Array, default: () => [] },
    color: { type: String, default: '#6366f1' },
    language: { type: String, default: 'en' },
})

defineEmits(['select'])

const t = computed(() => translations[props.language] || translations.en)
const isRtl = computed(() => props.language === 'ar')
</script>

<template>
    <div v-if="prompts.length" class="mb-3 animate-fade-in" :dir="isRtl ? 'rtl' : 'ltr'">
        <p
            class="text-xs text-gray-500 mb-2 px-1"
            :class="isRtl ? 'text-right' : 'text-left'"
        >
            {{ t.tryAsking }}
        </p>
        <div class="flex flex-col gap-2">
            <button
                v-for="(prompt, idx) in prompts"
                :key="idx"
                type="button"
                class="quick-reply-btn w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl text-gray-700 hover:bg-gray-50 transition-all duration-150"
                :class="isRtl ? 'text-right' : 'text-left'"
                :style="{ '--preset-color': color }"
                @click="$emit('select', prompt)"
            >
                {{ prompt }}
            </button>
        </div>
    </div>
</template>

<style scoped>
.quick-reply-btn:hover {
    border-color: var(--preset-color);
    color: var(--preset-color);
}

@keyframes fade-in {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 0.25s ease-out;
}
</style>
