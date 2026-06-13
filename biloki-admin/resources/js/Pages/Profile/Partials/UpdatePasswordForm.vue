<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const passwordInput        = ref(null)
const currentPasswordInput = ref(null)

const form = useForm({
    current_password:      '',
    password:              '',
    password_confirmation: '',
})

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation')
                passwordInput.value.focus()
            }
            if (form.errors.current_password) {
                form.reset('current_password')
                currentPasswordInput.value.focus()
            }
        },
    })
}
</script>

<template>
    <section>
        <h2 class="text-sm font-semibold mb-1" style="color:#E2E8F0;">Mot de passe</h2>
        <p class="text-xs mb-5" style="color:#94A3B8;">Utilisez un mot de passe long et aléatoire pour sécuriser votre compte.</p>

        <form @submit.prevent="updatePassword" novalidate class="space-y-4">
            <div class="space-y-1">
                <label class="block text-sm font-medium" style="color:#E2E8F0;">Mot de passe actuel</label>
                <input
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    autocomplete="current-password"
                    class="w-full px-3 py-2 rounded-lg text-sm outline-none"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                />
                <p v-if="form.errors.current_password" class="text-xs" style="color:#EF4444;">{{ form.errors.current_password }}</p>
            </div>

            <div class="space-y-1">
                <label class="block text-sm font-medium" style="color:#E2E8F0;">Nouveau mot de passe</label>
                <input
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    autocomplete="new-password"
                    class="w-full px-3 py-2 rounded-lg text-sm outline-none"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                />
                <p v-if="form.errors.password" class="text-xs" style="color:#EF4444;">{{ form.errors.password }}</p>
            </div>

            <div class="space-y-1">
                <label class="block text-sm font-medium" style="color:#E2E8F0;">Confirmer le mot de passe</label>
                <input
                    v-model="form.password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    class="w-full px-3 py-2 rounded-lg text-sm outline-none"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                />
                <p v-if="form.errors.password_confirmation" class="text-xs" style="color:#EF4444;">{{ form.errors.password_confirmation }}</p>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="px-4 py-2 rounded-lg text-sm font-medium text-white disabled:opacity-50"
                    style="background:#6366F1;"
                >
                    {{ form.processing ? 'Enregistrement...' : 'Mettre à jour' }}
                </button>
                <Transition enter-from-class="opacity-0" leave-to-class="opacity-0" class="transition">
                    <span v-if="form.recentlySuccessful" class="text-xs" style="color:#22C55E;">Enregistré.</span>
                </Transition>
            </div>
        </form>
    </section>
</template>
