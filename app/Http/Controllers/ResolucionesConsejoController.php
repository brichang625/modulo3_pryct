<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ResolucionesConsejoController extends Controller
{
    public function index()
    {
        $agendas = DB::table('agendas_consejo_m3 as a')->leftJoin('agenda_solicitud_m3 as ax', 'ax.agenda_id', '=', 'a.id')
            ->leftJoin('solicitudes_revision as s', 's.id', '=', 'ax.solicitud_revision_id')
            ->select('a.id', 'a.numero', 'a.fecha_sesion', 'a.estado', 's.id as solicitud_id', 's.codigo_solicitud', 's.estudiante', 's.tramite', 's.estado as estado_solicitud')
            ->orderByDesc('a.fecha_sesion')->orderBy('s.id')->get()->groupBy('id');
        return view('revision.resoluciones', compact('agendas'));
    }
}
