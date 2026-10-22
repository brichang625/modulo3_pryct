<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgendaConsejoController extends Controller
{
    public function index()
    {
        $aprobadas = DB::table('solicitudes_revision')->where('estado', 'Aprobado')
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')->from('agenda_solicitud_m3')->whereColumn('agenda_solicitud_m3.solicitud_revision_id', 'solicitudes_revision.id');
            })->orderBy('created_at')->get();
        $agendas = DB::table('agendas_consejo_m3 as a')->leftJoin('agenda_solicitud_m3 as ax', 'ax.agenda_id', '=', 'a.id')
            ->leftJoin('solicitudes_revision as s', 's.id', '=', 'ax.solicitud_revision_id')
            ->select('a.*', DB::raw('COUNT(s.id) as total_casos'))->groupBy('a.id')->orderByDesc('a.fecha_sesion')->get();
        return view('revision.agendas', compact('aprobadas', 'agendas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha_sesion' => ['required', 'date', 'after_or_equal:today'],
            'solicitudes' => ['required', 'array', 'min:1'],
            'solicitudes.*' => ['integer', 'distinct'],
        ]);
        $ids = collect($data['solicitudes'])->unique()->values();
        $casos = DB::table('solicitudes_revision')->whereIn('id', $ids)->where('estado', 'Aprobado')->count();
        if ($casos !== $ids->count()) {
            return back()->withErrors(['solicitudes' => 'Solo se pueden agendar solicitudes aprobadas.'])->withInput();
        }

        DB::transaction(function () use ($data, $ids) {
            $id = DB::table('agendas_consejo_m3')->insertGetId([
                'numero' => 'AG-'.now()->format('Ymd-His'), 'fecha_sesion' => $data['fecha_sesion'],
                'estado' => 'Programada', 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($ids as $solicitudId) {
                DB::table('agenda_solicitud_m3')->insert(['agenda_id' => $id, 'solicitud_revision_id' => $solicitudId, 'created_at' => now(), 'updated_at' => now()]);
            }
        });
        return redirect()->route('revision.agendas')->with('success', 'Agenda del Consejo creada con los casos aprobados seleccionados.');
    }
}
