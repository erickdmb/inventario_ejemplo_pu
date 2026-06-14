<script setup lang="ts">
import { ref, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import type { BreadcrumbItem } from '@/types';

type Producto = {
    id: number;
    nombre: string;
    stock: number;
    precio: number;
    costo: number;
    porcentaje_ganancia: number;
    activo: boolean;
    categoria_id: number;
    categoria?: { id: number; nombre: string };
};

type Categoria = {
    id: number;
    nombre: string;
};

type Movimiento = {
    id: number;
    producto_id: number;
    cantidad: number;
    precio_unitario: number;
    tipo: string;
    created_at: string;
    producto?: { nombre: string };
};

const props = defineProps<{
    productos: Producto[];
    categorias: Categoria[];
    movimientos: Movimiento[];
    filtroCategoria?: string;
    verInactivos?: boolean;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Inventario', href: '/inventario' },
];

const categoriaFiltro = ref(props.filtroCategoria ?? '');
const mostrarInactivos = ref(props.verInactivos ?? false);

const aplicarFiltro = () => {
    router.get('/inventario', {
        categoria_id: categoriaFiltro.value || undefined,
        inactivos: mostrarInactivos.value ? 'true' : undefined,
    }, { preserveState: true });
};

const showForm = ref(false);

const formCosto = ref(0);
const formGanancia = ref(0);
const formPrecioCalculado = computed(() => formCosto.value * (1 + formGanancia.value / 100));

const form = useForm({ nombre: '', stock: 0, costo: 0, porcentaje_ganancia: 0, categoria_id: 0 });

const submit = () => {
    form.costo = formCosto.value;
    form.porcentaje_ganancia = formGanancia.value;
    form.post('/inventario', {
        onSuccess: () => {
            form.reset();
            formCosto.value = 0;
            formGanancia.value = 0;
            showForm.value = false;
        },
    });
};

const mostrarIngreso = ref<number | null>(null);
const mostrarVenta = ref<number | null>(null);

const ingresoCantidad = ref(1);
const ingresoCosto = ref(0);
const ingresoGanancia = ref(0);
const ingresoPrecioCalculado = () => ingresoCosto.value * (1 + ingresoGanancia.value / 100);
const ventaCantidad = ref(1);
const ventaDescuento = ref(0);

const registrarIngreso = (productoId: number) => {
    router.post('/ingreso', {
        producto_id: productoId,
        cantidad: ingresoCantidad.value,
        costo: ingresoCosto.value,
        porcentaje_ganancia: ingresoGanancia.value,
    }, {
        onSuccess: () => {
            ingresoCantidad.value = 1;
            ingresoCosto.value = 0;
            ingresoGanancia.value = 0;
            mostrarIngreso.value = null;
        },
    });
};

const vender = (productoId: number, precio: number) => {
    router.post('/venta', {
        id: productoId,
        cantidad: ventaCantidad.value,
        descuento: ventaDescuento.value,
    }, {
        onSuccess: () => {
            ventaCantidad.value = 1;
            ventaDescuento.value = 0;
            mostrarVenta.value = null;
        },
        onError: (errors) => {
            alert(Object.values(errors).join('\n'));
        },
    });
};

const showCategoriaForm = ref(false);
const categoriaForm = useForm({ nombre: '' });

const crearCategoria = () => {
    categoriaForm.post('/categorias', {
        onSuccess: () => {
            categoriaForm.reset();
            showCategoriaForm.value = false;
            router.reload({ only: ['categorias', 'productos'] });
        },
    });
};

const eliminarCategoria = (id: number) => {
    if (confirm('¿Eliminar esta categoría?')) {
        router.delete(`/categorias/${id}`, {
            only: ['categorias', 'productos'],
        });
    }
};

const editandoPrecio = ref<number | null>(null);
const precioEdit = ref(0);

const iniciarEdicionPrecio = (producto: Producto) => {
    precioEdit.value = producto.precio;
    editandoPrecio.value = producto.id;
};

const guardarPrecio = (productoId: number) => {
    router.patch(`/inventario/${productoId}`, { precio: precioEdit.value }, {
        onSuccess: () => {
            editandoPrecio.value = null;
        },
    });
};

const toggleActivo = (productoId: number) => {
    router.post(`/inventario/${productoId}/toggle-activo`, {}, {
        preserveState: true,
    });
};

const formatPrecio = (n: number) => `S/ ${Number(n).toFixed(2)}`;
const ganancia = (producto: Producto) => producto.precio - producto.costo;
const porcentajeGanancia = (producto: Producto) =>
    producto.costo > 0 ? ((producto.precio - producto.costo) / producto.costo * 100).toFixed(1) : '0.0';

const formatFecha = (fecha: string) =>
    new Date(fecha).toLocaleDateString('es-PE', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });

