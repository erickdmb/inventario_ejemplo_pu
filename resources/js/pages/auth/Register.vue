<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';

defineProps<{
    passwordRules: string;
}>();

const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });

const submit = () => {
    form.post('/register', { onFinish: () => form.reset('password', 'password_confirmation') });
};
</script>

<template>
    <AuthLayout title="Crear cuenta" description="Regístrate para gestionar el inventario">
        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-2">
                <Label for="name">Nombre</Label>
                <Input id="name" v-model="form.name" type="text" autocomplete="name" placeholder="Tu nombre" />
                <InputError :message="form.errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Correo electrónico</Label>
                <Input id="email" v-model="form.email" type="email" autocomplete="email" placeholder="correo@ejemplo.com" />
                <InputError :message="form.errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Contraseña</Label>
                <Input id="password" v-model="form.password" type="password" autocomplete="new-password" placeholder="••••••••" />
                <InputError :message="form.errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Confirmar contraseña</Label>
                <Input id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" placeholder="••••••••" />
                <InputError :message="form.errors.password_confirmation" />
            </div>

            <Button type="submit" class="w-full" :disabled="form.processing">
                {{ form.processing ? 'Registrando...' : 'Crear cuenta' }}
            </Button>

            <p class="text-center text-sm text-muted-foreground">
                ¿Ya tienes cuenta?
                <TextLink :href="'/login'">Inicia sesión</TextLink>
            </p>
        </form>
    </AuthLayout>
</template>
