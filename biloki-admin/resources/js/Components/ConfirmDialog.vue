<script setup>
defineProps({
    open:    { type: Boolean, required: true },
    title:   { type: String,  default: 'Confirmer la suppression' },
    message: { type: String,  default: 'Cette action est irréversible. Voulez-vous continuer ?' },
})

const emit = defineEmits(['confirm', 'cancel'])
</script>

<template>
    <Teleport to="body">
        <Transition name="fade">
            <div
                v-if="open"
                class="fixed inset-0 z-50 flex items-center justify-center px-4"
                style="background:rgba(0,0,0,.6);"
                @click.self="emit('cancel')"
            >
                <div
                    class="w-full max-w-sm rounded-xl p-6"
                    style="background:#1E293B; border:1px solid #334155;"
                >
                    <h3 class="text-base font-semibold mb-2" style="color:#E2E8F0;">{{ title }}</h3>
                    <p class="text-sm mb-6" style="color:#94A3B8;">{{ message }}</p>
                    <div class="flex gap-3 justify-end">
                        <button
                            @click="emit('cancel')"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-all"
                            style="background:#0F172A; color:#94A3B8; border:1px solid #334155;"
                        >
                            Annuler
                        </button>
                        <button
                            @click="emit('confirm')"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-white transition-all"
                            style="background:#EF4444;"
                        >
                            Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity .2s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
