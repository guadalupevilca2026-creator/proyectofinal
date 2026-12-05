<?php

namespace App\Http\Controllers;
use App\Models\{Cliente, Producto, Venta};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Ingresos del mes actual
        $mes = Venta::whereMonth('fecha', now()->month)
            ->whereYear('fecha', now()->year)
            ->sum('total');

        // Últimas 6 ventas
        $ventas = Venta::with('cliente')
            ->orderByDesc('fecha')
            ->take(6)
            ->get();

        // Control de inventario por producto
        $inventario = DB::table('productos as p')
            ->leftJoin('detalle_ventas as dv', 'p.id', '=', 'dv.producto_id')
            ->select(
                'p.id',
                'p.nombre',
                'p.stock'
            )
            ->selectRaw('COALESCE(SUM(dv.cantidad), 0) as vendidos')
            ->selectRaw('p.stock + COALESCE(SUM(dv.cantidad), 0) as total')
            ->groupBy('p.id', 'p.nombre', 'p.stock')
            ->get();

        // Totales del inventario
        $totalVendidos = $inventario->sum('vendidos');
        $totalDisponibles = $inventario->sum('stock');
        $totalProductos = $inventario->sum('total');

        return view('dashboard', [
            'clientes' => Cliente::count(),
            'productos' => Producto::count(),
            'ventasCount' => Venta::count(),
            'ingresos' => $mes,
            'ultimas' => $ventas,

            // Nuevos datos del inventario
            'inventario' => $inventario,
            'totalVendidos' => $totalVendidos,
            'totalDisponibles' => $totalDisponibles,
            'totalProductos' => $totalProductos
        ]);
    }
}
