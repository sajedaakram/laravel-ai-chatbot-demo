<script setup>
defineProps({
    language: { type: String, default: 'en' },
    color: { type: String, default: '#6366f1' },
})

defineEmits(['change'])
</script>

<template>
    <button
        @click="$emit('change', language === 'en' ? 'ar' : 'en')"
        class="flex items-center gap-1 px-2 py-1 rounded-md text-xs font-medium transition hover:bg-white/20"
        :title="language === 'en' ? 'Switch to Arabic' : 'Switch to English'"
    >
        <span :class="{ 'opacity-50': language !== 'en' }">EN</span>
        <span class="text-white/40">/</span>
        <span :class="{ 'opacity-50': language !== 'ar' }">عربي</span>
    </button>
</template>
