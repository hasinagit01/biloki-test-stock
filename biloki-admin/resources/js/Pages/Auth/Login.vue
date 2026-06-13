<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

defineProps({
    canResetPassword: Boolean,
    status: String,
})

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    })
}
</script>

<template>
    <GuestLayout>
        <Head title="Connexion" />

        <h2 class="text-lg font-semibold mb-6" style="color:#E2E8F0;">Connexion</h2>

        <div v-if="status" class="mb-4 text-sm rounded-lg px-4 py-3" style="background:rgba(34,197,94,.1); color:#22C55E; border:1px solid rgba(34,197,94,.2);">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-5" novalidate>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">
                    Adresse e-mail
                </label>
                <input
                    v-model="form.email"
                    type="email"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full rounded-lg px-4 py-2.5 text-sm outline-none transition-all"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                    :style="form.errors.email ? 'border-color:#EF4444;' : ''"
                    placeholder="vous@exemple.com"
                />
                <p v-if="form.errors.email" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.email }}</p>
            </div>

            <!-- Mot de passe -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="text-sm font-medium" style="color:#94A3B8;">Mot de passe</label>
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-xs transition-colors"
                        style="color:#6366F1;"
                    >
                        Mot de passe oublié ?
                    </Link>
                </div>
                <input
                    v-model="form.password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg px-4 py-2.5 text-sm outline-none transition-all"
                    style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                    :style="form.errors.password ? 'border-color:#EF4444;' : ''"
                    placeholder="••••••••"
                />
                <p v-if="form.errors.password" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.password }}</p>
            </div>

            <!-- Se souvenir -->
            <div class="flex items-center gap-2">
                <input
                    id="remember"
                    v-model="form.remember"
                    type="checkbox"
                    class="rounded"
                    style="accent-color:#6366F1;"
                />
                <label for="remember" class="text-sm" style="color:#94A3B8;">Se souvenir de moi</label>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-lg py-2.5 text-sm font-semibold text-white transition-all"
                style="background:#6366F1;"
                :style="form.processing ? 'opacity:.6; cursor:not-allowed;' : 'cursor:pointer;'"
            >
                {{ form.processing ? 'Connexion...' : 'Se connecter' }}
            </button>

        </form>

        <!-- Lien register -->
        <p class="text-center text-sm mt-6" style="color:#94A3B8;">
            Pas encore de compte ?
            <Link :href="route('register')" style="color:#6366F1;" class="font-medium">
                S'inscrire
            </Link>
        </p>

    </GuestLayout>
</template>
