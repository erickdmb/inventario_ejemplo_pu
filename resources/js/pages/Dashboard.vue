<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

type Producto = {
    id: number;
    nombre: string;
    stock: number;
};

type Movimiento = {
    id: number;
    producto_id: number;
    cantidad: number;
    precio_unitario: number;
    tipo: string;
    created_at: string;
    producto?: Producto;
};

defineProps<{
    totalProductos: number;
    stockBajo: number;
    stockTotal: number;
    valorInventario: string;
    ingresosHoy: string;
    ventasHoy: string;
    ventasRecientes: Movimiento[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Panel', href: '/dashboard' },
];

const formatFecha = (fecha: string) =>
    new Date(fecha).toLocaleDateString('es-PE', {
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
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <div>
                        <p class="text-sm text-muted-foreground">Total productos</p>
                        <p class="text-2xl font-bold">{{ totalProductos }}</p>
                    </div>
                </div>

                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <div>
                        <p class="text-sm text-muted-foreground">Stock total</p>
                        <p class="text-2xl font-bold">{{ stockTotal }}</p>
                    </div>
                </div>

                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <div>
                        <p class="text-sm text-muted-foreground">Stock bajo (&lt;10)</p>
                        <p class="text-2xl font-bold">{{ stockBajo }}</p>
                    </div>
                </div>

                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <div>
                        <p class="text-sm text-muted-foreground">Valor inventario</p>
                        <p class="text-2xl font-bold">S/ {{ valorInventario }}</p>
                    </div>
                </div>

                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <div>
                        <p class="text-sm text-muted-foreground">Ingresos hoy (S/)</p>
                        <p class="text-2xl font-bold">S/ {{ ingresosHoy }}</p>
                    </div>
                </div>

                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <div>
                        <p class="text-sm text-muted-foreground">Ventas hoy (S/)</p>
                        <p class="text-2xl font-bold">S/ {{ ventasHoy }}</p>
                    </div>
                </div>
            </div>

            <div v-if="ventasRecientes.length > 0">
                <h2 class="mb-3 text-lg font-semibold">Ventas de hoy</h2>
                <div class="overflow-x-auto rounded-xl border">
                    <table class="w-full text-sm">
                        <thead class="bg-muted/50 text-left">
                            <tr>
                                <th class="px-4 py-3 font-medium">Producto</th>
                                <th class="px-4 py-3 font-medium">Cantidad</th>
                                <th class="px-4 py-3 font-medium">Total</th>
                                <th class="px-4 py-3 font-medium">Hora</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="mov in ventasRecientes" :key="mov.id" class="hover:bg-muted/30">
                                <td class="px-4 py-3">{{ mov.producto?.nombre ?? '—' }}</td>
                                <td class="px-4 py-3">{{ mov.cantidad }}</td>
                                <td class="px-4 py-3">S/ {{ (mov.cantidad * mov.precio_unitario).toFixed(2) }}</td>
                                <td class="px-4 py-3 text-muted-foreground">{{ formatFecha(mov.created_at) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
