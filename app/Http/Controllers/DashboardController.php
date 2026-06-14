<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Movimiento;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = now()->startOfDay();

        $valorInventario = Producto::select(DB::raw('SUM(stock * precio) as total'))->value('total') ?? 0;
        $ingresosHoy = Movimiento::where('tipo', 'INGRESO')
            ->where('created_at', '>=', $hoy)
            ->select(DB::raw('SUM(cantidad * precio_unitario) as total'))
            ->value('total') ?? 0;
        $ventasHoy = Movimiento::where('tipo', 'VENTA')
            ->where('created_at', '>=', $hoy)
            ->select(DB::raw('SUM(cantidad * precio_unitario) as total'))
            ->value('total') ?? 0;
        $stockTotal = Producto::sum('stock');

        return Inertia::render('Dashboard', [
            'totalProductos' => Producto::count(),
            'stockBajo' => Producto::where('stock', '<', 10)->count(),
            'stockTotal' => $stockTotal,
            'valorInventario' => number_format($valorInventario, 2),
            'ingresosHoy' => number_format($ingresosHoy, 2),
            'ventasHoy' => number_format($ventasHoy, 2),
            'ventasRecientes' => Movimiento::where('tipo', 'VENTA')
                ->where('created_at', '>=', $hoy)
                ->with('producto')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
