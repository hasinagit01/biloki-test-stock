<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const form = useForm({
    name:                '',
    description:         '',
    price:               '',
    quantity:            0,
    low_stock_threshold: 5,
    category:            '',
})

const submit = () => form.post(route('admin.products.store'))
</script>

<template>
    <Head title="Nouveau produit" />

    <AdminLayout>
        <template #title>Nouveau produit</template>

        <div class="max-w-2xl">
            <form @submit.prevent="submit" class="space-y-5" novalidate>

                <div class="rounded-xl p-6 space-y-5" style="background:#1E293B; border:1px solid #334155;">

                    <!-- Nom -->
                    <div>
                        <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">Nom du produit *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            autofocus
                            class="w-full rounded-lg px-4 py-2.5 text-sm outline-none"
                            style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                            :style="form.errors.name ? 'border-color:#EF4444;' : ''"
                            placeholder="Ex: Ordinateur portable"
                        />
                        <p v-if="form.errors.name" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.name }}</p>
                    </div>

                    <!-- Catégorie -->
                    <div>
                        <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">Catégorie</label>
                        <input
                            v-model="form.category"
                            type="text"
                            class="w-full rounded-lg px-4 py-2.5 text-sm outline-none"
                            style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                            placeholder="Ex: Électronique"
                        />
                    </div>

                    <!-- Prix + Quantité -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">Prix (€) *</label>
                            <input
                                v-model="form.price"
                                type="number"
                                step="0.01"
                                min="0"
                                required
                                class="w-full rounded-lg px-4 py-2.5 text-sm outline-none"
                                style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                                :style="form.errors.price ? 'border-color:#EF4444;' : ''"
                                placeholder="0.00"
                            />
                            <p v-if="form.errors.price" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.price }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">Quantité *</label>
                            <input
                                v-model="form.quantity"
                                type="number"
                                min="0"
                                required
                                class="w-full rounded-lg px-4 py-2.5 text-sm outline-none"
                                style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                                :style="form.errors.quantity ? 'border-color:#EF4444;' : ''"
                            />
                            <p v-if="form.errors.quantity" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.quantity }}</p>
                        </div>
                    </div>

                    <!-- Seuil d'alerte -->
                    <div>
                        <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">
                            Seuil d'alerte stock faible *
                            <span class="font-normal ml-1" style="color:#334155;">
                                (badge jaune en dessous de ce seuil)
                            </span>
                        </label>
                        <input
                            v-model="form.low_stock_threshold"
                            type="number"
                            min="0"
                            required
                            class="w-full rounded-lg px-4 py-2.5 text-sm outline-none"
                            style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                            :style="form.errors.low_stock_threshold ? 'border-color:#EF4444;' : ''"
                        />
                        <p v-if="form.errors.low_stock_threshold" class="mt-1.5 text-xs" style="color:#EF4444;">{{ form.errors.low_stock_threshold }}</p>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium mb-1.5" style="color:#94A3B8;">Description</label>
                        <textarea
                            v-model="form.description"
                            rows="3"
                            class="w-full rounded-lg px-4 py-2.5 text-sm outline-none resize-none"
                            style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                            placeholder="Description optionnelle…"
                        />
                    </div>

                </div>

                <!-- Actions -->
                <div class="flex items-center gap-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white transition-all"
                        style="background:#6366F1;"
                        :style="form.processing ? 'opacity:.6;' : ''"
                    >
                        {{ form.processing ? 'Enregistrement…' : 'Créer le produit' }}
                    </button>
                    <Link
                        :href="route('admin.products.index')"
                        class="px-6 py-2.5 rounded-lg text-sm font-medium transition-all"
                        style="color:#94A3B8; background:#1E293B; border:1px solid #334155;"
                    >
                        Annuler
                    </Link>
                </div>

            </form>
        </div>
    </AdminLayout>
</template>