const tab = ref<'productos' | 'movimientos'>('productos');
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <div class="flex items-center justify-between">
                <div class="flex gap-2">
                    <Button variant="outline" @click="tab = tab === 'productos' ? 'movimientos' : 'productos'">
                        {{ tab === 'productos' ? 'Ver movimientos' : 'Ver productos' }}
                    </Button>
                    <Button @click="showForm = !showForm">Agregar producto</Button>
                </div>
            </div>

            <form v-if="showForm" @submit.prevent="submit" class="rounded-xl border bg-card p-5 shadow-sm">
                <div class="grid gap-4 sm:grid-cols-4">
                    <div class="grid gap-2">
                        <Label for="nombre">Nombre</Label>
                        <Input id="nombre" v-model="form.nombre" placeholder="Nombre del producto" />
                        <InputError :message="form.errors.nombre" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="stock">Stock inicial</Label>
                        <Input id="stock" v-model="form.stock" type="number" min="0" />
                        <InputError :message="form.errors.stock" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="costo">Costo (S/)</Label>
                        <Input id="costo" v-model="formCosto" type="number" step="0.01" min="0" placeholder="0.00" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="ganancia">% Ganancia</Label>
                        <Input id="ganancia" v-model="formGanancia" type="number" step="0.1" min="0" placeholder="0" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="precio-cal">Precio venta (S/)</Label>
                        <Input id="precio-cal" :modelValue="formPrecioCalculado.toFixed(2)" disabled class="bg-muted" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="categoria">Categoría</Label>
                        <div class="flex gap-2">
                            <select id="categoria" v-model="form.categoria_id" class="flex h-9 w-full rounded-md border border-input bg-white px-3 py-1 text-sm text-foreground shadow-xs dark:bg-neutral-800">
                                <option value="0" disabled>Seleccionar</option>
                                <option v-for="cat in categorias" :key="cat.id" :value="cat.id">{{ cat.nombre }}</option>
                            </select>
                            <Button type="button" variant="secondary" size="sm" @click="showCategoriaForm = !showCategoriaForm">+</Button>
                        </div>
                        <div v-if="showCategoriaForm" class="flex gap-2">
                            <Input v-model="categoriaForm.nombre" placeholder="Nueva categoría" class="flex-1" />
                            <Button type="button" size="sm" @click="crearCategoria" :disabled="categoriaForm.processing">Agregar</Button>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-1">
                            <span v-for="cat in categorias" :key="'badge-'+cat.id" class="inline-flex items-center gap-1 rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">
                                {{ cat.nombre }}
                                <button type="button" class="ml-0.5 text-blue-500 hover:text-red-600 font-bold leading-none" @click="eliminarCategoria(cat.id)" title="Eliminar categoría">&times;</button>
                            </span>
                        </div>
                        <InputError :message="form.errors.categoria_id" />
                        <InputError :message="categoriaForm.errors.nombre" />
                    </div>
                </div>
                <div class="text-sm text-muted-foreground mt-2">
                    Precio de venta: <strong>S/ {{ formPrecioCalculado.toFixed(2) }}</strong>
                </div>
                <Button type="submit" class="mt-4" :disabled="form.processing">
                    {{ form.processing ? 'Guardando...' : 'Guardar' }}
                </Button>
            </form>

            <div v-if="tab === 'movimientos'">
                <h2 class="mb-4 text-lg font-semibold">Movimientos recientes</h2>
                <div v-if="movimientos.length === 0" class="py-8 text-center text-muted-foreground">
                    No hay movimientos registrados
                </div>
                <div v-else class="overflow-x-auto rounded-xl border">
                    <table class="w-full text-sm">
                        <thead class="bg-muted/50 text-left">
                            <tr>
                                <th class="px-4 py-3 font-medium">Producto</th>
                                <th class="px-4 py-3 font-medium">Tipo</th>
                                <th class="px-4 py-3 font-medium">Cantidad</th>
                                <th class="px-4 py-3 font-medium">Precio unitario</th>
                                <th class="px-4 py-3 font-medium">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="mov in movimientos" :key="mov.id" class="hover:bg-muted/30">
                                <td class="px-4 py-3">{{ mov.producto?.nombre ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium"
                                        :class="mov.tipo === 'INGRESO' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400'">
                                        {{ mov.tipo === 'INGRESO' ? 'Ingreso' : 'Venta' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ mov.cantidad }}</td>
                                <td class="px-4 py-3">{{ formatPrecio(mov.precio_unitario) }}</td>
                                <td class="px-4 py-3 text-muted-foreground whitespace-nowrap">{{ formatFecha(mov.created_at) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div v-if="tab === 'productos'">
                <div class="flex flex-wrap gap-3 mb-4 items-end">
                    <div class="grid gap-1.5">
                        <Label for="filtro-cat">Filtrar por categoría</Label>
                        <select id="filtro-cat" v-model="categoriaFiltro" @change="aplicarFiltro" class="flex h-9 rounded-md border border-input bg-white px-3 py-1 text-sm text-foreground shadow-xs dark:bg-neutral-800">
                            <option value="">Todas</option>
                            <option v-for="cat in categorias" :key="cat.id" :value="String(cat.id)">{{ cat.nombre }}</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2 pb-1">
                        <input id="ver-inactivos" type="checkbox" v-model="mostrarInactivos" @change="aplicarFiltro" class="h-4 w-4 rounded border-gray-300" />
                        <Label for="ver-inactivos" class="text-sm cursor-pointer">Ver inactivos</Label>
                    </div>
                </div>

                <div v-if="productos.length === 0" class="flex flex-col items-center gap-4 py-16 text-muted-foreground">
                    <p class="text-lg">No hay productos en esta categoría</p>
                </div>

                <div v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div v-for="producto in productos" :key="producto.id"
                        class="rounded-xl border bg-card p-5 shadow-sm"
                        :class="{ 'opacity-50': !producto.activo }">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-semibold">{{ producto.nombre }}</h3>
                                <p v-if="producto.categoria" class="text-xs text-muted-foreground">
                                    {{ producto.categoria.nombre }}
                                </p>
                                <div class="mt-1.5 space-y-0.5 text-xs">
                                    <p>Costo: <span class="font-medium">{{ formatPrecio(producto.costo) }}</span></p>
                                    <p>Venta: <span class="font-medium">{{ formatPrecio(producto.precio) }}</span>
                                        <span class="text-emerald-600 dark:text-emerald-400">(+{{ porcentajeGanancia(producto) }}%)</span>
                                    </p>
                                </div>
                                <div class="mt-1 flex items-center gap-1">
                                    <template v-if="editandoPrecio === producto.id">
                                        <Input v-model="precioEdit" type="number" step="0.01" min="0" class="w-24 h-7 text-sm" />
                                        <Button size="sm" @click="guardarPrecio(producto.id)">OK</Button>
                                        <Button size="sm" variant="ghost" @click="editandoPrecio = null">X</Button>
                                    </template>
                                    <template v-else>
                                        <span class="text-sm font-medium cursor-pointer hover:text-blue-600" @click="iniciarEdicionPrecio(producto)" title="Editar precio venta">
                                            Precio: {{ formatPrecio(producto.precio) }}
                                        </span>
                                    </template>
                                </div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="producto.stock > 0
                                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
                                        : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400'"
                                >
                                    {{ producto.stock }} en stock
                                </span>
                                <p class="mt-1 text-xs text-muted-foreground">Valor: S/ {{ (producto.stock * producto.precio).toFixed(2) }}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex gap-2 border-t pt-3">
                            <Button size="sm" variant="outline" @click="mostrarIngreso = mostrarIngreso === producto.id ? null : producto.id; mostrarVenta = null">
                                + Ingreso
                            </Button>
                            <Button size="sm" variant="outline" @click="mostrarVenta = mostrarVenta === producto.id ? null : producto.id; mostrarIngreso = null">
                                - Venta
                            </Button>
                            <Button size="sm" variant="secondary" @click="toggleActivo(producto.id)" class="ml-auto">
                                {{ producto.activo ? 'Desactivar' : 'Activar' }}
                            </Button>
                        </div>
                        <div v-if="mostrarIngreso === producto.id" class="mt-3 flex flex-col gap-2 border-t pt-3">
                            <div class="flex flex-wrap items-end gap-2">
                                <div class="grid gap-1">
                                    <Label class="text-xs">Cantidad</Label>
                                    <Input v-model="ingresoCantidad" type="number" min="1" placeholder="Cantidad" class="w-20 h-8" />
                                </div>
                                <div class="grid gap-1">
                                    <Label class="text-xs">Costo (S/)</Label>
                                    <Input v-model="ingresoCosto" type="number" step="0.01" min="0" placeholder="Costo" class="w-24 h-8" />
                                </div>
                                <div class="grid gap-1">
                                    <Label class="text-xs">% Ganancia</Label>
                                    <Input v-model="ingresoGanancia" type="number" step="0.1" min="0" placeholder="%" class="w-24 h-8" />
                                </div>
                                <span class="flex items-center text-xs text-muted-foreground h-8">Venta: S/ {{ ingresoPrecioCalculado().toFixed(2) }}</span>
                                <Button size="sm" @click="registrarIngreso(producto.id)">Ingresar</Button>
                            </div>
                        </div>
                        <div v-if="mostrarVenta === producto.id" class="mt-3 flex flex-col gap-2 border-t pt-3">
                            <div class="flex flex-wrap items-end gap-2">
                                <div class="grid gap-1">
                                    <Label class="text-xs">Cantidad</Label>
                                    <Input v-model="ventaCantidad" type="number" min="1" :max="producto.stock" placeholder="Cantidad" class="w-20 h-8" />
                                </div>
                                <div class="grid gap-1">
                                    <Label class="text-xs">Dto. %</Label>
                                    <Input v-model="ventaDescuento" type="number" step="0.1" min="0" max="100" placeholder="0" class="w-20 h-8" />
                                </div>
                                <span class="flex items-center text-xs text-muted-foreground h-8">
                                    P.Unit: S/ {{ (producto.precio * (1 - ventaDescuento / 100)).toFixed(2) }}
                                </span>
                                <Button size="sm" class="self-end" @click="vender(producto.id, producto.precio)">Vender</Button>
                            </div>
                            <p v-if="producto.costo > 0" class="text-xs text-muted-foreground">
                                Costo: S/ {{ producto.costo.toFixed(2) }} | Dto. máx: {{ ((1 - producto.costo / producto.precio) * 100).toFixed(1) }}%
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
