<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\CajaMovimiento;
use App\Models\CajaSesion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CajaController extends Controller
{
    public function index()
    {
        $sesionAbierta = CajaSesion::query()
            ->with(['caja', 'movimientos' => fn ($query) => $query->latest()->limit(10)])
            ->where('user_id', auth()->id())
            ->where('estado', 'abierta')
            ->first();

        $cashTotals = $sesionAbierta
            ? $sesionAbierta->movimientos()
                ->where('metodo_pago', 'efectivo')
                ->selectRaw("SUM(CASE WHEN tipo IN ('ingreso', 'venta') THEN monto ELSE 0 END) as entradas, SUM(CASE WHEN tipo IN ('retiro', 'compra') THEN monto ELSE 0 END) as salidas")
                ->first()
            : null;
        $cajas = Caja::query()->where('estado', 'activa')->orderBy('nombre')->get();
        $sesiones = CajaSesion::query()
            ->with(['caja', 'usuario:id,name'])
            ->orderByDesc('abierta_en')
            ->paginate(15);

        return view('admin.cajas.index', compact('sesionAbierta', 'cajas', 'sesiones', 'cashTotals'));
    }

    public function open(Request $request)
    {
        $data = $this->validateWithBag('openCash', $request, [
            'caja_id' => ['required', 'integer', 'exists:cajas,id'],
            'monto_inicial' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'observacion' => ['nullable', 'string', 'max:1000'],
        ]);

        $error = DB::transaction(function () use ($data) {
            \App\Models\User::query()->whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $caja = Caja::query()->whereKey($data['caja_id'])->lockForUpdate()->firstOrFail();
            if ($caja->estado !== 'activa') {
                return 'La caja seleccionada está inactiva.';
            }
            if (CajaSesion::query()->where('caja_id', $caja->id)->where('estado', 'abierta')->exists()) {
                return 'Esta caja ya tiene una sesión abierta.';
            }
            if (CajaSesion::query()->where('user_id', auth()->id())->where('estado', 'abierta')->exists()) {
                return 'Ya tienes una caja abierta.';
            }

            CajaSesion::create([
                'caja_id' => $caja->id,
                'user_id' => auth()->id(),
                'abierta_en' => now(),
                'monto_inicial' => $data['monto_inicial'],
                'estado' => 'abierta',
                'observacion' => $data['observacion'] ?? null,
            ]);

            return null;
        });

        if ($error) {
            return back()->withErrors(['caja_id' => $error], 'openCash')->withInput();
        }

        return redirect()->route('admin.cajas.index')->with('success', 'Caja abierta correctamente.');
    }

    public function movement(Request $request)
    {
        $data = $this->validateWithBag('cashMovement', $request, [
            'tipo' => ['required', 'in:ingreso,retiro'],
            'monto' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'concepto' => ['required', 'string', 'max:255'],
        ]);

        $error = DB::transaction(function () use ($data) {
            $session = $this->openSession(true);
            if ($data['tipo'] === 'retiro' && (float) $data['monto'] > $this->expectedCash($session)) {
                return 'El retiro supera el efectivo disponible en caja.';
            }

            CajaMovimiento::create([
                'caja_sesion_id' => $session->id,
                'user_id' => auth()->id(),
                'tipo' => $data['tipo'],
                'monto' => $data['monto'],
                'metodo_pago' => 'efectivo',
                'concepto' => trim($data['concepto']),
            ]);

            return null;
        });

        if ($error) {
            return back()->withErrors(['monto' => $error], 'cashMovement')->withInput();
        }

        return redirect()->route('admin.cajas.index')->with('success', 'Movimiento de caja registrado.');
    }

    public function close(Request $request, CajaSesion $sesion)
    {
        $data = $this->validateWithBag('closeCash', $request, [
            'monto_contado' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'observacion' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($sesion->user_id !== auth()->id() || $sesion->estado !== 'abierta') {
            abort(403, 'Solo puedes cerrar tu propia sesión de caja abierta.');
        }

        DB::transaction(function () use ($sesion, $data) {
            $locked = CajaSesion::query()->whereKey($sesion->id)->lockForUpdate()->firstOrFail();
            if ($locked->estado !== 'abierta') {
                abort(409, 'La sesión ya fue cerrada.');
            }
            $expected = $this->expectedCash($locked);
            $counted = (float) $data['monto_contado'];
            $locked->update([
                'cerrada_en' => now(),
                'monto_esperado' => $expected,
                'monto_contado' => $counted,
                'diferencia' => round($counted - $expected, 2),
                'estado' => 'cerrada',
                'observacion' => $data['observacion'] ?? $locked->observacion,
            ]);
        });

        return redirect()->route('admin.cajas.index')->with('success', 'Arqueo cerrado. Revisa el efectivo esperado, contado y la diferencia.');
    }

    private function openSession(bool $lock = false): CajaSesion
    {
        $query = CajaSesion::query()
            ->where('user_id', auth()->id())
            ->where('estado', 'abierta');
        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->firstOrFail();
    }

    private function expectedCash(CajaSesion $session): float
    {
        $incoming = (float) $session->movimientos()
            ->where('metodo_pago', 'efectivo')
            ->whereIn('tipo', ['ingreso', 'venta'])
            ->sum('monto');
        $outgoing = (float) $session->movimientos()
            ->where('metodo_pago', 'efectivo')
            ->whereIn('tipo', ['retiro', 'compra'])
            ->sum('monto');

        return round((float) $session->monto_inicial + $incoming - $outgoing, 2);
    }
}
