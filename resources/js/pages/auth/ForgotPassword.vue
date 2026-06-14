<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';

defineProps<{
    status?: string;
}>();

const form = useForm({ email: '' });

const submit = () => {
    form.post('/forgot-password');
};
</script>

<template>
    <AuthLayout title="Recuperar contraseña" description="Te enviaremos un enlace para restablecerla">
        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-2">
                <Label for="email">Correo electrónico</Label>
                <Input id="email" v-model="form.email" type="email" autocomplete="email" placeholder="correo@ejemplo.com" />
                <InputError :message="form.errors.email" />
            </div>

            <Button type="submit" class="w-full" :disabled="form.processing">
                {{ form.processing ? 'Enviando...' : 'Enviar enlace' }}
            </Button>

            <p class="text-center text-sm text-muted-foreground">
                <TextLink :href="'/login'">Volver al inicio de sesión</TextLink>
            </p>
        </form>
    </AuthLayout>
</template>
