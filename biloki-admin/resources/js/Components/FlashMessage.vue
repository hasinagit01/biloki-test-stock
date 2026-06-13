<script setup>
import { watch, onUnmounted } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'

const page = usePage()

function showFlash(flash) {
    if (flash?.success) toast.success(flash.success)
    if (flash?.error)   toast.error(flash.error)
    if (flash?.info)    toast.info(flash.info)
}

// Changement de page (Create → Index) : l'ancien composant est encore monté quand navigate se déclenche
const cleanup = router.on('navigate', (event) => {
    showFlash(event.detail.page.props.flash)
})

// Même page (Stock/Index → Stock/Index) : le composant reste monté, la prop flash change
watch(() => page.props.flash, showFlash, { deep: true })

onUnmounted(() => cleanup())
</script>

<template></template>
