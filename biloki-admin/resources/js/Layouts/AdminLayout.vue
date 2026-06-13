<script setup>
import { computed, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { Toaster as Sonner } from '@/components/ui/sonner'
import FlashMessage from '@/Components/FlashMessage.vue'

const page = usePage()
const user = computed(() => page.props.auth.user)

const sidebarOpen = ref(false)

const navItems = [
  {
    group: 'Principal',
    items: [
      { label: 'Dashboard',  href: '/dashboard',         icon: '▣', routeKey: 'dashboard' },
    ],
  },
  {
    group: 'Gestion',
    items: [
      { label: 'Produits',   href: '/admin/products',    icon: '◈', routeKey: 'admin.products' },
      { label: 'Stock',      href: '/admin/stock',       icon: '◎', routeKey: 'admin.stock' },
      { label: 'Clients',    href: '/admin/clients',     icon: '◉', routeKey: 'admin.clients' },
    ],
  },
]

const currentUrl = computed(() => page.url)

function isActive(href) {
  if (href === '/dashboard') return currentUrl.value === '/dashboard'
  return currentUrl.value.startsWith(href)
}
</script>

<template>
  <div class="flex h-screen overflow-hidden" style="background:#0F172A; font-family:'Inter',sans-serif;">

    <!-- Overlay mobile -->
    <Transition name="fade">
      <div
        v-if="sidebarOpen"
        class="fixed inset-0 z-20 lg:hidden"
        style="background:rgba(0,0,0,.5);"
        @click="sidebarOpen = false"
      />
    </Transition>

    <!-- ── SIDEBAR ── -->
    <aside
      class="fixed inset-y-0 left-0 z-30 flex flex-col overflow-y-auto transition-transform duration-300 lg:static lg:translate-x-0 lg:z-auto lg:flex-shrink-0"
      :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
      style="width:280px; background:#1E293B; border-right:1px solid #334155;"
    >
      <!-- Logo -->
      <div class="px-5 py-6" style="border-bottom:1px solid #334155;">
        <div
          class="inline-block text-white text-xs font-bold tracking-widest uppercase px-2 py-0.5 rounded mb-2"
          style="background:#6366F1;"
        >
          Admin
        </div>
        <h1 class="text-lg font-bold" style="color:#E2E8F0;">Biloki Stock</h1>
        <p class="text-xs mt-0.5" style="color:#94A3B8;">Panneau d'administration</p>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 py-4">
        <template v-for="group in navItems" :key="group.group">
          <p
            class="text-xs font-bold tracking-widest uppercase px-5 pt-4 pb-1"
            style="color:#94A3B8; letter-spacing:.1em;"
          >
            {{ group.group }}
          </p>
          <Link
            v-for="item in group.items"
            :key="item.href"
            :href="item.href"
            class="flex items-center gap-3 px-5 py-2 text-sm transition-all"
            :style="isActive(item.href)
              ? 'color:#818CF8; background:rgba(99,102,241,.1); border-left:2px solid #6366F1;'
              : 'color:#94A3B8; border-left:2px solid transparent;'"
          >
            <span style="font-size:16px; line-height:1;">{{ item.icon }}</span>
            {{ item.label }}
          </Link>
        </template>
      </nav>

      <!-- User + Logout -->
      <div class="px-5 py-4" style="border-top:1px solid #334155;">
        <div class="flex items-center justify-between">
          <div class="min-w-0">
            <p class="text-sm font-medium truncate" style="color:#E2E8F0;">{{ user.name }}</p>
            <p class="text-xs truncate" style="color:#94A3B8;">{{ user.email }}</p>
          </div>
          <Link
            href="/logout"
            method="post"
            as="button"
            class="text-xs px-3 py-1.5 rounded transition-all ml-2 flex-shrink-0"
            style="color:#94A3B8; background:#0F172A; border:1px solid #334155;"
          >
            Sortir
          </Link>
        </div>
      </div>
    </aside>

    <!-- ── MAIN ── -->
    <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

      <!-- Topbar -->
      <header
        class="flex items-center justify-between px-4 py-4 flex-shrink-0 lg:px-8"
        style="background:#1E293B; border-bottom:1px solid #334155;"
      >
        <div class="flex items-center gap-3">
          <!-- Hamburger mobile -->
          <button
            class="flex items-center justify-center w-8 h-8 rounded-lg transition-colors lg:hidden"
            style="color:#94A3B8;"
            @click="sidebarOpen = !sidebarOpen"
          >
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
              <rect y="3" width="18" height="1.5" rx=".75" fill="currentColor"/>
              <rect y="8.25" width="18" height="1.5" rx=".75" fill="currentColor"/>
              <rect y="13.5" width="18" height="1.5" rx=".75" fill="currentColor"/>
            </svg>
          </button>
          <div>
            <h2 class="text-base font-semibold" style="color:#E2E8F0;">
              <slot name="title">Dashboard</slot>
            </h2>
            <p v-if="$slots.subtitle" class="text-xs mt-0.5" style="color:#94A3B8;">
              <slot name="subtitle" />
            </p>
          </div>
        </div>
        <slot name="actions" />
      </header>

      <!-- Content -->
      <main class="flex-1 overflow-y-auto p-4 lg:p-8">
        <Transition name="page" mode="out-in">
          <div :key="$page.url">
            <slot />
          </div>
        </Transition>
      </main>
    </div>

    <!-- Notifications -->
    <FlashMessage />
    <Sonner rich-colors position="top-right" />
  </div>
</template>

<style scoped>
.page-enter-active { transition: opacity .15s ease, transform .15s ease; }
.page-leave-active { transition: opacity .1s ease, transform .1s ease; }
.page-enter-from   { opacity: 0; transform: translateY(6px); }
.page-leave-to     { opacity: 0; transform: translateY(-4px); }

.fade-enter-active, .fade-leave-active { transition: opacity .2s ease; }
.fade-enter-from,   .fade-leave-to     { opacity: 0; }
</style>
