# Práctica: 20 Pruebas Unitarias con PHPUnit

Deben implementar 20 pruebas **funcionales** (Feature tests) que cubran todo el sistema de inventario.

## Clase a crear

Crear el archivo `tests/Feature/InventarioTest.php` con la clase:

```php
<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventarioTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Categoria $categoria;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->categoria = Categoria::factory()->create(['nombre' => 'Frenos']);
    }

    // 20 tests aquí
}
```

Cada test es un método `public function test_algo()` sin parámetros.

## Reglas

- No pueden modificar el código fuente del sistema (controladores, servicios, modelos)
- Solo escriben pruebas que llaman a los endpoints y verifican resultados
- Usan `RefreshDatabase` para que cada prueba arranque limpio
- Usan `$this->actingAs($this->user)` para autenticar
- Factory methods disponibles: `User::factory()`, `Producto::factory()`, `Categoria::factory()`

---

## Casuísticas

### 1. Creación de producto con precio automático
**Función**: `test_crear_producto_calcula_precio_automaticamente`
**Endpoint**: `POST /inventario`

Enviar nombre, stock=10, costo=100, %ganancia=20, categoria_id.

**Fórmula**: precio = costo × (1 + %ganancia / 100) → esperado 120

**Pistas**:
- `$response->assertRedirect()`
- `$this->assertDatabaseHas('productos', [...])` — verifica nombre, costo, porcentaje_ganancia, precio, stock

---

### 2. Movimiento INGRESO al crear producto con stock
**Función**: `test_crear_producto_con_stock_genera_movimiento_ingreso`
Al crear producto con stock > 0, debe generarse automáticamente un movimiento tipo INGRESO.

**Pistas**:
- Primero crear el producto vía POST
- Buscar el producto creado: `Producto::where('nombre', ...)->first()`
- `$this->assertDatabaseHas('movimientos', ['producto_id' => $id, 'cantidad' => $stock, 'tipo' => 'INGRESO'])`

---

### 3. Validación: nombre requerido
**Función**: `test_crear_producto_sin_nombre_falla`
Enviar POST a `/inventario` sin campo `nombre`.

**Pistas**:
- `$response->assertSessionHasErrors('nombre')`

---

### 4. Validación: costo negativo
**Función**: `test_crear_producto_con_costo_negativo_falla`
Enviar POST a `/inventario` con `costo` negativo.

**Pistas**:
- `$response->assertSessionHasErrors('costo')`

---

### 5. Ingreso de stock actualiza costo y precio
**Función**: `test_ingreso_stock_actualiza_precio`
**Endpoint**: `POST /ingreso`

Partir de un producto existente (creado con factory). Enviar producto_id, cantidad=5, costo=200, %ganancia=50.

**Pistas**:
- Crear el producto con `Producto::factory()->create([...])`
- Hacer el POST
- `$producto->refresh()` para recargar desde BD
- `$this->assertEquals()` en costo, porcentaje_ganancia, precio (200×1.5=300), stock

---

### 6. Venta reduce stock y registra movimiento
**Función**: `test_venta_reduce_stock_y_registra_movimiento`
**Endpoint**: `POST /venta`

Producto con stock=10, precio=150. Vender 3 unidades.

**Pistas**:
- Crear producto con factory, luego POST a `/venta` con `id` y `cantidad`
- `$producto->refresh()` y assertEquals en stock (7)
- `$this->assertDatabaseHas('movimientos', ['cantidad' => -3, 'tipo' => 'VENTA'])`

---

### 7. Venta con stock insuficiente
**Función**: `test_venta_con_stock_insuficiente_falla`
Producto con stock=2. Intentar vender 10.

**Pistas**:
- `$response->assertSessionHasErrors()` — el controlador lanza excepción
- `$producto->refresh()` y assertEquals stock sigue en 2

---

### 8. Venta con descuento válido
**Función**: `test_venta_con_descuento_valido`
Producto: costo=100, precio=150, stock=10. Vender 2 con 10% descuento.
Precio final = 135 > costo=100 → válido.

**Pistas**:
- POST a `/venta` incluyendo campo `descuento=10`
- `$producto->refresh()` y assertEquals stock en 8

---

### 9. Venta con descuento excesivo
**Función**: `test_venta_con_descuento_excesivo_falla`
Producto: costo=100, precio=150, stock=10. Vender 1 con 40% descuento.
Precio final = 90 < costo=100 → inválido.

**Pistas**:
- POST a `/venta` con `descuento=40`
- `$response->assertSessionHasErrors()`
- `$producto->refresh()` y assertEquals stock sigue en 10

---

### 10. Toggle activo/inactivo
**Función**: `test_toggle_activo_desactiva_y_reactiva_producto`
**Endpoint**: `POST /inventario/{id}/toggle-activo`

