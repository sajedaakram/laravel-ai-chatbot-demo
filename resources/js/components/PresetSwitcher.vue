<script setup>
defineProps({
    presets: { type: Object, default: () => ({}) },
    activePreset: { type: String, default: 'general' },
})

defineEmits(['switch'])

const icons = {
    chat: '💬',
    health: '🏥',
    shop: '🛒',
    home: '🏠',
}
</script>

<template>
    <div class="flex flex-wrap justify-center gap-3">
        <button
            v-for="(preset, key) in presets"
            :key="key"
            @click="$emit('switch', key)"
            class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium border-2 transition-all duration-200"
            :class="activePreset === key
                ? 'text-white shadow-lg scale-105'
                : 'bg-white text-gray-700 border-gray-200 hover:border-gray-300 hover:shadow'"
            :style="activePreset === key ? { backgroundColor: preset.color, borderColor: preset.color } : {}"
        >
            <span>{{ icons[preset.icon] || icons.chat }}</span>
            <span>{{ preset.name }}</span>
        </button>
    </div>
</template>
