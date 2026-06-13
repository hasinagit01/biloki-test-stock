<script setup>
defineProps({
    icon:        { type: String,  default: '◈' },
    title:       { type: String,  required: true },
    description: { type: String,  default: '' },
    actionLabel: { type: String,  default: '' },
    actionHref:  { type: String,  default: '' },
})
</script>

<template>
    <tr>
        <td :colspan="100" class="py-16 text-center">
            <div class="inline-flex flex-col items-center gap-3">
                <div
                    class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl"
                    style="background:rgba(99,102,241,.08); color:#6366F1;"
                >
                    {{ icon }}
                </div>
                <div>
                    <p class="text-sm font-semibold" style="color:#E2E8F0;">{{ title }}</p>
                    <p v-if="description" class="text-xs mt-1" style="color:#94A3B8;">{{ description }}</p>
                </div>
                <a
                    v-if="actionLabel && actionHref"
                    :href="actionHref"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white mt-1"
                    style="background:#6366F1;"
                >
                    + {{ actionLabel }}
                </a>
            </div>
        </td>
    </tr>
</template>
