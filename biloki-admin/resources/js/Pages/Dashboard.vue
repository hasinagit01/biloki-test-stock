<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps({
    stats:            Object,
    recentMovements:  Array,
    alertProducts:    Array,
})

const kpis = [
    {
        label:   'Produits',
        value:   () => props.stats.totalProducts,
        icon:    '◈',
        color:   '#6366F1',
        bg:      'rgba(99,102,241,.1)',
        href:    '/admin/products',
    },
    {
        label:   'Rupture de stock',
        value:   () => props.stats.outOfStock,
        icon:    '✕',
        color:   '#EF4444',
        bg:      'rgba(239,68,68,.1)',
        href:    '/admin/products',
    },
    {
        label:   'Stock faible',
        value:   () => props.stats.lowStock,
        icon:    '⚠',
        color:   '#F59E0B',
        bg:      'rgba(245,158,11,.1)',
        href:    '/admin/products',
    },
    {
        label:   'Valeur du stock',
        value:   () => formatCurrency(props.stats.totalValue),
        icon:    '€',
        color:   '#22C55E',
        bg:      'rgba(34,197,94,.1)',
        href:    null,
    },
    {
        label:   'Clients',
        value:   () => props.stats.totalClients,
        icon:    '◉',
        color:   '#818CF8',
        bg:      'rgba(129,140,248,.1)',
        href:    '/admin/clients',
    },
    {
        label:   'Mouvements',
        value:   () => props.stats.totalMovements,
        icon:    '◎',
        color:   '#94A3B8',
        bg:      'rgba(148,163,184,.1)',
        href:    '/admin/stock',
    },
]

function formatCurrency(val) {
    return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(val)
}

function formatDate(dateStr) {
    return new Date(dateStr).toLocaleString('fr-FR', {
        day: '2-digit', month: '2-digit', year: 'numeric',
        hour: '2-digit', minute: '2-digit',
    })
}

function typeStyle(type) {
    return type === 'in'
        ? 'background:rgba(34,197,94,.12); color:#22C55E; border:1px solid rgba(34,197,94,.25);'
        : 'background:rgba(239,68,68,.12); color:#EF4444; border:1px solid rgba(239,68,68,.25);'
}

function stockBarWidth(product) {
    if (!product.low_stock_threshold) return '0%'
    const pct = (product.quantity / (product.low_stock_threshold * 2)) * 100
    return Math.min(pct, 100) + '%'
}

function stockBarColor(product) {
    if (product.quantity <= 0) return '#EF4444'
    return '#F59E0B'
}
</script>

<template>
    <Head title="Dashboard" />

    <AdminLayout>
        <template #title>Dashboard</template>
        <template #subtitle>Vue d'ensemble du stock</template>

        <div class="space-y-6">

            <!-- KPI cards -->
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-6">
                <template v-for="kpi in kpis" :key="kpi.label">
                    <component
                        :is="kpi.href ? Link : 'div'"
                        :href="kpi.href ?? undefined"
                        class="rounded-xl p-4 flex flex-col gap-3 transition-colors"
                        :class="kpi.href ? 'hover:brightness-110' : ''"
                        style="background:#1E293B; border:1px solid #334155; text-decoration:none;"
                    >
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium" style="color:#94A3B8;">{{ kpi.label }}</span>
                            <div
                                class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold"
                                :style="`background:${kpi.bg}; color:${kpi.color};`"
                            >
                                {{ kpi.icon }}
                            </div>
                        </div>
                        <p class="text-2xl font-bold" :style="`color:${kpi.color};`">
                            {{ kpi.value() }}
                        </p>
                    </component>
                </template>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                <!-- Produits en alerte -->
                <div class="rounded-xl overflow-hidden" style="background:#1E293B; border:1px solid #334155;">
                    <div class="flex items-center justify-between px-5 py-4" style="border-bottom:1px solid #334155;">
                        <h3 class="text-sm font-semibold" style="color:#E2E8F0;">Produits en alerte</h3>
                        <Link href="/admin/products" class="text-xs transition-colors" style="color:#6366F1;">
                            Voir tout →
                        </Link>
                    </div>

                    <div v-if="alertProducts.length === 0" class="px-5 py-8 text-center text-sm" style="color:#94A3B8;">
                        Aucun produit en alerte.
                    </div>

                    <div v-else class="divide-y" style="--tw-divide-opacity:1; border-color:#334155;">
                        <div
                            v-for="product in alertProducts"
                            :key="product.id"
                            class="px-5 py-3 flex items-center gap-4"
                            style="border-top:1px solid #334155;"
                        >
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium truncate" style="color:#E2E8F0;">{{ product.name }}</p>
                                <div class="mt-1.5 h-1.5 rounded-full overflow-hidden" style="background:#0F172A;">
                                    <div
                                        class="h-full rounded-full transition-all"
                                        :style="`width:${stockBarWidth(product)}; background:${stockBarColor(product)};`"
                                    />
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span
                                    class="inline-block text-xs font-bold px-2 py-0.5 rounded"
                                    :style="product.quantity <= 0
                                        ? 'background:rgba(239,68,68,.12); color:#EF4444;'
                                        : 'background:rgba(245,158,11,.12); color:#F59E0B;'"
                                >
                                    {{ product.quantity <= 0 ? 'Rupture' : product.quantity + ' restant' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Derniers mouvements -->
                <div class="rounded-xl overflow-hidden" style="background:#1E293B; border:1px solid #334155;">
                    <div class="flex items-center justify-between px-5 py-4" style="border-bottom:1px solid #334155;">
                        <h3 class="text-sm font-semibold" style="color:#E2E8F0;">Derniers mouvements</h3>
                        <Link href="/admin/stock" class="text-xs transition-colors" style="color:#6366F1;">
                            Voir tout →
                        </Link>
                    </div>

                    <div v-if="recentMovements.length === 0" class="px-5 py-8 text-center text-sm" style="color:#94A3B8;">
                        Aucun mouvement enregistré.
                    </div>

                    <div v-else class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <tbody>
                                <tr
                                    v-for="mv in recentMovements"
                                    :key="mv.id"
                                    class="transition-colors hover:bg-white/5"
                                    style="border-top:1px solid #334155;"
                                >
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-xs" style="color:#E2E8F0;">{{ mv.product?.name ?? '—' }}</p>
                                        <p class="text-xs mt-0.5" style="color:#94A3B8;">{{ formatDate(mv.created_at) }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        <span
                                            class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full"
                                            :style="typeStyle(mv.type)"
                                        >
                                            {{ mv.type === 'in' ? '+' : '-' }}{{ mv.quantity }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </AdminLayout>
</template>
