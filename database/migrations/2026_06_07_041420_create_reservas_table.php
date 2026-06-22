<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mesa_id')
                ->constrained('mesas')
                ->onDelete('restrict');

            $table->string('dni_cliente', 15);
            $table->string('nombre_cliente', 100);
            $table->string('apellido_cliente', 100);

            $table->date('fecha');
            $table->time('hora_reserva');

            $table->enum('estado', ['activa', 'vencida', 'asistio'])->default('activa');

            $table->text('notas')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
