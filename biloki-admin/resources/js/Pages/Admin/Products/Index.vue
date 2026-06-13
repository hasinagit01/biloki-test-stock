<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StockBadge from '@/Components/StockBadge.vue'
import SearchBar from '@/Components/SearchBar.vue'
import Pagination from '@/Components/Pagination.vue'
import ConfirmDialog from '@/Components/ConfirmDialog.vue'
import EmptyState from '@/Components/EmptyState.vue'

const props = defineProps({
    products: Object,
    filters:  Object,
})

const showConfirm = ref(false)
const targetId    = ref(null)

function askDelete(id) {
    targetId.value    = id
    showConfirm.value = true
}

function doDelete() {
    router.delete(route('admin.products.destroy', targetId.value))
    showConfirm.value = false
}
</script>

<template>
    <Head title="Produits" />

    <AdminLayout>
        <template #title>Produits</template>
        <template #subtitle>
            <p class="text-xs mt-0.5" style="color:#94A3B8;">{{ products.total }} produit(s) au total</p>
        </template>
        <template #actions>
            <Link
                :href="route('admin.products.create')"
                class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition-all"
                style="background:#6366F1;"
            >
                + Nouveau produit
            </Link>
        </template>

        <!-- Recherche -->
        <div class="mb-4">
            <SearchBar
                :model-value="filters.search ?? ''"
                placeholder="Rechercher un produit…"
                route-name="admin.products.index"
            />
        </div>

        <!-- Table -->
        <div class="rounded-xl overflow-hidden" style="border:1px solid #334155;">
            <table class="w-full text-sm">
                <thead>
                    <tr style="background:#1E293B; border-bottom:1px solid #334155;">
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Nom</th>
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Catégorie</th>
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Prix</th>
                        <th class="text-left px-5 py-3 font-semibold" style="color:#94A3B8;">Stock</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <EmptyState
                        v-if="products.data.length === 0"
                        icon="◈"
                        title="Aucun produit trouvé"
                        :description="filters?.search ? 'Essayez un autre terme de recherche.' : 'Commencez par ajouter votre premier produit.'"
                        :action-label="filters?.search ? '' : 'Nouveau produit'"
                        :action-href="filters?.search ? '' : route('admin.products.create')"
                    />
                    <tr
                        v-for="product in products.data"
                        :key="product.id"
                        class="transition-colors"
                        style="border-bottom:1px solid #1E293B;"
                        onmouseover="this.style.background='#1E293B'" onmouseout="this.style.background=''"
                    >
                        <td class="px-5 py-3.5 font-medium" style="color:#E2E8F0;">{{ product.name }}</td>
                        <td class="px-5 py-3.5" style="color:#94A3B8;">{{ product.category ?? '—' }}</td>
                        <td class="px-5 py-3.5" style="color:#E2E8F0;">{{ Number(product.price).toFixed(2) }} €</td>
                        <td class="px-5 py-3.5">
                            <StockBadge :status="product.stock_status" :quantity="product.quantity" />
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-3">
                                <Link
                                    :href="route('admin.products.edit', product.id)"
                                    class="text-xs font-medium transition-colors"
                                    style="color:#6366F1;"
                                >
                                    Modifier
                                </Link>
                                <button
                                    @click="askDelete(product.id)"
                                    class="text-xs font-medium transition-colors"
                                    style="color:#EF4444;"
                                >
                                    Supprimer
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <Pagination :links="products.links" />

        <!-- Dialog confirmation -->
        <ConfirmDialog
            :open="showConfirm"
            message="Le produit sera archivé (suppression douce). Vous pourrez le restaurer depuis la base de données."
            @confirm="doDelete"
            @cancel="showConfirm = false"
        />
    </AdminLayout>
</template>
