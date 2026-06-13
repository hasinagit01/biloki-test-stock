<script setup>
import { ref, computed } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import EmptyState from '@/Components/EmptyState.vue'

const props = defineProps({
    movements: Object,
    products:  Array,
})

const showForm = ref(false)

const form = useForm({
    product_id: '',
    type:       'in',
    quantity:   1,
    reason:     '',
})

const submit = () => {
    form.post(route('admin.stock.store'), {
        onSuccess: () => {
            form.reset()
            showForm.value = false
        },
    })
}

const selectedProduct = computed(() =>
    props.products.find(p => p.id == form.product_id)
)

function typeLabel(type) {
    return type === 'in' ? 'Entrée' : 'Sortie'
}

function typeStyle(type) {
    return type === 'in'
        ? 'background:rgba(34,197,94,.12); color:#22C55E; border:1px solid rgba(34,197,94,.25);'
        : 'background:rgba(239,68,68,.12); color:#EF4444; border:1px solid rgba(239,68,68,.25);'
}

function formatDate(dateStr) {
    return new Date(dateStr).toLocaleString('fr-FR', {
        day: '2-digit', month: '2-digit', year: 'numeric',
        hour: '2-digit', minute: '2-digit',
    })
}
</script>

<template>
    <Head title="Stock" />

    <AdminLayout>
        <template #title>Mouvements de stock</template>
        <template #subtitle>
            <p class="text-xs mt-0.5" style="color:#94A3B8;">{{ movements.total }} mouvement(s) enregistré(s)</p>
        </template>
        <template #actions>
            <button
                @click="showForm = !showForm"
                class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition-all"
                style="background:#6366F1;"
            >
                {{ showForm ? '✕ Fermer' : '+ Nouveau mouvement' }}
            </button>
        </template>

        <!-- Formulaire ajout mouvement -->
        <Transition name="slide">
            <div
                v-if="showForm"
                class="rounded-xl p-6 mb-6"
                style="background:#1E293B; border:1px solid #334155;"
            >
                <h3 class="text-sm font-semibold mb-4" style="color:#E2E8F0;">Enregistrer un mouvement</h3>

                <form @submit.prevent="submit" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4" novalidate>

                    <!-- Produit -->
                    <div class="lg:col-span-1">
                        <label class="block text-xs font-medium mb-1.5" style="color:#94A3B8;">Produit *</label>
                        <select
                            v-model="form.product_id"
                            required
                            class="w-full rounded-lg px-3 py-2.5 text-sm outline-none"
                            style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                            :style="form.errors.product_id ? 'border-color:#EF4444;' : ''"
                        >
                            <option value="" disabled>Sélectionner…</option>
                            <option v-for="p in products" :key="p.id" :value="p.id">
                                {{ p.name }} ({{ p.quantity }} en stock)
                            </option>
                        </select>
                        <p v-if="form.errors.product_id" class="mt-1 text-xs" style="color:#EF4444;">{{ form.errors.product_id }}</p>
                    </div>

                    <!-- Type -->
                    <div>
                        <label class="block text-xs font-medium mb-1.5" style="color:#94A3B8;">Type *</label>
                        <select
                            v-model="form.type"
                            class="w-full rounded-lg px-3 py-2.5 text-sm outline-none"
                            style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                        >
                            <option value="in">↑ Entrée</option>
                            <option value="out">↓ Sortie</option>
                        </select>
                    </div>

                    <!-- Quantité -->
                    <div>
                        <label class="block text-xs font-medium mb-1.5" style="color:#94A3B8;">
                            Quantité *
                            <span v-if="selectedProduct && form.type === 'out'" class="ml-1 font-normal" style="color:#F59E0B;">
                                (max {{ selectedProduct.quantity }})
                            </span>
                        </label>
                        <input
                            v-model="form.quantity"
                            type="number"
                            min="1"
                            :max="form.type === 'out' && selectedProduct ? selectedProduct.quantity : undefined"
                            required
                            class="w-full rounded-lg px-3 py-2.5 text-sm outline-none"
                            style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                            :style="form.errors.quantity ? 'border-color:#EF4444;' : ''"
                        />
                        <p v-if="form.errors.quantity" class="mt-1 text-xs" style="color:#EF4444;">{{ form.errors.quantity }}</p>
                    </div>

                    <!-- Motif -->
                    <div>
                        <label class="block text-xs font-medium mb-1.5" style="color:#94A3B8;">Motif</label>
                        <input
                            v-model="form.reason"
                            type="text"
                            placeholder="Ex: Vente client, Réapprovisionnement…"
                            class="w-full rounded-lg px-3 py-2.5 text-sm outline-none"
                            style="background:#0F172A; border:1px solid #334155; color:#E2E8F0;"
                        />
                    </div>

                    <!-- Bouton -->
                    <div class="sm:col-span-2 lg:col-span-4 flex items-center gap-3 pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-5 py-2 rounded-lg text-sm font-semibold text-white"
                            style="background:#6366F1;"
                            :style="form.processing ? 'opacity:.6;' : ''"
                        >
                            {{ form.processing ? 'Enregistrement…' : 'Valider le mouvement' }}
                        </button>
                        <button
                            type="button"
                            @click="showForm = false; form.reset()"
                            class="px-5 py-2 rounded-lg text-sm font-medium"
                            style="color:#94A3B8; background:#0F172A; border:1px solid #334155;"
                        >
                            Annuler
                        </button>
                    </div>

                </form>
            </div>
        </Transition>

        <!-- Table mouvements -->
        <div class="rounded-xl overflow-hidden" style="border:1px solid #334155;">
            <table class="w-full text-sm">
                <thead>
                    <tr style="background:#1E293B; border-bottom:1px solid #334155;">
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Date</th>
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Produit</th>
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Type</th>
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Quantité</th>
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Motif</th>
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Par</th>
                    </tr>
                </thead>
                <tbody>
                    <EmptyState
                        v-if="movements.data.length === 0"
                        icon="◎"
                        title="Aucun mouvement enregistré"
                        description="Enregistrez votre premier mouvement de stock."
                    />
                    <tr
                        v-for="mv in movements.data"
                        :key="mv.id"
                        style="border-bottom:1px solid #1E293B;"
                        onmouseover="this.style.background='#1E293B'" onmouseout="this.style.background=''"
                    >
                        <td class="px-5 py-3.5 text-xs" style="color:#94A3B8;">{{ formatDate(mv.created_at) }}</td>
                        <td class="px-5 py-3.5 font-medium" style="color:#E2E8F0;">{{ mv.product?.name ?? '—' }}</td>
                        <td class="px-5 py-3.5">
                            <span
                                class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full"
                                :style="typeStyle(mv.type)"
                            >
                                {{ typeLabel(mv.type) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 font-semibold" style="color:#E2E8F0;">
                            {{ mv.type === 'in' ? '+' : '-' }}{{ mv.quantity }}
                        </td>
                        <td class="px-5 py-3.5" style="color:#94A3B8;">{{ mv.reason ?? '—' }}</td>
                        <td class="px-5 py-3.5 text-xs" style="color:#94A3B8;">{{ mv.user?.name ?? '—' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="movements.links" />
    </AdminLayout>
</template>

<style scoped>
.slide-enter-active, .slide-leave-active { transition: all .2s ease; }
.slide-enter-from, .slide-leave-to { opacity: 0; transform: translateY(-8px); }
</style>
