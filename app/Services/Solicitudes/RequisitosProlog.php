<?php

namespace App\Services\Solicitudes;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class RequisitosProlog
{
    private const TRAMITES = [
        'recuperacion' => 'examen_recuperacion', 'gracia' => 'examen_gracia',
        'ayudante' => 'ayudante_catedra', 'suficiencia' => 'examen_suficiencia',
        'recalificacion' => 'recalificacion', 'supletorio' => 'examen_supletorio',
        'reincorporacion' => 'reincorporacion_carrera',
    ];

    public function consultar(string $codigo, string $nombre): array
    {
        $id = self::TRAMITES[$codigo] ?? str_replace('-', '_', $codigo);
        try {
            $respuesta = Http::baseUrl(rtrim((string) config('chatbot.prolog.url', 'http://127.0.0.1:8081'), '/'))
                ->connectTimeout(1)->timeout(4)->acceptJson()
                ->withHeaders(config('chatbot.prolog.api_key') ? ['X-Api-Key' => config('chatbot.prolog.api_key')] : [])
                ->post('/consulta', ['version' => 2, 'tramite_id' => $id, 'intencion' => 'consultar_documentos']);
        } catch (\Throwable $error) {
            throw new RuntimeException('No se pudo consultar el motor Prolog. Inicia el servicio con: swipl prolog/kb/servidor.pl', previous: $error);
        }
        if (! $respuesta->successful() || ! is_array($respuesta->json('documentos'))) {
            throw new RuntimeException('El motor Prolog no devolvió los documentos para este trámite. Revisa el ID del trámite en la base de conocimiento.');
        }
        return array_values(array_map(static function (array $doc, int $index): array {
            return ['id' => preg_replace('/[^a-zA-Z0-9_-]/', '-', (string) ($doc['id'] ?? 'documento-'.$index)),
                'nombre' => (string) ($doc['nombre'] ?? $doc['descripcion'] ?? 'Documento requerido'),
                'obligatorio' => (bool) ($doc['obligatorio'] ?? false)];
        }, $respuesta->json('documentos'), array_keys($respuesta->json('documentos'))));
    }
}
