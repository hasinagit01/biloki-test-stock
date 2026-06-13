<script setup>
import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    modelValue:  { type: String,  default: '' },
    placeholder: { type: String,  default: 'Rechercher…' },
    routeName:   { type: String,  required: true },
    delay:       { type: Number,  default: 300 },
})

const search = ref(props.modelValue)
let timer = null

watch(search, (val) => {
    clearTimeout(timer)
    timer = setTimeout(() => {
        router.get(
            route(props.routeName),
            { search: val },
            { preserveState: true, replace: true }
        )
    }, props.delay)
})
</script>

<template>
    <input
        v-model="search"
        type="text"
        :placeholder="placeholder"
        class="rounded-lg px-4 py-2 text-sm outline-none w-64"
        style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
    />
</template>