**Pistas**:
- Crear producto con `activo => true`
- Primera llamada → `assertFalse($producto->refresh()->activo)`
- Segunda llamada → `assertTrue($producto->refresh()->activo)`

---

### 11. Producto inactivo no se lista
**Función**: `test_productos_inactivos_no_aparecen_en_listado`
Crear 2 productos: uno activo ("Visible"), otro inactivo ("Oculto").

**Pistas**:
- GET `/inventario`
- `$response->assertInertia(fn ($page) => $page->component('Inventario')->has('productos', 1)->where('productos.0.nombre', 'Visible'))`

---

### 12. Filtrar por categoría
**Función**: `test_filtrar_productos_por_categoria`
Crear 2 productos en distintas categorías.

**Pistas**:
- `Categoria::factory()->create(['nombre' => '...'])` para la segunda categoría
- GET `/inventario?categoria_id={id}`
- `assertInertia` verificando `has('productos', 1)` y el nombre del filtrado

---

### 13. Actualizar precio recalcula %ganancia
**Función**: `test_actualizar_precio_recalcula_porcentaje_ganancia`
**Endpoint**: `PATCH /inventario/{id}`

Producto: costo=100, precio=150, %ganancia=50. Enviar solo `precio=200`.

**Pistas**:
- `$producto->refresh()` y assertEquals porcentaje_ganancia en 100

---

### 14. Crear categoría
**Función**: `test_crear_categoria`
**Endpoint**: `POST /categorias`

**Pistas**:
- `$response->assertRedirect()`
- `$this->assertDatabaseHas('categorias', ['nombre' => '...'])`

---

### 15. Eliminar categoría
**Función**: `test_eliminar_categoria`
**Endpoint**: `DELETE /categorias/{id}`

**Pistas**:
- `$this->assertDatabaseMissing('categorias', ['id' => $id])`

---

### 16. Eliminar categoría con productos (cascade)
**Función**: `test_eliminar_categoria_elimina_sus_productos`
Crear categoría con 1 producto asociado. Luego eliminar la categoría.

**Pistas**:
- Verificar que ambos registros desaparecen: `assertDatabaseMissing` para categorías y para productos

---

### 17. Dashboard: valor inventario
**Función**: `test_dashboard_muestra_valor_inventario`
Crear 2 productos con stock y precio. GET `/dashboard`.

**Pistas**:
- `$response->assertInertia(fn ($page) => $page->component('Dashboard')->where('valorInventario', '...'))`
- Valor esperado = (stock1 × precio1) + (stock2 × precio2), formateado a 2 decimales como string

---

### 18. Dashboard: stock bajo
**Función**: `test_dashboard_cuenta_stock_bajo`
Productos con stock=5, 15, 3.

**Pistas**:
- `$response->assertInertia(...)` verificando `where('stockBajo', 2)` — solo los < 10

---

### 19. Dashboard: ventas del día
**Función**: `test_dashboard_muestra_ventas_hoy`
Hacer una venta de 3 unidades a precio=100, luego GET `/dashboard`.

**Pistas**:
- `ventasHoy` debe ser `'300.00'`
- `has('ventasRecientes', 1)`

---

### 20. Ventas filtradas por fecha
**Función**: `test_ventas_filtradas_por_fechas`
Hacer venta de 5 unidades a precio=100. GET `/ventas?desde={ayer}&hasta={manana}`.

**Pistas**:
- Calcular `$ayer` y `$manana` con `now()->subDay()->format('Y-m-d')` y `now()->addDay()->format('Y-m-d')`
- `total` debe ser `'500.00'`, `has('movimientos', 1)`

---

## Referencia rápida de métodos

| Propósito | Método |
|-----------|--------|
| Autenticar | `$this->actingAs($user)` |
| Redirección | `$response->assertRedirect()` |
| Error validación | `$response->assertSessionHasErrors('campo')` |
| Error sin campo específico | `$response->assertSessionHasErrors()` |
| Verificar BD | `$this->assertDatabaseHas('tabla', [col => val])` |
| Ausencia en BD | `$this->assertDatabaseMissing('tabla', [col => val])` |
| Recargar modelo | `$modelo->refresh()` |
| Comparar valor | `$this->assertEquals(esperado, actual)` |
| Booleano | `$this->assertTrue()`, `$this->assertFalse()` |
| Inertia page | `$response->assertInertia(fn($p) => $p->component('X')->where('k', $v)->has('k', $n))` |
| Hacer GET/POST/etc | `$this->get()`, `$this->post()`, `$this->patch()`, `$this->delete()` |
| Ejecutar tests | `php artisan test --filter nombre_test` |
