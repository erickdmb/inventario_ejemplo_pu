<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';

defineProps<{
    email: string;
    token: string;
    passwordRules: string;
}>();

const form = useForm({ token: '', email: '', password: '', password_confirmation: '' });

const submit = () => {
    form.post('/reset-password', { onFinish: () => form.reset('password', 'password_confirmation') });
};
</script>

<template>
    <AuthLayout title="Restablecer contraseña" description="Ingresa tu nueva contraseña">
        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-2">
                <Label for="email">Correo electrónico</Label>
                <Input id="email" v-model="form.email" type="email" autocomplete="email" :value="email" readonly />
                <InputError :message="form.errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Nueva contraseña</Label>
                <Input id="password" v-model="form.password" type="password" autocomplete="new-password" placeholder="••••••••" />
                <InputError :message="form.errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Confirmar contraseña</Label>
                <Input id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" placeholder="••••••••" />
                <InputError :message="form.errors.password_confirmation" />
            </div>

            <Button type="submit" class="w-full" :disabled="form.processing">
                {{ form.processing ? 'Restableciendo...' : 'Restablecer contraseña' }}
            </Button>
        </form>
    </AuthLayout>
</template>
