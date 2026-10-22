<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevisionController extends Controller
{
    public function bandejaAsistente(Request $request)
    {
        $filtroEstado = $request->get('estado');
        $filtroTramite = $request->get('tramite');

        $query = DB::table('solicitudes_revision')
            ->select('id', 'estudiante', 'codigo_siac as codigo', 'carrera', 'tramite', 'estado');

        if ($filtroEstado) {
            $query->where('estado', $filtroEstado);
        }
        if ($filtroTramite) {
            $query->where('tramite', $filtroTramite);
        }

        $solicitudes = $query->get()->map(function($item) {
            if (isset($item->documentos) && is_string($item->documentos)) {
                $item->documentos = json_decode($item->documentos);
            }
            return $item;
        });

        $tramitesDisponibles = DB::table('solicitudes_revision')->distinct()->orderBy('tramite')->pluck('tramite');
        $estadosDisponibles = DB::table('solicitudes_revision')->distinct()->orderBy('estado')->pluck('estado');

        return view('revision.asistente', compact('solicitudes', 'filtroEstado', 'filtroTramite', 'tramitesDisponibles', 'estadosDisponibles'));
    }

    public function detalleCaso($id)
    {
        $solicitud = DB::table('solicitudes_revision')
            ->select('id', 'codigo_solicitud as codigo', 'estudiante', 'codigo_siac as codigo_estudiante', 'carrera', 'tramite', 'materia', 'motivo', 'estado')
            ->where('id', $id)
            ->first();

        if (!$solicitud) {
            abort(404, 'La solicitud no fue encontrada.');
        }

        if (isset($solicitud->documentos) && is_string($solicitud->documentos)) {
            $solicitud->documentos = json_decode($solicitud->documentos);
        }

        return view('revision.detalle', compact('solicitud'));
    }

    public function guardarRevision(Request $request, $id)
    {
        // Verificar el estado actual para evitar modificaciones si ya está finalizado
        $solicitudActual = DB::table('solicitudes_revision')->where('id', $id)->first();
        if ($solicitudActual && in_array($solicitudActual->estado, ['Pendiente Director', 'Aprobado', 'Rechazado'], true)) {
            return redirect()->route('revision.detalle', $id)
                ->with('error', 'Este caso ya fue procesado y no puede ser modificado.');
        }

        $accion = $request->input('accion');
        $nuevoEstado = 'En revisión';

        if ($accion === 'aprobar') {
            $nuevoEstado = 'Pendiente Director';
        } elseif ($accion === 'rechazar') {
            $nuevoEstado = 'Rechazado';
        } elseif ($accion === 'observado') {
            $nuevoEstado = 'Observado';
        }

        // Actualizar estado en PostgreSQL
        DB::table('solicitudes_revision')->where('id', $id)->update([
            'estado' => $nuevoEstado
        ]);

        return redirect()->route('revision.asistente')
            ->with('success', $accion === 'aprobar'
                ? 'Caso enviado a la bandeja del Director para su decisión.'
                : 'La solicitud ha sido actualizada a estado: '.$nuevoEstado);
    }

    public function bandejaDirector()
    {
        $solicitudes = DB::table('solicitudes_revision')->where('estado', 'Pendiente Director')
            ->orderBy('created_at')->get();
        return view('revision.director', compact('solicitudes'));
    }

    public function guardarDecisionDirector(Request $request, $id)
    {
        $datos = $request->validate(['accion' => ['required', 'in:aprobar,rechazar'], 'observacion' => ['nullable', 'string', 'max:2000']]);
        $caso = DB::table('solicitudes_revision')->where('id', $id)->first();
        abort_unless($caso && $caso->estado === 'Pendiente Director', 404);
        $estado = $datos['accion'] === 'aprobar' ? 'Aprobado' : 'Rechazado';
        DB::table('solicitudes_revision')->where('id', $id)->update([
            'estado' => $estado, 'observacion_director' => $datos['observacion'] ?? null, 'updated_at' => now(),
        ]);
        return redirect()->route('revision.director')->with('success', 'Decisión registrada: '.$estado.'.');
    }
}
