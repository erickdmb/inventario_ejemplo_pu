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
    canResetPassword: boolean;
}>();

const form = useForm({ email: '', password: '', remember: false });

const submit = () => {
    form.post('/login', { onFinish: () => form.reset('password') });
};
</script>

<template>
    <AuthLayout title="Iniciar sesión" description="Ingresa tus credenciales para acceder">
        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-2">
                <Label for="email">Correo electrónico</Label>
                <Input id="email" v-model="form.email" type="email" autocomplete="email" placeholder="correo@ejemplo.com" />
                <InputError :message="form.errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label for="password">Contraseña</Label>
                    <TextLink v-if="canResetPassword" :href="'/forgot-password'" class="text-sm">
                        ¿Olvidaste tu contraseña?
                    </TextLink>
                </div>
                <Input id="password" v-model="form.password" type="password" autocomplete="current-password" placeholder="••••••••" />
                <InputError :message="form.errors.password" />
            </div>

            <div class="flex items-center gap-2">
                <input id="remember" v-model="form.remember" type="checkbox" class="rounded border-gray-300" />
                <Label for="remember">Recordarme</Label>
            </div>

            <Button type="submit" class="w-full" :disabled="form.processing">
                {{ form.processing ? 'Ingresando...' : 'Iniciar sesión' }}
            </Button>

            <p class="text-center text-sm text-muted-foreground">
                ¿No tienes cuenta?
                <TextLink :href="'/register'">Regístrate</TextLink>
            </p>
        </form>
    </AuthLayout>
</template>
