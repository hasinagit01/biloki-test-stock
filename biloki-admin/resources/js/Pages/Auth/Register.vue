<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <GuestLayout>
        <Head title="Inscription" />

        <h2 class="text-lg font-semibold mb-6" style="color:#E2E8F0;">Créer un compte</h2>

        <form @submit.prevent="submit" class="space-y-5" novalidate>

            <!-- Nom -->
            <div>
                <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">Nom complet</label>
                <input
                    v-model="form.name"
                    type="text"
                    required
                    autofocus
                    autocomplete="name"
                    class="w-full rounded-lg px-4 py-2.5 text-sm outline-none"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                    :style="form.errors.name ? 'border-color:#EF4444;' : ''"
                    placeholder="Jean Dupont"
                />
                <p v-if="form.errors.name" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.name }}</p>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">Adresse e-mail</label>
                <input
                    v-model="form.email"
                    type="email"
                    required
                    autocomplete="username"
                    class="w-full rounded-lg px-4 py-2.5 text-sm outline-none"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                    :style="form.errors.email ? 'border-color:#EF4444;' : ''"
                    placeholder="vous@exemple.com"
                />
                <p v-if="form.errors.email" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.email }}</p>
            </div>

            <!-- Mot de passe -->
            <div>
                <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">Mot de passe</label>
                <input
                    v-model="form.password"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg px-4 py-2.5 text-sm outline-none"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                    :style="form.errors.password ? 'border-color:#EF4444;' : ''"
                    placeholder="••••••••"
                />
                <p v-if="form.errors.password" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.password }}</p>
            </div>

            <!-- Confirmation -->
            <div>
                <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">Confirmer le mot de passe</label>
                <input
                    v-model="form.password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg px-4 py-2.5 text-sm outline-none"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                    :style="form.errors.password_confirmation ? 'border-color:#EF4444;' : ''"
                    placeholder="••••••••"
                />
                <p v-if="form.errors.password_confirmation" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.password_confirmation }}</p>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-lg py-2.5 text-sm font-semibold text-white transition-all"
                style="background:#6366F1;"
                :style="form.processing ? 'opacity:.6; cursor:not-allowed;' : 'cursor:pointer;'"
            >
                {{ form.processing ? 'Création...' : 'Créer mon compte' }}
            </button>

        </form>

        <!-- Lien login -->
        <p class="text-center text-sm mt-6" style="color:#94A3B8;">
            Déjà un compte ?
            <Link :href="route('login')" style="color:#6366F1;" class="font-medium">
                Se connecter
            </Link>
        </p>

    </GuestLayout>
</template>
