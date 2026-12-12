@extends('layouts.admin')

@section('title', 'Comprobante de venta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><div><h1 class="h4 mb-1">Comprobante {{ $venta->codigo }}</h1><p class="text-muted small mb-0">{{ $venta->vendida_en->format('d/m/Y H:i') }} · {{ $venta->cliente?->nombres_apellidos ?? 'Cliente general' }}</p></div><a href="{{ route('admin.ventas.index') }}" class="btn btn-outline-secondary">Volver a ventas</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<section class="bg-white p-3 rounded-3 border">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3"><span><strong>Pago:</strong> {{ ucfirst($venta->metodo_pago) }}</span><span><strong>Caja:</strong> {{ $venta->sesion->caja->nombre }}</span><span><strong>Vendedor:</strong> {{ $venta->usuario?->name ?? '—' }}</span></div>
    <div class="table-responsive"><table class="table"><thead><tr><th>Producto</th><th class="text-end">Cantidad</th><th class="text-end">Precio</th><th class="text-end">Subtotal</th></tr></thead><tbody>
        @foreach($venta->detalles as $detalle)
            <tr><td>{{ $detalle->producto->nombre_comercial }}</td><td class="text-end">{{ number_format((float) $detalle->cantidad, 3) }}</td><td class="text-end">{{ number_format((float) $detalle->precio_unitario, 2) }}</td><td class="text-end">{{ number_format((float) $detalle->subtotal, 2) }}</td></tr>
        @endforeach
    </tbody><tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end">{{ number_format((float) $venta->total, 2) }}</th></tr></tfoot></table></div>
</section>
@endsection
