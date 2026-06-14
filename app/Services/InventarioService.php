<?php
namespace App\Services;
use App\Models\{Producto, Movimiento};
use Illuminate\Support\Facades\DB;

class InventarioService {
    public function registrarIngreso($productoId, $cantidad, $extra = []) {
        return DB::transaction(function () use ($productoId, $cantidad, $extra) {
            $producto = Producto::findOrFail($productoId);
            $producto->increment('stock', $cantidad);

            if (!empty($extra)) {
                $producto->update($extra);
            }

            return Movimiento::create([
                'producto_id' => $productoId,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->fresh()->precio,
                'tipo' => 'INGRESO',
            ]);
        });
    }

    public function registrarVenta($productoId, $cantidad, $descuento = 0) {
        return DB::transaction(function () use ($productoId, $cantidad, $descuento) {
            $producto = Producto::findOrFail($productoId);
            if ($producto->stock < $cantidad) throw new \Exception("Stock insuficiente");

            $precioFinal = $producto->precio * (1 - $descuento / 100);

            if ($precioFinal < $producto->costo) {
                throw new \Exception("El descuento supera la ganancia. Precio mínimo: S/ " . number_format($producto->costo, 2));
            }

            $producto->decrement('stock', $cantidad);

            return Movimiento::create([
                'producto_id' => $productoId,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioFinal,
                'tipo' => 'VENTA',
            ]);
        });
    }
}
