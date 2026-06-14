<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Button } from '@/components/ui/button';
import TextLink from '@/components/TextLink.vue';

defineProps<{
    status?: string;
}>();

const logoutForm = useForm({});
const verificationForm = useForm({});

const submit = () => {
    verificationForm.post('/email/verification-notification');
};
</script>

<template>
    <AuthLayout title="Verifica tu correo" description="Te enviamos un enlace de verificación">
        <div v-if="status === 'verification-link-sent'" class="mb-4 text-sm font-medium text-green-600">
            Se ha enviado un nuevo enlace de verificación a tu correo.
        </div>

        <div class="flex flex-col gap-4">
            <p class="text-sm text-muted-foreground">
                Antes de continuar, revisa tu correo para el enlace de verificación. Si no lo recibiste, solicita otro.
            </p>

            <div class="flex items-center justify-between">
                <Button @click="submit" :disabled="verificationForm.processing">
                    {{ verificationForm.processing ? 'Enviando...' : 'Reenviar verificación' }}
                </Button>

                <TextLink :href="'/logout'" method="post" as="button">
                    Cerrar sesión
                </TextLink>
            </div>
        </div>
    </AuthLayout>
</template>
