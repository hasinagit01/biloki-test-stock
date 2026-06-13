<script setup>
</script>

<template>
  <div
    class="flex min-h-screen items-center justify-center px-4"
    style="background:#0F172A; font-family:'Inter',sans-serif;"
  >
    <div class="w-full max-w-md">

      <!-- Logo / Brand -->
      <div class="mb-8 text-center">
        <div
          class="inline-block text-white text-xs font-bold tracking-widest uppercase px-3 py-1 rounded mb-4"
          style="background:#6366F1;"
        >
          Admin
        </div>
        <h1 class="text-2xl font-bold" style="color:#E2E8F0;">Biloki Stock</h1>
        <p class="text-sm mt-1" style="color:#94A3B8;">Panneau d'administration</p>
      </div>

      <!-- Card -->
      <div
        class="rounded-xl px-8 py-8"
        style="background:#1E293B; border:1px solid #334155;"
      >
        <slot />
      </div>

    </div>
  </div>
</template>
