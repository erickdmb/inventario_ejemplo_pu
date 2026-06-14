<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';

const form = useForm({ code: '', recovery_code: '' });
const usingRecovery = ref(false);

const submit = () => {
    form.post('/two-factor-challenge');
};
</script>

<template>
    <AuthLayout title="Autenticación de dos factores" description="Ingresa el código de tu aplicación autenticadora">
        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div v-if="!usingRecovery" class="grid gap-2">
                <Label for="code">Código</Label>
                <Input id="code" v-model="form.code" type="text" autocomplete="one-time-code" placeholder="123456" />
                <InputError :message="form.errors.code" />
                <button type="button" @click="usingRecovery = true" class="text-sm text-muted-foreground underline">
                    Usar código de recuperación
                </button>
            </div>

            <div v-else class="grid gap-2">
                <Label for="recovery_code">Código de recuperación</Label>
                <Input id="recovery_code" v-model="form.recovery_code" type="text" placeholder="xxxx-xxxx-xxxx-xxxx" />
                <InputError :message="form.errors.recovery_code" />
                <button type="button" @click="usingRecovery = false" class="text-sm text-muted-foreground underline">
                    Usar código de autenticación
                </button>
            </div>

            <Button type="submit" class="w-full" :disabled="form.processing">
                {{ form.processing ? 'Verificando...' : 'Verificar' }}
            </Button>
        </form>
    </AuthLayout>
</template>
