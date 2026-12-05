
@extends('layouts.app')

@section('title', 'Panel general')
@section('section', 'RESUMEN')
@section('heading', 'Panel general')

@section('content')

<div class="welcome-row">
    <div>
        <h2>¡Hola, {{ auth()->user()->nombre }}! <span>✦</span></h2>
        <p>Este es el resumen de actividad de tu negocio.</p>
    </div>

    <a class="btn primary" href="{{ route('ventas.create') }}">
        <i class="bi bi-plus-lg"></i> Nueva venta
    </a>
</div>

{{-- TARJETAS PRINCIPALES --}}
<div class="stats-grid">

    <article class="stat-card">
        <div class="stat-top">
            <span>Clientes registrados</span>
            <i class="bi bi-people"></i>
        </div>
        <strong>{{ number_format($clientes) }}</strong>
        <small>Base de clientes</small>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Productos</span>
            <i class="bi bi-box-seam"></i>
        </div>
        <strong>{{ number_format($productos) }}</strong>
        <small>En catálogo</small>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Ventas realizadas</span>
            <i class="bi bi-receipt"></i>
        </div>
        <strong>{{ number_format($ventasCount) }}</strong>
        <small>Operaciones registradas</small>
    </article>

    <article class="stat-card highlight">
        <div class="stat-top">
            <span>Ingresos del mes</span>
            <i class="bi bi-currency-dollar"></i>
        </div>
        <strong>S/ {{ number_format((float)$ingresos, 2) }}</strong>
        <small>Acumulado mensual</small>
    </article>

</div>

{{-- CONTROL DE INVENTARIO --}}
<div class="section-head">
    <div>
        <h3>Control de inventario</h3>
        <p>Resumen de productos vendidos y disponibles</p>
    </div>
</div>

<div class="stats-grid">

    <article class="stat-card">
        <div class="stat-top">
            <span>Total de unidades</span>
            <i class="bi bi-boxes"></i>
        </div>
        <strong>{{ number_format($totalProductos) }}</strong>
        <small>Vendidas más disponibles</small>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Unidades vendidas</span>
            <i class="bi bi-cart-check"></i>
        </div>
        <strong>{{ number_format($totalVendidos) }}</strong>
        <small>Productos vendidos</small>
    </article>

    <article class="stat-card highlight">
        <div class="stat-top">
            <span>Unidades disponibles</span>
            <i class="bi bi-box-seam"></i>
        </div>
        <strong>{{ number_format($totalDisponibles) }}</strong>
        <small>Stock actual</small>
    </article>

</div>

{{-- TABLA DE INVENTARIO --}}
<div class="section-head">
    <div>
        <h3>Detalle del inventario</h3>
        <p>Existencias y movimientos por producto</p>
    </div>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>PRODUCTO</th>
                <th>VENDIDOS</th>
                <th>DISPONIBLES</th>
                <th class="right">TOTAL REGISTRADO</th>
            </tr>
        </thead>

        <tbody>
            @forelse($inventario as $item)
                <tr>
                    <td>
                        <b>{{ $item->nombre }}</b>
                    </td>

                    <td>
                        {{ number_format($item->vendidos) }}
                    </td>

                    <td>
                        <span class="status">
                            {{ number_format($item->stock) }}
                        </span>
                    </td>

                    <td class="right amount">
                        {{ number_format($item->total) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">
                        No hay productos registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr>
                <th>TOTALES</th>
                <th>{{ number_format($totalVendidos) }}</th>
                <th>{{ number_format($totalDisponibles) }}</th>
                <th class="right">
                    {{ number_format($totalProductos) }}
                </th>
            </tr>
        </tfoot>
    </table>
</div>

{{-- ACTIVIDAD RECIENTE --}}
<div class="section-head">
    <div>
        <h3>Actividad reciente</h3>
        <p>Últimas operaciones registradas</p>
    </div>

    <a class="text-link" href="{{ route('ventas.index') }}">
        Ver todas <i class="bi bi-arrow-up-right"></i>
    </a>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>CÓDIGO</th>
                <th>CLIENTE</th>
                <th>FECHA</th>
                <th>ESTADO</th>
                <th class="right">TOTAL</th>
            </tr>
        </thead>

        <tbody>
            @forelse($ultimas as $v)
                <tr>
                    <td>
                        <b class="code">{{ '#'.$v->id }}</b>
                    </td>

                    <td>
                        {{ $v->cliente?->nombre ?? 'Cliente eliminado' }}
                    </td>

                    <td>
                        {{ $v->fecha->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        <span class="status">Registrada</span>
                    </td>

                    <td class="right amount">
                        S/ {{ number_format((float)$v->total, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        Todavía no hay ventas registradas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- CONSEJO --}}
<div class="tip-banner">
    <div class="tip-icon">
        <i class="bi bi-lightbulb-fill"></i>
    </div>

    <div>
        <b>Un consejo para tu negocio</b>
        <p>
            Mantén actualizado el stock de tus productos para evitar
            inconvenientes al registrar una venta.
        </p>
    </div>
</div>

@endsection
