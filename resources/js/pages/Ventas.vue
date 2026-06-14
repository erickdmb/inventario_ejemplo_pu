<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { BreadcrumbItem } from '@/types';

type Movimiento = {
    id: number;
    producto_id: number;
    cantidad: number;
    precio_unitario: number;
    created_at: string;
    producto?: { nombre: string };
};

const props = defineProps<{
    movimientos: Movimiento[];
    total: string;
    filtros: { desde: string; hasta: string };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Ventas', href: '/ventas' },
];

const desde = ref(props.filtros.desde ?? '');
const hasta = ref(props.filtros.hasta ?? '');

const buscar = () => {
    router.get('/ventas', {
        desde: desde.value || undefined,
        hasta: hasta.value || undefined,
    }, { preserveState: true });
};

const formatPrecio = (n: number) => `S/ ${Number(n).toFixed(2)}`;

const formatFecha = (f: string) =>
    new Date(f).toLocaleDateString('es-PE', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <h1 class="text-2xl font-bold">Ventas</h1>

            <div class="flex flex-wrap gap-3 items-end rounded-xl border bg-card p-4 shadow-sm">
                <div class="grid gap-1.5">
                    <Label for="desde">Desde</Label>
                    <Input id="desde" v-model="desde" type="date" class="h-9" />
                </div>
                <div class="grid gap-1.5">
                    <Label for="hasta">Hasta</Label>
                    <Input id="hasta" v-model="hasta" type="date" class="h-9" />
                </div>
                <Button @click="buscar" class="h-9">Filtrar</Button>
            </div>

            <div v-if="movimientos.length === 0" class="py-16 text-center text-muted-foreground">
                <p class="text-lg">No hay ventas registradas</p>
                <p class="mt-1 text-sm">Ve a <strong>Inventario</strong> y usa el botón <strong>- Venta</strong> en un producto para registrar una venta.</p>
            </div>

            <template v-else>
                <div class="text-right text-lg font-semibold">
                    Total: <span class="text-blue-600">S/ {{ total }}</span>
                </div>

                <div class="overflow-x-auto rounded-xl border">
                    <table class="w-full text-sm">
                        <thead class="bg-muted/50 text-left">
                            <tr>
                                <th class="px-4 py-3 font-medium">Producto</th>
                                <th class="px-4 py-3 font-medium">Cantidad</th>
                                <th class="px-4 py-3 font-medium">Precio unitario</th>
                                <th class="px-4 py-3 font-medium">Total</th>
                                <th class="px-4 py-3 font-medium">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="mov in movimientos" :key="mov.id" class="hover:bg-muted/30">
                                <td class="px-4 py-3 font-medium">{{ mov.producto?.nombre ?? '—' }}</td>
                                <td class="px-4 py-3">{{ mov.cantidad }}</td>
                                <td class="px-4 py-3">{{ formatPrecio(mov.precio_unitario) }}</td>
                                <td class="px-4 py-3">{{ formatPrecio(mov.cantidad * mov.precio_unitario) }}</td>
                                <td class="px-4 py-3 text-muted-foreground whitespace-nowrap">{{ formatFecha(mov.created_at) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </template>
        </div>
    </AppLayout>
</template>
