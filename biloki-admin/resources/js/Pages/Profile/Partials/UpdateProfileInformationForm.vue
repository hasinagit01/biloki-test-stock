<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3'

defineProps({
    mustVerifyEmail: { type: Boolean },
    status:          { type: String },
})

const user = usePage().props.auth.user

const form = useForm({
    name:  user.name,
    email: user.email,
})
</script>

<template>
    <section>
        <h2 class="text-sm font-semibold mb-1" style="color:#E2E8F0;">Informations du profil</h2>
        <p class="text-xs mb-5" style="color:#94A3B8;">Mettez à jour votre nom et votre adresse e-mail.</p>

        <form @submit.prevent="form.patch(route('profile.update'))" novalidate class="space-y-4">
            <div class="space-y-1">
                <label class="block text-sm font-medium" style="color:#E2E8F0;">Nom</label>
                <input
                    v-model="form.name"
                    type="text"
                    autocomplete="name"
                    class="w-full px-3 py-2 rounded-lg text-sm outline-none"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                />
                <p v-if="form.errors.name" class="text-xs" style="color:#EF4444;">{{ form.errors.name }}</p>
            </div>

            <div class="space-y-1">
                <label class="block text-sm font-medium" style="color:#E2E8F0;">Email</label>
                <input
                    v-model="form.email"
                    type="email"
                    autocomplete="username"
                    class="w-full px-3 py-2 rounded-lg text-sm outline-none"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                />
                <p v-if="form.errors.email" class="text-xs" style="color:#EF4444;">{{ form.errors.email }}</p>
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null" class="text-xs" style="color:#F59E0B;">
                Votre adresse e-mail n'est pas vérifiée.
                <Link :href="route('verification.send')" method="post" as="button" class="underline ml-1">
                    Renvoyer le lien
                </Link>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="px-4 py-2 rounded-lg text-sm font-medium text-white disabled:opacity-50"
                    style="background:#6366F1;"
                >
                    {{ form.processing ? 'Enregistrement...' : 'Sauvegarder' }}
                </button>
                <Transition enter-from-class="opacity-0" leave-to-class="opacity-0" class="transition">
                    <span v-if="form.recentlySuccessful" class="text-xs" style="color:#22C55E;">Enregistré.</span>
                </Transition>
            </div>
        </form>
    </section>
</template>
