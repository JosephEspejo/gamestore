<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Juego;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $inventario = Juego::withCount('detalles')
            ->orderBy('stock')
            ->orderBy('nombre')
            ->get();

        $stockBajo = $inventario
            ->filter(fn (Juego $juego) => $juego->stock_bajo)
            ->values();

        $sinStock = $inventario
            ->filter(fn (Juego $juego) => $juego->sin_stock)
            ->values();

        $masVendidos = Juego::withCount('detalles')
            ->whereHas('detalles')
            ->orderByDesc('detalles_count')
            ->orderBy('nombre')
            ->take(5)
            ->get();

        $totalVentas = Compra::count();
        $ingresos = Pago::where('estado', 'aprobado')->sum('monto');
        $totalClientes = User::where('rol', 'cliente')->count();

        return view('admin.dashboard', compact(
            'inventario',
            'stockBajo',
            'sinStock',
            'masVendidos',
            'totalVentas',
            'ingresos',
            'totalClientes'
        ));
    }

    public function ventas(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
        ], [
            'buscar.max' => 'La búsqueda no puede superar los 100 caracteres.',
        ]);

        $query = Compra::with(['user', 'detalles.juego', 'pago.metodoPago']);

        if (!empty($filtros['buscar'])) {
            $buscar = trim($filtros['buscar']);
            $query->whereHas('user', function ($q) use ($buscar) {
                $q->where('name', 'like', '%' . $buscar . '%')
                    ->orWhere('email', 'like', '%' . $buscar . '%');
            });
        }

        $ventas = $query->latest()->paginate(15)->withQueryString();

        return view('admin.ventas', compact('ventas'));
    }

    public function clientes(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
        ], [
            'buscar.max' => 'La búsqueda no puede superar los 100 caracteres.',
        ]);

        $query = User::where('rol', 'cliente')->with('compras');

        if (!empty($filtros['buscar'])) {
            $buscar = trim($filtros['buscar']);
            $query->where(function ($q) use ($buscar) {
                $q->where('name', 'like', '%' . $buscar . '%')
                    ->orWhere('email', 'like', '%' . $buscar . '%');
            });
        }

        $clientes = $query->latest()->paginate(15)->withQueryString();

        return view('admin.clientes', compact('clientes'));
    }

    public function reportes(Request $request)
    {
        $filtros = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ], [
            'desde.date' => 'La fecha inicial no es válida.',
            'hasta.date' => 'La fecha final no es válida.',
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
        ]);

        $desde = $filtros['desde'] ?? now()->startOfMonth()->toDateString();
        $hasta = $filtros['hasta'] ?? now()->toDateString();

        $ventasPeriodo = Compra::with(['user', 'detalles.juego', 'pago.metodoPago'])
            ->whereBetween('fecha_compra', [$desde . ' 00:00:00', $hasta . ' 23:59:59'])
            ->orderByDesc('fecha_compra')
            ->get();

        $inventario = Juego::withCount('detalles')
            ->orderBy('stock')
            ->orderBy('nombre')
            ->get();

        $masVendidos = Juego::withCount('detalles')
            ->orderByDesc('detalles_count')
            ->orderBy('nombre')
            ->take(5)
            ->get();

        $menosVendidos = Juego::withCount('detalles')
            ->orderBy('detalles_count')
            ->orderBy('nombre')
            ->take(5)
            ->get();

        $comprasPorCliente = User::where('rol', 'cliente')
            ->withCount('compras')
            ->withSum('compras', 'total')
            ->orderByDesc('compras_count')
            ->orderBy('name')
            ->get();

        $comprasGenerales = Compra::with(['user', 'detalles.juego', 'pago.metodoPago'])
            ->orderByDesc('fecha_compra')
            ->get();

        $stockBajo = $inventario->filter(fn (Juego $juego) => $juego->stock_bajo)->values();
        $sinStock = $inventario->filter(fn (Juego $juego) => $juego->sin_stock)->values();

        $ventasPorCategoria = DetalleCompra::query()
            ->join('juegos', 'detalle_compras.juego_id', '=', 'juegos.id')
            ->select('juegos.categoria', DB::raw('COUNT(detalle_compras.id) as ventas'), DB::raw('SUM(detalle_compras.precio) as ingresos'))
            ->groupBy('juegos.categoria')
            ->orderByDesc('ventas')
            ->get();

        $ventasPorConsola = DetalleCompra::query()
            ->join('juegos', 'detalle_compras.juego_id', '=', 'juegos.id')
            ->select('juegos.consola', DB::raw('COUNT(detalle_compras.id) as ventas'), DB::raw('SUM(detalle_compras.precio) as ingresos'))
            ->groupBy('juegos.consola')
            ->orderByDesc('ventas')
            ->get();

        $ingresosPorMetodo = Pago::query()
            ->join('metodos_pago', 'pagos.metodo_pago_id', '=', 'metodos_pago.id')
            ->where('pagos.estado', 'aprobado')
            ->select('metodos_pago.nombre', DB::raw('COUNT(pagos.id) as pagos'), DB::raw('SUM(pagos.monto) as ingresos'))
            ->groupBy('metodos_pago.id', 'metodos_pago.nombre')
            ->orderByDesc('ingresos')
            ->get();

        $totalPeriodo = $ventasPeriodo->sum('total');

        return view('admin.reportes', compact(
            'desde',
            'hasta',
            'ventasPeriodo',
            'inventario',
            'masVendidos',
            'menosVendidos',
            'comprasPorCliente',
            'comprasGenerales',
            'stockBajo',
            'sinStock',
            'ventasPorCategoria',
            'ventasPorConsola',
            'ingresosPorMetodo',
            'totalPeriodo'
        ));
    }
}
