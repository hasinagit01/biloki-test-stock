<script setup>
import { computed } from 'vue'

const props = defineProps({
    status:   { type: String, required: true },
    quantity: { type: Number, required: true },
})

const config = computed(() => ({
    ok:  { label: `${props.quantity} en stock`,    bg: 'rgba(34,197,94,.12)',  color: '#22C55E', border: 'rgba(34,197,94,.25)'  },
    low: { label: `⚠ ${props.quantity} (faible)`,  bg: 'rgba(245,158,11,.12)', color: '#F59E0B', border: 'rgba(245,158,11,.25)' },
    out: { label: '✕ Rupture de stock',             bg: 'rgba(239,68,68,.12)',  color: '#EF4444', border: 'rgba(239,68,68,.25)'  },
}[props.status] ?? { label: props.quantity, bg: 'rgba(148,163,184,.1)', color: '#94A3B8', border: '#334155' }))
</script>

<template>
    <span
        class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full"
        :style="`background:${config.bg}; color:${config.color}; border:1px solid ${config.border};`"
    >
        {{ config.label }}
    </span>
</template>
