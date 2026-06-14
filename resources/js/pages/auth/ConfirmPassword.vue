<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';

const form = useForm({ password: '' });

const submit = () => {
    form.post('/user/confirm-password', { onFinish: () => form.reset('password') });
};
</script>

<template>
    <AuthLayout title="Confirmar contraseña" description="Por seguridad, confirma tu contraseña para continuar">
        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-2">
                <Label for="password">Contraseña</Label>
                <Input id="password" v-model="form.password" type="password" autocomplete="current-password" placeholder="••••••••" />
                <InputError :message="form.errors.password" />
            </div>

            <Button type="submit" class="w-full" :disabled="form.processing">
                {{ form.processing ? 'Confirmando...' : 'Confirmar' }}
            </Button>
        </form>
    </AuthLayout>
</template>
