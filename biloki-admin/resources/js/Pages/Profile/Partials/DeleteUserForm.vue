<script setup>
import { useForm } from '@inertiajs/vue3'
import { nextTick, ref } from 'vue'

const showConfirm  = ref(false)
const passwordInput = ref(null)

const form = useForm({ password: '' })

const openConfirm = () => {
    showConfirm.value = true
    nextTick(() => passwordInput.value?.focus())
}

const closeConfirm = () => {
    showConfirm.value = false
    form.reset()
    form.clearErrors()
}

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeConfirm(),
        onError:   () => passwordInput.value?.focus(),
        onFinish:  () => form.reset(),
    })
}
</script>

<template>
    <section class="space-y-4">
        <div>
            <h2 class="text-sm font-semibold mb-1" style="color:#EF4444;">Zone de danger</h2>
            <p class="text-xs" style="color:#94A3B8;">
                La suppression de votre compte est irréversible. Toutes vos données seront définitivement effacées.
            </p>
        </div>

        <div v-if="!showConfirm">
            <button
                @click="openConfirm"
                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                style="background:rgba(239,68,68,.1); color:#EF4444; border:1px solid rgba(239,68,68,.3);"
            >
                Supprimer mon compte
            </button>
        </div>

        <div v-else class="space-y-3 rounded-lg p-4" style="background:#0F172A; border:1px solid rgba(239,68,68,.3);">
            <p class="text-xs font-medium" style="color:#E2E8F0;">Entrez votre mot de passe pour confirmer la suppression :</p>
            <input
                ref="passwordInput"
                v-model="form.password"
                type="password"
                placeholder="Votre mot de passe"
                class="w-full px-3 py-2 rounded-lg text-sm outline-none"
                style="background:#1E293B; border:1px solid #334155; color:#E2E8F0;"
                @keyup.enter="deleteUser"
            />
            <p v-if="form.errors.password" class="text-xs" style="color:#EF4444;">{{ form.errors.password }}</p>
            <div class="flex gap-2">
                <button
                    @click="deleteUser"
                    :disabled="form.processing"
                    class="px-4 py-2 rounded-lg text-sm font-medium text-white disabled:opacity-50"
                    style="background:#EF4444;"
                >
                    {{ form.processing ? 'Suppression...' : 'Confirmer la suppression' }}
                </button>
                <button
                    @click="closeConfirm"
                    type="button"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                    style="background:#1E293B; color:#94A3B8; border:1px solid #334155;"
                >
                    Annuler
                </button>
            </div>
        </div>
    </section>
</template>
