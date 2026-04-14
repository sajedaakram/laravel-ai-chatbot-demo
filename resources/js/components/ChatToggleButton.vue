<script setup>
defineProps({
    isOpen: Boolean,
    color: { type: String, default: '#6366f1' },
    icon: { type: String, default: 'chat' },
})

defineEmits(['toggle'])

const icons = {
    chat: '💬',
    health: '🏥',
    shop: '🛒',
    home: '🏠',
}
</script>

<template>
    <button
        @click="$emit('toggle')"
        class="fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full shadow-lg flex items-center justify-center text-white transition-all duration-300 hover:scale-110 hover:shadow-xl"
        :style="{ backgroundColor: color }"
        :title="isOpen ? 'Close chat' : 'Open chat'"
    >
        <transition name="icon-swap" mode="out-in">
            <svg v-if="isOpen" key="close" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span v-else key="icon" class="text-2xl">{{ icons[icon] || icons.chat }}</span>
        </transition>
    </button>
</template>

<style scoped>
.icon-swap-enter-active,
.icon-swap-leave-active {
    transition: all 0.15s ease;
}
.icon-swap-enter-from { opacity: 0; transform: scale(0.8) rotate(90deg); }
.icon-swap-leave-to { opacity: 0; transform: scale(0.8) rotate(-90deg); }
</style>
