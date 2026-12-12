@extends('layouts.admin')

@section('title', 'Cajas y arqueos')

@section('content')
<style>
    .cash-page { display: flex; flex-direction: column; gap: 16px; }
    .cash-heading h1 { margin: 0; color: #1d2b45; font-size: 1.45rem; font-weight: 800; }
    .cash-heading p { margin: 4px 0 0; color: #8390a5; font-size: .8rem; }
    .cash-card { overflow: hidden; background: #fff; border: 1px solid #e7edf5; border-radius: 12px; box-shadow: 0 7px 22px rgba(40, 62, 100, .045); }
    .cash-card h2 { margin: 0; padding: 17px 19px 0; color: #293852; font-size: .93rem; font-weight: 800; }
    .cash-card-body { padding: 15px 19px 18px; }
    .cash-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .cash-stat { padding: 16px; background: #fff; border: 1px solid #e7edf5; border-radius: 11px; }
    .cash-stat small { display: block; color: #8390a5; font-size: .7rem; }
    .cash-stat strong { display: block; color: #1d2b45; font-size: 1.2rem; }
    .cash-table { min-width: 720px; }
    .cash-table thead th { color: #718099; background: #f7f9fc; font-size: .68rem; text-transform: uppercase; }
    .cash-table td { color: #52617a; font-size: .75rem; vertical-align: middle; }
    @media (max-width: 640px) { .cash-stats { grid-template-columns: 1fr; } }
</style>

<section class="cash-page">
    <header class="cash-heading"><h1>Cajas y arqueos</h1><p>Abre tu turno, registra movimientos de efectivo y realiza el arqueo al cierre.</p></header>
    @if(session('success'))<div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>@endif
    @if($errors->getBag('openCash')->any() || $errors->getBag('cashMovement')->any() || $errors->getBag('closeCash')->any())
        <div class="alert alert-danger mb-0" role="alert">Revisa la información del formulario. {{ $errors->getBag('openCash')->first() }}{{ $errors->getBag('cashMovement')->first() }}{{ $errors->getBag('closeCash')->first() }}</div>
    @endif

    @if($sesionAbierta)
        @php
            $efectivoEntradas = (float) ($cashTotals->entradas ?? 0);
            $efectivoSalidas = (float) ($cashTotals->salidas ?? 0);
            $efectivoEsperado = (float) $sesionAbierta->monto_inicial + $efectivoEntradas - $efectivoSalidas;
        @endphp
        <div class="alert alert-success mb-0">Caja <strong>{{ $sesionAbierta->caja->nombre }}</strong> abierta desde {{ $sesionAbierta->abierta_en->format('d/m/Y H:i') }}.</div>
        <div class="cash-stats">
            <article class="cash-stat"><small>Monto inicial</small><strong>{{ number_format((float) $sesionAbierta->monto_inicial, 2) }}</strong></article>
            <article class="cash-stat"><small>Ingresos y ventas en efectivo</small><strong>{{ number_format((float) $efectivoEntradas, 2) }}</strong></article>
            <article class="cash-stat"><small>Efectivo esperado</small><strong>{{ number_format((float) $efectivoEsperado, 2) }}</strong></article>
        </div>
        <div class="row g-3">
            <div class="col-lg-6">
                <section class="cash-card h-100">
                    <h2>Registrar ingreso o retiro</h2>
                    <div class="cash-card-body">
                        <form method="POST" action="{{ route('admin.cajas.movimientos.store') }}" class="row g-3">
                            @csrf
                            <div class="col-md-6"><label class="form-label" for="cash-movement-type">Tipo</label><select class="form-select" name="tipo" id="cash-movement-type" required><option value="ingreso">Ingreso de efectivo</option><option value="retiro">Retiro de efectivo</option></select></div>
                            <div class="col-md-6"><label class="form-label" for="cash-movement-amount">Monto</label><input class="form-control" id="cash-movement-amount" type="number" min="0.01" step="0.01" name="monto" required></div>
                            <div class="col-12"><label class="form-label" for="cash-movement-concept">Concepto</label><input class="form-control" id="cash-movement-concept" name="concepto" maxlength="255" required></div>
                            <div class="col-12 text-end"><button class="btn btn-primary" type="submit">Guardar movimiento</button></div>
                        </form>
                    </div>
                </section>
            </div>
            <div class="col-lg-6">
                <section class="cash-card h-100">
                    <h2>Cerrar caja y realizar arqueo</h2>
                    <div class="cash-card-body">
                        <p class="text-muted small">Cuenta efectivo inicial, ventas en efectivo, ingresos y retiros. Tarjeta y transferencias no forman parte del efectivo contado.</p>
                        <form method="POST" action="{{ route('admin.cajas.close', $sesionAbierta) }}" class="row g-3">
                            @csrf @method('PUT')
                            <div class="col-md-6"><label class="form-label" for="cash-counted">Efectivo contado</label><input class="form-control" id="cash-counted" type="number" min="0" step="0.01" name="monto_contado" required></div>
                            <div class="col-md-6"><label class="form-label" for="cash-close-note">Observación</label><input class="form-control" id="cash-close-note" name="observacion" maxlength="1000"></div>
                            <div class="col-12 text-end"><button class="btn btn-danger" type="submit" onclick="return confirm('¿Cerrar esta caja? Después del cierre no podrás registrar ventas en esta sesión.')">Cerrar caja</button></div>
                        </form>
                    </div>
                </section>
            </div>
        </div>
        <section class="cash-card">
            <h2>Movimientos de efectivo del turno</h2>
            <div class="cash-card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 cash-table">
                        <thead><tr><th>Fecha</th><th>Tipo</th><th>Concepto</th><th class="text-end">Monto</th></tr></thead>
                        <tbody>
                            @forelse($sesionAbierta->movimientos as $movimiento)
                                <tr><td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td><td>{{ ucfirst($movimiento->tipo) }}</td><td>{{ $movimiento->concepto ?: ($movimiento->venta_id ? 'Venta #' . $movimiento->venta_id : '—') }}</td><td class="text-end">{{ number_format((float) $movimiento->monto, 2) }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="py-3 text-center text-muted">Todavía no hay movimientos de efectivo.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @else
        <section class="cash-card">
            <h2>Abrir una caja</h2>
            <div class="cash-card-body">
                @if($cajas->isEmpty())
                    <div class="alert alert-warning mb-0">No hay cajas activas. Ejecuta los seeders para crear la caja principal.</div>
                @else
                    <form method="POST" action="{{ route('admin.cajas.open') }}" class="row g-3">
                        @csrf
                        <div class="col-md-4"><label class="form-label" for="cash-register">Caja</label><select class="form-select @error('caja_id', 'openCash') is-invalid @enderror" name="caja_id" id="cash-register" required><option value="">Selecciona una caja</option>@foreach($cajas as $caja)<option value="{{ $caja->id }}" @selected(old('caja_id') == $caja->id)>{{ $caja->nombre }}</option>@endforeach</select>@error('caja_id', 'openCash')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-4"><label class="form-label" for="cash-opening-amount">Fondo inicial</label><input class="form-control @error('monto_inicial', 'openCash') is-invalid @enderror" id="cash-opening-amount" name="monto_inicial" type="number" min="0" step="0.01" value="{{ old('monto_inicial', 0) }}" required>@error('monto_inicial', 'openCash')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-4"><label class="form-label" for="cash-opening-note">Observación</label><input class="form-control" id="cash-opening-note" name="observacion" maxlength="1000"></div>
                        <div class="col-12 text-end"><button class="btn btn-primary" type="submit">Abrir caja</button></div>
                    </form>
                @endif
            </div>
        </section>
    @endif

    <section class="cash-card">
        <h2>Historial de aperturas y arqueos</h2>
        <div class="cash-card-body">
            <div class="table-responsive">
                <table class="table table-hover mb-0 cash-table">
                    <thead><tr><th>Caja</th><th>Responsable</th><th>Apertura</th><th>Cierre</th><th>Esperado</th><th>Contado</th><th>Diferencia</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse($sesiones as $sesion)
                            <tr><td>{{ $sesion->caja->nombre }}</td><td>{{ $sesion->usuario->name }}</td><td>{{ $sesion->abierta_en->format('d/m/Y H:i') }}</td><td>{{ $sesion->cerrada_en?->format('d/m/Y H:i') ?? '—' }}</td><td>{{ $sesion->monto_esperado !== null ? number_format((float) $sesion->monto_esperado, 2) : '—' }}</td><td>{{ $sesion->monto_contado !== null ? number_format((float) $sesion->monto_contado, 2) : '—' }}</td><td>{{ $sesion->diferencia !== null ? number_format((float) $sesion->diferencia, 2) : '—' }}</td><td><span class="badge {{ $sesion->estado === 'abierta' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($sesion->estado) }}</span></td></tr>
                        @empty
                            <tr><td colspan="8" class="py-4 text-center text-muted">Todavía no hay aperturas de caja.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $sesiones->links('roles.pagination') }}
        </div>
    </section>
</section>
@endsection
