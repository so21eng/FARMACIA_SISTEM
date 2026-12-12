<div class="table-responsive">
    <table class="table table-hover mb-0 inventory-table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Movimiento</th>
                <th>Producto</th>
                <th>Lote / referencia</th>
                <th>Ubicación</th>
                <th class="text-end">Cantidad</th>
                @if(!empty($showBalance))<th class="text-end">Saldo</th>@endif
            </tr>
        </thead>
        <tbody>
            @php $saldo = $saldoInicial ?? 0; @endphp
            @forelse($movimientos as $movimiento)
                @php $saldo += (float) $movimiento->cantidad * (int) $movimiento->signo; @endphp
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($movimiento->fecha)->format('d/m/Y H:i') }}</td>
                    <td>
                        @php
                            $labels = [
                                'Entrada por lote' => 'Entrada por lote',
                                'ajuste_entrada' => 'Ajuste de entrada',
                                'ajuste_salida' => 'Ajuste de salida',
                                'traslado_entrada' => 'Traslado de entrada',
                                'traslado_salida' => 'Traslado de salida',
                                'venta_salida' => 'Venta',
                            ];
                            $positive = (int) $movimiento->signo > 0;
                        @endphp
                        <span class="badge {{ $positive ? 'text-bg-success' : 'text-bg-danger' }}">{{ $labels[$movimiento->movimiento] ?? $movimiento->movimiento }}</span>
                    </td>
                    <td><span class="inventory-name">{{ $movimiento->producto }}</span><small class="d-block text-muted">{{ $movimiento->codigo_producto }}</small></td>
                    <td>
                        @if($movimiento->movimiento === 'Entrada por lote')
                            {{ $movimiento->lote }}
                            <small class="d-block text-muted">{{ $movimiento->proveedor ?: '' }}</small>
                        @elseif(str_starts_with($movimiento->movimiento, 'traslado_'))
                            Traslado #{{ $movimiento->lote }}
                        @else
                            {{ $movimiento->observacion ?: '—' }}
                        @endif
                    </td>
                    <td>{{ $movimiento->sucursal ? $movimiento->sucursal . ' — ' . $movimiento->ubicacion : 'Sin ubicación asignada' }}</td>
                    <td class="text-end">{{ number_format((float) $movimiento->cantidad, 3) }}</td>
                    @if(!empty($showBalance))<td class="text-end fw-bold">{{ number_format($saldo, 2) }}</td>@endif
                </tr>
            @empty
                <tr><td colspan="{{ !empty($showBalance) ? 7 : 6 }}" class="py-4 text-center text-muted">Todavía no hay movimientos de inventario registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
