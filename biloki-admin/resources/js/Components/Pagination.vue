<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({ links: Array })
</script>

<template>
    <div class="flex items-center justify-center gap-1 mt-6">
        <template v-for="link in links" :key="link.label">
            <Link
                v-if="link.url"
                :href="link.url"
                preserve-state
                class="px-3 py-1.5 rounded text-sm transition-all"
                :style="link.active
                    ? 'background:#6366F1; color:#fff;'
                    : 'background:#1E293B; color:#94A3B8; border:1px solid #334155;'"
                v-html="link.label"
            />
            <span
                v-else
                class="px-3 py-1.5 rounded text-sm cursor-not-allowed"
                style="background:#1E293B; color:#334155; border:1px solid #334155;"
                v-html="link.label"
            />
        </template>
    </div>
</template>
