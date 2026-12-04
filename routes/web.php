<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,ClienteController,ProductoController,VentaController};
Route::get('/', fn()=>auth()->check()?redirect()->route('dashboard'):redirect()->route('login'));
Route::middleware('guest')->group(function(){ Route::get('/login',[AuthController::class,'show'])->name('login'); Route::post('/login',[AuthController::class,'login'])->name('login.post'); });
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
 Route::resource('clientes',ClienteController::class)->except(['show']);
 Route::resource('productos',ProductoController::class)->except(['show']);
 Route::get('/ventas',[VentaController::class,'index'])->name('ventas.index');
 Route::get('/ventas/crear',[VentaController::class,'create'])->name('ventas.create');
 Route::post('/ventas',[VentaController::class,'store'])->name('ventas.store');
});
