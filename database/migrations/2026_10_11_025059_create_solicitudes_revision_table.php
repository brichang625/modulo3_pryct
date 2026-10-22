<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Algunas bases de datos del módulo ya tenían esta tabla creada
        // antes de que Laravel registrara la migración. Adóptala sin borrarla.
        if (Schema::hasTable('solicitudes_revision')) {
            return;
        }

        Schema::create('solicitudes_revision', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_solicitud')->unique();
            $table->string('estudiante');
            $table->string('codigo_siac');
            $table->string('carrera');
            $table->string('tramite');
            $table->string('materia')->nullable();
            $table->text('motivo');
            $table->string('estado')->default('Enviado');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Esta tabla puede existir desde antes de la migración; conservarla
        // también al hacer rollback evita borrar solicitudes preexistentes.
    }
};
