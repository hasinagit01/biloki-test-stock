<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import DeleteUserForm from './Partials/DeleteUserForm.vue'
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue'
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue'
import { Head } from '@inertiajs/vue3'

defineProps({
    mustVerifyEmail: { type: Boolean },
    status:          { type: String },
})
</script>

<template>
    <Head title="Mon profil" />

    <AdminLayout>
        <template #title>Mon profil</template>
        <template #subtitle>Gérez vos informations personnelles et votre mot de passe</template>

        <div class="max-w-2xl space-y-6">
            <div class="rounded-xl p-6" style="background:#1E293B; border:1px solid #334155;">
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                />
            </div>

            <div class="rounded-xl p-6" style="background:#1E293B; border:1px solid #334155;">
                <UpdatePasswordForm />
            </div>

            <div class="rounded-xl p-6" style="background:#1E293B; border:1px solid rgba(239,68,68,.3);">
                <DeleteUserForm />
            </div>
        </div>
    </AdminLayout>
</template>
