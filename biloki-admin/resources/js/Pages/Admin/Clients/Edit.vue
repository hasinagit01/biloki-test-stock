<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
    client: Object,
})

const form = useForm({
    name: props.client.name,
    email: props.client.email ?? '',
    phone: props.client.phone ?? '',
    address: props.client.address ?? '',
})

function submit() {
    form.patch(route('admin.clients.update', props.client.id))
}
</script>

<template>
    <AdminLayout>
        <template #title>Modifier le client</template>
        <template #subtitle>Mettre à jour les informations du client</template>
        <template #actions>
            <Link
                :href="route('admin.clients.index')"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                style="background: #1E293B; color: #94A3B8; border: 1px solid #334155;"
            >
                ← Retour
            </Link>
        </template>

        <div class="max-w-xl">
            <div class="rounded-xl p-6 space-y-5" style="background: #1E293B; border: 1px solid #334155;">
                <form @submit.prevent="submit" novalidate class="space-y-5">
                    <!-- Nom -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium" style="color: #E2E8F0;">
                            Nom <span style="color: #EF4444;">*</span>
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="Nom du client"
                            class="w-full px-3 py-2 rounded-lg text-sm outline-none transition-colors"
                            style="background: #0F172A; border: 1px solid #334155; color: #E2E8F0;"
                        />
                        <p v-if="form.errors.name" class="text-xs" style="color: #EF4444;">{{ form.errors.name }}</p>
                    </div>

                    <!-- Email -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium" style="color: #E2E8F0;">Email</label>
                        <input
                            v-model="form.email"
                            type="email"
                            placeholder="email@exemple.com"
                            class="w-full px-3 py-2 rounded-lg text-sm outline-none transition-colors"
                            style="background: #0F172A; border: 1px solid #334155; color: #E2E8F0;"
                        />
                        <p v-if="form.errors.email" class="text-xs" style="color: #EF4444;">{{ form.errors.email }}</p>
                    </div>

                    <!-- Téléphone -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium" style="color: #E2E8F0;">Téléphone</label>
                        <input
                            v-model="form.phone"
                            type="text"
                            placeholder="+33 6 00 00 00 00"
                            class="w-full px-3 py-2 rounded-lg text-sm outline-none transition-colors"
                            style="background: #0F172A; border: 1px solid #334155; color: #E2E8F0;"
                        />
                        <p v-if="form.errors.phone" class="text-xs" style="color: #EF4444;">{{ form.errors.phone }}</p>
                    </div>

                    <!-- Adresse -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium" style="color: #E2E8F0;">Adresse</label>
                        <textarea
                            v-model="form.address"
                            rows="3"
                            placeholder="Adresse complète"
                            class="w-full px-3 py-2 rounded-lg text-sm outline-none transition-colors resize-none"
                            style="background: #0F172A; border: 1px solid #334155; color: #E2E8F0;"
                        />
                        <p v-if="form.errors.address" class="text-xs" style="color: #EF4444;">{{ form.errors.address }}</p>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-5 py-2 rounded-lg text-sm font-medium text-white transition-colors disabled:opacity-50"
                            style="background: #6366F1;"
                        >
                            {{ form.processing ? 'Enregistrement...' : 'Mettre à jour' }}
                        </button>
                        <Link
                            :href="route('admin.clients.index')"
                            class="px-5 py-2 rounded-lg text-sm font-medium transition-colors"
                            style="background: #0F172A; color: #94A3B8; border: 1px solid #334155;"
                        >
                            Annuler
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
