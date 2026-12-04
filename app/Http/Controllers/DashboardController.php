<?php
namespace App\Http\Controllers;
use App\Models\{Cliente,Producto,Venta};
class DashboardController extends Controller { public function index(){ $mes=Venta::whereMonth('fecha',now()->month)->whereYear('fecha',now()->year)->sum('total');$ventas=Venta::with('cliente')->orderByDesc('fecha')->take(6)->get();return view('dashboard',['clientes'=>Cliente::count(),'productos'=>Producto::count(),'ventasCount'=>Venta::count(),'ingresos'=>$mes,'ultimas'=>$ventas]);} }
