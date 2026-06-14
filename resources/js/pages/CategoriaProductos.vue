<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

type Producto = {
    id: number;
    nombre: string;
    stock: number;
    precio: number;
    costo: number;
    porcentaje_ganancia: number;
    created_at: string;
};

type Categoria = {
    id: number;
    nombre: string;
    productos: Producto[];
};

defineProps<{
    categorias: Categoria[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Productos por categoría', href: '/categoria-productos' },
];

const formatPrecio = (n: number) => `S/ ${Number(n).toFixed(2)}`;

const ganancia = (p: Producto) =>
    p.costo > 0 ? ((p.precio - p.costo) / p.costo * 100).toFixed(1) : '0.0';
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <h1 class="text-2xl font-bold">Productos por categoría</h1>

            <div v-if="categorias.length === 0" class="py-16 text-center text-muted-foreground">
                No hay categorías registradas
            </div>

            <div v-for="cat in categorias" :key="cat.id" class="rounded-xl border bg-card shadow-sm">
                <div class="border-b bg-muted/30 px-5 py-3">
                    <h2 class="text-lg font-semibold">{{ cat.nombre }}</h2>
                </div>

                <div v-if="cat.productos.length === 0" class="px-5 py-8 text-center text-sm text-muted-foreground">
                    No hay productos en esta categoría
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-muted/20 text-left">
                            <tr>
                                <th class="px-5 py-2.5 font-medium">Producto</th>
                                <th class="px-5 py-2.5 font-medium">Stock</th>
                                <th class="px-5 py-2.5 font-medium">Costo</th>
                                <th class="px-5 py-2.5 font-medium">Precio venta</th>
                                <th class="px-5 py-2.5 font-medium">% Ganancia</th>
                                <th class="px-5 py-2.5 font-medium">Creado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="p in cat.productos" :key="p.id" class="hover:bg-muted/20">
                                <td class="px-5 py-2.5 font-medium">{{ p.nombre }}</td>
                                <td class="px-5 py-2.5">
                                    <span class="rounded-full px-2 py-0.5 text-xs font-medium"
                                        :class="p.stock > 0 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400'">
                                        {{ p.stock }}
                                    </span>
                                </td>
                                <td class="px-5 py-2.5">{{ formatPrecio(p.costo) }}</td>
                                <td class="px-5 py-2.5">{{ formatPrecio(p.precio) }}</td>
                                <td class="px-5 py-2.5 text-emerald-600 dark:text-emerald-400">{{ ganancia(p) }}%</td>
                                <td class="px-5 py-2.5 text-muted-foreground">{{ new Date(p.created_at).toLocaleDateString('es-PE') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
