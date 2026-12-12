@extends('layouts.admin')

@section('title', 'Detalle de compra')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><div><h1 class="h4 mb-1">Compra {{ $compra->codigo }}</h1><p class="text-muted small mb-0">{{ $compra->proveedor->nombre }} · {{ $compra->comprada_en->format('d/m/Y H:i') }} · Pago: {{ ucfirst($compra->metodo_pago) }}</p></div><a href="{{ route('admin.compras.index') }}" class="btn btn-outline-secondary">Volver a compras</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<section class="bg-white p-3 rounded-3 border">
    <div class="table-responsive"><table class="table table-hover"><thead><tr><th>Producto</th><th>Lote generado</th><th>Vence</th><th class="text-end">Cantidad</th><th class="text-end">Costo</th><th class="text-end">Subtotal</th></tr></thead><tbody>
        @foreach($compra->detalles as $detalle)
            <tr><td>{{ $detalle->producto->nombre_comercial }}</td><td>{{ $detalle->lote->codigo }}</td><td>{{ $detalle->lote->fecha_vencimiento->format('d/m/Y') }}</td><td class="text-end">{{ number_format((float) $detalle->cantidad, 3) }}</td><td class="text-end">{{ number_format((float) $detalle->costo_unitario, 2) }}</td><td class="text-end">{{ number_format((float) $detalle->subtotal, 2) }}</td></tr>
        @endforeach
    </tbody><tfoot><tr><th colspan="5" class="text-end">Total compra</th><th class="text-end">{{ number_format((float) $compra->total, 2) }}</th></tr></tfoot></table></div>
    @if($compra->observacion)<p class="mb-0"><strong>Observación:</strong> {{ $compra->observacion }}</p>@endif
</section>
@endsection
