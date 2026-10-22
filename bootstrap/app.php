<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\VerificarRol;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'rol' => VerificarRol::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            if (! $request->is('chatbot/*') && ! $request->is('api/chatbot/*')) {
                return null;
            }

            $status = 500;
            $code = 'error_interno';
            $fields = [];
            $retryable = false;
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                $status = 422;
                $code = 'datos_invalidos';
                $fields = $e->errors();
            } elseif ($e instanceof \App\Modules\Chatbot\Services\Prolog\PrologException) {
                $status = $e->status;
                $code = $e->codigo;
                $fields = $e->campos;
                $retryable = $e->reintentable;
            } elseif ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                $status = $e->getStatusCode();
                $code = match ($status) {
                    401 => 'sesion_requerida', 403 => 'acceso_denegado',
                    422 => 'datos_invalidos', 502 => 'respuesta_motor_invalida',
                    503 => 'motor_no_disponible', 504 => 'tiempo_agotado',
                    default => 'error_interno',
                };
                $retryable = in_array($status, [503, 504], true);
            }

            $error = ['codigo' => $code, 'mensaje' => $e->getMessage() ?: 'No se pudo completar la consulta.', 'reintentable' => $retryable];
            if ($fields !== []) $error['campos'] = $fields;
            return response()->json(['version' => 2, 'error' => $error], $status);
        });
    })->create();
