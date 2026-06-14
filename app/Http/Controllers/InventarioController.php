<?php
namespace App\Http\Controllers;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Movimiento;
use App\Services\InventarioService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InventarioController extends Controller {
    public function index(Request $request) {
        $query = Producto::with('categoria');

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->boolean('inactivos')) {
            $productos = $query->get();
        } else {
            $productos = $query->where('activo', true)->get();
        }

        return Inertia::render('Inventario', [
            'productos' => $productos,
            'categorias' => Categoria::all(),
            'movimientos' => Movimiento::with('producto')->latest()->take(20)->get(),
            'filtroCategoria' => $request->categoria_id,
            'verInactivos' => $request->boolean('inactivos'),
        ]);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'costo' => 'required|numeric|min:0',
            'porcentaje_ganancia' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $data['precio'] = $data['costo'] * (1 + $data['porcentaje_ganancia'] / 100);

        $producto = Producto::create($data);

        if ($producto->stock > 0) {
            (new InventarioService())->registrarIngreso($producto->id, $producto->stock, ['precio' => $producto->precio]);
        }

        return back();
    }

    public function ingreso(Request $request) {
        $data = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'costo' => 'nullable|numeric|min:0',
            'porcentaje_ganancia' => 'nullable|numeric|min:0',
        ]);

        $extra = [];

        if ($request->has('costo') && $request->has('porcentaje_ganancia')) {
            $extra['costo'] = $request->costo;
            $extra['porcentaje_ganancia'] = $request->porcentaje_ganancia;
            $extra['precio'] = $request->costo * (1 + $request->porcentaje_ganancia / 100);
        } elseif ($request->has('precio')) {
            $extra['precio'] = $request->precio;
        }

        (new InventarioService())->registrarIngreso($data['producto_id'], $data['cantidad'], $extra);

        return back();
    }

    public function vender(Request $request) {
        $data = $request->validate([
            'id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'descuento' => 'nullable|numeric|min:0|max:100',
        ]);

        (new InventarioService())->registrarVenta($data['id'], $data['cantidad'], $data['descuento'] ?? 0);
        return back();
    }

    public function crearCategoria(Request $request) {
        $data = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre',
        ]);

        Categoria::create($data);

        return back();
    }

    public function eliminarCategoria($id) {
        Categoria::where('id', $id)->delete();
        return back();
    }

    public function actualizar(Request $request, $id) {
        $rules = [
            'precio' => 'nullable|numeric|min:0',
            'costo' => 'nullable|numeric|min:0',
            'porcentaje_ganancia' => 'nullable|numeric|min:0',
        ];

        $data = $request->validate($rules);
        $producto = Producto::findOrFail($id);

        if ($request->has('costo') && $request->has('porcentaje_ganancia')) {
            $data['precio'] = $request->costo * (1 + $request->porcentaje_ganancia / 100);
        } elseif ($request->has('costo') && !$request->has('porcentaje_ganancia')) {
            if ($producto->porcentaje_ganancia > 0) {
                $data['precio'] = $request->costo * (1 + $producto->porcentaje_ganancia / 100);
            }
        } elseif ($request->has('precio') && $producto->costo > 0) {
            $data['porcentaje_ganancia'] = (($request->precio - $producto->costo) / $producto->costo) * 100;
        }

        $producto->update($data);

        return back();
    }

    public function toggleActivo($id) {
        $producto = Producto::findOrFail($id);
        $producto->update(['activo' => !$producto->activo]);

        return back();
    }

    public function categoriaProductos() {
        $categorias = Categoria::with(['productos' => function ($q) {
            $q->where('activo', true);
        }])->get();

        return Inertia::render('CategoriaProductos', [
            'categorias' => $categorias,
        ]);
    }

    public function ventas(Request $request) {
        $query = Movimiento::where('tipo', 'VENTA')->with('producto');

        if ($request->filled('desde')) {
            $query->whereDate('created_at', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $query->whereDate('created_at', '<=', $request->hasta);
        }

        $movimientos = $query->latest()->get();
        $total = $movimientos->sum(function ($m) {
            return $m->cantidad * $m->precio_unitario;
        });

        return Inertia::render('Ventas', [
            'movimientos' => $movimientos,
            'total' => number_format($total, 2),
            'filtros' => [
                'desde' => $request->desde,
                'hasta' => $request->hasta,
            ],
        ]);
    }
}
