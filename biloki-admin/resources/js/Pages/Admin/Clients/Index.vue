<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import SearchBar from '@/Components/SearchBar.vue'
import Pagination from '@/Components/Pagination.vue'
import ConfirmDialog from '@/Components/ConfirmDialog.vue'
import EmptyState from '@/Components/EmptyState.vue'
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
    clients: Object,
    filters: Object,
})

const confirmOpen = ref(false)
const targetId = ref(null)

function askDelete(id) {
    targetId.value = id
    confirmOpen.value = true
}

function doDelete() {
    router.delete(route('admin.clients.destroy', targetId.value), {
        onFinish: () => {
            confirmOpen.value = false
            targetId.value = null
        },
    })
}
</script>

<template>
    <AdminLayout>
        <template #title>Clients</template>
        <template #subtitle>Gérez votre liste de clients</template>
        <template #actions>
            <Link
                :href="route('admin.clients.create')"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white transition-colors"
                style="background: #6366F1;"
                onmouseover="this.style.background='#4F46E5'"
                onmouseout="this.style.background='#6366F1'"
            >
                + Nouveau client
            </Link>
        </template>

        <div class="space-y-6">
            <div>
                <SearchBar route-name="admin.clients.index" :initial-value="filters?.search" />
            </div>

            <div class="rounded-xl overflow-hidden" style="border: 1px solid #334155;">
                <table class="w-full text-sm">
                    <thead style="background: #1E293B;">
                        <tr>
                            <th class="text-left px-4 py-3 font-medium" style="color: #94A3B8;">Nom</th>
                            <th class="text-left px-4 py-3 font-medium" style="color: #94A3B8;">Email</th>
                            <th class="text-left px-4 py-3 font-medium" style="color: #94A3B8;">Téléphone</th>
                            <th class="text-left px-4 py-3 font-medium" style="color: #94A3B8;">Adresse</th>
                            <th class="text-right px-4 py-3 font-medium" style="color: #94A3B8;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <EmptyState
                            v-if="clients.data.length === 0"
                            icon="◉"
                            title="Aucun client trouvé"
                            :description="filters?.search ? 'Essayez un autre terme de recherche.' : 'Commencez par ajouter votre premier client.'"
                            :action-label="filters?.search ? '' : 'Nouveau client'"
                            :action-href="filters?.search ? '' : route('admin.clients.create')"
                        />
                        <tr
                            v-for="client in clients.data"
                            :key="client.id"
                            style="border-top: 1px solid #334155;"
                            class="transition-colors hover:bg-white/5"
                        >
                            <td class="px-4 py-3 font-medium" style="color: #E2E8F0;">{{ client.name }}</td>
                            <td class="px-4 py-3" style="color: #94A3B8;">{{ client.email ?? '—' }}</td>
                            <td class="px-4 py-3" style="color: #94A3B8;">{{ client.phone ?? '—' }}</td>
                            <td class="px-4 py-3 max-w-xs truncate" style="color: #94A3B8;">{{ client.address ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex gap-2">
                                    <Link
                                        :href="route('admin.clients.edit', client.id)"
                                        class="px-3 py-1 rounded text-xs font-medium transition-colors"
                                        style="background: #1E293B; color: #818CF8; border: 1px solid #334155;"
                                    >
                                        Modifier
                                    </Link>
                                    <button
                                        @click="askDelete(client.id)"
                                        class="px-3 py-1 rounded text-xs font-medium transition-colors"
                                        style="background: rgba(239,68,68,0.1); color: #EF4444; border: 1px solid rgba(239,68,68,0.2);"
                                    >
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="clients.links" />
        </div>

        <ConfirmDialog
            :open="confirmOpen"
            title="Supprimer le client"
            message="Cette action est irréversible. Voulez-vous vraiment supprimer ce client ?"
            @confirm="doDelete"
            @cancel="confirmOpen = false"
        />
    </AdminLayout>
</template>
